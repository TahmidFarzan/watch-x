<?php

namespace App\Models;

use App\Observers\UploadObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Policies\UploadPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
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
        'upload_type_id',
        'created_by_id',
        "is_active",
        'upload_category_id',

        'brief',
        'description',
        "seo_brief",
        'seo_title',
        'seo_keywords',
        "feature_image_url",
        "feature_video_url",
        "social_thumbnail_url",
    ];

    protected $hidden = [];

    protected $appends = ["public_url"];

    protected $casts = [
        "is_active"  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
                'upload_type_id',
                "is_active",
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
            ])
            ->dontSubmitEmptyLogs();
    }

    public function getPublicUrlAttribute(): ?string
    {
        $publicUrl = null;

        if($this->uploadCategory && $this->uploadCategory->slug_tree && $this->slug){
            $publicUrl = route("upload",["uploadCatSlugTree" => $this->uploadCategory->slug_tree,'slug' => $this->slug]);
        }

        return $publicUrl;
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function uploadCategory(): BelongsTo
    {
        return $this->belongsTo(UploadCategory::class,);
    }

    public function uploadType(): BelongsTo
    {
        return $this->belongsTo(UploadType::class);
    }

    public function uploadServers(): HasMany
    {
        return $this->hasMany(UploadServer::class);
    }

    public function uploadTags(): BelongsToMany
    {
        return $this->belongsToMany(UploadTag::class)->withTimestamps();
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

    public function navBreadcrumbs(): array
    {
        $breadcrumbs = [];

        if ($this->uploadCategory()->ancestorsAndSelf()->where("is_active", true)->breadthFirst()->count() > 0) {
            foreach ($this->uploadCategory()->ancestorsAndSelf()->where("is_active", true)->breadthFirst()->get() as $rCategory) {
                $breadcrumb = ['name' => $rCategory->name, 'url' => $rCategory->public_url, 'description' => $rCategory->description];
                array_push($breadcrumbs, $breadcrumb);
            }
        }

        return $breadcrumbs;
    }
}
