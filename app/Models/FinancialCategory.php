<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialCategory extends Model
{
    use HasFactory;

    public const TYPE_EXPENSE = 'expense';
    public const TYPE_REVENUE = 'revenue';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function types(): array
    {
        return [self::TYPE_EXPENSE, self::TYPE_REVENUE];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'financial_category_id');
    }

    public function revenues(): HasMany
    {
        return $this->hasMany(Revenue::class, 'financial_category_id');
    }
}
