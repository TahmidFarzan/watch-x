<?php
namespace App\Models;

use App\Observers\MenuItemObserver;
use App\Policies\MenuItemPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

#[UsePolicy(MenuItemPolicy::class)]
#[ObservedBy([MenuItemObserver::class])]
class MenuItem extends Model
{
    use HasSlug, HasFactory, LogsActivity, HasRecursiveRelationships;

    protected $table = 'menu_items';

    protected $fillable = [
        'url',
        'name',
        'menu_id',
        'slug_tree',
        'name_tree',
        'menu_model_id',
        'menu_model_type',
        'parent_id',
        'is_custom',
        'position',
        'created_by_id',
        "is_only_guest",
        "is_only_auth",
    ];

    protected $hidden = [];

    protected $appends = ['menu_url', 'has_parent', "has_descendants", "indentation_name"];

    protected $casts = [
        "is_custom"     => 'boolean',
        "is_only_guest" => 'boolean',
        "is_only_auth"  => 'boolean',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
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
                'url',
                'name',
                'menu_id',
                'slug_tree',
                'name_tree',
                'menu_model_type',
                'menu_model_id',
                'is_custom',
                'position',
                'parent_id',
                'created_by_id',
                'updated_at',
            ])
            ->useLogName('Menu item')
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

    public function getHasParentAttribute(): bool
    {
        return isset($this->parent_id) ? true : false;
    }

    public function getHasDescendantsAttribute(): bool
    {
        return ($this->descendants()->count() > 0) ? true : false;
    }

    public function getIndentationNameAttribute(): ?string
    {
        if (! $this->name_tree) {
            return null;
        }

        $parts = explode(' - ', $this->name_tree);

        $last        = trim(array_pop($parts));
        $transformed = str_repeat('-- ', count($parts)) . $last;

        return trim($transformed);
    }

    public function getMenuUrlAttribute(): string
    {
        $menuUrl = route('home');

        if ($this->is_custom) {
            $menuUrl = $this->url;
        } else {
            $model = $this->menuModel;
            if ($model) {
                $menuUrl = $model->public_url;
            }

        }
        return $menuUrl;
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function menuModel(): MorphTo
    {
        return $this->morphTo();
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

    public function selfTreeDepth(): int
    {
        $level = MenuItem::treeOf($this)->whereNot("id", $this->id)->get()->max('depth') ?? $this->depth ?? 1;
        return $level;
    }

}
