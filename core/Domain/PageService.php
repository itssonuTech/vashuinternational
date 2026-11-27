<?php

declare(strict_types=1);

namespace Gl\Domain;

use Gl\Contracts\SettingsRepository;
use Gl\Repositories\RepositoryFactory;

final class PageService
{
    private SettingsRepository $repo;
    private MediaService $media;

    public function __construct(?SettingsRepository $repo = null, ?MediaService $media = null)
    {
        $this->repo = $repo ?? RepositoryFactory::settings();
        $this->media = $media ?? new MediaService();
    }

    /** ======================== HOME PAGE ======================== */
    public static function homeDefaults(): array
    {
        return [
            'heroMode' => 'vimeo', // 'vimeo' or 'banner'
            'vimeoId' => '1206030231',
            'heroBanner' => 'assets/images/banners/about-banner.jpg',
            'heroHeading' => 'Vashu International Hotel',
            'heroSubheading' => 'Premier Luxury Hotel in Nawada, Bihar',
            'heroVideo' => '',
            'aboutSubtitle' => 'About Us',
            'aboutTitle' => "Welcome To Vashu \nInternational Hotel",
            'aboutP1' => "Experience the pinnacle of hospitality, luxurious accommodations, and bespoke service in the scenic heart of Nawada, Bihar. Whether visiting for business retreats, family holidays, or grand celebrations, we ensure your stay is extraordinary.",
            'aboutP2' => "From meticulously designed rooms to banquet halls and authentic fine dining, every aspect of our hotel is crafted to elevate your comfort and create timeless memories.",
            'aboutImg1' => 'assets/images/gallery/exterior.jpg',
            'aboutImg2' => 'assets/images/gallery/lobby.jpg',
            'aboutImg3' => 'assets/images/gallery/reception.jpg',
            'facilitiesTitle' => 'Our Hotel Facilities',
            'facilitiesSubtitle' => 'PREMIUM AMENITIES',
            'facilitiesDesc' => 'Befitting our status among the city’s premier destinations, Vashu International Hotel offers a complete suite of world-class facilities for business stays, holidays, and celebrations.',
        ];
    }

    public function getHome(): array
    {
        $data = $this->repo->get('page_home', []);
        return is_array($data) ? array_merge(self::homeDefaults(), $data) : self::homeDefaults();
    }

    public function saveHome(array $input, array $files = []): array
    {
        $current = $this->getHome();

        // Handle text inputs
        $fields = [
            'heroMode', 'vimeoId', 'heroHeading', 'heroSubheading', 'heroVideo',
            'aboutSubtitle', 'aboutTitle', 'aboutP1', 'aboutP2',
            'facilitiesTitle', 'facilitiesSubtitle', 'facilitiesDesc'
        ];
        foreach ($fields as $f) {
            if (isset($input[$f])) {
                $current[$f] = trim((string) $input[$f]);
            }
        }

        // Handle image uploads
        $imgFields = ['heroBanner', 'aboutImg1', 'aboutImg2', 'aboutImg3'];
        foreach ($imgFields as $imgF) {
            if (isset($files[$imgF]) && is_array($files[$imgF]) && !empty($files[$imgF]['name']) && ($files[$imgF]['error'] ?? -1) === UPLOAD_ERR_OK) {
                $stored = $this->media->storeUpload($files[$imgF], 'cms', 'Home ' . $imgF);
                $current[$imgF] = $stored['path'];
            }
        }

        $this->repo->set('page_home', $current);
        return $current;
    }

    /** ======================== ABOUT PAGE ======================== */
    public static function aboutDefaults(): array
    {
        return [
            'bannerImg' => 'assets/images/banners/about-banner.jpg',
            'bannerTitle' => 'About Us',
            'story1' => 'At Vashu International Hotel, our journey began with a passion for world-class hospitality and an unwavering commitment to exceptional guest experiences in the heart of Nawada, Bihar.',
            'story2' => 'Step into a world of modern elegance and refined comfort. Our thoughtfully designed rooms and suites boast contemporary decor, complemented by top-notch amenities, ensuring an unforgettable and relaxing stay.',
            'visionTitle' => 'Our Vision:',
            'visionText' => 'Driven by a vision of hospitality excellence, Vashu International Hotel strives to create a haven where every guest feels welcomed, valued, and inspired with cherished memories.',
        ];
    }

