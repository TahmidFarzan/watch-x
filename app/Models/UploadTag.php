<?php
namespace App\Models;

use App\Observers\UploadTagObserver;
use App\Policies\UploadTagPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(UploadTagPolicy::class)]
#[ObservedBy([UploadTagObserver::class])]
class UploadTag extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'upload_tags';

    protected $fillable = [
        'name',
        'slug',
        'created_by_id',
        "is_active",
        'brief',
        'description',
        "seo_brief",
        'seo_title',
        'seo_keywords',
    ];

    protected $hidden = [];

    protected $appends = ['public_url', 'is_recent_created', "feeds_rss_url", "feeds_atom_url"];

    protected $casts = [
        "is_active"  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(255);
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
                'brief',
                "is_active",
                'updated_at',
                "seo_brief",
                'seo_title',
                'seo_keywords',
            ])
            ->useLogName('Upload Tag')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function getPublicUrlAttribute()
    {
        $url = null;

        if (isset($this->slug)) {
            $url = route('upload-tag-uploads', ['slug' => $this->slug]);
        }
        return $url;
    }

    public function getFeedsAtomUrlAttribute(): string
    {
        $url = null;
        if ($this->slug) {
            $url = route("feeds.upload-tags.uploads", ['feedType' => 'atom', 'slug' => $this?->slug]);
        }
        return $url ?? "";
    }

    public function getFeedsRSSUrlAttribute(): string
    {
        $url = null;
        if ($this->slug) {
            $url = route("feeds.upload-tags.uploads", ['feedType' => 'rss', 'slug' => $this?->slug]);
        }
        return $url ?? "";
    }

    public function getIsRecentCreatedAttribute(): bool
    {
        $current         = now();
        $publishedAt     = $this->created_at;
        $intervalInHours = $current->diffInHours($publishedAt);
        return $intervalInHours < 72;
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function uploads(): BelongsToMany
    {
        return $this->belongsToMany(Upload::class)->withTimestamps();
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
