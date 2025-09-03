<?php

namespace App\Helpers;

class TagifyHelper {
    public static function dataFormat($data) {
        // If it's a JSON string, decode it
        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        // If not an array after decoding, return empty array
        if (!is_array($data)) {
            return [];
        }

        // Check if it's array of strings
        if (is_string(reset($data))) {
            return $data;
        }

        // Check if it's array of ['value' => ...]
        if (isset($data[0]['value'])) {
            return array_map(function ($item) {
                return $item['value'];
            }, $data);
        }

        // Fallback
        return [];
    }

    public static function dataFormatToString($data) {
        return implode(', ', $data);
    }

    public static function dataStringFormatFull($data) {
        return self::dataFormatToString(self::dataFormat($data));
    }
}