    public function getAbout(): array
    {
        $data = $this->repo->get('page_about', []);
        return is_array($data) ? array_merge(self::aboutDefaults(), $data) : self::aboutDefaults();
    }

    public function saveAbout(array $input, array $files = []): array
    {
        $current = $this->getAbout();
        $fields = ['bannerTitle', 'story1', 'story2', 'visionTitle', 'visionText'];
        foreach ($fields as $f) {
            if (isset($input[$f])) {
                $current[$f] = trim((string) $input[$f]);
            }
        }

        if (isset($files['bannerImg']) && is_array($files['bannerImg']) && !empty($files['bannerImg']['name']) && ($files['bannerImg']['error'] ?? -1) === UPLOAD_ERR_OK) {
            $stored = $this->media->storeUpload($files['bannerImg'], 'cms', 'About Banner');
            $current['bannerImg'] = $stored['path'];
        }

        $this->repo->set('page_about', $current);
        return $current;
    }

    /** ======================== RESTAURANT PAGE ======================== */
    public static function restaurantDefaults(): array
    {
        return [
            'bannerImg' => 'assets/images/gallery/restaurant.jpg',
            'mainHeading' => 'The Royal Palm Restaurant',
            'storyText' => "Delight yourself at Vashu International Hotel with 4-star dining in Nawada, Bihar. Our culinary team offers an eclectic selection of authentic cuisines, from hearty buffet breakfasts to multicuisine fine dining.\n\nWhere every dish tells a story and every bite is an adventure in an ambiance that seamlessly blends sophistication with warmth.",
            'aboutImg' => 'assets/images/gallery/dining-food.jpg',
            'feature1Title' => 'Fine Dining',
            'feature1Desc' => 'Authentic Indian, Mughlai, Continental, and Oriental specialties prepared with farm-fresh ingredients.',
            'feature1Img' => 'assets/images/gallery/dining-food.jpg',
            'feature2Title' => 'Executive Lounge & Beverages',
            'feature2Desc' => 'A relaxed, elegant environment to savor specialty coffees, artisan mocktails, and light snacks.',
            'feature2Img' => 'assets/images/gallery/lounge.jpg',
            'feature3Title' => 'Special Drink',
            'feature3Desc' => 'Indulge in a curated selection of cocktails, mocktails, and rare vintage beverages created by our expert mixologists.',
            'feature3Img' => 'assets/images/gallery/banquet.jpg',
        ];
    }

    public function getRestaurant(): array
    {
        $data = $this->repo->get('page_restaurant', []);
        return is_array($data) ? array_merge(self::restaurantDefaults(), $data) : self::restaurantDefaults();
    }

    public function saveRestaurant(array $input, array $files = []): array
    {
        $current = $this->getRestaurant();
        $fields = [
            'mainHeading', 'storyText',
            'feature1Title', 'feature1Desc',
            'feature2Title', 'feature2Desc',
            'feature3Title', 'feature3Desc',
        ];
        foreach ($fields as $f) {
            if (isset($input[$f])) {
                $current[$f] = trim((string) $input[$f]);
            }
        }

        $imgFields = ['bannerImg', 'aboutImg', 'feature1Img', 'feature2Img', 'feature3Img'];
        foreach ($imgFields as $imgF) {
            if (isset($files[$imgF]) && is_array($files[$imgF]) && !empty($files[$imgF]['name']) && ($files[$imgF]['error'] ?? -1) === UPLOAD_ERR_OK) {
                $stored = $this->media->storeUpload($files[$imgF], 'cms', 'Restaurant ' . $imgF);
                $current[$imgF] = $stored['path'];
            }
        }

        $this->repo->set('page_restaurant', $current);
        return $current;
    }

