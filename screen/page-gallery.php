<div id="pageGallery" class="swiper mySwiper">
    <div class="swiper-wrapper">
        
    <?php
                // API URL
                $HotelId = HOTELID;
                $apiUrl = API_HOST."api/gallery.php/?HotelId=" . $HotelId;

                // Call API
                $response = file_get_contents($apiUrl);
                $responseData = json_decode($response, true);

                $GalleryapiUrl = API_HOST . "api/gallery.php";
                $GalleryResponse = callApi($GalleryapiUrl, "GET", ['HotelId' => $HotelId]);
                $RoomResponseData = $GalleryResponse['json'] ?? [];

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
                // if ($responseData && isset($responseData['status']) && $responseData['status'] === 'success') {
                    foreach ($RoomResponseData['data'] as $item) {
                        $catId  = $item['category'];
                        $target = isset($categoryMap[$catId]) ? $categoryMap[$catId] : "all";

                        $galleryArray[] = [
                            'img'    => IMG_HOST . $item['img'],
                            'alt'    => $item['text'] ?: 'Hotel Image',
                            'target' => $target
                        ];
                    }
                // }

                // Debug (optional)
                // echo "<pre>"; print_r($galleryArray); echo "</pre>";

                // Loop images
                foreach ($galleryArray as $item) {
                    $img    = $item['img'];
                    $alt    = $item['alt'];
                    $target = $item['target'];

                    echo '
                          <div class="swiper-slide">
        <a href="' . $img . '" data-fancybox="gallerypage"><img class="h200" src="' . $img . '" alt="' . htmlspecialchars($alt) . '"></a>
      </div>
      ';
                }
                ?>
    </div>
    <div class="swiper-pagination"></div>
  </div>
