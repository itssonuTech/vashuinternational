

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

    <?php include('../screen/link.php') ?>
</head>

<body>

    <?php include('../screen/nav.php') ?>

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
        <!-- gallery-area-end -->

        <!-- Gallery Section start subash-->
        <section id="gallerysec" class="profile fix">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="my-masonry text-center mb-3">
                    <div class="button-group filter-button-group ">
                        <button class="active filterData" id="all" data-filter="all">All</button>
                        <button class="filterData" id="hotel" data-filter="hotel">Resort</button>
                        <button class="filterData" id="room" data-filter="room">Room</button>
                        <button class="filterData" id="resturant" data-filter="resturant">Restaurant</button>
                        <button class="filterData" id="pool" data-filter="pool">Pool</button>
                        <button class="filterData" id="spa" data-filter="spa">Spa</button>
                        <button class="filterData" id="hall" data-filter="theater">Theater Hall</button>
                    </div>
                </div>
            </div>

            <div class="gridegallery row">
                <?php
                // API URL
                $HotelId = HOTELID;
                $apiUrl = API_HOST."api/gallery.php/?HotelId=" . $HotelId;

                // Call API
                $response = file_get_contents($apiUrl);
                $responseData = json_decode($response, true);

                $GalleryapiUrl = API_HOST . "api/gallery.php";
                $GalleryResponse = callApi($GalleryapiUrl, "GET", ['HotelId' => $HotelId]);
                $responseData = $GalleryResponse['json'] ?? [];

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
                        $catId  = $item['category'];
                        $target = isset($categoryMap[$catId]) ? $categoryMap[$catId] : "all";

                        $galleryArray[] = [
                            'img'    => IMG_HOST . $item['img'],
                            'alt'    => $item['text'] ?: 'Hotel Image',
                            'target' => $target
                        ];
                    }
                }

                // Debug (optional)
                // echo "<pre>"; print_r($galleryArray); echo "</pre>";

                // Loop images
                foreach ($galleryArray as $item) {
                    $img    = $item['img'];
                    $alt    = $item['alt'];
                    $target = $item['target'];

                    echo '<div class="col-md-3 col-sm-6 col-xs-12 mb-3 pr-0 galleryItem ' . $target . '">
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
    </div>
</section>
        <!-- Gallery section end subash-->



    </main>
    <?php include('../screen/footer.php') ?>

    <?php include('../screen/script.php') ?>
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
