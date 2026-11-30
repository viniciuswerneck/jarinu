<?php

namespace App\Models;

use App\Enums\BusinessCorrectionStatus;
use Database\Factories\BusinessCorrectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessCorrection extends Model
{
    /** @use HasFactory<BusinessCorrectionFactory> */
    use HasFactory;

    protected $fillable = [
        'business_id',
        'user_id',
        'message',
        'name',
        'contact',
        'ip_address',
        'status',
        'resolved_by',
        'resolved_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => BusinessCorrectionStatus::class,
            'resolved_at' => 'datetime',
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

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
