<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Todo extends Model
{
    public const PRIORITIES = ['low', 'medium', 'high'];

    protected $fillable = [
        'user_id',
        'task',
        'description',
        'priority',
        'is_done',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
            'due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolveRouteBinding($value, $field = null): ?static
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)
            ->where('user_id', auth()->id())
            ->firstOrFail();
    }

    public function priorityLabel(): string
    {
        return match ($this->priority) {
            'low' => 'Rendah',
            'high' => 'Tinggi',
            default => 'Sedang',
        };
    }

    public function priorityColor(): string
    {
        return match ($this->priority) {
            'low' => 'bg-green-100 text-green-800',
            'high' => 'bg-red-100 text-red-800',
            default => 'bg-yellow-100 text-yellow-800',
        };
    }
}