    /** ======================== GALLERY ITEMS ======================== */
    public static function galleryCategories(): array
    {
        return [
            'hotel' => 'Resort',
            'room' => 'Room',
            'resturant' => 'Restaurant',
            'pool' => 'Pool',
            'spa' => 'Spa',
            'theater' => 'Theater Hall',
        ];
    }

    public static function galleryDefaults(): array
    {
        return [
            ['id' => 'gal_1', 'img' => 'assets/images/gallery/exterior.jpg', 'title' => 'Hotel Grand Exterior', 'category' => 'hotel'],
            ['id' => 'gal_2', 'img' => 'assets/images/gallery/lobby.jpg', 'title' => 'Luxury Lobby Lounge', 'category' => 'hotel'],
            ['id' => 'gal_3', 'img' => 'assets/images/gallery/reception.jpg', 'title' => 'Concierge & Front Desk', 'category' => 'hotel'],
            ['id' => 'gal_4', 'img' => 'assets/images/rooms/deluxe-room.jpg', 'title' => 'Deluxe Room', 'category' => 'room'],
            ['id' => 'gal_5', 'img' => 'assets/images/rooms/super-deluxe.jpg', 'title' => 'Super Deluxe Room', 'category' => 'room'],
            ['id' => 'gal_6', 'img' => 'assets/images/rooms/executive-suite.jpg', 'title' => 'Executive Royal Suite', 'category' => 'room'],
            ['id' => 'gal_7', 'img' => 'assets/images/gallery/restaurant.jpg', 'title' => 'Fine Dining Restaurant', 'category' => 'resturant'],
            ['id' => 'gal_8', 'img' => 'assets/images/gallery/dining-food.jpg', 'title' => 'Gourmet Culinary Delicacies', 'category' => 'resturant'],
            ['id' => 'gal_9', 'img' => 'assets/images/gallery/banquet.jpg', 'title' => 'Grand Banquet & Wedding Hall', 'category' => 'theater'],
            ['id' => 'gal_10', 'img' => 'assets/images/gallery/conference.jpg', 'title' => 'Corporate Conference Suite', 'category' => 'theater'],
        ];
    }

    /** @return list<array{id: string, img: string, title: string, category: string}> */
    public function getGallery(): array
    {
        $items = $this->repo->get('page_gallery_items', null);
        if ($items === null) {
            return self::galleryDefaults();
        }
        return is_array($items) ? array_values($items) : [];
    }

    public function addGalleryItem(array $input, array $file): array
    {
        $items = $this->getGallery();
        $title = trim((string) ($input['title'] ?? 'Resort Photo'));
        $category = trim((string) ($input['category'] ?? 'hotel'));
        if (!isset(self::galleryCategories()[$category])) {
            $category = 'hotel';
        }

        $path = '';
        if (isset($file['img']) && is_array($file['img']) && !empty($file['img']['name']) && ($file['img']['error'] ?? -1) === UPLOAD_ERR_OK) {
            $stored = $this->media->storeUpload($file['img'], 'cms', $title);
            $path = $stored['path'];
        } elseif (!empty($input['img_url'])) {
            $path = trim((string) $input['img_url']);
        }

        if ($path === '') {
            throw new ValidationException(['file' => 'Please select an image file to upload.']);
        }

        $newItem = [
            'id' => 'gal_' . bin2hex(random_bytes(6)),
            'img' => $path,
            'title' => $title !== '' ? $title : 'Resort Image',
            'category' => $category,
        ];

        array_unshift($items, $newItem);
        $this->repo->set('page_gallery_items', $items);
        return $newItem;
    }

    public function deleteGalleryItem(string $id): bool
    {
        $items = $this->getGallery();
        $filtered = array_values(array_filter($items, static fn(array $item): bool => ($item['id'] ?? '') !== $id));
        $this->repo->set('page_gallery_items', $filtered);
        return true;
    }
}
