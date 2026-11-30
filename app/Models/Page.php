<?php

namespace App\Models;

use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    public const SECTION_HISTORY = 'history';

    public const SECTION_INSTITUTIONAL = 'institutional';

    public const SECTION_TOURISM = 'tourism';

    public const SECTIONS = [
        self::SECTION_HISTORY => 'História',
        self::SECTION_TOURISM => 'Turismo',
        self::SECTION_INSTITUTIONAL => 'Institucional',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'section',
        'title',
        'slug',
        'summary',
        'body',
        'cover_image_path',
        'position',
        'is_published',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'position' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(function (Page $page) {
            if ($page->cover_image_path) {
                Storage::disk('public')->delete($page->cover_image_path);
            }
        });
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * @param  Builder<Page>  $query
     * @return Builder<Page>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @param  Builder<Page>  $query
     * @return Builder<Page>
     */
    public function scopeSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section)->orderBy('position')->orderBy('title');
    }

    public function renderedBody(): HtmlString
    {
        return new HtmlString(Str::markdown($this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]));
    }

    public function coverImageUrl(): ?string
    {
        return $this->cover_image_path ? Storage::disk('public')->url($this->cover_image_path) : null;
    }

    public function url(): string
    {
        return match ($this->section) {
            self::SECTION_HISTORY => route('history.show', $this),
            self::SECTION_TOURISM => route('tourism.show', $this),
            default => route('pages.show', $this),
        };
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
