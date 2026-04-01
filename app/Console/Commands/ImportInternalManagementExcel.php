<?php

namespace App\Console\Commands;

use App\Models\Expense;
use App\Models\FinancialCategory;
use App\Models\InternalNote;
use App\Models\PaymentMethod;
use App\Models\Revenue;
use App\Models\User;
use App\Services\InternalManagement\ReferenceGeneratorService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportInternalManagementExcel extends Command
{
    protected $signature = 'internal-management:import-excel {path : Absolute path to the Excel file}';

    protected $description = 'Replace internal management demo data with data imported from an Excel file.';

    public function __construct(private readonly ReferenceGeneratorService $referenceGenerator)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $path = (string) $this->argument('path');

        if (! is_file($path)) {
            $this->error('File not found: ' . $path);

            return self::FAILURE;
        }

        $parsed = $this->parseWorkbookWithPowerShell($path);
        $expenses = $parsed['expenses'];
        $revenues = $parsed['revenues'];

        $this->line('Excel columns detected:');
        $this->line('- expenses block 1: date | designation | prix');
        $this->line('- expenses block 2: date | designation | prix');
        $this->line('- revenues block: date | montant');
        $this->newLine();
        $this->line('Mapping Excel -> database:');
        $this->line('- expense date -> expenses.expense_date');
        $this->line('- expense designation -> expenses.title');
        $this->line('- expense prix -> expenses.amount');
        $this->line('- revenue date -> revenues.revenue_date');
        $this->line('- revenue montant -> revenues.amount');
        $this->line('- missing category -> Divers');
        $this->line('- missing payment method -> Especes');
        $this->line('- missing client/supplier -> null');
        $this->line('- expense status -> paid');
        $this->line('- revenue status -> received');
        $this->newLine();
        $this->line('Detected rows:');
        $this->line('- expenses: ' . count($expenses));
        $this->line('- revenues: ' . count($revenues));
        $this->newLine();

        $adminId = User::query()->orderBy('id')->value('id');

        if (! $adminId) {
            $this->error('No user found to assign created_by.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($adminId, $expenses, $revenues): void {
            InternalNote::query()
                ->whereIn('noteable_type', [Expense::class, Revenue::class])
                ->delete();

            Expense::query()->delete();
            Revenue::query()->delete();
            FinancialCategory::query()
                ->whereIn('type', [FinancialCategory::TYPE_EXPENSE, FinancialCategory::TYPE_REVENUE])
                ->delete();
            PaymentMethod::query()->delete();

            $expenseCategory = FinancialCategory::create([
                'name' => 'Divers',
                'slug' => 'divers',
                'type' => FinancialCategory::TYPE_EXPENSE,
                'description' => 'Categorie importee depuis le fichier Excel.',
                'is_active' => true,
                'created_by' => $adminId,
            ]);

            $revenueCategory = FinancialCategory::create([
                'name' => 'Divers',
                'slug' => 'divers',
                'type' => FinancialCategory::TYPE_REVENUE,
                'description' => 'Categorie importee depuis le fichier Excel.',
                'is_active' => true,
                'created_by' => $adminId,
            ]);

            $paymentMethod = PaymentMethod::create([
                'name' => 'Especes',
                'slug' => 'especes',
                'description' => 'Mode de paiement par defaut pour l import Excel.',
                'is_active' => true,
            ]);

            foreach ($expenses as $expense) {
                $expenseDate = Carbon::createFromFormat('d/m/Y', $expense['date']);

                Expense::create([
                    'reference' => $this->referenceGenerator->generateFor(Expense::class),
                    'title' => $expense['title'],
                    'description' => null,
                    'amount' => $expense['amount'],
                    'expense_date' => $expenseDate->toDateString(),
                    'financial_category_id' => $expenseCategory->id,
                    'payment_method_id' => $paymentMethod->id,
                    'supplier_id' => null,
                    'attachment_path' => null,
                    'status' => Expense::STATUS_PAID,
                    'notes' => $expense['notes'],
                    'created_by' => $adminId,
                ]);
            }

            foreach ($revenues as $revenue) {
                $revenueDate = Carbon::createFromFormat('d/m/Y', $revenue['date']);

                Revenue::create([
                    'reference' => $this->referenceGenerator->generateFor(Revenue::class),
                    'title' => $revenue['title'],
                    'description' => null,
                    'amount' => $revenue['amount'],
                    'revenue_date' => $revenueDate->toDateString(),
                    'financial_category_id' => $revenueCategory->id,
                    'payment_method_id' => $paymentMethod->id,
                    'client_id' => null,
                    'attachment_path' => null,
                    'status' => Revenue::STATUS_RECEIVED,
                    'notes' => $revenue['notes'],
                    'created_by' => $adminId,
                ]);
            }
        });

        $this->info('Import completed successfully.');
        $this->line('Imported expenses: ' . count($expenses));
        $this->line('Imported revenues: ' . count($revenues));

        return self::SUCCESS;
    }

    private function parseWorkbookWithPowerShell(string $path): array
    {
        $script = <<<'POWERSHELL'
Add-Type -AssemblyName System.IO.Compression.FileSystem
$path = $args[0]
$zip = [System.IO.Compression.ZipFile]::OpenRead($path)

function Get-EntryText($archive, $name) {
    $entry = $archive.GetEntry($name)
    if (-not $entry) { return $null }
    $stream = $entry.Open()
    $reader = New-Object System.IO.StreamReader($stream)
    $text = $reader.ReadToEnd()
    $reader.Close()
    $stream.Close()
    return $text
}

$sharedXml = [xml](Get-EntryText $zip 'xl/sharedStrings.xml')
$sheetXml = [xml](Get-EntryText $zip 'xl/worksheets/sheet1.xml')
$stylesXml = [xml](Get-EntryText $zip 'xl/styles.xml')
$zip.Dispose()

$shared = @()
foreach ($si in $sharedXml.sst.si) {
    if ($si.t) { $shared += [string]$si.t }
    else { $shared += (($si.r | ForEach-Object { [string]$_.t }) -join '') }
}

$numFmtIds = @{}
$index = 0
foreach ($xf in $stylesXml.styleSheet.cellXfs.xf) {
    $numFmtIds[$index] = [int]$xf.numFmtId
    $index++
}

function Is-DateStyle([int]$numFmtId) {
    return $numFmtId -in 14,15,16,17,18,19,20,21,22,45,46,47
}

function Convert-ExcelDate($serial) {
    $base = [datetime]'1899-12-30'
    return $base.AddDays([double]$serial)
}

function Parse-DateText($value) {
    if ($value -match '(\d{2}/\d{2}/\d{4})') {
        return $matches[1]
    }
    return $null
}

$rows = @{}
foreach ($row in $sheetXml.worksheet.sheetData.row) {
    $rowIndex = [int]$row.r
    $rowData = @{}
    foreach ($c in $row.c) {
        $ref = [string]$c.r
        $col = ($ref -replace '\d','')
        $type = [string]$c.t
        $style = if ($null -ne $c.s -and "$($c.s)" -ne '') { [int]$c.s } else { 0 }
        $raw = if ($c.v) { [string]$c.v } else { '' }

        if ($raw -eq '') {
            $rowData[$col] = ''
        } elseif ($type -eq 's') {
            $rowData[$col] = $shared[[int]$raw]
        } elseif (Is-DateStyle ($numFmtIds[$style])) {
            $rowData[$col] = (Convert-ExcelDate $raw).ToString('dd/MM/yyyy')
        } else {
            $rowData[$col] = $raw
        }
    }
    $rows[$rowIndex] = $rowData
}

$maxRow = ($rows.Keys | Measure-Object -Maximum).Maximum

$expenseBlocks = @(
    @{ Date='A'; Title='B'; Amount='C'; Header=3 },
    @{ Date='F'; Title='G'; Amount='H'; Header=3 }
)

$expenses = @()
foreach ($block in $expenseBlocks) {
    $currentDate = $null
    for ($r = $block.Header + 1; $r -le $maxRow; $r++) {
        $row = $rows[$r]
        if (-not $row) { continue }

        $dateValue = ([string]($row[$block.Date]))
        $title = ([string]($row[$block.Title])).Trim()
        $amountValue = ([string]($row[$block.Amount])).Trim()

        if ($dateValue -ne '') {
            $parsedDate = Parse-DateText $dateValue
            if ($parsedDate) { $currentDate = $parsedDate }
        }

        if ($title -eq '' -and $amountValue -eq '') { continue }
        if ($title -eq 'TOTAL' -or $dateValue -eq 'TOTAL') { continue }

        $normalizedAmount = ($amountValue -replace ' ', '' -replace ',', '.')
        $amount = 0.0
        [double]::TryParse($normalizedAmount, [System.Globalization.NumberStyles]::Any, [System.Globalization.CultureInfo]::InvariantCulture, [ref]$amount) | Out-Null

        if ($amount -le 0 -or $title -eq '' -or $title -eq '--' -or -not $currentDate) { continue }

        $expenses += [PSCustomObject]@{
            date = $currentDate
            title = $title
            amount = [Math]::Round($amount, 2)
            notes = "Import Excel Sit.xlsx - ligne $r"
        }
    }
}

$revenues = @()
for ($r = 1; $r -le $maxRow; $r++) {
    $row = $rows[$r]
    if (-not $row) { continue }

    $dateValue = ([string]($row['N'])).Trim()
    $amountValue = ([string]($row['O'])).Trim()
    if ($dateValue -eq '' -and $amountValue -eq '') { continue }

    $parsedDate = Parse-DateText $dateValue
    $normalizedAmount = ($amountValue -replace ' ', '' -replace ',', '.')
    $amount = 0.0
    [double]::TryParse($normalizedAmount, [System.Globalization.NumberStyles]::Any, [System.Globalization.CultureInfo]::InvariantCulture, [ref]$amount) | Out-Null

    if (-not $parsedDate -or $amount -le 0) { continue }

    $revenues += [PSCustomObject]@{
        date = $parsedDate
        title = "Revenu du $parsedDate"
        amount = [Math]::Round($amount, 2)
        notes = "Import Excel Sit.xlsx - ligne $r"
    }
}

[PSCustomObject]@{
    expenses = $expenses
    revenues = $revenues
} | ConvertTo-Json -Depth 5 -Compress
POWERSHELL;

        $scriptPath = tempnam(sys_get_temp_dir(), 'xlsx-parse-');

        if ($scriptPath === false) {
            throw new \RuntimeException('Unable to create temporary PowerShell parser.');
        }

        $ps1Path = $scriptPath . '.ps1';
        @rename($scriptPath, $ps1Path);
        file_put_contents($ps1Path, $script);

        $command = sprintf(
            'powershell -NoProfile -ExecutionPolicy Bypass -File %s %s',
            escapeshellarg($ps1Path),
            escapeshellarg($path)
        );

        $output = shell_exec($command);
        @unlink($ps1Path);

        if (! is_string($output) || trim($output) === '') {
            throw new \RuntimeException('PowerShell parser returned no data.');
        }

        $decoded = json_decode(trim($output), true);

        if (! is_array($decoded)) {
            throw new \RuntimeException('Unable to decode parsed Excel JSON.');
        }

        return [
            'expenses' => $decoded['expenses'] ?? [],
            'revenues' => $decoded['revenues'] ?? [],
        ];
    }

    private function readFirstWorksheet(string $path): array
    {
        $sharedStrings = $this->readSharedStrings($path);
        $styles = $this->readStyleMap($path);
        $sheetXml = $this->readArchiveEntry($path, 'xl/worksheets/sheet1.xml');
        $workbookXml = $this->readArchiveEntry($path, 'xl/workbook.xml');

        if ($sheetXml === false || $workbookXml === false) {
            throw new \RuntimeException('Worksheet XML not found in archive.');
        }

        $workbook = simplexml_load_string($workbookXml);
        $sheet = simplexml_load_string($sheetXml);

        $sheetName = (string) $workbook->sheets->sheet['name'];
        $rows = [];

        foreach ($sheet->sheetData->row as $row) {
            $rowIndex = (int) $row['r'];
            $values = [];

            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $column = preg_replace('/\d+/', '', $ref);
                $type = (string) $cell['t'];
                $style = isset($cell['s']) ? (int) $cell['s'] : 0;
                $raw = isset($cell->v) ? (string) $cell->v : '';

                if ($raw === '') {
                    $values[$column] = '';
                    continue;
                }

                if ($type === 's') {
                    $values[$column] = $sharedStrings[(int) $raw] ?? '';
                    continue;
                }

                if ($this->isDateStyle($styles[$style] ?? null)) {
                    $values[$column] = $this->fromExcelSerial((float) $raw)->format('d/m/Y');
                    continue;
                }

                $values[$column] = $raw;
            }

            $rows[$rowIndex] = $values;
        }

        return [
            'sheet_name' => $sheetName,
            'rows' => $rows,
        ];
    }

    private function readSharedStrings(string $path): array
    {
        $xml = $this->readArchiveEntry($path, 'xl/sharedStrings.xml');

        if ($xml === false) {
            return [];
        }

        $shared = simplexml_load_string($xml);
        $strings = [];

        foreach ($shared->si as $item) {
            if (isset($item->t)) {
                $strings[] = (string) $item->t;
                continue;
            }

            $value = '';
            foreach ($item->r as $run) {
                $value .= (string) $run->t;
            }
            $strings[] = $value;
        }

        return $strings;
    }

    private function readStyleMap(string $path): array
    {
        $xml = $this->readArchiveEntry($path, 'xl/styles.xml');

        if ($xml === false) {
            return [];
        }

        $styles = simplexml_load_string($xml);
        $map = [];

        foreach ($styles->cellXfs->xf as $index => $xf) {
            $map[(int) $index] = (int) $xf['numFmtId'];
        }

        return $map;
    }

    private function readArchiveEntry(string $path, string $entryName): string|false
    {
        if (class_exists(\ZipArchive::class)) {
            $zip = new \ZipArchive();
            $opened = $zip->open($path);

            if ($opened !== true) {
                throw new \RuntimeException('Unable to open Excel archive.');
            }

            $content = $zip->getFromName($entryName);
            $zip->close();

            return $content;
        }

        $script = <<<'POWERSHELL'
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [System.IO.Compression.ZipFile]::OpenRead($args[0])
$entry = $zip.GetEntry($args[1])
if (-not $entry) {
    $zip.Dispose()
    exit 1
}
$stream = $entry.Open()
$memory = New-Object System.IO.MemoryStream
$stream.CopyTo($memory)
$stream.Close()
$zip.Dispose()
[Convert]::ToBase64String($memory.ToArray())
POWERSHELL;

        $scriptPath = tempnam(sys_get_temp_dir(), 'xlsx-entry-');

        if ($scriptPath === false) {
            throw new \RuntimeException('Unable to create temporary PowerShell script.');
        }

        $ps1Path = $scriptPath . '.ps1';
        @rename($scriptPath, $ps1Path);
        file_put_contents($ps1Path, $script);

        $command = sprintf(
            'powershell -NoProfile -ExecutionPolicy Bypass -File %s %s %s',
            escapeshellarg($ps1Path),
            escapeshellarg($path),
            escapeshellarg($entryName)
        );

        $output = shell_exec($command);
        @unlink($ps1Path);

        if (! is_string($output) || trim($output) === '') {
            return false;
        }

        $decoded = base64_decode(trim($output), true);

        return $decoded === false ? false : $decoded;
    }

    private function isDateStyle(?int $numFmtId): bool
    {
        return in_array($numFmtId, [14, 15, 16, 17, 18, 19, 20, 21, 22, 45, 46, 47], true);
    }

    private function fromExcelSerial(float $serial): Carbon
    {
        return Carbon::create(1899, 12, 30)->addDays((int) floor($serial));
    }

    private function detectBlocks(array $rows): array
    {
        return [
            'expense_blocks' => [
                ['date' => 'A', 'title' => 'B', 'amount' => 'C', 'header_row' => 3],
                ['date' => 'F', 'title' => 'G', 'amount' => 'H', 'header_row' => 3],
            ],
            'revenue_block' => ['date' => 'N', 'amount' => 'O'],
        ];
    }

    private function extractExpenses(array $rows, array $block): array
    {
        $items = [];
        $currentDate = null;
        $maxRow = max(array_keys($rows));

        for ($row = $block['header_row'] + 1; $row <= $maxRow; $row++) {
            $values = $rows[$row] ?? [];
            $dateValue = trim((string) ($values[$block['date']] ?? ''));
            $title = trim((string) ($values[$block['title']] ?? ''));
            $amountValue = trim((string) ($values[$block['amount']] ?? ''));

            if ($dateValue !== '') {
                $currentDate = $this->parseDateText($dateValue);
            }

            if ($title === '' && $amountValue === '') {
                continue;
            }

            if (Str::upper($dateValue) === 'TOTAL' || Str::upper($title) === 'TOTAL') {
                continue;
            }

            $amount = $this->parseAmount($amountValue);

            if ($amount <= 0 || $title === '' || $title === '--' || ! $currentDate) {
                continue;
            }

            $items[] = [
                'date' => $currentDate->copy(),
                'title' => $title,
                'amount' => $amount,
                'notes' => 'Import Excel Sit.xlsx - ligne ' . $row,
            ];
        }

        return $items;
    }

    private function extractRevenues(array $rows, array $block): array
    {
        $items = [];
        $maxRow = max(array_keys($rows));

        for ($row = 1; $row <= $maxRow; $row++) {
            $values = $rows[$row] ?? [];
            $dateValue = trim((string) ($values[$block['date']] ?? ''));
            $amountValue = trim((string) ($values[$block['amount']] ?? ''));

            if ($dateValue === '' && $amountValue === '') {
                continue;
            }

            $amount = $this->parseAmount($amountValue);

            if ($amount <= 0 || $dateValue === '') {
                continue;
            }

            $date = $this->parseDateText($dateValue);

            if (! $date) {
                continue;
            }

            $items[] = [
                'date' => $date,
                'title' => 'Revenu du ' . $date->format('d/m/Y'),
                'amount' => $amount,
                'notes' => 'Import Excel Sit.xlsx - ligne ' . $row,
            ];
        }

        return $items;
    }

    private function parseDateText(string $value): ?Carbon
    {
        if (preg_match('/(\d{2}\/\d{2}\/\d{4})/', $value, $matches) !== 1) {
            return null;
        }

        return Carbon::createFromFormat('d/m/Y', $matches[1]);
    }

    private function parseAmount(string $value): float
    {
        $normalized = str_replace([' ', ','], ['', '.'], $value);

        return (float) $normalized;
    }
}
