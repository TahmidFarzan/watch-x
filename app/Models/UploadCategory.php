<?php
namespace App\Models;

use App\Helpers\MediaHelper;
use App\Observers\UploadCategoryObserver;
use App\Policies\UploadCategoryPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

#[UsePolicy(UploadCategoryPolicy::class)]
#[ObservedBy([UploadCategoryObserver::class])]
class UploadCategory extends Model implements HasMedia
{
    use HasSlug, HasFactory, LogsActivity, HasRecursiveRelationships, InteractsWithMedia;

    protected $table = 'upload_categories';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'slug_tree',
        'name_tree',
        'created_by_id',
        "is_active",
        'parent_id',

        'brief',
        'description',
        "seo_brief",
        'seo_title',
        'seo_keywords',
    ];

    protected $hidden = [];

    protected $appends = ['media_collection_name', "has_parent", "has_descendants", "indentation_name", "public_url"];

    protected $casts = [
        "is_active"  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                $slug = $model->name;

                if ($model->parent_id) {
                    if (! $model->relationLoaded('parent')) {
                        $model->load('parent');
                    }
                    $slug = "{$model->parent->slug}-{$slug}";
                }
                return $slug;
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
                'slug_tree',
                'name_tree',
                "is_active",
                'parent_id',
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

    public function getParentKeyName()
    {
        return 'parent_id';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('Upload Category');
    }

    public function registerMediaConversions($spatieMedia = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->quality(80)
            ->performOnCollections('Upload Category')
            ->queued();
    }

    public function getMediaCollectionNameAttribute(): string
    {
        return 'Upload Category';
    }

    public function getHasParentAttribute(): bool
    {
        return isset($this->parent_id) ? true : false;
    }

    public function getHasDescendantsAttribute(): bool
    {
        return ($this->descendants()->count() > 0) ? true : false;
    }

    public function getPublicUrlAttribute(): ?string
    {
        $publicUrl = null;

        return $publicUrl;
    }

    public function getIndentationNameAttribute(): ?string
    {
        if (! $this->name_tree) {
            return null;
        }

        $parts = explode(' - ', $this->name_tree);

        $last        = array_pop($parts);
        $transformed = str_repeat('-- ', count($parts)) . $last;

        return trim($transformed);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(UploadCategory::class);
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

    public function uploads(): HasMany
    {
        return $this->hasMany(Upload::class);
    }

    public function navBreadcrumbs(): array
    {
        $breadcrumbs = [];

        if ($this->ancestorsAndSelf()->where("is_active", true)->breadthFirst()->count() > 0) {
            foreach ($this->ancestorsAndSelf()->where("is_active", true)->breadthFirst()->get() as $rCategory) {
                $breadcrumb = ['name' => $rCategory->name, 'url' => $rCategory->public_url, 'description' => $rCategory->description];
                array_push($breadcrumbs, $breadcrumb);
            }
        }

        return $breadcrumbs;
    }

    public function thumbnailImage(): ?Media
    {
        $collectionName  = $this->media_collection_name;
        $customParameter = ['role' => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE];

        if ($this->hasMedia($collectionName)) {
            $imageMedia = $this->getMedia($collectionName, $customParameter)
                ->filter(fn($mediaItem) => stripos($mediaItem->mime_type, 'image/') === 0)
                ->first();

            return $imageMedia ?: null;
        }

        return null;
    }

    public function socialShareThumbnailUrl(): string
    {
        $socialThumnailUrl = null;

        $thumbnailImage = $this->thumbnailImage();

        if ($thumbnailImage) {
            $socialThumnailUrl = $thumbnailImage->getUrl();
        }

        return $socialThumnailUrl ?? "";
    }

    public function images(): ?MediaCollection
    {
        $images         = null;
        $collectionName = $this->media_collection_name;

        if ($this->hasMedia($collectionName)) {
            $imageMedia = $this->getMedia($collectionName)->filter(function ($mediaItem) {
                return stripos($mediaItem->mime_type, 'image/') === 0;
            });

            if ($imageMedia->isNotEmpty()) {
                $images = $imageMedia;
            }
        }

        return $images;
    }

    public function selfTreeDepth(): int
    {
        $level = UploadCategory::treeOf($this)->whereNot("id", $this->id)->where("is_active", true)->get()->max('depth') ?? $this->depth ?? 1;
        return $level;
    }

}
