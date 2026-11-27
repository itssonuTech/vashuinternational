

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Photo Gallery of Vashu International Hotel - Luxury rooms, banquet halls, dining and amenities in Nawada, Bihar.">
    <meta name="keywords" content="Vashu International Hotel gallery, luxury hotel photos Nawada Bihar, banquet hall photos, room photos">
    <title>Gallery | Vashu International Hotel - Nawada, Bihar</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('components/link.php') ?>
</head>

<body>

    <?php include('components/nav.php') ?>

    <main>
        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url(<?= SITE ?>assets/images/banners/gallery-banner.jpg)">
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
                                            <li class="breadcrumb-item"><a href="<?= SITE ?>">Home</a></li>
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
                $cmsGallery = \Gl\Site\ContentFacade::gallery();

                foreach ($cmsGallery as $item) {
                    $imgUrl = \Gl\Site\ContentFacade::imageUrl($item['img'], SITE);
                    $alt = $item['title'] ?: 'Hotel Image';
                    $target = $item['category'] ?: 'hotel';

                    echo '<div class="col-md-3 col-sm-6 col-xs-12 mb-3 pr-0 galleryItem ' . htmlspecialchars($target) . '">
                            <div class="card">
                                <div class="card-image">
                                    <a href="' . htmlspecialchars($imgUrl) . '" data-fancybox="gallery" data-caption="' . htmlspecialchars($alt) . '">
                                        <img src="' . htmlspecialchars($imgUrl) . '" alt="' . htmlspecialchars($alt) . '" style="width: 100%; height: 200px; object-fit: cover;">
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
    <?php include('components/footer.php') ?>

    <?php include('components/script.php') ?>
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
