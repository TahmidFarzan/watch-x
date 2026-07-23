<?php
namespace App\Models;

use App\Observers\GoogleAdsenceObserver;
use App\Policies\GoogleAdsencePolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(GoogleAdsencePolicy::class)]
#[ObservedBy([GoogleAdsenceObserver::class])]
class GoogleAdsence extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'google_ad_sences';

    protected $fillable = [
        'name',
        'slug',
        "slot_id",
        "client_id",
        "type",
        "position",
        'created_by_id',
    ];

    protected $hidden = [];

    protected $appends = [];

    protected $casts = [
        "use_full_width_responsive" => 'boolean',
        'created_at'                => 'datetime',
        'updated_at'                => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                $mainSlug     = Str::uuid();
                $randomString = Str::random(11);
                $createdAt    = $model->created_at ?? now();
                $createdAt    = $createdAt->format('HisdmY');

                return "{$createdAt}-{$randomString}-{$mainSlug}";
            })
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
                "slot_id",
                "client_id",
                "type",
                "position",
                'created_by_id',
            ])
            ->useLogName('GoogleAdsence')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function themeTopbarMenus(): HasMany
    {
        return $this->hasMany(Theme::class, 'topbar_menu_id');
    }

    public function themeHeaderMenus(): HasMany
    {
        return $this->hasMany(Theme::class, 'header_menu_id');
    }

    public function themeFooterMenus(): HasMany
    {
        return $this->hasMany(Theme::class, 'footer_menu_id');
    }

    public function latestActivityLog(): MorphOne
    {
        return $this->morphOne(Activity::class, 'subject')->latestOfMany();
    }
}
