<?php

namespace App\Services\InternalManagement;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use SimpleXMLElement;
use Symfony\Component\Process\Process;

class TaskExcelImportService
{
    public function importFromFile(string $path, ?int $createdBy = null, bool $replaceExisting = true): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("Fichier introuvable: {$path}");
        }

        $parsed = $this->parseWorkbook($path);

        DB::transaction(function () use ($parsed, $createdBy, $replaceExisting) {
            if ($replaceExisting) {
                Task::query()->delete();
            }

            foreach ($parsed['tasks'] as $task) {
                Task::create($task + ['created_by' => $createdBy]);
            }
        });

        return [
            'source_file' => $path,
            'sheets' => $parsed['sheets'],
            'imported' => count($parsed['tasks']),
            'skipped' => $parsed['skipped'],
            'mapping' => [
                'Tache' => 'title',
                'Description' => 'description',
                'Developpeur' => 'assigned_to',
                'Statut' => 'status',
                'Priorite' => 'priority',
                'Charge (j)' => 'estimated_days',
                'Date debut' => 'start_date',
                'Date fin' => 'due_date',
                'Commentaires / Payer / Statut source' => 'notes',
            ],
        ];
    }

    protected function parseWorkbook(string $path): array
    {
        $extractedPath = $this->extractWorkbook($path);

        $sharedStrings = $this->parseSharedStrings($this->getExtractedContents($extractedPath, 'xl/sharedStrings.xml'));
        $sheetTargets = $this->parseWorkbookSheets(
            $this->getExtractedContents($extractedPath, 'xl/workbook.xml'),
            $this->getExtractedContents($extractedPath, 'xl/_rels/workbook.xml.rels')
        );

        $tasks = [];
        $skipped = 0;
        $sheets = [];

        try {
            foreach ($sheetTargets as $sheetName => $target) {
                if (Str::lower($sheetName) === 'listes') {
                    continue;
                }

                $sheetRows = $this->extractSheetRows(
                    $this->getExtractedContents($extractedPath, 'xl/' . ltrim($target, '/')),
                    $sharedStrings
                );

                foreach ($sheetRows as $row) {
                    $mapped = $this->mapRowToTask($row, $sheetName, $path);

                    if ($mapped === null) {
                        $skipped++;
                        continue;
                    }

                    $tasks[] = $mapped;
                    $sheets[$sheetName] = $sheetName;
                }
            }
        } finally {
            $this->cleanupExtractedWorkbook($extractedPath);
        }

        return [
            'tasks' => $tasks,
            'skipped' => $skipped,
            'sheets' => array_values($sheets),
        ];
    }

    protected function mapRowToTask(array $row, string $sheetName, string $path): ?array
    {
        $taskTitle = trim((string) ($row['tache'] ?? ''));

        if ($taskTitle === '') {
            return null;
        }

        $sourceStatus = trim((string) ($row['statut'] ?? ''));
        $status = $this->normalizeStatus($sourceStatus);
        $progress = $this->guessProgress($sourceStatus, $status);

        $notes = array_filter([
            $this->nullableTrim($row['commentaires'] ?? null),
            $this->nullableTrim(isset($row['payer']) ? 'Payer: ' . $row['payer'] : null),
            $sourceStatus !== '' ? 'Statut source Excel: ' . $sourceStatus : null,
        ]);

        $assignedTo = $this->nullableTrim($row['developpeur'] ?? null);

        if ($assignedTo === null && ! in_array(Str::lower($sheetName), ['suivi global', 'listes'], true)) {
            $assignedTo = $sheetName;
        }

        return [
            'external_id' => $this->nullableTrim($row['id_tache'] ?? null),
            'title' => $taskTitle,
            'description' => $this->nullableTrim($row['description'] ?? null),
            'status' => $status,
            'priority' => $this->normalizePriority($row['priorite'] ?? null),
            'start_date' => $this->parseExcelDate($row['date_debut'] ?? null),
            'due_date' => $this->parseExcelDate($row['date_fin'] ?? null),
            'assigned_to' => $assignedTo,
            'estimated_days' => $this->parseEstimatedDays($row['charge_j'] ?? null),
            'source_sheet' => $sheetName,
            'source_file' => $path,
            'notes' => $notes !== [] ? implode("\n", $notes) : null,
            'progress' => $progress,
        ];
    }

    protected function extractSheetRows(string $xmlContent, array $sharedStrings): array
    {
        $xml = new SimpleXMLElement($xmlContent);
        $xml->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $rows = $xml->xpath('//x:sheetData/x:row');

        $headers = [];
        $dataRows = [];

        foreach ($rows as $row) {
            $rowIndex = (int) $row['r'];
            $cells = [];

            foreach ($row->xpath('./*[local-name()="c"]') as $cell) {
                $reference = (string) $cell['r'];
                $column = preg_replace('/\d+/', '', $reference);
                $cells[$column] = $this->extractCellValue($cell, $sharedStrings);
            }

            if ($rowIndex === 4) {
                foreach ($cells as $column => $value) {
                    $headers[$column] = $this->normalizeHeader((string) $value);
                }

                continue;
            }

            if ($rowIndex < 5 || $headers === []) {
                continue;
            }

            $record = [];

            foreach ($headers as $column => $header) {
                if ($header === '') {
                    continue;
                }

                $record[$header] = $cells[$column] ?? null;
            }

            $dataRows[] = $record;
        }

        return $dataRows;
    }

    protected function extractCellValue(SimpleXMLElement $cell, array $sharedStrings): mixed
    {
        $type = (string) $cell['t'];

        if ($type === 's') {
            $index = (int) $cell->v;

            return $sharedStrings[$index] ?? null;
        }

        if (isset($cell->v)) {
            return (string) $cell->v;
        }

        return null;
    }

    protected function parseSharedStrings(string $xmlContent): array
    {
        $xml = new SimpleXMLElement($xmlContent);
        $xml->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $nodes = $xml->xpath('//x:si');
        $values = [];

        foreach ($nodes as $node) {
            $parts = [];

            foreach ($node->xpath('.//*[local-name()="t"]') as $textNode) {
                $parts[] = (string) $textNode;
            }

            $values[] = $this->cleanString(implode('', $parts));
        }

        return $values;
    }

    protected function parseWorkbookSheets(string $workbookXml, string $relsXml): array
    {
        $workbook = new SimpleXMLElement($workbookXml);
        $workbook->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $workbook->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');

        $rels = new SimpleXMLElement($relsXml);
        $rels->registerXPathNamespace('rel', 'http://schemas.openxmlformats.org/package/2006/relationships');

        $targets = [];

        foreach ($rels->xpath('//rel:Relationship') as $relationship) {
            $targets[(string) $relationship['Id']] = (string) $relationship['Target'];
        }

        $sheets = [];

        foreach ($workbook->xpath('//x:sheets/x:sheet') as $sheet) {
            $relationshipId = (string) $sheet->attributes('r', true)['id'];
            $sheets[(string) $sheet['name']] = $targets[$relationshipId] ?? null;
        }

        return array_filter($sheets);
    }

    protected function normalizeHeader(string $header): string
    {
        return Str::of($this->cleanString($header))
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '_')
            ->trim('_')
            ->value();
    }

    protected function normalizeStatus(?string $value): string
    {
        $normalized = Str::of((string) $this->cleanString((string) $value))->ascii()->lower()->value();

        return match (true) {
            str_contains($normalized, 'annul') || str_contains($normalized, 'cancel') => Task::STATUS_CANCELLED,
            str_contains($normalized, 'test') => Task::STATUS_IN_PROGRESS,
            str_contains($normalized, 'en cours') || str_contains($normalized, 'bloque') || str_contains($normalized, 'block') => Task::STATUS_IN_PROGRESS,
            str_contains($normalized, 'termine') || str_contains($normalized, 'done') || str_contains($normalized, 'complete') => Task::STATUS_DONE,
            str_contains($normalized, 'faire') || str_contains($normalized, 'todo') => Task::STATUS_TODO,
            default => Task::STATUS_TODO,
        };
    }

    protected function normalizePriority(?string $value): string
    {
        $normalized = Str::of((string) $this->cleanString((string) $value))->ascii()->lower()->value();

        return match (true) {
            str_contains($normalized, 'urgent') || str_contains($normalized, 'critique') => Task::PRIORITY_URGENT,
            str_contains($normalized, 'haute') || str_contains($normalized, 'high') => Task::PRIORITY_HIGH,
            str_contains($normalized, 'basse') || str_contains($normalized, 'low') => Task::PRIORITY_LOW,
            default => Task::PRIORITY_MEDIUM,
        };
    }

    protected function guessProgress(string $sourceStatus, string $normalizedStatus): int
    {
        $status = Str::of($this->cleanString($sourceStatus))->ascii()->lower()->value();

        if (str_contains($status, 'test')) {
            return 80;
        }

        return match ($normalizedStatus) {
            Task::STATUS_DONE => 100,
            Task::STATUS_IN_PROGRESS => 50,
            default => 0,
        };
    }

    protected function parseExcelDate(mixed $value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::create(1899, 12, 30)->addDays((int) floor((float) $value))->toDateString();
        }

        $stringValue = trim((string) $this->cleanString((string) $value));

        foreach (['d/m/Y', 'd/m/y', 'Y-m-d'] as $format) {
            try {
                return Carbon::createFromFormat($format, $stringValue)->toDateString();
            } catch (\Throwable) {
            }
        }

        return null;
    }

    protected function parseEstimatedDays(mixed $value): ?float
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $normalized = Str::of((string) $this->cleanString((string) $value))
            ->lower()
            ->replace(',', '.')
            ->replace('j', '')
            ->trim()
            ->value();

        return is_numeric($normalized) ? (float) $normalized : null;
    }

    protected function nullableTrim(?string $value): ?string
    {
        $clean = trim((string) $this->cleanString((string) $value));

        return $clean === '' ? null : $clean;
    }

    protected function cleanString(string $value): string
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/Ã|â€|â€™|Ì/', $trimmed) === 1) {
            $converted = @mb_convert_encoding($trimmed, 'UTF-8', 'Windows-1252');

            if (is_string($converted) && $converted !== '') {
                return $converted;
            }
        }

        return $trimmed;
    }

    protected function extractWorkbook(string $path): string
    {
        $directory = storage_path('app/task-import/' . Str::uuid());
        $zipCopy = $directory . '.zip';

        if (! is_dir(dirname($directory))) {
            mkdir(dirname($directory), 0777, true);
        }

        mkdir($directory, 0777, true);
        copy($path, $zipCopy);

        $process = new Process([
            'powershell',
            '-NoProfile',
            '-Command',
            "Expand-Archive -LiteralPath '$zipCopy' -DestinationPath '$directory' -Force",
        ]);
        $process->run();

        @unlink($zipCopy);

        if (! $process->isSuccessful()) {
            $this->cleanupExtractedWorkbook($directory);
            throw new RuntimeException("Impossible d'extraire le fichier Excel: " . $process->getErrorOutput());
        }

        return $directory;
    }

    protected function cleanupExtractedWorkbook(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }

        @rmdir($directory);
    }

    protected function getExtractedContents(string $directory, string $entry): string
    {
        $path = $directory . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $entry);

        if (! is_file($path)) {
            throw new RuntimeException("Entree introuvable dans le fichier Excel: {$entry}");
        }

        return file_get_contents($path) ?: '';
    }
}
