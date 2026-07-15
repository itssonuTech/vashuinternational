<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="The golden leaf resort- Best resort in jamshedpur">
    <meta name="keywords" content="The Golden Leaf Resort is a popular located in Jamshedpur Jharkhand,  Book now for a premium stay and exceptional service ">
    <title>The Golden Leaf Resort|| Best luxurious Room In Jamshedpur</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('../screen/link.php') ?>

    <style>
        .day-book .booking_price {
            font-size: 15px;
        }
    </style>
</head>

<body>
    <?php include('../screen/nav.php') ?>
    <main>

        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url(img/room/room_banner.jpg)">
            <div class="banner-bottom-pattern"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-center">
                            <div class="breadcrumb-title">
                                <h2>Our Room</h2>
                                <div class="breadcrumb-wrap">

                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Our Room</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <section id="services" class="services-area pt-40 pb-50" style="position: relative;overflow: hidden;">
    <div class="weeding_section">
        <div class="circles-two">
            <div class="c-1"></div>
            <div class="c-2"></div>
        </div>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12">
                <div class="section-title center-align mb-50 text-center">
                    <h5>The pleasure of luxury</h5>
                    <h2>Rooms & Suites</h2>
                    <p>Feel at home in our chic and cozy rooms and suites, where modern amenities meet a warm ambiance.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <?php

// API URL
$HotelId = HOTELID;
$apiUrl = API_HOST."api/room.php/?HotelId=" . $HotelId;

// Call API
$RoomapiUrl = API_HOST . "api/room.php";
$RoomResponse = callApi($RoomapiUrl, "GET", ['HotelId' => $HotelId]);
$RoomResponseData = $RoomResponse['json'] ?? [];


                foreach($RoomResponseData['data'] as $item){
                    $title = $item['header'];
                    $desc = $item['description'];
                    $price = $item['mrp'];
                    $service = [
                        'img/icon/sve-icon1.png',
                        'img/icon/sve-icon2.png',
                        'img/icon/sve-icon3.png',
                        'img/icon/sve-icon4.png',
                        'img/icon/sve-icon5.png',
                        'img/icon/sve-icon6.png'
                    ];
                    $link = BOOKING_HOST;

                    $serviceHtml = '';

                    foreach($item['roomImgArray'] as $ImgArray){
                        $img = ROOM_IMG_HOST . $ImgArray['fullUrl'];
                    }

                    foreach($service as $serviceItem){
                        $serviceHtml .= '<li><img src="'.$serviceItem.'" alt="img"></li>';
                    }

                    echo '
                        <div class="col-md-4 col-sm-6 col-xs-12 mb-3 p-0">
                            <div class="single-services mb-30">
                                <div class="services-thumb">
                                    <a class="gallery-link" href="'.$link.'">
                                        <img src="'.$img.'" alt="hotel golden leaf '.$title.'">
                                    </a>
                                </div>
                                <div class="services-content">
                                    <div class="day-book">
                                        <ul class="booking_price" >
                                            <li>₹ '.$price.'/Night</li>
                                            <li><a target="_blank"  href="'.$link.'">Book Now</a></li>
                                        </ul>
                                    </div>
                                    <h4><a  href="'.$link.'">'.$title.'</a></h4>
                                    <p>'.$desc.'</p>
                                    <div class="icon">
                                    '.$Image.'
                                        <ul>
                                        '.$serviceHtml.'
                                        </ul>
                                    </div>
                                </div>
                            </div>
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
    <script>$('.roomactive').addClass('active');</script>
</body>


</html>