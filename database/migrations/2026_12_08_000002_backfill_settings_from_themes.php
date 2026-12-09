<?php

use App\Helpers\SettingHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $themeGroups = [];

        foreach (SettingHelper::wrappedThemeOptions() as $group) {
            $themeGroups[$group['name']] = $group;
        }

        $googleOptions    = SettingHelper::wrappedGoogleAdsOptions();
        $optionKeyByLabel = SettingHelper::optionKeyByLabel();

        if (Schema::hasTable('themes')) {
            foreach (DB::table('themes')->orderBy('id')->get() as $row) {
                $optionKey = $optionKeyByLabel[$row->label] ?? null;

                if ($optionKey === null) {
                    continue;
                }

                $value = $this->castValue($row->type ?? null, $row->value ?? null);

                if ($row->group === 'Menu' && isset($themeGroups[SettingHelper::GROUP_MENU])) {
                    $themeGroups[SettingHelper::GROUP_MENU]['options'][$optionKey] = ['value' => $value];
                } elseif ($row->group === 'Social Link' && isset($themeGroups[SettingHelper::GROUP_SOCIAL_LINK])) {
                    $themeGroups[SettingHelper::GROUP_SOCIAL_LINK]['options'][$optionKey] = ['value' => $value];
                } elseif ($row->group === 'App') {
                    $googleOptions[$optionKey] = ['value' => $value];
                }
            }
        }

        $this->insertSettingIfMissing(
            SettingHelper::NAME_THEME_SETTING,
            array_values($themeGroups)
        );

        $this->insertSettingIfMissing(
            SettingHelper::NAME_GOOGLE_ADS_SETTING,
            $googleOptions
        );
    }

    public function down(): void
    {
        //
    }

    private function insertSettingIfMissing(string $name, array $options): void
    {
        if (DB::table('settings')->where('name', $name)->exists()) {
            return;
        }

        DB::table('settings')->insert([
            'name'       => $name,
            'slug'       => Str::slug($name),
            'options'    => json_encode($options),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function castValue(?string $type, mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'Boolean'        => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'Integer'        => (int) $value,
            'Float', 'Decimal' => (float) $value,
            'Json', 'Array'  => json_decode((string) $value, true),
            default          => $value,
        };
    }
};
