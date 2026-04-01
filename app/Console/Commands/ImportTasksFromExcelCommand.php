<?php

namespace App\Console\Commands;

use App\Services\InternalManagement\TaskExcelImportService;
use Illuminate\Console\Command;

class ImportTasksFromExcelCommand extends Command
{
    protected $signature = 'tasks:import-excel
        {path? : Chemin vers le fichier Excel}
        {--append : Conserver les taches existantes}';

    protected $description = 'Importe les taches depuis le fichier Excel source';

    public function __construct(
        protected TaskExcelImportService $taskExcelImportService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $path = $this->argument('path') ?: 'C:\Users\Brandly\OneDrive\Pièces jointes\Sit.xlsx';

        $result = $this->taskExcelImportService->importFromFile(
            $path,
            replaceExisting: ! $this->option('append')
        );

        $this->info('Import termine.');
        $this->line('Fichier source : ' . $result['source_file']);
        $this->line('Feuilles analysees : ' . implode(', ', $result['sheets']));
        $this->line('Lignes importees : ' . $result['imported']);
        $this->line('Lignes ignorees : ' . $result['skipped']);

        foreach ($result['mapping'] as $column => $mappedField) {
            $this->line($column . ' -> ' . $mappedField);
        }

        return self::SUCCESS;
    }
}
