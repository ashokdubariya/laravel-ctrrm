<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Client;
use App\Models\Commitment;
use App\Models\Interaction;

class DemoTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo tenant
        $tenant = Tenant::create([
            'name' => 'Demo Agency',
            'slug' => 'demo-agency',
            'timezone' => 'UTC',
            'date_format' => 'Y-m-d',
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);

        // Create admin user
        $admin = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Demo Admin',
            'email' => 'admin@demo.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create manager user
        $manager = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Demo Manager',
            'email' => 'manager@demo.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'status' => 'active',
        ]);

        // Create member user
        User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Demo Member',
            'email' => 'member@demo.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'status' => 'active',
        ]);

        // Create sample clients
        $client1 = Client::create([
            'tenant_id' => $tenant->id,
            'name' => 'Tech Startup Inc',
            'email' => 'john@techstartup.com',
            'tier' => 'gold',
            'company_name' => 'Tech Startup Inc',
            'primary_contact_name' => 'John Smith',
            'primary_contact_phone' => '+1-555-0101',
            'owner_id' => $admin->id,
            'engagement_type' => 'retainer',
            'relationship_start_date' => now()->subMonths(6),
            'contract_value' => 50000.00,
            'industry' => 'Technology',
            'status' => 'active',
            'health_score' => 85,
            'current_health_score' => 85,
            'last_interaction_at' => now()->subDays(3),
        ]);

        $client2 = Client::create([
            'tenant_id' => $tenant->id,
            'name' => 'E-commerce Solutions Ltd',
            'email' => 'sarah@ecommerce.com',
            'tier' => 'silver',
            'company_name' => 'E-commerce Solutions Ltd',
            'primary_contact_name' => 'Sarah Johnson',
            'primary_contact_phone' => '+1-555-0102',
            'owner_id' => $manager->id,
            'engagement_type' => 'project',
            'relationship_start_date' => now()->subMonths(3),
            'contract_value' => 25000.00,
            'industry' => 'E-commerce',
            'status' => 'active',
            'health_score' => 72,
            'current_health_score' => 72,
            'last_interaction_at' => now()->subDays(7),
        ]);

        $client3 = Client::create([
            'tenant_id' => $tenant->id,
            'name' => 'Enterprise Corp',
            'email' => 'michael@enterprise.com',
            'tier' => 'platinum',
            'company_name' => 'Enterprise Corp',
            'primary_contact_name' => 'Michael Brown',
            'primary_contact_phone' => '+1-555-0103',
            'owner_id' => $admin->id,
            'engagement_type' => 'consulting',
            'relationship_start_date' => now()->subYear(),
            'contract_value' => 100000.00,
            'industry' => 'Finance',
            'status' => 'at_risk',
            'health_score' => 55,
            'current_health_score' => 55,
            'last_interaction_at' => now()->subDays(15),
        ]);

        // Create commitments for client1
        Commitment::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client1->id,
            'owner_id' => $admin->id,
            'title' => 'Complete Q1 Feature Development',
            'description' => 'Deliver all planned features for Q1 release',
            'commitment_type' => 'delivery',
            'due_date' => now()->addDays(7),
            'status' => 'in_progress',
            'impact_level' => 'high',
            'created_by' => $admin->id,
        ]);

        Commitment::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client1->id,
            'owner_id' => $admin->id,
            'title' => 'Weekly Status Meeting',
            'description' => 'Regular status update meeting',
            'commitment_type' => 'meeting',
            'due_date' => now()->addDays(2),
            'status' => 'pending',
            'impact_level' => 'low',
            'created_by' => $admin->id,
        ]);

        // Create commitment for client2
        $missedCommitment = Commitment::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client2->id,
            'owner_id' => $manager->id,
            'title' => 'Payment Gateway Integration',
            'description' => 'Complete Stripe integration',
            'commitment_type' => 'delivery',
            'due_date' => now()->subDays(5),
            'status' => 'missed',
            'impact_level' => 'high',
            'delay_days' => 5,
            'created_by' => $manager->id,
        ]);

        // Create commitment for client3
        Commitment::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client3->id,
            'owner_id' => $admin->id,
            'title' => 'Security Audit Report',
            'description' => 'Deliver comprehensive security audit',
            'commitment_type' => 'documentation',
            'due_date' => now()->subDays(10),
            'status' => 'missed',
            'impact_level' => 'high',
            'delay_days' => 10,
            'created_by' => $admin->id,
        ]);

        // Create interactions for client1
        Interaction::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client1->id,
            'logged_by' => $admin->id,
            'type' => 'meeting',
            'interaction_date' => now()->subDays(3),
            'duration_minutes' => 60,
            'summary' => 'Discussed Q1 roadmap and priorities',
            'participants' => ['John Smith', 'Demo Admin'],
            'response_time_hours' => 2.5,
            'sentiment' => 'positive',
            'follow_up_required' => false,
        ]);

        Interaction::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client1->id,
            'logged_by' => $admin->id,
            'type' => 'email',
            'interaction_date' => now()->subDays(1),
            'summary' => 'Shared weekly progress update',
            'response_time_hours' => 1.0,
            'sentiment' => 'positive',
            'follow_up_required' => false,
        ]);

        // Create interaction for client2
        Interaction::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client2->id,
            'logged_by' => $manager->id,
            'type' => 'call',
            'interaction_date' => now()->subDays(7),
            'duration_minutes' => 30,
            'summary' => 'Discussed payment gateway delay',
            'response_time_hours' => 24.0,
            'sentiment' => 'neutral',
            'follow_up_required' => true,
            'commitment_id' => $missedCommitment->id,
        ]);

        // Create interaction for client3
        Interaction::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client3->id,
            'logged_by' => $admin->id,
            'type' => 'email',
            'interaction_date' => now()->subDays(15),
            'summary' => 'Follow-up on security audit timeline',
            'response_time_hours' => 48.0,
            'sentiment' => 'negative',
            'follow_up_required' => true,
        ]);
    }
}
