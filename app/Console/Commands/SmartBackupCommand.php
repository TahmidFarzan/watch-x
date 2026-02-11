<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class SmartBackupCommand extends Command
{
    protected BackupService $backupService;

    protected $signature = 'backup:smart';
    protected $description = 'Smart backup';

    public function __construct(BackupService $backupService)
    {
        parent::__construct();
        $this->backupService = $backupService;
    }

    public function handle()
    {
        return $this->backupService->run()
            ? Command::SUCCESS
            : Command::FAILURE;
    }
}
