<div id="pageGallery" class="swiper mySwiper">
    <div class="swiper-wrapper">
        
    <?php
    $cmsGallery = \Gl\Site\ContentFacade::gallery();

    foreach ($cmsGallery as $item) {
        $imgUrl = \Gl\Site\ContentFacade::imageUrl($item['img'], SITE);
        $alt = $item['title'] ?: 'Hotel Image';

        echo '<div class="swiper-slide">
                <a href="' . htmlspecialchars($imgUrl) . '" data-fancybox="gallerypage">
                    <img class="h200" src="' . htmlspecialchars($imgUrl) . '" alt="' . htmlspecialchars($alt) . '">
                </a>
              </div>';
    }
    ?>
    </div>
    <div class="swiper-pagination"></div>
</div>
