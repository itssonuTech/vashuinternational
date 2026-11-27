<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use Gl\Domain\BlogService;
use Gl\Domain\RoomService;
use Gl\Domain\SettingsService;
use Gl\Repositories\RepositoryFactory;
use Gl\Site\ContentFacade;

fwrite(STDOUT, 'driver=' . RepositoryFactory::driver() . PHP_EOL);
$blogs = (new BlogService())->counts();
$rooms = (new RoomService())->counts();
fwrite(STDOUT, 'blogs=' . json_encode($blogs) . PHP_EOL);
fwrite(STDOUT, 'rooms=' . json_encode($rooms) . PHP_EOL);
$c = (new SettingsService())->contact();
fwrite(STDOUT, 'email=' . ($c['email'] ?? '') . PHP_EOL);
$u = RepositoryFactory::users()->findByEmail('Vashuinternational97@gmail.com');
fwrite(STDOUT, 'user=' . ($u['email'] ?? 'MISSING') . ' role=' . ($u['role'] ?? '') . PHP_EOL);
fwrite(STDOUT, 'booking=' . ContentFacade::bookingUrl() . PHP_EOL);
fwrite(STDOUT, 'pubBlogs=' . count(ContentFacade::publishedBlogs()) . PHP_EOL);
fwrite(STDOUT, 'visRooms=' . count(ContentFacade::visibleRooms()) . PHP_EOL);
