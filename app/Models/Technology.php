<?php

namespace App\Models;

use Database\Factories\TechnologyFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Technology extends Model
{
    /** @use HasFactory<TechnologyFactory> */
    use HasFactory;

    /**
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'backend' => 'Backend & Framework',
        'frontend' => 'Frontend & UI',
        'mobile' => 'Mobile Development',
        'database' => 'Database & Storage',
        'cms' => 'CMS & E-Commerce',
        'devops' => 'Cloud & DevOps',
        'design' => 'UI/UX & Design',
        'other' => 'Lainnya',
    ];

    /**
     * @var array<string, string>
     */
    public const BADGE_COLOR_OPTIONS = [
        'sky' => 'Biru Langit (Sky)',
        'cyan' => 'Cyan (React / Tailwind)',
        'blue' => 'Biru (Flutter / Docker)',
        'indigo' => 'Indigo (Alpine / PHP)',
        'purple' => 'Ungu (Bootstrap / Figma)',
        'rose' => 'Merah Rose (Laravel)',
        'amber' => 'Kuning Amber (JavaScript)',
        'emerald' => 'Hijau Emerald (Vue / Node.js)',
        'slate' => 'Putih Terang (Next.js / GitHub)',
    ];

    /**
     * @var array<string, string>
     */
    public const BADGE_CLASSES = [
        'sky' => 'border-sky-400/25 bg-sky-400/10 text-sky-300',
        'cyan' => 'border-cyan-400/25 bg-cyan-400/10 text-cyan-300',
        'blue' => 'border-blue-400/25 bg-blue-400/10 text-blue-300',
        'indigo' => 'border-indigo-400/25 bg-indigo-400/10 text-indigo-300',
        'purple' => 'border-purple-400/25 bg-purple-400/10 text-purple-300',
        'rose' => 'border-rose-400/25 bg-rose-400/10 text-rose-300',
        'amber' => 'border-amber-400/25 bg-amber-400/10 text-amber-300',
        'emerald' => 'border-emerald-400/25 bg-emerald-400/10 text-emerald-300',
        'slate' => 'border-slate-400/25 bg-white/10 text-slate-200',
    ];

    /**
     * @var array<string, string>
     */
    public const BUILTIN_ASSETS = [
        'laravel' => 'tech-icons/laravel.svg',
        'tailwind' => 'tech-icons/tailwind.svg',
        'react' => 'tech-icons/react.svg',
        'nextjs' => 'tech-icons/nextjs.svg',
        'flutter' => 'tech-icons/flutter.svg',
        'alpine' => 'tech-icons/alpine.svg',
        'javascript' => 'tech-icons/javascript.svg',
        'bootstrap' => 'tech-icons/bootstrap.svg',
        'wordpress' => 'tech-icons/wordpress.svg',
        'figma' => 'images/tools/figma.svg',
        'hostinger' => 'images/tools/hostinger.svg',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'iconify_icon',
        'logo_path',
        'badge_color',
        'invert_on_dark',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    /**
     * @var Collection<int, self>|null
     */
    protected static ?Collection $runtimeRecords = null;

    protected static function booted(): void
    {
        static::saved(fn () => self::flushRuntimeCache());
        static::deleted(fn () => self::flushRuntimeCache());
    }

    public static function flushRuntimeCache(): void
    {
        self::$runtimeRecords = null;
    }

    /**
     * @return Collection<int, self>
     */
    public static function cachedOrderedRecords(): Collection
    {
        if (! Schema::hasTable('technologies')) {
            return new Collection;
        }

        return self::$runtimeRecords ??= self::query()->ordered()->get();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'invert_on_dark' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_featured', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! empty($this->logo_path)) {
            if (str_starts_with($this->logo_path, 'http://') || str_starts_with($this->logo_path, 'https://')) {
                return $this->logo_path;
            }

            if (str_starts_with($this->logo_path, 'tech-icons/') || str_starts_with($this->logo_path, 'images/')) {
                return asset($this->logo_path);
            }

            return Storage::disk('public')->url($this->logo_path);
        }

        if (empty($this->iconify_icon) && isset(self::BUILTIN_ASSETS[$this->slug])) {
            return asset(self::BUILTIN_ASSETS[$this->slug]);
        }

        return null;
    }

    public function getBadgeClassAttribute(): string
    {
        return self::badgeClassFor($this->badge_color);
    }

    public static function badgeClassFor(?string $color): string
    {
        return self::BADGE_CLASSES[$color ?? 'sky'] ?? 'border-white/15 bg-white/5 text-slate-300';
    }

    /**
     * @return list<array{
     *     name: string,
     *     slug: string,
     *     category: string,
     *     badge_color: string,
     *     invert_on_dark: bool,
     *     is_featured: bool,
     *     is_active: bool,
     *     sort_order: int
     * }>
     */
    public static function defaultCatalog(): array
    {
        return [
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'category' => 'backend',
                'badge_color' => 'rose',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Tailwind CSS',
                'slug' => 'tailwind',
                'category' => 'frontend',
                'badge_color' => 'sky',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'React',
                'slug' => 'react',
                'category' => 'frontend',
                'badge_color' => 'cyan',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Next.js',
                'slug' => 'nextjs',
                'category' => 'frontend',
                'badge_color' => 'slate',
                'invert_on_dark' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Flutter',
                'slug' => 'flutter',
                'category' => 'mobile',
                'badge_color' => 'blue',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Alpine.js',
                'slug' => 'alpine',
                'category' => 'frontend',
                'badge_color' => 'indigo',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'JavaScript',
                'slug' => 'javascript',
                'category' => 'frontend',
                'badge_color' => 'amber',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Bootstrap',
                'slug' => 'bootstrap',
                'category' => 'frontend',
                'badge_color' => 'purple',
                'invert_on_dark' => false,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'WordPress',
                'slug' => 'wordpress',
                'category' => 'cms',
                'badge_color' => 'sky',
                'invert_on_dark' => false,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'Figma UI/UX',
                'slug' => 'figma',
                'category' => 'design',
                'badge_color' => 'purple',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'name' => 'Cloud Deploy',
                'slug' => 'hostinger',
                'category' => 'devops',
                'badge_color' => 'indigo',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 11,
            ],
        ];
    }

    public static function syncDefaults(): int
    {
        $created = 0;

        foreach (self::defaultCatalog() as $item) {
            $record = self::firstOrCreate(
                ['slug' => $item['slug']],
                $item,
            );

            if ($record->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }

    /**
     * @return array<string, array{
     *     label: string,
     *     logo_url: ?string,
     *     iconify: ?string,
     *     invert: bool,
     *     badge: string,
     *     category: string
     * }>
     */
    public static function fallbackMap(): array
    {
        $map = [];

        foreach (self::defaultCatalog() as $item) {
            $slug = $item['slug'];
            $map[$slug] = [
                'label' => $item['name'],
                'logo_url' => isset(self::BUILTIN_ASSETS[$slug]) ? asset(self::BUILTIN_ASSETS[$slug]) : null,
                'iconify' => null,
                'invert' => $item['invert_on_dark'],
                'badge' => self::badgeClassFor($item['badge_color']),
                'category' => $item['category'],
            ];
        }

        return $map;
    }

    /**
     * @param  Collection<int, self>|null  $records
     * @return array<string, array{
     *     label: string,
     *     logo_url: ?string,
     *     iconify: ?string,
     *     invert: bool,
     *     badge: string,
     *     category: string
     * }>
     */
    public static function resolvedMap(?Collection $records = null): array
    {
        $map = self::fallbackMap();

        if ($records === null) {
            if (! Schema::hasTable('technologies')) {
                return $map;
            }

            $records = self::cachedOrderedRecords();
        }

        foreach ($records as $tech) {
            $slug = strtolower(trim($tech->slug));
            $map[$slug] = [
                'label' => $tech->name,
                'logo_url' => $tech->logo_url,
                'iconify' => $tech->iconify_icon ?: null,
                'invert' => (bool) $tech->invert_on_dark,
                'badge' => $tech->badge_class,
                'category' => $tech->category,
            ];
        }

        return $map;
    }

    public static function labelFor(string $slug): string
    {
        $key = strtolower(trim($slug));

        return self::resolvedMap()[$key]['label'] ?? ucfirst($key);
    }

    /**
     * @param  array<int, string>  $selectedSlugs
     * @return array<string, string>
     */
    public static function portfolioOptions(array $selectedSlugs = []): array
    {
        $selected = array_values(array_filter(array_map(
            fn (mixed $s): string => strtolower(trim((string) $s)),
            $selectedSlugs,
        )));

        $records = self::cachedOrderedRecords();

        if ($records->isEmpty()) {
            $options = [];
            foreach (self::defaultCatalog() as $item) {
                if (in_array($item['slug'], ['figma', 'hostinger'], true) && ! in_array($item['slug'], $selected, true)) {
                    continue;
                }

                $options[$item['slug']] = $item['name'];
            }

            foreach ($selected as $slug) {
                $options[$slug] ??= ucfirst($slug);
            }

            return $options;
        }

        $options = [];
        foreach ($records as $tech) {
            $slug = strtolower(trim($tech->slug));
            if ($tech->is_active || in_array($slug, $selected, true)) {
                $options[$slug] = $tech->name;
            }
        }

        $fallback = self::fallbackMap();
        foreach ($selected as $slug) {
            $options[$slug] ??= $fallback[$slug]['label'] ?? ucfirst($slug);
        }

        return $options;
    }

    /**
     * @param  array<int, string>  $selectedSlugs
     * @return array<string, string>
     */
    public static function portfolioDescriptions(array $selectedSlugs = []): array
    {
        $records = self::cachedOrderedRecords();
        $descriptions = [];

        if ($records->isEmpty()) {
            foreach (self::defaultCatalog() as $item) {
                $descriptions[$item['slug']] = self::CATEGORIES[$item['category']] ?? ucfirst($item['category']);
            }

            return $descriptions;
        }

        foreach ($records as $tech) {
            $slug = strtolower(trim($tech->slug));
            $descriptions[$slug] = self::CATEGORIES[$tech->category] ?? ucfirst($tech->category);
        }

        return $descriptions;
    }

    /**
     * @param  Collection<int, self>|null  $allRecords
     * @return list<array{
     *     label: string,
     *     logo_url: ?string,
     *     iconify: ?string,
     *     invert: bool
     * }>
     */
    public static function featuredStackItems(?Collection $allRecords = null): array
    {
        if ($allRecords === null && Schema::hasTable('technologies')) {
            $allRecords = self::cachedOrderedRecords();
        }

        if ($allRecords !== null && $allRecords->isNotEmpty()) {
            return $allRecords
                ->where('is_active', true)
                ->where('is_featured', true)
                ->values()
                ->map(fn (self $tech): array => [
                    'label' => $tech->name,
                    'logo_url' => $tech->logo_url,
                    'iconify' => $tech->iconify_icon ?: null,
                    'invert' => (bool) $tech->invert_on_dark,
                ])
                ->all();
        }

        $items = [];
        foreach (self::defaultCatalog() as $item) {
            if (! $item['is_featured']) {
                continue;
            }

            $slug = $item['slug'];
            $items[] = [
                'label' => $item['name'],
                'logo_url' => isset(self::BUILTIN_ASSETS[$slug]) ? asset(self::BUILTIN_ASSETS[$slug]) : null,
                'iconify' => null,
                'invert' => $item['invert_on_dark'],
            ];
        }

        return $items;
    }
}
