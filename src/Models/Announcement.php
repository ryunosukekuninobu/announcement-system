<?php

namespace Calema\AnnouncementSystem\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'author_id',
        'title',
        'content',
        'category',
        'priority',
        'delivery_type',
        'target_class_id',
        'published_at',
        'expires_at',
        'is_published',
        'attachments',
        'metadata',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_published' => 'boolean',
        'attachments' => 'array',
        'metadata' => 'array',
    ];

    /**
     * Get the tenant that owns the announcement
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(\Calema\MultiTenancy\Models\Tenant::class);
    }

    /**
     * Get the author of the announcement
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'author_id');
    }

    /**
     * Get the target class if delivery type is 'class'
     */
    public function targetClass(): BelongsTo
    {
        return $this->belongsTo(\Calema\ClassManagement\Models\ClassCourse::class, 'target_class_id');
    }

    /**
     * Get all recipients of the announcement
     */
    public function recipients(): HasMany
    {
        return $this->hasMany(AnnouncementRecipient::class);
    }

    /**
     * Scope: For a specific tenant
     */
    public function scopeForTenant($query, int $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Scope: Published announcements only
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->where('published_at', '<=', now())
                     ->where(function ($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>=', now());
                     });
    }

    /**
     * Scope: By category
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: By priority
     */
    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope: For a specific user (based on delivery type)
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->whereHas('recipients', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    /**
     * Scope: Unread by a specific user
     */
    public function scopeUnreadByUser($query, int $userId)
    {
        return $query->whereHas('recipients', function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->whereNull('read_at');
        });
    }

    /**
     * Get the category display name
     */
    public function getCategoryDisplayAttribute(): string
    {
        return match($this->category) {
            'general' => '一般',
            'event' => 'イベント',
            'urgent' => '緊急',
            'system' => 'システム',
            default => $this->category,
        };
    }

    /**
     * Get the priority display name
     */
    public function getPriorityDisplayAttribute(): string
    {
        return match($this->priority) {
            'normal' => '通常',
            'important' => '重要',
            'urgent' => '緊急',
            default => $this->priority,
        };
    }

    /**
     * Get the delivery type display name
     */
    public function getDeliveryTypeDisplayAttribute(): string
    {
        return match($this->delivery_type) {
            'all' => '全体配信',
            'class' => 'クラス配信',
            'individual' => '個別配信',
            default => $this->delivery_type,
        };
    }

    /**
     * Check if the announcement is currently active
     */
    public function isActive(): bool
    {
        if (!$this->is_published) {
            return false;
        }

        if ($this->published_at && $this->published_at->isFuture()) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Get total read count
     */
    public function getReadCountAttribute(): int
    {
        return $this->recipients()
            ->whereNotNull('read_at')
            ->whereHas('user', function ($query) {
                $query->whereDoesntHave('roles', function ($q) {
                    $q->whereIn('name', ['company_admin', 'system_admin']);
                });
            })
            ->count();
    }

    /**
     * Get total recipient count
     */
    public function getRecipientCountAttribute(): int
    {
        return $this->recipients()
            ->whereHas('user', function ($query) {
                $query->whereDoesntHave('roles', function ($q) {
                    $q->whereIn('name', ['company_admin', 'system_admin']);
                });
            })
            ->count();
    }

    /**
     * Get read percentage
     */
    public function getReadPercentageAttribute(): float
    {
        $total = $this->recipient_count;
        if ($total === 0) {
            return 0;
        }

        return round(($this->read_count / $total) * 100, 1);
    }
}
