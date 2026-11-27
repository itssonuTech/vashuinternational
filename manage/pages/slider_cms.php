<?php

declare(strict_types=1);

use Gl\Support\SliderStorage;

$slides = SliderStorage::all();

if (is_post()) {
    csrf_check();
    $action = $_POST['form_action'] ?? '';

    if ($action === 'add') {
        $newSlide = [
            'id' => 'sl_' . bin2hex(random_bytes(4)),
            'place_name' => trim((string)$_POST['place_name']),
            'location_tag' => trim((string)$_POST['location_tag']),
            'description' => trim((string)$_POST['description']),
            'image_url' => trim((string)$_POST['image_url']),
            'sort_order' => (int)($_POST['sort_order'] ?? 10),
        ];
        if ($newSlide['place_name'] !== '' && $newSlide['image_url'] !== '') {
            $slides[] = $newSlide;
            SliderStorage::save($slides);
            flash_set('success', 'New slider image added.');
        }
    } elseif ($action === 'delete') {
        $delId = (string)$_POST['slide_id'];
        $slides = array_values(array_filter($slides, fn($s) => $s['id'] !== $delId));
        SliderStorage::save($slides);
        flash_set('success', 'Slide removed.');
    } elseif ($action === 'update') {
        $upId = (string)$_POST['slide_id'];
        foreach ($slides as &$s) {
            if ($s['id'] === $upId) {
                $s['place_name'] = trim((string)$_POST['place_name']);
                $s['location_tag'] = trim((string)$_POST['location_tag']);
                $s['description'] = trim((string)$_POST['description']);
                $s['image_url'] = trim((string)$_POST['image_url']);
                $s['sort_order'] = (int)$_POST['sort_order'];
                break;
            }
        }
        SliderStorage::save($slides);
        flash_set('success', 'Slide updated.');
    }
    redirect('slider-cms');
}

render('cms/slider', [
    'title' => 'Bihar Tourist Places Slider Management',
    'active' => 'slider_cms',
    'slides' => $slides,
]);
