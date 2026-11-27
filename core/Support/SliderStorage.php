<?php

declare(strict_types=1);

namespace Gl\Support;

final class SliderStorage
{
    private static string $file = __DIR__ . '/../../storage/content/slider.json';

    public static function all(): array
    {
        if (!file_exists(self::$file)) {
            $default = [
                [
                    'id' => 'sl_1',
                    'place_name' => 'Mahabodhi Temple, Bodh Gaya',
                    'location_tag' => 'Bodh Gaya, Bihar',
                    'description' => 'UNESCO World Heritage Site marking the sacred spot where Lord Buddha attained supreme enlightenment.',
                    'image_url' => 'https://images.unsplash.com/photo-1622396636133-ba43f812dd3b?auto=format&fit=crop&w=1920&q=80',
                    'sort_order' => 10,
                ],
                [
                    'id' => 'sl_2',
                    'place_name' => 'Ancient Nalanda University',
                    'location_tag' => 'Nalanda, Bihar',
                    'description' => 'One of the world\'s greatest ancient centers of learning and monastic excellence in historic Bihar.',
                    'image_url' => 'https://images.unsplash.com/photo-1590050752117-238cb0fb12b1?auto=format&fit=crop&w=1920&q=80',
                    'sort_order' => 20,
                ],
                [
                    'id' => 'sl_3',
                    'place_name' => 'Vishwa Shanti Stupa, Rajgir',
                    'location_tag' => 'Rajgir, Bihar',
                    'description' => 'A monument of universal peace atop the Ratnagiri Hills, reached by the picturesque Rajgir ropeway.',
                    'image_url' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=1920&q=80',
                    'sort_order' => 30,
                ],
                [
                    'id' => 'sl_4',
                    'place_name' => 'Kakolat Waterfall, Nawada',
                    'location_tag' => 'Nawada, Bihar',
                    'description' => 'Picturesque natural cascade surrounded by lush green hills—Nawada\'s most celebrated scenic retreat.',
                    'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80',
                    'sort_order' => 40,
                ],
            ];
            file_put_contents(self::$file, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            return $default;
        }
        $data = json_decode((string)file_get_contents(self::$file), true);
        return is_array($data) ? $data : [];
    }

    public static function save(array $items): void
    {
        file_put_contents(self::$file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
