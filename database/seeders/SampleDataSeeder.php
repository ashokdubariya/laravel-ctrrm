<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\Client;
use App\Models\Commitment;
use App\Models\Interaction;
use App\Models\User;
use App\Models\HealthScoreHistory;
use App\Models\Alert;
use App\Models\TimelineEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Notifications\DatabaseNotification;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first tenant
        $tenant = Tenant::first();
        if (!$tenant) {
            $this->command->error('No tenant found. Please run the installer first.');
            return;
        }

        // Create additional users (Manager and Members) if they don't exist
        $this->createAdditionalUsers($tenant);

        $users = $tenant->users;
        if ($users->isEmpty()) {
            $this->command->error('No users found for tenant.');
            return;
        }

        $admin = $users->where('role', 'admin')->first() ?? $users->first();
        $manager = $users->where('role', 'manager')->first();
        $members = $users->where('role', 'member')->take(3);

        // Create 25 sample clients with all required fields
        $clients = [
            ['name' => 'Acme Corporation', 'email' => 'client1@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 92, 'industry' => 'Technology'],
            ['name' => 'TechStart Inc', 'email' => 'client2@example.com', 'tier' => 'gold', 'status' => 'active', 'health_score' => 85, 'industry' => 'Software'],
            ['name' => 'Global Solutions Ltd', 'email' => 'client3@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 88, 'industry' => 'Consulting'],
            ['name' => 'Small Business Co', 'email' => 'client4@example.com', 'tier' => 'bronze', 'status' => 'at_risk', 'health_score' => 45, 'industry' => 'Retail'],
            ['name' => 'Innovation Labs', 'email' => 'client5@example.com', 'tier' => 'gold', 'status' => 'active', 'health_score' => 78, 'industry' => 'Research'],
            ['name' => 'Cloud Nine Services', 'email' => 'client6@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 91, 'industry' => 'Cloud Services'],
            ['name' => 'Startup Dynamics', 'email' => 'client7@example.com', 'tier' => 'silver', 'status' => 'active', 'health_score' => 72, 'industry' => 'Technology'],
            ['name' => 'Enterprise Solutions Group', 'email' => 'client8@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 95, 'industry' => 'Enterprise Software'],
            ['name' => 'Digital Marketing Pro', 'email' => 'client9@example.com', 'tier' => 'gold', 'status' => 'active', 'health_score' => 82, 'industry' => 'Marketing'],
            ['name' => 'FinTech Innovations', 'email' => 'client10@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 89, 'industry' => 'Financial Services'],
            ['name' => 'HealthCare Systems', 'email' => 'client11@example.com', 'tier' => 'gold', 'status' => 'active', 'health_score' => 76, 'industry' => 'Healthcare'],
            ['name' => 'EduTech Partners', 'email' => 'client12@example.com', 'tier' => 'silver', 'status' => 'active', 'health_score' => 68, 'industry' => 'Education'],
            ['name' => 'Manufacturing Plus', 'email' => 'client13@example.com', 'tier' => 'gold', 'status' => 'active', 'health_score' => 80, 'industry' => 'Manufacturing'],
            ['name' => 'Retail Giants Inc', 'email' => 'client14@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 87, 'industry' => 'Retail'],
            ['name' => 'Mobile Apps Studio', 'email' => 'client15@example.com', 'tier' => 'bronze', 'status' => 'active', 'health_score' => 65, 'industry' => 'Software'],
            ['name' => 'Data Analytics Corp', 'email' => 'client16@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 93, 'industry' => 'Data Science'],
            ['name' => 'Logistics Solutions', 'email' => 'client17@example.com', 'tier' => 'silver', 'status' => 'active', 'health_score' => 71, 'industry' => 'Logistics'],
            ['name' => 'Energy Innovations', 'email' => 'client18@example.com', 'tier' => 'gold', 'status' => 'at_risk', 'health_score' => 58, 'industry' => 'Energy'],
            ['name' => 'Legal Services Group', 'email' => 'client19@example.com', 'tier' => 'silver', 'status' => 'active', 'health_score' => 74, 'industry' => 'Legal'],
            ['name' => 'Real Estate Ventures', 'email' => 'client20@example.com', 'tier' => 'gold', 'status' => 'active', 'health_score' => 79, 'industry' => 'Real Estate'],
            ['name' => 'Gaming Studio X', 'email' => 'client21@example.com', 'tier' => 'bronze', 'status' => 'paused', 'health_score' => 42, 'industry' => 'Gaming'],
            ['name' => 'Insurance Partners', 'email' => 'client22@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 90, 'industry' => 'Insurance'],
            ['name' => 'Travel Tech Solutions', 'email' => 'client23@example.com', 'tier' => 'silver', 'status' => 'active', 'health_score' => 70, 'industry' => 'Travel'],
            ['name' => 'Food Services Group', 'email' => 'client24@example.com', 'tier' => 'bronze', 'status' => 'churned', 'health_score' => 35, 'industry' => 'Food & Beverage'],
            ['name' => 'Cyber Security Experts', 'email' => 'client25@example.com', 'tier' => 'platinum', 'status' => 'active', 'health_score' => 94, 'industry' => 'Cybersecurity'],
        ];

        $createdClients = [];
        $allUsers = [$admin];
        if ($manager) $allUsers[] = $manager;
        if ($members->isNotEmpty()) $allUsers = array_merge($allUsers, $members->all());
        
        foreach ($clients as $clientData) {
            // Distribute clients among all users
            $owner = $allUsers[array_rand($allUsers)];
            
            $client = Client::create(array_merge($clientData, [
                'tenant_id' => $tenant->id,
                'owner_id' => $owner->id,
                'relationship_start_date' => now()->subMonths(rand(3, 36)),
                'last_interaction_at' => now()->subDays(rand(1, 30)),
                'current_health_score' => $clientData['health_score'],
                'primary_contact_name' => 'Contact ' . rand(1, 100),
                'primary_contact_phone' => '+1-555-' . rand(1000, 9999),
                'company_name' => $clientData['name'],
                'engagement_type' => ['retainer', 'project', 'support', 'consulting'][rand(0, 3)],
                'contract_value' => rand(10000, 500000),
            ]));
            $createdClients[] = $client;
        }

        // Create sample commitments for each client
        $commitmentTypes = ['delivery', 'support', 'meeting', 'documentation', 'review', 'feature', 'custom'];
        $commitmentStatuses = ['completed_on_time', 'completed_late', 'in_progress', 'pending', 'missed'];
        $priorities = ['low', 'medium', 'high', 'critical'];
        
        foreach ($createdClients as $client) {
            $numCommitments = rand(4, 8);
            for ($i = 0; $i < $numCommitments; $i++) {
                $type = $commitmentTypes[array_rand($commitmentTypes)];
                $status = $commitmentStatuses[array_rand($commitmentStatuses)];
                $dueDate = now()->addDays(rand(-60, 60));
                $createdBy = $allUsers[array_rand($allUsers)];
                
                $completedDate = null;
                $delayDays = 0;
                
                if ($status === 'completed_on_time') {
                    $completedDate = $dueDate->copy()->subDays(rand(0, 3));
                } elseif ($status === 'completed_late') {
                    $delayDays = rand(1, 10);
                    $completedDate = $dueDate->copy()->addDays($delayDays);
                } elseif ($status === 'missed') {
                    $delayDays = rand(1, 30);
                }

                Commitment::create([
                    'tenant_id' => $tenant->id,
                    'client_id' => $client->id,
                    'commitment_type' => $type,
                    'title' => $this->getCommitmentTitle($type),
                    'description' => $this->getCommitmentDescription($type),
                    'due_date' => $dueDate,
                    'status' => $status,
                    'priority' => $priorities[array_rand($priorities)],
                    'owner_id' => $client->owner_id,
                    'created_by' => $createdBy->id,
                    'completed_at' => $completedDate,
                    'delay_days' => $delayDays,
                    'created_at' => now()->subDays(rand(1, 90)),
                ]);
            }
        }

        // Create sample interactions for each client
        $interactionTypes = ['email', 'call', 'meeting', 'chat', 'support_ticket', 'other'];
        $sentiments = ['positive', 'neutral', 'negative'];
        
        foreach ($createdClients as $client) {
            $numInteractions = rand(6, 15);
            for ($i = 0; $i < $numInteractions; $i++) {
                $type = $interactionTypes[array_rand($interactionTypes)];
                $sentiment = $sentiments[array_rand($sentiments)];
                $loggedBy = $allUsers[array_rand($allUsers)];
                
                Interaction::create([
                    'tenant_id' => $tenant->id,
                    'client_id' => $client->id,
                    'user_id' => $loggedBy->id,
                    'logged_by' => $loggedBy->id,
                    'type' => $type,
                    'interaction_date' => now()->subDays(rand(1, 90)),
                    'duration_minutes' => $this->getInteractionDuration($type),
                    'summary' => $this->getInteractionSummary($type, $client->name),
                    'sentiment' => $sentiment,
                    'response_time_hours' => rand(1, 72),
                    'follow_up_required' => rand(0, 100) < 30,
                    'created_at' => now()->subDays(rand(1, 90)),
                ]);
            }
        }

        // Create health score history for each client
        foreach ($createdClients as $client) {
            $numScores = rand(12, 25);
            $currentScore = $client->health_score;
            
            for ($i = 0; $i < $numScores; $i++) {
                $daysAgo = $numScores - $i;
                $variance = rand(-8, 8);
                $score = max(0, min(100, $currentScore + $variance));
                $previousScore = $i > 0 ? max(0, min(100, $currentScore + rand(-5, 5))) : $currentScore;
                
                HealthScoreHistory::create([
                    'tenant_id' => $tenant->id,
                    'client_id' => $client->id,
                    'score' => $score,
                    'previous_score' => $previousScore,
                    'factors' => json_encode([
                        'commitment_performance' => rand(60, 95),
                        'communication_cadence' => rand(65, 90),
                        'sentiment' => rand(70, 95),
                    ]),
                    'created_at' => now()->subDays($daysAgo),
                ]);
            }
        }

        $this->command->info('Sample data created successfully!');
        $this->command->info('  - ' . count($createdClients) . ' clients');
        $this->command->info('  - ' . Commitment::count() . ' commitments');
        $this->command->info('  - ' . Interaction::count() . ' interactions');
        $this->command->info('  - ' . HealthScoreHistory::count() . ' health score history records');

        // Create sample alerts for at-risk clients
        $this->createSampleAlerts($tenant, $createdClients, $admin);

        // Create sample timeline events for all clients
        $this->createSampleTimelineEvents($tenant, $createdClients, $admin);

        // Create sample notifications for users
        $this->createSampleNotifications($tenant, $users, $createdClients);

        $this->command->info('  - ' . Alert::count() . ' alerts');
        $this->command->info('  - ' . TimelineEvent::count() . ' timeline events');
        $this->command->info('  - ' . DatabaseNotification::count() . ' notifications');
    }

    /**
     * Get commitment title.
     */
    protected function getCommitmentTitle($type)
    {
        $titles = [
            'delivery' => ['Q1 Deliverable Package', 'Product Release v2.0', 'Documentation Update', 'Feature Implementation'],
            'support' => ['Technical Support Session', 'Bug Fix Resolution', 'System Maintenance', 'Performance Optimization'],
            'meeting' => ['Quarterly Business Review', 'Strategy Session', 'Progress Check-in', 'Stakeholder Meeting'],
            'documentation' => ['API Documentation', 'User Guide Update', 'Technical Specifications', 'Training Materials'],
            'review' => ['Code Review Session', 'Design Review', 'Security Audit', 'Performance Review'],
            'feature' => ['New Feature Development', 'Feature Enhancement', 'Custom Integration', 'Platform Extension'],
            'custom' => ['Custom Project Milestone', 'Special Initiative', 'Client-Specific Task', 'Ad-hoc Deliverable'],
        ];

        return $titles[$type][array_rand($titles[$type])] ?? ucfirst($type) . ' Commitment';
    }

    /**
     * Get commitment description.
     */
    protected function getCommitmentDescription($type)
    {
        $descriptions = [
            'delivery' => ['Complete and deliver the quarterly project deliverables as per agreement', 'Finalize and ship product updates to production', 'Submit comprehensive documentation package'],
            'support' => ['Provide technical support and resolve outstanding issues', 'Address client concerns and implement fixes', 'Conduct system maintenance and optimization'],
            'meeting' => ['Conduct quarterly business review with stakeholders', 'Hold strategic planning session', 'Facilitate progress discussion and alignment meeting'],
            'documentation' => ['Update API documentation with latest changes', 'Create comprehensive user guides', 'Develop training materials for end users'],
            'review' => ['Perform thorough code review for quality assurance', 'Conduct security audit and assessment', 'Review performance metrics and optimization opportunities'],
            'feature' => ['Develop and implement new feature functionality', 'Enhance existing features based on feedback', 'Build custom integration as requested'],
            'custom' => ['Execute client-specific project requirements', 'Deliver custom solution milestone', 'Complete special initiative task'],
        ];

        return $descriptions[$type][array_rand($descriptions[$type])] ?? 'Complete ' . $type . ' commitment';
    }

    /**
     * Get interaction summary.
     */
    protected function getInteractionSummary($type, $clientName)
    {
        $summaries = [
            'email' => [
                "Discussed project timeline and milestones with {$clientName}",
                "Provided weekly status update to {$clientName}",
                "Answered technical questions from {$clientName} team",
                "Shared quarterly report and metrics with {$clientName}",
            ],
            'call' => [
                "Quick sync call with {$clientName} to address urgent items",
                "Weekly check-in call with {$clientName} stakeholders",
                "Discussed upcoming deliverables with {$clientName}",
                "Resolved critical issue over phone with {$clientName}",
            ],
            'meeting' => [
                "Strategic planning meeting with {$clientName} leadership",
                "Quarterly business review conducted at {$clientName}",
                "Product roadmap discussion with {$clientName} team",
                "Project kickoff meeting with {$clientName}",
            ],
            'chat' => [
                "Quick question from {$clientName} resolved via chat",
                "Provided instant support to {$clientName} user",
                "Coordinated next steps with {$clientName} via messaging",
                "Clarified requirements for {$clientName}",
            ],
            'support_ticket' => [
                "Support ticket #" . rand(1000, 9999) . " resolved for {$clientName}",
                "Technical issue addressed for {$clientName}",
                "Help desk request from {$clientName} completed",
                "Customer support ticket closed for {$clientName}",
            ],
            'other' => [
                "Miscellaneous interaction with {$clientName}",
                "General communication with {$clientName}",
                "Ad-hoc touchpoint with {$clientName}",
                "Informal check-in with {$clientName}",
            ],
        ];

        return $summaries[$type][array_rand($summaries[$type])] ?? "Interaction with {$clientName}";
    }

    /**
     * Get interaction duration.
     */
    protected function getInteractionDuration($type)
    {
        $durations = [
            'email' => null, // Emails don't have duration
            'call' => rand(10, 45),
            'meeting' => rand(30, 120),
            'chat' => null, // Chats typically don't track duration
            'support_ticket' => null, // Tickets don't have duration
            'other' => rand(10, 30),
        ];

        return $durations[$type] ?? null;
    }

    /**
     * Create sample alerts for clients.
     */
    protected function createSampleAlerts($tenant, $clients, $admin)
    {
        $alertTypes = [
            'score_drop' => [
                'severity' => 'critical',
                'title' => 'Significant Health Score Drop Detected',
                'message' => 'Client health score dropped by {points} points in the last {days} days',
            ],
            'missed_commitment' => [
                'severity' => 'critical',
                'title' => 'High-Priority Commitment Missed',
                'message' => 'Critical commitment "{commitment}" is now {days} days overdue',
            ],
            'client_silence' => [
                'severity' => 'warning',
                'title' => 'Client Communication Gap Detected',
                'message' => 'No interactions recorded for {days} days - immediate follow-up recommended',
            ],
            'negative_sentiment' => [
                'severity' => 'warning',
                'title' => 'Multiple Negative Interactions',
                'message' => '{count} negative interactions detected in the past {period} days',
            ],
            'critical_score' => [
                'severity' => 'critical',
                'title' => 'Critical Health Score Alert',
                'message' => 'Health score has fallen below 50 - urgent intervention required',
            ],
        ];

        // Create alerts for at-risk and churned clients
        foreach ($clients as $client) {
            if (in_array($client->status, ['at_risk', 'churned', 'paused']) || $client->health_score < 60) {
                // Create 2-5 alerts per at-risk client
                $numAlerts = rand(2, 5);
                for ($i = 0; $i < $numAlerts; $i++) {
                    $alertType = array_rand($alertTypes);
                    $alertConfig = $alertTypes[$alertType];
                    
                    $metadata = $this->generateAlertMetadata($alertType, $client);
                    $message = $this->interpolateAlertMessage($alertConfig['message'], $metadata);
                    
                    // 70% of alerts are unread/unacknowledged
                    $isAcknowledged = rand(0, 100) < 30;
                    
                    Alert::create([
                        'tenant_id' => $tenant->id,
                        'client_id' => $client->id,
                        'alert_type' => $alertType,
                        'severity' => $alertConfig['severity'],
                        'title' => $alertConfig['title'],
                        'message' => $message,
                        'metadata' => $metadata,
                        'is_read' => $isAcknowledged,
                        'acknowledged_at' => $isAcknowledged ? now()->subDays(rand(1, 7)) : null,
                        'acknowledged_by' => $isAcknowledged ? $admin->id : null,
                        'action_url' => route('clients.show', ['client' => $client->id]),
                        'related_type' => 'App\Models\Client',
                        'related_id' => $client->id,
                        'created_at' => now()->subDays(rand(1, 30)),
                    ]);
                }
            } else {
                // Even healthy clients get occasional info alerts
                if (rand(0, 100) < 40) {
                    Alert::create([
                        'tenant_id' => $tenant->id,
                        'client_id' => $client->id,
                        'alert_type' => 'client_silence',
                        'severity' => 'info',
                        'title' => 'Routine Check-in Recommended',
                        'message' => 'It\'s been 10 days since last interaction - consider a quick touchpoint',
                        'metadata' => ['days' => 10, 'suggestion' => 'quick_call'],
                        'is_read' => rand(0, 100) < 50,
                        'acknowledged_at' => rand(0, 100) < 50 ? now()->subDays(rand(1, 5)) : null,
                        'acknowledged_by' => rand(0, 100) < 50 ? $admin->id : null,
                        'action_url' => route('clients.show', ['client' => $client->id]),
                        'related_type' => 'App\Models\Client',
                        'related_id' => $client->id,
                        'created_at' => now()->subDays(rand(1, 15)),
                    ]);
                }
            }
        }
    }

    /**
     * Generate alert metadata based on type.
     */
    protected function generateAlertMetadata($alertType, $client)
    {
        return match($alertType) {
            'score_drop' => [
                'points' => rand(15, 35),
                'days' => rand(7, 14),
                'previous_score' => $client->health_score + rand(15, 35),
                'current_score' => $client->health_score,
            ],
            'missed_commitment' => [
                'commitment' => ['Q1 Deliverable', 'Support Response', 'Documentation Update'][rand(0, 2)],
                'days' => rand(1, 15),
                'priority' => 'high',
            ],
            'client_silence' => [
                'days' => rand(14, 45),
                'last_interaction' => now()->subDays(rand(14, 45))->format('Y-m-d'),
                'suggestion' => ['email', 'call', 'meeting'][rand(0, 2)],
            ],
            'negative_sentiment' => [
                'count' => rand(3, 7),
                'period' => 30,
                'interaction_types' => ['email', 'call', 'meeting'],
            ],
            'critical_score' => [
                'current_score' => $client->health_score,
                'threshold' => 50,
                'action_required' => 'urgent_review',
            ],
            default => [],
        };
    }

    /**
     * Interpolate alert message with metadata.
     */
    protected function interpolateAlertMessage($template, $metadata)
    {
        $message = $template;
        foreach ($metadata as $key => $value) {
            if (is_scalar($value)) {
                $message = str_replace('{' . $key . '}', $value, $message);
            }
        }
        return $message;
    }

    /**
     * Create sample timeline events.
     */
    protected function createSampleTimelineEvents($tenant, $clients, $admin)
    {
        $eventTypes = [
            'commitment_created' => [
                'title' => 'New Commitment Added',
                'icon' => 'calendar-plus',
                'color' => 'blue',
            ],
            'commitment_completed' => [
                'title' => 'Commitment Completed',
                'icon' => 'check-circle',
                'color' => 'green',
            ],
            'commitment_missed' => [
                'title' => 'Commitment Missed',
                'icon' => 'exclamation-triangle',
                'color' => 'red',
            ],
            'interaction_logged' => [
                'title' => 'Interaction Logged',
                'icon' => 'comments',
                'color' => 'purple',
            ],
            'score_increased' => [
                'title' => 'Health Score Improved',
                'icon' => 'arrow-up',
                'color' => 'green',
            ],
            'score_decreased' => [
                'title' => 'Health Score Declined',
                'icon' => 'arrow-down',
                'color' => 'orange',
            ],
            'status_changed' => [
                'title' => 'Client Status Updated',
                'icon' => 'edit',
                'color' => 'gray',
            ],
            'alert_triggered' => [
                'title' => 'Alert Generated',
                'icon' => 'bell',
                'color' => 'yellow',
            ],
            'client_created' => [
                'title' => 'Client Onboarded',
                'icon' => 'user-plus',
                'color' => 'blue',
            ],
            'note_added' => [
                'title' => 'Note Added',
                'icon' => 'sticky-note',
                'color' => 'indigo',
            ],
        ];

        foreach ($clients as $client) {
            // Client created event
            $config = $eventTypes['client_created'];
            TimelineEvent::create([
                'tenant_id' => $tenant->id,
                'client_id' => $client->id,
                'user_id' => $admin->id,
                'event_type' => 'client_created',
                'title' => $config['title'],
                'description' => "Client '{$client->name}' was added to the system",
                'metadata' => json_encode([
                    'tier' => $client->tier,
                    'industry' => $client->industry,
                    'initial_score' => $client->health_score,
                ]),
                'icon' => $config['icon'],
                'color' => $config['color'],
                'created_at' => $client->created_at,
            ]);

            // Generate 10-20 timeline events per client
            $numEvents = rand(10, 20);
            for ($i = 0; $i < $numEvents; $i++) {
                $eventType = array_keys($eventTypes)[rand(0, count($eventTypes) - 1)];
                $config = $eventTypes[$eventType];
                
                $description = $this->generateTimelineDescription($eventType, $client);
                $metadata = $this->generateTimelineMetadata($eventType, $client);
                
                TimelineEvent::create([
                    'tenant_id' => $tenant->id,
                    'client_id' => $client->id,
                    'user_id' => rand(0, 100) < 80 ? $admin->id : null,
                    'event_type' => $eventType,
                    'title' => $config['title'],
                    'description' => $description,
                    'metadata' => json_encode($metadata),
                    'icon' => $config['icon'],
                    'color' => $config['color'],
                    'created_at' => now()->subDays(rand(1, 90)),
                ]);
            }
        }
    }

    /**
     * Generate timeline event description.
     */
    protected function generateTimelineDescription($eventType, $client)
    {
        return match($eventType) {
            'commitment_created' => "New commitment '{$this->getCommitmentTitle('delivery')}' scheduled",
            'commitment_completed' => "Commitment completed on time - positive impact on health score",
            'commitment_missed' => "High-priority commitment missed - action required",
            'interaction_logged' => "Had a productive " . ['meeting', 'call', 'email exchange'][rand(0, 2)] . " with the client",
            'score_increased' => "Health score improved from " . rand(60, 75) . " to " . rand(76, 95),
            'score_decreased' => "Health score dropped from " . rand(70, 85) . " to " . rand(50, 69),
            'status_changed' => "Client status changed from 'active' to '" . $client->status . "'",
            'alert_triggered' => "System generated " . ['score drop', 'communication gap', 'negative sentiment'][rand(0, 2)] . " alert",
            'client_created' => "Client '{$client->name}' onboarded to the system",
            'note_added' => "Added important notes regarding " . ['budget discussion', 'scope changes', 'timeline updates'][rand(0, 2)],
            default => "Event logged for {$client->name}",
        };
    }

    /**
     * Generate timeline event metadata.
     */
    protected function generateTimelineMetadata($eventType, $client)
    {
        return match($eventType) {
            'commitment_created' => [
                'commitment_type' => ['delivery', 'meeting', 'review'][rand(0, 2)],
                'due_date' => now()->addDays(rand(7, 60))->format('Y-m-d'),
                'priority' => ['low', 'medium', 'high'][rand(0, 2)],
            ],
            'commitment_completed' => [
                'completion_status' => 'on_time',
                'days_early' => rand(0, 3),
            ],
            'commitment_missed' => [
                'days_overdue' => rand(1, 10),
                'priority' => 'high',
            ],
            'interaction_logged' => [
                'type' => ['email', 'call', 'meeting'][rand(0, 2)],
                'sentiment' => ['positive', 'neutral', 'negative'][rand(0, 2)],
                'duration' => rand(15, 60),
            ],
            'score_increased' => [
                'previous_score' => rand(60, 75),
                'new_score' => rand(76, 95),
                'change' => '+' . rand(5, 20),
            ],
            'score_decreased' => [
                'previous_score' => rand(70, 85),
                'new_score' => rand(50, 69),
                'change' => '-' . rand(5, 25),
            ],
            'status_changed' => [
                'previous_status' => 'active',
                'new_status' => $client->status,
            ],
            'alert_triggered' => [
                'alert_type' => ['score_drop', 'client_silence', 'negative_sentiment'][rand(0, 2)],
                'severity' => ['warning', 'critical'][rand(0, 1)],
            ],
            default => [],
        };
    }

    /**
     * Create sample notifications.
     */
    protected function createSampleNotifications($tenant, $users, $clients)
    {
        $notificationTypes = [
            'App\Notifications\AlertTriggered',
            'App\Notifications\CommitmentDueSoon',
            'App\Notifications\ScoreDropDetected',
            'App\Notifications\ClientSilenceWarning',
            'App\Notifications\NegativeSentimentAlert',
        ];

        foreach ($users as $user) {
            // Create 5-15 notifications per user
            $numNotifications = rand(5, 15);
            for ($i = 0; $i < $numNotifications; $i++) {
                $client = $clients[rand(0, count($clients) - 1)];
                $notificationType = $notificationTypes[rand(0, count($notificationTypes) - 1)];
                
                // 60% are unread
                $isRead = rand(0, 100) < 40;
                
                DatabaseNotification::create([
                    'id' => (string) Str::uuid(),
                    'type' => $notificationType,
                    'notifiable_type' => 'App\Models\User',
                    'notifiable_id' => $user->id,
                    'data' => json_encode($this->generateNotificationData($notificationType, $client)),
                    'read_at' => $isRead ? now()->subDays(rand(1, 10)) : null,
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }

    /**
     * Generate notification data.
     */
    protected function generateNotificationData($notificationType, $client)
    {
        $baseData = [
            'client_id' => $client->id,
            'client_name' => $client->name,
            'url' => route('clients.show', ['client' => $client->id]),
        ];

        return match($notificationType) {
            'App\Notifications\AlertTriggered' => array_merge($baseData, [
                'alert_type' => ['score_drop', 'missed_commitment', 'client_silence'][rand(0, 2)],
                'severity' => ['warning', 'critical'][rand(0, 1)],
                'message' => 'Alert triggered for ' . $client->name,
            ]),
            'App\Notifications\CommitmentDueSoon' => array_merge($baseData, [
                'commitment_title' => $this->getCommitmentTitle('delivery'),
                'due_date' => now()->addDays(rand(1, 3))->format('Y-m-d'),
                'priority' => ['medium', 'high', 'critical'][rand(0, 2)],
            ]),
            'App\Notifications\ScoreDropDetected' => array_merge($baseData, [
                'previous_score' => rand(70, 85),
                'current_score' => $client->health_score,
                'drop_amount' => rand(15, 30),
            ]),
            'App\Notifications\ClientSilenceWarning' => array_merge($baseData, [
                'days_since_interaction' => rand(14, 30),
                'last_interaction_date' => now()->subDays(rand(14, 30))->format('Y-m-d'),
            ]),
            'App\Notifications\NegativeSentimentAlert' => array_merge($baseData, [
                'negative_count' => rand(3, 5),
                'period_days' => 30,
            ]),
            default => $baseData,
        };
    }

    /**
     * Create additional users (Manager and Members) for the tenant.
     */
    protected function createAdditionalUsers(Tenant $tenant): void
    {
        // Check if Manager exists
        if (!$tenant->users()->where('role', 'manager')->exists()) {
            User::create([
                'tenant_id' => $tenant->id,
                'name' => 'Sarah Johnson',
                'email' => 'manager@' . $tenant->slug . '.com',
                'password' => bcrypt('password'),
                'role' => 'manager',
                'phone' => '+1-555-1001',
                'timezone' => 'America/New_York',
                'status' => 'active',
            ]);
            $this->command->info('✓ Created Manager user: manager@' . $tenant->slug . '.com');
        }

        // Check if Members exist
        $existingMembers = $tenant->users()->where('role', 'member')->count();
        if ($existingMembers < 3) {
            $membersToCreate = 3 - $existingMembers;
            $memberNames = [
                'Michael Chen',
                'Emily Rodriguez',
                'David Thompson',
            ];
            
            foreach (array_slice($memberNames, 0, $membersToCreate) as $index => $name) {
                $number = $existingMembers + $index + 1;
                User::create([
                    'tenant_id' => $tenant->id,
                    'name' => $name,
                    'email' => 'member' . $number . '@' . $tenant->slug . '.com',
                    'password' => bcrypt('password'),
                    'role' => 'member',
                    'phone' => '+1-555-' . (2000 + $number),
                    'timezone' => ['America/New_York', 'America/Chicago', 'America/Los_Angeles'][rand(0, 2)],
                    'status' => 'active',
                ]);
                $this->command->info('✓ Created Member user: member' . $number . '@' . $tenant->slug . '.com');
            }
        }
    }
}
