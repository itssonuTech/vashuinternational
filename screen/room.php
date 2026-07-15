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
        <div class="row services-active">
            <?php
            $HotelId = HOTELID;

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