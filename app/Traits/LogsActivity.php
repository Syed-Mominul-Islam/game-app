<?php

namespace App\Traits;

use App\Models\LeadLog;
use App\Models\Status;
use App\Models\User;
use App\Models\Source;
use App\Models\Project;
use Auth;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        /**
        static::created(function ($model) {
            \Log::info('Lead updated:', $model->getChanges());
            LeadLog::create([
                'lead_id' => $model->id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'new_values' => json_encode($model->toArray())
            ]);
        });
        */

        static::created(function ($model) {
            // Retrieve the name of the user who created the record
            $userName = User::find($model->added_id)->name;

            // Log the name of the user along with the action
            \Log::info('Lead created by: ' . $userName, $model->getChanges());

            // Build the new_values array with dynamic values
            $newValues = [
                'Lead Created By' => $userName,
               
            ];

            // Store the new values in JSON format
            LeadLog::create([
                'lead_id' => $model->id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'new_values' => json_encode($newValues), // JSON encoded new values
            ]);
        });

        static::updating(function ($model) {
            \Log::info('Lead updated:', $model->getChanges());
            $original = $model->getOriginal();
            $changes = $model->getDirty();

            $old_values = [];
            $new_values = [];

            foreach ($changes as $field => $new_value) {
                $old_value = $original[$field] ?? null;

                switch ($field) {
                    case 'status_id':
                        $old_values['status'] = Status::find($old_value)?->name ?? 'N/A';
                        $new_values['status'] = Status::find($new_value)?->name ?? 'N/A';
                        break;

                    case 'user_id':
                        $old_values['assigned_to'] = User::find($old_value)?->name ?? 'N/A';
                        $new_values['assigned_to'] = User::find($new_value)?->name ?? 'N/A';
                        break;

                    case 'follow_up':
                        $old_values['follow_up'] = $old_value
                            ? \Carbon\Carbon::parse($old_value)->format('d F Y h:i:s A')
                            : 'N/A';
                        $new_values['follow_up'] = $new_value
                            ? \Carbon\Carbon::parse($new_value)->format('d F Y h:i:s A')
                            : 'N/A';
                        break;


                    case 'added_id':
                        $old_values['added_id'] = User::find($old_value)?->name ?? 'N/A';
                        $new_values['added_id'] = User::find($new_value)?->name ?? 'N/A';
                        break;

                    case 'source_ids':
                        $old_ids = json_decode($old_value, true) ?? [];
                        $new_ids = json_decode($new_value, true) ?? [];

                        $old_sources = Source::whereIn('id', $old_ids)->pluck('name')->toArray();
                        $new_sources = Source::whereIn('id', $new_ids)->pluck('name')->toArray();

                        $old_values['sources'] = implode(', ', $old_sources);
                        $new_values['sources'] = implode(', ', $new_sources);
                        break;

                    case 'project_ids':
                        $old_ids = json_decode($old_value, true) ?? [];
                        $new_ids = json_decode($new_value, true) ?? [];

                        $old_projects = Project::whereIn('id', $old_ids)->pluck('name')->toArray();
                        $new_projects = Project::whereIn('id', $new_ids)->pluck('name')->toArray();

                        $old_values['projects'] = implode(', ', $old_projects);
                        $new_values['projects'] = implode(', ', $new_projects);
                        break;

                    default:
                        $old_values[$field] = $old_value;
                        $new_values[$field] = $new_value;
                        break;
                }
            }

            if (!empty($old_values) || !empty($new_values)) {
                LeadLog::create([
                    'lead_id' => $model->id,
                    'user_id' => auth()->id(),
                    'action' => 'updated',
                    'old_values' => json_encode($old_values),
                    'new_values' => json_encode($new_values),
                ]);
            }
        });

        
    }
}
