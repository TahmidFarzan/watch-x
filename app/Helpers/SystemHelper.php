<?php
namespace App\Helpers;

use Illuminate\Support\Collection;

class SystemHelper
{
    public static function perPages()
    {
        return collect([
            (object) ['id' => "10", 'name' => "10"],
            (object) ['id' => "25", 'name' => "25"],
            (object) ['id' => "50", 'name' => "50"],
            (object) ['id' => "100", 'name' => "100"],
        ]);
    }

    public static function recordStatuses()
    {
        return collect([
            (object) ['id' => 'Active', 'name' => 'Active'],
            (object) ['id' => 'Inactive', 'name' => 'Inactive'],
        ]);
    }

    public static function toOptions(array $items): Collection
    {
        return collect($items)->map(fn($item) => (object) [
            'id'   => $item,
            'name' => $item,
        ]);
    }
}
