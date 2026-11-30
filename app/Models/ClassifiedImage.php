<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ClassifiedImage extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'classified_id',
        'path',
        'position',
    ];

    protected static function booted(): void
    {
        static::deleted(function (ClassifiedImage $image) {
            Storage::disk('public')->delete($image->path);
        });
    }

    public function classified(): BelongsTo
    {
        return $this->belongsTo(Classified::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
