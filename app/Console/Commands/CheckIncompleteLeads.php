<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Lead;
use App\Models\User;
use App\Notifications\LeadIncompleteNotification;
use Carbon\Carbon;

class CheckIncompleteLeads extends Command
{
    protected $signature = 'leads:check-incomplete';
    protected $description = 'Check incomplete leads and notify supervisor or admin based on lead type and completeness';

    public function handle()
{
    $this->info('Checking incomplete leads...');

    // Get leads created within the last 6 days (today - 5 days)
    $leads = Lead::where('created_at', '>=', Carbon::now()->subDays(5)->startOfDay())->get();

    foreach ($leads as $lead) {
        $daysSinceCreation = Carbon::parse($lead->created_at)->diffInDays(Carbon::now());

        if ($daysSinceCreation > 5) {
            // Older than 5 days? Skip it
            continue;
        }

        // Define required fields
        $requiredFields = $lead->type === 'buy'
            ? ['name', 'phone_number', 'occupation', 'address', 'media', 'project_ids', 'source_ids', 'budget', 'land', 'mouza', 'possession', 'case', 'khatians', 'deed_type', 'demarcation_north', 'demarcation_south', 'demarcation_east', 'demarcation_west']
            : ['name', 'phone_number', 'budget', 'occupation', 'address', 'media', 'project_ids', 'source_ids'];

        // Count filled fields
        $filledCount = 0;
        foreach ($requiredFields as $field) {
            if (!empty($lead->$field)) {
                $filledCount++;
            }
        }

        $filledPercentage = ($filledCount / count($requiredFields)) * 100;

        if ($filledPercentage >= 80) {
            $this->info("Lead ID {$lead->id} is {$filledPercentage}% complete. Skipping.");
            continue;
        }

        if ($daysSinceCreation <= 4) {
            // Notify supervisor
            if ($lead->user_id) {
                $user = User::find($lead->user_id);
                if ($user) {
                    $user->notify(new LeadIncompleteNotification($lead, 'user'));
                    $this->info("Notified supervisor (user ID {$user->id}) for lead ID {$lead->id}");
                }
            }
        } elseif ($daysSinceCreation === 5) {
            // Notify admin on Day 5
            $admins = User::role('Super Admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new LeadIncompleteNotification($lead, 'admin'));
                $this->info("Notified admin (user ID {$admin->id}) for lead ID {$lead->id}");
            }
        }
    }

    $this->info('Lead check completed.');
}


}
