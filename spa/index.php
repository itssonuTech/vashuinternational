<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="The VashuInternationalhotel- Best resort in jamshedpur">
    <meta name="keywords" content="VashuInternationalhotel is a popular located in Jamshedpur Jharkhand,  Book now for a premium stay and exceptional service ">
    <title>VashuInternationalhotel|| Spa</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('../screen/link.php') ?>
</head>

<body>
    <?php include('../screen/nav.php') ?>
    <main>
    <?php
    $spaCarouselImages = [
        [
            'img' => SITE . 'img/spa/spa_room.jpg',
            'alt' => 'Vashu International Hotel spa room',
        ],
        [
            'img' => SITE . 'img/spa/spa_roomview.jpg',
            'alt' => 'Vashu International Hotel spa room',
        ],
        [
            'img' => SITE . 'img/spa/spa_rooms.jpg',
            'alt' => 'Vashu International Hotel spa room',
        ],
    ];

    $spaGalleryImages = [
        [
            'img' => SITE . 'img/spa/beauty-spa-image.jpg',
            'alt' => 'hotel VashuInternationalhotel spa-room image',
        ],
        [
            'img' => SITE . 'img/spa/beauty-spa-img.jpg',
            'alt' => 'hotel VashuInternationalhotel spa-room image',
        ],
        [
            'img' => SITE . 'img/spa/beauty-spa-room_img.jpg',
            'alt' => 'hotel VashuInternationalhotel spa-room image',
        ],
        [
            'img' => SITE . 'img/spa/hotel-spaarea.jpg',
            'alt' => 'hotel VashuInternationalhotel spa-room image',
        ],
        [
            'img' => SITE . 'img/spa/spa_area-img.jpg',
            'alt' => 'hotel VashuInternationalhotel spa room image',
        ],
        [
            'img' => SITE . 'img/spa/beauty_spa_room.jpg',
            'alt' => 'hotel VashuInternationalhotel spa room image',
        ],
    ];
    ?>

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url('<?= SITE ?>img/spa-banner.jpg')">
            <div class="banner-bottom-pattern"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-center">
                            <div class="breadcrumb-title">
                                <h2>Spa</h2>
                                <div class="breadcrumb-wrap">

                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Spa </li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section id="spa_details" class="feature-area2 p-relative fix" style="background: #f7f5f1;">

            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <div class="col-lg-6 col-md-12 col-sm-12 pr-30">
                        <div class="feature-img">
                            <img src="<?= SITE ?>/img/features/feature.png" alt="img" class="img">
                            <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">

                                <?php
                                $first = true;
                                foreach ($spaCarouselImages as $item) {
                                    $img    = $item['img'];
                                    $alt    = $item['alt'];

                                    //  Add the 'active' class to the first image only
                                    $activeClass = $first ? 'active' : '';

                                    // After the first iteration, set $first to false
                                    $first = false;

                                    echo '<div class="carousel-item ' . $activeClass . '">
                                        <img src="' . htmlspecialchars($img) . '" class="d-block w-100" alt="' . htmlspecialchars($alt) . '">
                                    </div>
                                          ';
                                }
                                ?>

                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="feature-content s-about-content">
                            <div class="feature-title pb-20">

                                <h2>
                                    Beauty and spa
                                </h2>
                            </div>
                            <p>Indulge in a world of relaxation and rejuvenation at Our Resort spa facilities. We take pride in offering a serene sanctuary where guests can escape the stresses of everyday life and embark on a journey of holistic well-being.</p>
                            <p>Our spa facilities are designed to provide a haven of tranquility. From the moment you step in, you'll be enveloped in an atmosphere of calmness and sophistication. Immerse yourself in the soothing ambiance as our expert therapists cater to your every need.</p>

                        </div>
                    </div>


                </div>

            </div>
        </section>

        <section id="spa_gallery" class="bg-gallery no-padding mb-4">
            <div class="container-fluid">
                <hr class="hr-h3s">
                <div class="row no-gutter gallery slideanim">

                <?php

                // Loop images
                foreach ($spaGalleryImages as $item) {
                    $img    = $item['img'];
                    $alt    = $item['alt'];

                    echo '<div class="col-sm-4 portfolio-item">
                        <a href="' . htmlspecialchars($img) . '" data-fancybox="spatImg" class="portfolio-link">

                            <img src="' . htmlspecialchars($img) . '" class="img-fluid " alt="' . htmlspecialchars($alt) . '">
                        </a>
                    </div>
                          ';
                }
                ?>
                </div>
            </div>
        </section>
    </main>

    <?php include('../screen/footer.php') ?>

    <?php include('../screen/script.php') ?>
    <script>
         $('[data-fancybox="spatImg"]').fancybox({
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
    </script>
</body>



</html>