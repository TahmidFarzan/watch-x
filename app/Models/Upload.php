<?php
namespace App\Models;

use App\Helpers\MediaHelper;
use App\Observers\UploadObserver;
use App\Policies\UploadPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(UploadPolicy::class)]
#[ObservedBy([UploadObserver::class])]
class Upload extends Model implements HasMedia
{
    use HasSlug, HasFactory, LogsActivity, InteractsWithMedia;

    protected $table = 'uploads';

    protected $fillable = [
        'name',
        'slug',
        'upload_type',
        'created_by_id',
        "is_active",
        'upload_category_id',

        'brief',
        'description',
        "seo_brief",
        'seo_title',
        'seo_keywords',
    ];

    protected $hidden = [
        'id',
        'created_by_id',
    ];

    protected $appends = ['media_collection_name'];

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
                'upload_type',
                "is_active",
                'upload_category_id',
                'updated_at',

                'brief',
                'description',
                "seo_brief",
                'seo_title',
                'seo_keywords',
            ])
            ->useLogName('Upload Category')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('Upload');
    }

    public function registerMediaConversions($spatieMedia = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->quality(80)
            ->performOnCollections('Upload')
            ->queued();
    }

    public function getMediaCollectionNameAttribute(): string
    {
        return 'Upload';
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function uploadCategory(): BelongsTo
    {
        return $this->belongsTo(UploadCategory::class,);
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

    public function extraMedias(): ?MediaCollection
    {
        $collectionName  = $this->media_collection_name;
        $customParameter = ['role' => MediaHelper::MEDIA_ROLE_UPLOAD_EXTRA_MEDIA];

        if ($this->hasMedia($collectionName)) {
            $uploadMedia = $this->getMedia($collectionName, $customParameter);

            return $uploadMedia ?: null;
        }

        return null;
    }

    public function featureImage(): ?Media
    {
        $collectionName  = $this->media_collection_name;
        $customParameter = ['role' => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_IMAGE];

        if ($this->hasMedia($collectionName)) {
            $imageMedia = $this->getMedia($collectionName, $customParameter)
                ->filter(fn($mediaItem) => stripos($mediaItem->mime_type, 'image/') === 0)
                ->first();

            return $imageMedia ?: null;
        }

        return null;
    }

    public function featureVideo(): ?Media
    {
        $collectionName  = $this->media_collection_name;
        $customParameter = ['role' => MediaHelper::MEDIA_ROLE_UPLOAD_FEATURE_VIDEO];

        if ($this->hasMedia($collectionName)) {
            $videoMedia = $this->getMedia($collectionName, $customParameter)
                ->filter(fn($mediaItem) => stripos($mediaItem->mime_type, 'video/') === 0)
                ->first();

            return $videoMedia ?: null;
        }

        return null;
    }

    public function mainMedia(): ?Media
    {
        $collectionName  = $this->media_collection_name;
        $customParameter = ['role' => MediaHelper::MEDIA_ROLE_UPLOAD_MAIN_MEDIA];

        if ($this->hasMedia($collectionName)) {
            $uploadMedia = $this->getMedia($collectionName, $customParameter)
                ->first();

            return $uploadMedia ?: null;
        }

        return null;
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

    public function socialShareThumbnailUrl(): ?string
    {
        $socialThumnailUrl = null;

        $featuredImage = $this->featureImage();

        if ($featuredImage) {
            $socialThumnailUrl = $featuredImage->getUrl();
        }

        return $socialThumnailUrl ?? null;
    }
}
