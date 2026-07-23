<?php
namespace App\Models;

use App\Observers\UploadObserver;
use App\Policies\UploadPolicy;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(UploadPolicy::class)]
#[ObservedBy([UploadObserver::class])]
class Upload extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'uploads';

    protected $fillable = [
        'name',
        'slug',
        'created_by_id',
        "is_active",
        "hit_count",
        'released_date',
        "is_trending",
        'upload_category_id',

        'brief',
        'description',
        "seo_brief",
        'seo_title',
        'seo_keywords',
        "feature_image_url",
        "social_thumbnail_url",
    ];

    protected $hidden = [];

    protected $appends = ["public_url", "is_recent_created", "is_latest_release", "is_popular", "show_hit_count", "is_latest_added"];

    protected $casts = [
        "is_trending" => 'boolean',
        "is_active"   => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                $mainSlug     = $model->name;
                $randomString = Str::random(11);
                $createdAt    = $model->created_at ?? now();
                $createdAt    = $createdAt->format('HisdmY');
                return "{$createdAt}-{$randomString}-{$mainSlug}";
            })
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(255)
            ->allowDuplicateSlugs();
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name',
                'slug',
                "hit_count",
                "is_active",
                'datetime',
                "is_trending",
                'upload_category_id',
                'updated_at',

                'brief',
                'description',
                "seo_brief",
                'seo_title',
                'seo_keywords',
            ])
            ->useLogName('Upload')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
                'hit_count',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function scopePopular($query)
    {
        $isPopulerThreshold = (int) config('util.upload.populer_after_hit_count_threshold', 1);

        return $query->where('hit_count', '>', 0)
            ->where('hit_count', '>=', $isPopulerThreshold);
    }

    public function scopeLatestRelease($query)
    {
        return $query->whereNotNull('released_date')
            ->where('released_date', '>=', now()->subMonth(config("util.upload.latest_release_month_threshold")));
    }

    public function scopeLatestAdded($query)
    {
        return $query->whereNotNull('created_at')
            ->where('created_at', '>=', now()->subDays(config("util.upload.latest_added_days_threshold")));
    }

    public function getPublicUrlAttribute(): ?string
    {
        $publicUrl = null;

        // if ($this->slug) {
        //     $publicUrl = route("upload", ['slug' => $this->slug]);
        // }

        if ($this->slug) {
            $publicUrl = route("upload", ['uploadCategorySlugTree' => $this->uploadCategory->slug_tree, 'slug' => $this->slug]);
        }

        return $publicUrl;
    }

    public function getIsRecentCreatedAttribute(): bool
    {
        $current         = now();
        $publishedAt     = $this->created_at;
        $intervalInHours = $current->diffInHours($publishedAt);
        return $intervalInHours < 72;
    }

    public function getIsLatestReleaseAttribute(): bool
    {
        if (! $this->released_date) {
            return false;
        }

        return Carbon::parse($this->released_date)->gte(now()->subMonths(config("util.upload.latest_release_month_threshold"))) ?? false;
    }

    public function getIsPopularAttribute(): bool
    {
        $hitCount                   = (int) $this->hit_count;
        $isPopulerHitCountThreshold = (int) config('util.upload.populer_after_hit_count_threshold', 0);

        return ($hitCount > 0) && $hitCount >= $isPopulerHitCountThreshold;
    }

    public function getShowHitCountAttribute(): bool
    {
        $hitCount                   = (int) $this->hit_count;
        $showHitCount               = (int) config('util.upload.show_hit_count', false);
        $showHitCountReachThreshold = (int) config('util.upload.show_hit_count_after_reach_threshold', 0);

        return ($showHitCount == true) && ($hitCount > 0) && $hitCount >= $showHitCountReachThreshold;
    }

    public function getIsLatestAddedAttribute()
    {
        if (! $this->created_at) {
            return false;
        }
        return $this->created_at->gte(now()->subDays(config("util.upload.latest_added_days_threshold"))) ?? false;
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function uploadCategory(): BelongsTo
    {
        return $this->belongsTo(UploadCategory::class);
    }

    public function uploadDownloadLinks(): HasMany
    {
        return $this->hasMany(UploadDownloadLink::class);
    }

    public function uploadTags(): BelongsToMany
    {
        return $this->belongsToMany(UploadTag::class)->withTimestamps();
    }

    public function latestActivityLog(): MorphOne
    {
        return $this->morphOne(Activity::class, 'subject')->latestOfMany();
    }

    public function navBreadcrumbs(): array
    {
        $breadcrumbs = [];

        $breadcrumb = ['name' => "Home", 'url' => route("home"), 'description' => ""];
        array_push($breadcrumbs, $breadcrumb);

        return $breadcrumbs;
    }
}
