<?php

namespace App\Http\Controllers\Installer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class InstallerController extends Controller
{
    /**
     * Show the installer welcome page.
     */
    public function welcome()
    {
        return view('installer.welcome');
    }

    /**
     * Check system requirements.
     */
    public function requirements()
    {
        $requirements = [
            'php' => [
                'name' => 'PHP Version >= 8.1',
                'check' => version_compare(PHP_VERSION, '8.1.0', '>='),
            ],
            'bcmath' => [
                'name' => 'BCMath Extension',
                'check' => extension_loaded('bcmath'),
            ],
            'ctype' => [
                'name' => 'Ctype Extension',
                'check' => extension_loaded('ctype'),
            ],
            'json' => [
                'name' => 'JSON Extension',
                'check' => extension_loaded('json'),
            ],
            'mbstring' => [
                'name' => 'Mbstring Extension',
                'check' => extension_loaded('mbstring'),
            ],
            'openssl' => [
                'name' => 'OpenSSL Extension',
                'check' => extension_loaded('openssl'),
            ],
            'pdo_mysql' => [
                'name' => 'PDO MySQL Extension',
                'check' => extension_loaded('pdo_mysql'),
            ],
            'tokenizer' => [
                'name' => 'Tokenizer Extension',
                'check' => extension_loaded('tokenizer'),
            ],
            'xml' => [
                'name' => 'XML Extension',
                'check' => extension_loaded('xml'),
            ],
        ];

        $permissions = [
            'storage/framework' => is_writable(storage_path('framework')),
            'storage/logs' => is_writable(storage_path('logs')),
            'bootstrap/cache' => is_writable(base_path('bootstrap/cache')),
        ];

        return view('installer.requirements', compact('requirements', 'permissions'));
    }

    /**
     * Show database configuration form.
     */
    public function database()
    {
        return view('installer.database');
    }

    /**
     * Test and save database configuration.
     */
    public function databaseStore(Request $request)
    {
        $validated = $request->validate([
            'db_host' => 'required',
            'db_port' => 'required|numeric',
            'db_database' => 'required',
            'db_username' => 'required',
            'db_password' => 'nullable',
        ]);

        // Test database connection
        try {
            $pdo = new \PDO(
                "mysql:host={$validated['db_host']};port={$validated['db_port']};dbname={$validated['db_database']}",
                $validated['db_username'],
                $validated['db_password']
            );
        } catch (\PDOException $e) {
            return back()->withErrors(['db_connection' => 'Could not connect to database: ' . $e->getMessage()]);
        }

        // Update .env file
        $this->updateEnvFile([
            'DB_HOST' => $validated['db_host'],
            'DB_PORT' => $validated['db_port'],
            'DB_DATABASE' => $validated['db_database'],
            'DB_USERNAME' => $validated['db_username'],
            'DB_PASSWORD' => $validated['db_password'],
            'SESSION_PATH' => '/ashok/ctrrm/public',
        ]);

        return redirect()->route('installer.migrate');
    }

    /**
     * Run migrations.
     */
    public function migrate()
    {
        return view('installer.migrate');
    }

    /**
     * Execute migrations.
     */
    public function migrateExecute()
    {
        try {
            // Update cache driver to file (database cache table not included)
            $this->updateEnvFile([
                'CACHE_STORE' => 'file',
            ]);
            
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--class' => 'DefaultScoringRulesSeeder', '--force' => true]);
            
            return redirect()->route('installer.admin')->with('success', 'Database tables created successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Migration failed: ' . $e->getMessage());
        }
    }

    /**
     * Show admin account creation form.
     */
    public function admin()
    {
        return view('installer.admin');
    }

    /**
     * Create admin account.
     */
    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8|confirmed',
            'import_sample_data' => 'nullable|boolean',
        ]);

        try {
            // Temporarily use sync queue to avoid jobs table dependency during installation
            $originalQueueConnection = config('queue.default');
            config(['queue.default' => 'sync']);

            // Create default tenant
            $tenant = \App\Models\Tenant::create([
                'name' => 'Client Trust & Relationship Risk Monitor',
                'slug' => 'default',
                'status' => 'active',
            ]);

            // Create admin user
            \App\Models\User::create([
                'tenant_id' => $tenant->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'role' => 'admin',
                'status' => 'active',
            ]);

            // Seed scoring rules for the new tenant
            $this->seedDefaultRulesForTenant($tenant);

            // Import sample data if requested
            if ($request->has('import_sample_data')) {
                Artisan::call('db:seed', ['--class' => 'SampleDataSeeder', '--force' => true]);
            }

            // Restore original queue connection
            config(['queue.default' => $originalQueueConnection]);

            return redirect()->route('installer.complete');
        } catch (\Exception $e) {
            // Restore original queue connection on error
            if (isset($originalQueueConnection)) {
                config(['queue.default' => $originalQueueConnection]);
            }
            return back()->with('error', 'Failed to create admin account: ' . $e->getMessage());
        }
    }

    /**
     * Seed default scoring rules for a tenant.
     */
    protected function seedDefaultRulesForTenant($tenant)
    {
        $rules = [
            [
                'rule_name' => 'Commitment Success Rate',
                'factor_key' => 'commitment_success_rate',
                'weight' => 30,
                'thresholds' => [
                    'excellent' => 95,
                    'good' => 85,
                    'warning' => 70,
                    'critical' => 50,
                ],
            ],
            [
                'rule_name' => 'Interaction Frequency',
                'factor_key' => 'interaction_frequency',
                'weight' => 25,
                'thresholds' => [
                    'excellent' => 7,
                    'good' => 14,
                    'warning' => 30,
                    'critical' => 45,
                ],
            ],
            [
                'rule_name' => 'Response Time',
                'factor_key' => 'response_time',
                'weight' => 20,
                'thresholds' => [
                    'excellent' => 4,
                    'good' => 12,
                    'warning' => 24,
                    'critical' => 48,
                ],
            ],
            [
                'rule_name' => 'Relationship Duration',
                'factor_key' => 'relationship_duration',
                'weight' => 15,
                'thresholds' => [
                    'excellent' => 365,
                    'good' => 180,
                    'fair' => 90,
                    'new' => 30,
                ],
            ],
            [
                'rule_name' => 'Sentiment Score',
                'factor_key' => 'sentiment_score',
                'weight' => 10,
                'thresholds' => [
                    'positive' => 100,
                    'neutral' => 70,
                    'mixed' => 50,
                    'negative' => 30,
                ],
            ],
        ];

        foreach ($rules as $rule) {
            \App\Models\ScoringRule::create(array_merge($rule, [
                'tenant_id' => $tenant->id,
                'is_active' => true,
            ]));
        }
    }

    /**
     * Installation complete.
     */
    public function complete()
    {
        // Create installed file
        File::put(storage_path('installed'), date('Y-m-d H:i:s'));

        return view('installer.complete');
    }

    /**
     * Update .env file with new values.
     */
    protected function updateEnvFile(array $data)
    {
        $envFile = base_path('.env');
        $envContent = File::get($envFile);

        foreach ($data as $key => $value) {
            // Quote values that contain special characters
            if (preg_match('/[#\s\$\!\&\*\(\)]/', $value)) {
                $value = '"' . $value . '"';
            }
            
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";
            
            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        File::put($envFile, $envContent);
        
        // Clear configuration cache to load new values
        Artisan::call('config:clear');
    }
}
