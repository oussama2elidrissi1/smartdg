<?php

namespace App\Services\InternalManagement;

use App\Models\Expense;
use App\Models\Revenue;
use Illuminate\Database\Eloquent\Model;

class ReferenceGeneratorService
{
    public function generateFor(Model|string $model): string
    {
        return match (is_string($model) ? $model : $model::class) {
            Expense::class => $this->generate(Expense::class, 'CH'),
            Revenue::class => $this->generate(Revenue::class, 'RV'),
            default => throw new \InvalidArgumentException('Unsupported model for reference generation.'),
        };
    }

    protected function generate(string $modelClass, string $prefix): string
    {
        $year = now()->format('Y');
        $latestReference = $modelClass::query()
            ->where('reference', 'like', $prefix . '-' . $year . '-%')
            ->latest('id')
            ->value('reference');

        $sequence = 1;

        if ($latestReference) {
            $parts = explode('-', $latestReference);
            $lastNumber = (int) end($parts);
            $sequence = $lastNumber + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $year, $sequence);
    }
}
