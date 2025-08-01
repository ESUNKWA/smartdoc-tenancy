<?php

namespace App\Console\Commands;

use App\Models\Document;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
                                ->where('r_status', 'in_service')
                                ->get();

        if ($documentsExpirés->isEmpty()) {
            $this->info('Aucun document en fin de date de conservation.');
            return Command::SUCCESS;
        }

        foreach ($documentsExpirés as $doc) {
            $doc->r_status = 'expired';
            $doc->save();

            Log::info("Date de conservation du document : " . $doc->titre . " (ID: " . $doc->id . ")");
            $this->line("Archivé : " . $doc->titre);
        }

        $this->info("Date de conservation terminé. " . $documentsExpirés->count() . " document(s) pour archive.");

        return Command::SUCCESS;

    }
}
