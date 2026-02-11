<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class BackupService
{
    public function run(): bool
    {
        if (!config('util.backup.enable')) {
            Log::info('Backup skipped');
            return true;
        }

        $disk = config('util.backup.disk');

        if (!config("filesystems.disks.$disk")) {
            Log::error("Backup failed: disk [$disk] not configured");
            return false;
        }

        try {
            Artisan::call('backup:run');

            Log::info("Backup success on disk [$disk]");

            if (config('util.backup.send_email_enable')) {
                $this->email('Backup Success', "Backup completed on disk [$disk]");
            }

            return true;

        } catch (Throwable $e) {

            Log::error('Backup failed: '.$e->getMessage());

            if (config('util.backup.send_email_enable')) {
                $this->email('Backup Failed', $e->getMessage());
            }

            return false;
        }
    }

    protected function email(string $subject, string $body): void
    {
        Mail::raw($body, function ($mail) use ($subject) {
            $mail->to(config('mail.from.address'))
                ->subject($subject)
                ->from(
                    config('mail.from.address'),
                    config('mail.from.name') ?: null
                );
        });
    }
}
