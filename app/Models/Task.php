<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'pending' => 'To do',
        'in_progress' => 'In progress',
        'completed' => 'Done',
    ];

    public const PRIORITIES = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    public const RECURRENCES = [
        'daily' => 'Every day',
        'weekly' => 'Every week',
        'monthly' => 'Every month',
        'yearly' => 'Every year',
    ];

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'status',
        'priority',
        'due_at',
        'all_day',
        'completed_at',
        'recurrence',
        'recurrence_interval',
        'recurrence_until',
        'series_id',
        'remind_at',
        'reminded_at',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
            'recurrence_until' => 'date',
            'remind_at' => 'datetime',
            'reminded_at' => 'datetime',
            'all_day' => 'boolean',
            'recurrence_interval' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Task $task) {
            if ($task->status === 'completed' && ! $task->completed_at) {
                $task->completed_at = now();
            }

            if ($task->status !== 'completed') {
                $task->completed_at = null;
            }
        });
    }

    /* ---------------------------------------------------------------- relations */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class)->orderBy('position');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    /* ------------------------------------------------------------------ scopes */

    public function scopeOwnedBy(Builder $query, User|int $user): Builder
    {
        return $query->where('user_id', $user instanceof User ? $user->id : $user);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'in_progress']);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->open()->whereNotNull('due_at')->where('due_at', '<', now()->startOfDay());
    }

    public function scopeDueToday(Builder $query): Builder
    {
        return $query->open()->whereDate('due_at', today());
    }

    public function scopeUpcoming(Builder $query, int $days = 7): Builder
    {
        return $query->open()
            ->whereNotNull('due_at')
            ->whereDate('due_at', '>', today())
            ->whereDate('due_at', '<=', today()->addDays($days));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhereHas('tags', fn (Builder $t) => $t->where('name', 'like', $like))
                ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', $like));
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, fn (Builder $q, $v) => $v === 'active'
                ? $q->open()
                : $q->where('status', $v))
            ->when($filters['priority'] ?? null, fn (Builder $q, $v) => $q->where('priority', $v))
            ->when($filters['category'] ?? null, fn (Builder $q, $v) => $q->where('category_id', $v))
            ->when($filters['tag'] ?? null, fn (Builder $q, $v) => $q->whereHas('tags', fn (Builder $t) => $t->where('tags.id', $v)))
            ->when($filters['view'] ?? null, function (Builder $q, $view) {
                match ($view) {
                    'today' => $q->dueToday(),
                    'upcoming' => $q->upcoming(14),
                    'overdue' => $q->overdue(),
                    'completed' => $q->completed(),
                    default => null,
                };
            })
            ->when($filters['search'] ?? null, fn (Builder $q, $v) => $q->search($v));
    }

    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'due' => $query->orderByRaw('due_at IS NULL')->orderBy('due_at'),
            'priority' => $query->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END"),
            'created' => $query->orderByDesc('created_at'),
            'alpha' => $query->orderBy('title'),
            'oldest' => $query->orderBy('created_at'),
            default => $query->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
                ->orderByRaw('due_at IS NULL')
                ->orderBy('due_at'),
        };
    }

    /* --------------------------------------------------------------- accessors */

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getPriorityLabelAttribute(): string
    {
        return self::PRIORITIES[$this->priority] ?? ucfirst($this->priority);
    }

    public function getRecurrenceLabelAttribute(): ?string
    {
        if (! $this->recurrence) {
            return null;
        }

        $label = self::RECURRENCES[$this->recurrence] ?? $this->recurrence;

        return $this->recurrence_interval > 1
            ? "{$label} ×{$this->recurrence_interval}"
            : $label;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'completed'
            && $this->due_at
            && $this->due_at->isPast()
            && ! $this->due_at->isToday();
    }

    public function getIsDueTodayAttribute(): bool
    {
        return $this->due_at && $this->due_at->isToday();
    }

    public function getDueLabelAttribute(): ?string
    {
        if (! $this->due_at) {
            return null;
        }

        if ($this->is_due_today) {
            return $this->all_day ? 'Today' : 'Today, '.$this->due_at->format('g:i A');
        }

        if ($this->is_overdue) {
            return 'Overdue · '.$this->due_at->format('M j');
        }

        return $this->all_day
            ? $this->due_at->format('M j')
            : $this->due_at->format('M j, g:i A');
    }

    public function getSubtaskProgressAttribute(): ?int
    {
        $total = $this->subtasks_count ?? $this->subtasks->count();

        if (! $total) {
            return null;
        }

        $done = $this->subtasks_done_count ?? $this->subtasks->where('is_done', true)->count();

        return (int) round($done / $total * 100);
    }
}
