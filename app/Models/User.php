<?php
namespace App\Models;

// Laravel
use App\Helpers\MediaHelper;
use App\Observers\UserObserver;
use App\Policies\UserPolicy;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Activity log
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

// Slugable
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Media
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;

// Policy
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;

// Observer
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;

// Helper
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(UserPolicy::class)]
#[ObservedBy([UserObserver::class])]
class User extends Authenticatable implements MustVerifyEmail, HasMedia
{
    use HasFactory, Notifiable, SoftDeletes, LogsActivity, HasSlug, InteractsWithMedia;

    protected $table = 'users';

    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'is_default',
        'is_administrator',
        'marital_status',
        'religion',
        'gender',
        'mobile',
        'profession',
        'birth_date',
        'created_by_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',

        'is_default',
        'is_administrator',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birth_date'        => 'date',
            'created_at'        => 'datetime',
            'updated_at'        => 'datetime',
            'deleted_at'        => 'datetime',
            'password'          => 'hashed',
        ];
    }

    protected $appends = [
        'age','is_active'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name',
                'email',
                'password',
                'updated_at',
                'deleted_at',
                'email_verified_at',
                'is_default',
                'mobile',
                'gender',
                'religion',
                'profession',
                'marital_status',
                'is_administrator',

            ])
            ->useLogName('User')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
                'remember_token',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->saveSlugsTo('slug')
            ->generateSlugsFrom(function ($model) {
                $mainSlug     = Str::uuid();
                $randomString = Str::random(11);
                $createdAt    = $model->created_at ?? now();
                $createdAt    = $createdAt->format('HisdmY');
                return "{$createdAt}-{$randomString}-{$mainSlug}";
            })
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(255);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection("User");
    }

    public function registerMediaConversions($spatieMedia = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->quality(80)
            ->performOnCollections("User")
            ->queued();
    }

    public function getMediaCollectionNameAttribute(): string
    {
        return "User";
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? Carbon::parse($this->birth_date)->age : null;
    }

    public function getIsActiveAttribute(): bool
    {
        return ($this->deleted_at == null) ? true : false;
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function createdUsers(): HasMany
    {
        return $this->hasMany(User::class, 'created_by_id');
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

    public function profileImage(): ?Media
    {
        $image          = null;
        $collectionName = $this->media_collection_name;
        $roleParameter  = ["role" => MediaHelper::MEDIA_ROLE_PROFILE_IMAGE];

        if ($this->hasMedia($collectionName, $roleParameter)) {
            $imageMedia = $this->getMedia($collectionName, $roleParameter)
                ->filter(fn($mediaItem) => stripos($mediaItem->mime_type, 'image/') === 0)
                ->first();

            if (isset($imageMedia)) {
                $image = $imageMedia;
            }
        }

        return $image;
    }
}
