<?php

namespace App\Console\Commands;

use App\Models\ChitInstallment;
use App\Services\SMSService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendChitMonthlyReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'chit:send-monthly-reminders
                            {--date= : Target due date in Y-m-d format (defaults to today in app timezone)}
                            {--participant= : Optional participant ID to filter for testing}
                            {--dry-run : Preview matching installments without sending WhatsApp messages}
                            {--force : Re-send even if reminder_sent_at is already recorded}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send automated WhatsApp payment reminders on installment due dates (10th of each month)';

    /**
     * Execute the console command.
     */
    public function handle(SMSService $smsService): int
    {
        $dateOption = $this->option('date');
        try {
            $targetDate = $dateOption
                ? Carbon::createFromFormat('Y-m-d', (string)$dateOption)->startOfDay()
                : Carbon::today();
        } catch (\Throwable $e) {
            $this->error("Invalid --date value '{$dateOption}'. Expected Y-m-d (e.g., 2027-01-10).");
            return self::FAILURE;
        }

        $dryRun = (bool)$this->option('dry-run');
        $force = (bool)$this->option('force');
        $participantId = $this->option('participant');

        $this->info("Checking Chit Fund installments due on {$targetDate->toDateString()}" . ($dryRun ? ' [DRY RUN]' : '') . '...');

        $query = ChitInstallment::with('participant')
            ->whereHas('participant', function ($q) {
                $q->where('status', 'active')
                    ->whereNotNull('customer_phone')
                    ->where('customer_phone', '!=', '');
            })
            ->whereIn('status', ['pending', 'overdue', 'partially_paid'])
            ->whereColumn('amount_paid', '<', 'amount')
            ->whereDate('due_date', $targetDate->toDateString())
            ->whereDoesntHave('payments', function ($q) {
                $q->whereIn('status', ['pending', 'verified']);
            })
            ->orderBy('participant_id')
            ->orderBy('installment_number');

        if (!empty($participantId)) {
            $query->where('participant_id', (int)$participantId);
        }

        if (!$force) {
            $query->whereNull('reminder_sent_at');
        }

        $installments = $query->get();

        if ($installments->isEmpty()) {
            $this->info('No pending installments found for reminder dispatch.');
            return self::SUCCESS;
        }

        $this->info("Found {$installments->count()} installment(s) to process.");

        $sentCount = 0;
        $failedCount = 0;

        foreach ($installments as $installment) {
            $participant = $installment->participant;
            if (!$participant) {
                continue;
            }

            $dashboardUrl = $smsService->resolveChitDashboardUrl((int)$participant->id);
            $label = "Participant #{$participant->id} ({$participant->customer_name}, {$participant->customer_phone}) - Month {$installment->installment_number} (₹" . number_format((float)$installment->amount, 2) . ')';

            if ($dryRun) {
                $this->line("  [DRY RUN] Would send to {$label} -> {$dashboardUrl}");
                $sentCount++;
                continue;
            }

            $result = $smsService->sendChitMonthlyReminder($participant, $installment);

            if (!empty($result['success'])) {
                $installment->reminder_sent_at = now();
                $installment->save();
                $sentCount++;
                $this->info("  ✓ Sent to {$label} (msg_id: " . ($result['message_id'] ?? 'ok') . ')');
            } else {
                $failedCount++;
                $errMsg = $result['error'] ?? 'Unknown WAAPI error';
                $this->error("  ✗ Failed for {$label} [HTTP {$result['http_code']}]: {$errMsg}");
            }
        }

        Log::info('Chit Monthly Reminders Run Completed', [
            'target_date' => $targetDate->toDateString(),
            'dry_run' => $dryRun,
            'processed' => $installments->count(),
            'sent' => $sentCount,
            'failed' => $failedCount,
        ]);

        $this->newLine();
        $this->info("Completed: {$sentCount} sent" . ($dryRun ? ' (dry-run)' : '') . ", {$failedCount} failed.");

        return $failedCount > 0 ? self::FAILURE : self::SUCCESS;
    }
}

