<?php

namespace App\Models;

use App\Enums\BusinessPostStatus;
use App\Enums\BusinessPostType;
use Database\Factories\BusinessPostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessPost extends Model
{
    /** @use HasFactory<BusinessPostFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'business_id',
        'user_id',
        'title',
        'body',
        'type',
        'status',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => BusinessPostType::class,
            'status' => BusinessPostStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  Builder<BusinessPost>  $query
     * @return Builder<BusinessPost>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', BusinessPostStatus::PUBLISHED);
    }
}
