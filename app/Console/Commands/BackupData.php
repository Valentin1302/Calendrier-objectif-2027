<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:backup')]
#[Description('Sauvegarder la base de données et les fichiers privés dans une archive zip')]
class BackupData extends Command
{
    public function handle(BackupService $backups): int
    {
        $this->info('Sauvegarde créée : '.$backups->create());

        return self::SUCCESS;
    }
}
