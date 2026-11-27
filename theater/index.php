<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="The VashuInternationalhotel- Best resort in jamshedpur">
    <meta name="keywords" content="VashuInternationalhotel is a popular located in Jamshedpur Jharkhand,  Book now for a premium stay and exceptional service ">
    <title>VashuInternationalhotel || Theater</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('../screen/link.php') ?>
</head>

<body>
    <?php include('../screen/nav.php') ?>
    <main>

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url('<?= SITE ?>img/theater/theater_banner.jpg')">
            <div class="banner-bottom-pattern"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-center">
                            <div class="breadcrumb-title">
                                <h2>THEATRE</h2>
                                <div class="breadcrumb-wrap">

                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Theater </li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section id="theater_page">
            <div class="container">
                <div class="row">

                    <div class="row justify-content-center align-items-center">

                        <div class="col-lg-6 col-md-12">
                            <div class="section-title mb-20">
                                <h5>Our Resort Theatre</h5>
                                <h2>Unveiling Entertainment Excellence</h2>
                            </div>
                            <p>Welcome to a world of captivating performances and cinematic delights at VashuInternationalhotel's state of-the-art theatre facility</p>
                            <p> We are proud to present a venue where entertainment meets luxury, providing an immersive experience for our valued guests.</p>

                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="pricing-box2 ">
                                <img src="<?= SITE ?>img/theater/hotel-vashu-international-theater.jpg" alt=" hotel VashuInternationalhotel theater image">
                            </div>

                        </div>

                    </div>



                </div>

            </div>

        </section>
        <section id="theater_gallery" class="bg-gallery no-padding mb-4">
            <div class="container-fluid">
                <hr class="hr-h3s">
                <div class="row no-gutter gallery slideanim">

                <?php
                $theaterImages = [
                    [
                        'img' => SITE . 'img/theater/theater-area.jpg',
                        'alt' => 'hotel VashuInternationalhotel theater image'
                    ],
                    [
                        'img' => SITE . 'img/theater/theater-hall.jpg',
                        'alt' => 'hotel VashuInternationalhotel theater image'
                    ],
                    [
                        'img' => SITE . 'img/theater/theater-area-hall.jpg',
                        'alt' => 'hotel VashuInternationalhotel theater image'
                    ],
                    [
                        'img' => SITE . 'img/theater/theater-area-view.jpg',
                        'alt' => 'hotel VashuInternationalhotel theater image'
                    ],
                    [
                        'img' => SITE . 'img/theater/theater-room.jpg',
                        'alt' => 'hotel VashuInternationalhotel theater image'
                    ],
                ];

                foreach ($theaterImages as $item) {
                    $img = $item['img'];
                    $alt = $item['alt'];

                    echo '<div class="col-md-4 col-sm-6 col-xs-12 mb-3 pr-0 galleryItem theater">
                            <div class="card">
                                <div class="card-image">
                                    <a href="' . htmlspecialchars($img) . '" data-fancybox="gallery" data-caption="' . htmlspecialchars($alt) . '">
                                        <img src="' . htmlspecialchars($img) . '" alt="' . htmlspecialchars($alt) . '" style="width: 100%; height: 260px; object-fit: cover;">
                                    </a>
                                </div>
                            </div>
                          </div>';
                }
                ?>

                </div>
            </div>
        </section>


    </main>

    <?php include('../screen/footer.php') ?>

    <?php include('../screen/script.php') ?>
</body>



</html>