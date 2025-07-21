<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Document;
use Illuminate\Console\Command;

class ArchiveDocuments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents:archive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archiver les documents dont la date de conservation est expirée';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        $documents = Document::where('est_archive', false)
            ->whereDate('date_conservation_fin', '<=', $now)
            ->get();

        foreach ($documents as $doc) {
            $doc->est_archive = true;
            $doc->r_status = 'archivé';
            $doc->save();

            $this->info("Document ID {$doc->id} archivé.");
        }

        $this->info("Archivage terminé.");
    
    }

    public function schedule(Schedule $schedule): void
    {
        $schedule->command(static::class)->daily();
    }
}
