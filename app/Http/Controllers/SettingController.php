<?php

namespace App\Http\Controllers;

use App\Models\TenantSetting;
use App\Models\ScoringRule;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display settings.
     */
    public function index()
    {
        $tenant = auth()->user()->tenant;
        $scoringRules = ScoringRule::where('is_active', true)->orderBy('weight', 'desc')->get();
        $users = $tenant->users()->get();
        
        // Get settings with defaults
        $settings = (object) [
            'company_name' => $tenant->company_name ?? $tenant->name ?? '',
            'timezone' => $tenant->timezone ?? 'UTC',
            'date_format' => $tenant->date_format ?? 'Y-m-d',
            'email_notifications' => $this->getSettingValue($tenant, 'email_notifications', true),
            'daily_digest' => $this->getSettingValue($tenant, 'daily_digest', true),
            'alert_threshold' => $this->getSettingValue($tenant, 'alert_threshold', 60),
        ];
        
        return view('settings.index', compact('tenant', 'scoringRules', 'users', 'settings'));
    }
    
    /**
     * Helper to get a setting value.
     */
    private function getSettingValue($tenant, string $key, $default = null)
    {
        $setting = TenantSetting::where('tenant_id', $tenant->id)->where('key', $key)->first();
        if (!$setting) {
            return $default;
        }
        return $setting->type === 'boolean' ? filter_var($setting->value, FILTER_VALIDATE_BOOLEAN) : $setting->value;
    }

    /**
     * Update tenant settings.
     */
    public function update(Request $request)
    {
        // Check if this is a notification preferences update
        if ($request->input('_form_type') === 'notifications') {
            $validated = $request->validate([
                'email_notifications' => 'nullable',
                'daily_digest' => 'nullable',
            ]);
            
            $tenant = auth()->user()->tenant;
            
            // Store notification preferences in tenant_settings table
            foreach (['email_notifications', 'daily_digest'] as $key) {
                $value = $request->input($key, '0') === '1' ? 'true' : 'false';
                
                TenantSetting::updateOrCreate(
                    ['tenant_id' => $tenant->id, 'key' => $key],
                    ['value' => $value, 'type' => 'boolean']
                );
            }
            
            return back()->with('success', 'Notification preferences updated successfully.');
        }
        
        // Original update logic for general settings
        $validated = $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Security: SVG removed (XSS risk)
            'company_name' => 'nullable|string|max:255',
            'timezone' => 'nullable|string|max:50',
            'date_format' => 'nullable|string|max:20',
        ]);
        
        $tenant = auth()->user()->tenant;
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($tenant->logo && \Storage::exists($tenant->logo)) {
                \Storage::delete($tenant->logo);
            }
            
            $path = $request->file('logo')->store('logos', 'public');
            $tenant->update(['logo' => $path]);
        }
        
        // Update tenant fields
        $tenantData = [];
        if (isset($validated['company_name'])) {
            $tenantData['name'] = $validated['company_name'];
        }
        if (isset($validated['timezone'])) {
            $tenantData['timezone'] = $validated['timezone'];
        }
        if (isset($validated['date_format'])) {
            $tenantData['date_format'] = $validated['date_format'];
        }
        
        if (!empty($tenantData)) {
            $tenant->update($tenantData);
        }
        
        return back()->with('success', 'Settings updated successfully.');
    }

    /**
     * Display scoring rules.
     */
    public function scoringRules()
    {
        $rules = ScoringRule::where('is_active', true)
            ->orderBy('weight', 'desc')
            ->get();
        
        return view('settings.scoring-rules', compact('rules'));
    }

    /**
     * Update scoring rules.
     */
    public function updateScoringRules(Request $request)
    {
        $validated = $request->validate([
            'weights' => 'required|array',
            'weights.*' => 'required|integer|min:0|max:100',
        ]);
        
        foreach ($validated['weights'] as $factorName => $weight) {
            $rule = ScoringRule::where('factor_key', $factorName)
                ->orWhere('factor_name', $factorName)
                ->first();
            if ($rule) {
                $rule->update(['weight' => $weight]);
            }
        }
        
        return back()->with('success', 'Scoring rules updated successfully.');
    }

    /**
     * Update notification preferences.
     */
    public function updateNotifications(Request $request)
    {
        $validated = $request->validate([
            'email_notifications' => 'nullable',
            'daily_digest' => 'nullable',
            'alert_threshold' => 'nullable|integer|min:0|max:100',
        ]);

        $tenant = auth()->user()->tenant;

        // Store notification preferences in tenant_settings table
        foreach (['email_notifications', 'daily_digest'] as $key) {
            $value = $request->input($key, '0') === '1' ? 'true' : 'false';
            
            TenantSetting::updateOrCreate(
                ['tenant_id' => $tenant->id, 'key' => $key],
                ['value' => $value, 'type' => 'boolean']
            );
        }
        
        if (isset($validated['alert_threshold'])) {
            TenantSetting::updateOrCreate(
                ['tenant_id' => $tenant->id, 'key' => 'alert_threshold'],
                ['value' => $validated['alert_threshold'], 'type' => 'integer']
            );
        }

        return back()->with('success', 'Notification preferences updated successfully.');
    }
}
