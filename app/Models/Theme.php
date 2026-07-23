<?php
namespace App\Models;


use App\Helpers\ThemeHelper;
use App\Observers\ThemeObserver;
use App\Policies\ThemePolicy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use InvalidArgumentException;

use Spatie\Activitylog\Models\Activity;
use Illuminate\Database\Eloquent\Relations\MorphOne;

#[Table('themes')]
#[Fillable([
    'group',
    'label',
    'type',
    'value',
    'slug',
])]
#[UsePolicy(ThemePolicy::class)]
#[ObservedBy([ThemeObserver::class])]
class Theme extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $hidden = [];

    protected $appends = [];

    protected $casts = [
        "is_active"  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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

        protected function value(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => self::castValueFromStorage(
                $value,
                $attributes['type'] ?? null
            ),
            set: fn ($value, array $attributes) => self::castValueForStorage(
                $value,
                $attributes['type'] ?? $this->type ?? null
            )
        );
    }

    protected static function castValueFromStorage(mixed $value, ?string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            ThemeHelper::VALUE_TYPE_BOOLEAN => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            ThemeHelper::VALUE_TYPE_INTEGER => (int) $value,
            ThemeHelper::VALUE_TYPE_FLOAT,
            ThemeHelper::VALUE_TYPE_DECIMAL => (float) $value,
            ThemeHelper::VALUE_TYPE_JSON,
            ThemeHelper::VALUE_TYPE_ARRAY => json_decode($value, true),
            default => $value,
        };
    }

    protected static function castValueForStorage(mixed $value, ?string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            ThemeHelper::VALUE_TYPE_BOOLEAN => self::prepareBooleanValue($value),
            ThemeHelper::VALUE_TYPE_INTEGER => (string) ((int) $value),
            ThemeHelper::VALUE_TYPE_FLOAT,
            ThemeHelper::VALUE_TYPE_DECIMAL => (string) ((float) $value),
            ThemeHelper::VALUE_TYPE_JSON,
            ThemeHelper::VALUE_TYPE_ARRAY => self::prepareJsonValue($value),
            default => (string) $value,
        };
    }

    protected static function prepareBooleanValue(mixed $value): string
    {
        $boolean = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($boolean === null) {
            throw new InvalidArgumentException('The value must be a valid boolean.');
        }

        return $boolean ? '1' : '0';
    }

    protected static function prepareJsonValue(mixed $value): string
    {
        if (is_array($value) || is_object($value)) {
            $encoded = json_encode($value);

            if ($encoded !== false) {
                return $encoded;
            }
        }

        if (is_string($value)) {
            json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                return $value;
            }
        }

        throw new InvalidArgumentException('The value must be an array, object, or valid JSON string.');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'group',
                'label',
                'type',
                'value',
                'slug',
            ])
            ->useLogName('Theme')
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

    public function latestActivityLog(): MorphOne
    {
        return $this->morphOne(Activity::class, 'subject')->latestOfMany();
    }
}
