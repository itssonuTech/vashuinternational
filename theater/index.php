<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="The golden leaf resort- Best resort in jamshedpur">
    <meta name="keywords" content="The Golden Leaf Resort is a popular located in Jamshedpur Jharkhand,  Book now for a premium stay and exceptional service ">
    <title>The Golden Leaf Resort || Theater</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('../screen/link.php') ?>
</head>

<body>
    <?php include('../screen/nav.php') ?>
    <main>

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url(../img/theater/theater_banner.jpg)">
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
                            <p>Welcome to a world of captivating performances and cinematic delights at Golden Leaf's state of-the-art theatre facility</p>
                            <p> We are proud to present a venue where entertainment meets luxury, providing an immersive experience for our valued guests.</p>

                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="pricing-box2 ">
                                <img src="<?= SITE ?>/img/theater/hotel-golden-leaf-resort-theater.jpg" alt=" hotel golden leaf theater image">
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
                // API URL
                $HotelId = HOTELID;
                $apiUrl = API_HOST ."api/gallery.php/?HotelId=" . $HotelId;

                // Call API
                $response = file_get_contents($apiUrl);
                $responseData = json_decode($response, true);

                $galleryArray = [];

                // Map category IDs from API → category slugs used in UI
                $categoryMap = [
                    "108" => "hotel",
                    "107" => "room",
                    "106" => "resturant",
                    "105" => "pool",
                    "104" => "spa",
                    "103" => "theater",
                ];

                // Build gallery array
                if ($responseData && isset($responseData['status']) && $responseData['status'] === 'success') {
                    foreach ($responseData['data'] as $item) {
                        if ($item['category'] === "103") { // Only include theater category
                            $target = $categoryMap["103"];
                            $galleryArray[] = [
                                'img'    => IMG_HOST . $item['img'],
                                'alt'    => $item['text'] ?: 'Theater Image',
                                'target' => $target
                            ];
                        }
                    }
                }

                // Debug (optional)
                // echo "<pre>"; print_r($galleryArray); echo "</pre>";

                // Loop images
                foreach ($galleryArray as $item) {
                    $img    = $item['img'];
                    $alt    = $item['alt'];
                    $target = $item['target'];

                    echo '<div class="col-md-4 col-sm-6 col-xs-12 mb-3 pr-0 galleryItem ' . $target . '">
                            <div class="card">
                                <div class="card-image">
                                    <a href="' . $img . '" data-fancybox="gallery" data-caption="' . htmlspecialchars($alt) . '">
                                        <img src="' . $img . '" alt="' . htmlspecialchars($alt) . '">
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