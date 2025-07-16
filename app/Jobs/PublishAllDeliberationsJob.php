<?php

namespace App\Jobs;

use App\Mail\DeliberationCreated;
use App\Models\Deliberation;
use App\Models\Etudiant;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PublishAllDeliberationsJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Starting PublishAllDeliberationsJob.');

        $unpublishedDeliberations = Deliberation::where('isPublier', false)
            ->with(['classes', 'deliberation_notes'])
            ->get();

        if ($unpublishedDeliberations->isEmpty()) {
            Log::info('No unpublished deliberations found. Job finished.');
            return;
        }

        Log::info("Found {$unpublishedDeliberations->count()} deliberations to publish.");

        // Publish first, then notify.
        DB::beginTransaction();
        try {
            $deliberationIdsToUpdate = $unpublishedDeliberations->pluck('id')->toArray();
            Deliberation::whereIn('id', $deliberationIdsToUpdate)->update(['isPublier' => true]);
            DB::commit();
            Log::info('Successfully published ' . count($deliberationIdsToUpdate) . ' deliberations.');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Failed to publish deliberations during transaction. Error: ' . $e->getMessage());
            // Re-throw the exception to mark the job as failed
            throw $e;
        }

        // Now, send notifications for each deliberation that was published.
        foreach ($unpublishedDeliberations as $deliberation) {
            // Get student matricules directly from the deliberation notes
            $matricules = $deliberation->deliberation_notes->pluck('matricule')->unique();

            if ($matricules->isEmpty()) {
                Log::warning("No students found in deliberation notes for deliberation ID {$deliberation->id}. Skipping notifications.");
                continue;
            }

            // Fetch students with valid emails
            $studentsToNotify = Etudiant::whereIn('matricule', $matricules)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();

            Log::info("Found {$studentsToNotify->count()} students to notify for deliberation '{$deliberation->nom}'.");

            foreach ($studentsToNotify as $student) {
                try {
                    Mail::to($student->email)->queue(new DeliberationCreated($student, $deliberation));
                } catch (\Exception $e) {
                    Log::error("Failed to queue email for student {$student->matricule} for deliberation ID {$deliberation->id}. Error: " . $e->getMessage());
                }
            }
        }

        Log::info('PublishAllDeliberationsJob finished.');
    }
}
