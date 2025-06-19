<?php

namespace App\Console\Commands;

use App\Models\Document;
use Illuminate\Console\Command;

class VerifierDocumentsExpires extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents-expires:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $documentsExpirés = Document::whereDate('date_conservation_fin', '<=', now())
                                ->where('est_archive', false)
                                ->get();

    if ($documentsExpirés->isEmpty()) {
        $this->info('Aucun document à archiver.');
        return Command::SUCCESS;
    }

    foreach ($documentsExpirés as $doc) {
        $doc->est_archive = true;
        $doc->save();

        Log::info("Document archivé automatiquement : " . $doc->titre . " (ID: " . $doc->id . ")");
        $this->line("Archivé : " . $doc->titre);
    }

    $this->info("Archivage terminé. " . $documentsExpirés->count() . " document(s) archivé(s).");

    return Command::SUCCESS;

    }
}
