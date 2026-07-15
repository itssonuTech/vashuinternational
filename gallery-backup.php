

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Best Resorts in Jamshedpur Jharkhand.">
    <meta name="keywords" content="Hotel Golden Leaf Resort is a popular  Hotel located in Jamshedpur Jharkhand,  Book now for a premium stay and exceptional service ">
    <title>Hotel Golden Leaf || Gallery</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('screen/link.php') ?>
</head>

<body>

    <?php include('screen/nav.php') ?>

    <main>
        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url(img/gallery/banner.jpg)">
            <div class="banner-bottom-pattern"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-left">
                            <div class="breadcrumb-title">
                                <h2>Gallery</h2>
                                <div class="breadcrumb-wrap">

                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Gallery </li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <div class="row justify-content-center">
            <div class="col-xl-12">
                <div class="section-title center-align mb-50 text-center">
                    <span class="dotted-pattern dotted-pattern-3"></span>

                    <h2>Captured Moments</h2>
                    <p>Indulge your senses as you peruse through images that capture the opulence and refinement of our accommodations. Each photo tells a story of comfort, elegance, and a commitment to creating an unforgettable stay.</p>
                </div>
            </div>
        </div>
        <section id="gallerysec" class="profile fix">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12 col-lg-12">
                        <div class="my-masonry text-center mb-3">
                            <div class="button-group filter-button-group ">
                                <button class="active filterData"id="all" data-filter="all">All</button>
                                <button class="filterData"id="hotel" data-filter="hotel">Resort</button>
                                <button class="filterData"id="room" data-filter="room">Room </button>
                                <button class="filterData"id="resturant" data-filter="resturant">Restaurant</button>
                                <button class="filterData"id="pool" data-filter="pool">Pool</button>
                                <button class="filterData"id="spa" data-filter="spa">Spa</button>
                                <button class="filterData"id="hall" data-filter="theater"> Theater Hall</button>
                            </div>
                        </div>
                    </div>

                    <div class="gridegallery row">

                        <?php

                        $galleryArry = [
                            [
                                'img' => 'img/gallery/hotel_front-view.jpg',
                                'alt' => 'Hotel Golden Leaf front image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/hotel_front-image.jpg',
                                'alt' => 'Hotel Golden Leaf  front view image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-resort.webp',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-resort-nightview.webp',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/goldenleafe-wating-hall.webp',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf_frontdesk.webp',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-hall.webp',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/Hotel-frontview.jpg',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/front-desk.jpg',
                                'alt' => 'Hotel Golden Leaf frontdesk image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/hall.webp',
                                'alt' => 'Hotel Golden Leaf frontdesk image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/hall-image.jpg',
                                'alt' => 'Hotel Golden Leaf hall image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/lobby_area.jpg',
                                'alt' => 'Hotel Golden Leaf lobby area image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/hotel_classy-area.jpg',
                                'alt' => 'Hotel Golden Leaf lobby image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/hotel--area-view.jpg',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/showcase.webp',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/premium-room.jpg',
                                'alt' => 'Hotel Golden Leaf premium room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/premium_bed-room.jpg',
                                'alt' => 'Hotel Golden Leaf premium room image  ',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/suit_bed-room.jpg',
                                'alt' => 'Hotel Golden Leaf suit room  image ',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/suit_room.jpg',
                                'alt' => 'Hotel Golden Leaf suit room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/delux-room.jpg',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-deluxeRoom.webp',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/goldenLeaf-deluxroom.webp',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/suitroom_bathroom.webp',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/suitroom-bathroom.webp',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf.webp',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/suitroom-goldenleaf.webp',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/suitroom.webp',
                                'alt' => 'Hotel Golden Leaf  deluex room image',
                                'target' => 'room'
                            ],
                            [
                                'img' => 'img/gallery/balcony-area.jpg',
                                'alt' => 'Hotel Golden Leaf balcony image',
                                'target' => 'hotel'
                            ],
                            [
                                'img' => 'img/gallery/pool_area.jpg',
                                'alt' => 'Hotel Golden Leaf pool image',
                                'target' => 'pool'
                            ],
                            [
                                'img' => 'img/gallery/pool_image.jpg',
                                'alt' => 'Hotel Golden Leaf pool  image',
                                'target' => 'pool'
                            ],
                            [
                                'img' => 'img/gallery/pool_night_view.jpg',
                                'alt' => 'Hotel Golden Leaf pool nigh view image',
                                'target' => 'pool'
                            ],
                            [
                                'img' => 'img/gallery/pool_view.jpg',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'pool'
                            ],
                            [
                                'img' => 'img/gallery/swimming_pool.jpg',
                                'alt' => 'Hotel Golden Leaf pool image',
                                'target' => 'pool'
                            ],
                            [
                                'img' => 'img/gallery/restaurant_dining_area.jpg',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/restaurant_front_view.jpg',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/restaurant_image_.jpg',
                                'alt' => 'Hotel Golden Leaf restaurant  image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/dining_area-img.jpg',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/cafearea_goldenleaf.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/cafeArea-goldenleaf.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf_Bar.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf_bararea.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-bar.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/cafearea_goldenleaf.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf_restaurant.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-24bar.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-restaurant.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/goldenleaf-restaurant-dining-area.webp',
                                'alt' => 'Hotel Golden Leaf restaurant image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/beauty-spa-image.jpg',
                                'alt' => 'Hotel Golden Leaf beauty spa image',
                                'target' => 'spa'
                            ],
                            [
                                'img' => 'img/gallery/beauty-spa-img.jpg',
                                'alt' => 'Hotel Golden Leaf beauty spa image',
                                'target' => 'spa'
                            ],
                            [
                                'img' => 'img/gallery/spa-room-area.jpg',
                                'alt' => 'Hotel Golden Leaf beauty spa room image',
                                'target' => 'spa'
                            ],
                            [
                                'img' => 'img/gallery/spa-room-area.jpg',
                                'alt' => 'Hotel Golden Leaf beauty spa room image',
                                'target' => 'spa'
                            ],
                            [
                                'img' => 'img/gallery/spa_area-img.jpg',
                                'alt' => 'Hotel Golden Leaf beauty spa image',
                                'target' => 'spa'
                            ],
                            [
                                'img' => 'img/gallery/spa_room.jpg',
                                'alt' => 'Hotel Golden Leaf beauty spa room image',
                                'target' => 'spa'
                            ],
                            [
                                'img' => 'img/gallery/bar-images.jpg',
                                'alt' => 'Hotel Golden Leaf bar image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/bar_area_img.jpg',
                                'alt' => 'Hotel Golden Leaf  bar image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/bar_outside_view.jpg',
                                'alt' => 'Hotel Golden Leaf  bar image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/BAR-area.jpg',
                                'alt' => 'Hotel Golden Leaf bar image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/mocktail-drink.jpg',
                                'alt' => 'Hotel Golden Leaf spcial mocktail image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/cocktail_lemon-.jpg',
                                'alt' => 'Hotel Golden Leaf  spcial mocktail image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/hotel_spcial_drink.jpg',
                                'alt' => 'Hotel Golden Leaf spcial mocktail  image',
                                'target' => 'resturant'
                            ],
                            [
                                'img' => 'img/gallery/theater-area-hall.jpg',
                                'alt' => 'Hotel Golden Leaf theater hall image',
                                'target' => 'theater'
                            ],
                            [
                                'img' => 'img/gallery/theater-area-view.jpg',
                                'alt' => 'Hotel Golden Leaf theater hall  image',
                                'target' => 'theater'
                            ],
                            [
                                'img' => 'img/gallery/theater-area.jpg',
                                'alt' => 'Hotel Golden Leaf theater hall  image',
                                'target' => 'theater'
                            ],
                            [
                                'img' => 'img/gallery/theater-hall.jpg',
                                'alt' => 'Hotel Golden Leaf theater hall  image',
                                'target' => 'theater'
                            ],
                            [
                                'img' => 'img/gallery/theater-hall.jpg',
                                'alt' => 'Hotel Golden Leaf theater hall  image',
                                'target' => 'theater'
                            ],
                            [
                                'img' => 'img/gallery/meeting_room.jpg',
                                'alt' => 'Hotel Golden Leaf  meeting room image',
                                'target' => 'theater'
                            ],
                            [
                                'img' => 'img/gallery/meeting_room.jpg',
                                'alt' => 'Hotel Golden Leaf  meeting room image',
                                'target' => 'theater'
                            ],
                            [
                                'img' => 'img/gallery/goldenleafe-wating-hall.webp',
                                'alt' => 'Hotel Golden Leaf image',
                                'target' => 'hotel'
                            ],

                        ];

                        foreach ($galleryArry as $item) {
                            $img = $item['img'];
                            $alt = $item['alt'];
                            $target = $item['target'];
                            // data-caption="Caption Images 1"
                            echo '<div class="col-md-3 col-sm-6 col-xs-12 mb-3 pr-0 galleryItem ' . $target . '">
                                        <div class="card">
                                            <div class="card-image">
                                                <a href="' . $img . '" data-fancybox="gallery">
                                                    <img src="' . $img . '" alt="' . $alt . '">
                                                </a>
                                            </div>
                                        </div>
                                    </div>';
                        }

                        ?>

                    </div>

                </div>

            </div>
        </section>
        <!-- gallery-area-end -->


    </main>
    <?php include('screen/footer.php') ?>

    <?php include('screen/script.php') ?>
    <script>
        $('.galleryactive').addClass('active');

        $('[data-fancybox="gallery"]').fancybox({
            buttons: [
                "slideShow",
                "thumbs",
                "zoom",
                "fullScreen",
                "share",
                "close"
            ],
            loop: false,
            protect: true
        });

        $('.filterData').on('click', function() {
            var filterData = $(this).data('filter');
            $('.gridegallery .galleryItem').hide();
            console.log(filterData);
            if (filterData == 'all') {
                $('.gridegallery .galleryItem').show();
            } else {
                $('.gridegallery .' + filterData).show();
            }

        });

        var hashFragment = window.location.hash.substr(1);
        if(hashFragment!=''){
             console.log(hashFragment);
             $('#'+hashFragment).click();
        $()
        }

    </script>
</body>



</html>
