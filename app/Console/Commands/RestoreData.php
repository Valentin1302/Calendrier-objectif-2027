<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use InvalidArgumentException;

#[Signature('app:restore {archive : Chemin de l\'archive zip} {--force : Ne pas demander de confirmation}')]
#[Description('Remplacer les données actuelles par celles d\'une sauvegarde')]
class RestoreData extends Command
{
    public function handle(BackupService $backups): int
    {
        if (! $this->option('force') && ! $this->confirm('Les données actuelles seront remplacées. Continuer ?')) {
            return self::FAILURE;
        }

        try {
            $safetyBackup = $backups->restore($this->argument('archive'));
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Données restaurées. Sauvegarde de sécurité de l'état précédent : {$safetyBackup}");

        return self::SUCCESS;
    }
}
