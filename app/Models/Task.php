<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    public const STATUS_TODO = 'todo';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_DONE = 'done';
    public const STATUS_CANCELLED = 'cancelled';

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_URGENT = 'urgent';

    protected $fillable = [
        'external_id',
        'title',
        'description',
        'status',
        'priority',
        'start_date',
        'due_date',
        'assigned_to',
        'estimated_days',
        'source_sheet',
        'source_file',
        'notes',
        'progress',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'estimated_days' => 'decimal:2',
        'progress' => 'integer',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_TODO,
            self::STATUS_IN_PROGRESS,
            self::STATUS_DONE,
            self::STATUS_CANCELLED,
        ];
    }

    public static function priorities(): array
    {
        return [
            self::PRIORITY_LOW,
            self::PRIORITY_MEDIUM,
            self::PRIORITY_HIGH,
            self::PRIORITY_URGENT,
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_TODO => 'A faire',
            self::STATUS_IN_PROGRESS => 'En cours',
            self::STATUS_DONE => 'Terminee',
            self::STATUS_CANCELLED => 'Annulee',
        ];
    }

    public static function priorityLabels(): array
    {
        return [
            self::PRIORITY_LOW => 'Basse',
            self::PRIORITY_MEDIUM => 'Moyenne',
            self::PRIORITY_HIGH => 'Haute',
            self::PRIORITY_URGENT => 'Urgente',
        ];
    }

    public static function statusBadgeClasses(): array
    {
        return [
            self::STATUS_TODO => 'bg-slate-100 text-slate-700',
            self::STATUS_IN_PROGRESS => 'bg-amber-50 text-amber-700',
            self::STATUS_DONE => 'bg-emerald-50 text-emerald-700',
            self::STATUS_CANCELLED => 'bg-rose-50 text-rose-700',
        ];
    }

    public static function priorityBadgeClasses(): array
    {
        return [
            self::PRIORITY_LOW => 'bg-slate-100 text-slate-700',
            self::PRIORITY_MEDIUM => 'bg-sky-50 text-sky-700',
            self::PRIORITY_HIGH => 'bg-orange-50 text-orange-700',
            self::PRIORITY_URGENT => 'bg-rose-50 text-rose-700',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
