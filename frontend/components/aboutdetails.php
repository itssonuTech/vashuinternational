<?php
$cmsHome = \Gl\Site\ContentFacade::home();
?>
<section id="about-animate" class="about-area about-p pt-20 pb-10 p-relative fix">
    <img class="shape" src="<?= SITE ?>img/vashu-international-hotel-icon.png" alt=" hotel VashuInternationalhotel icon image">
    <img class="line-art_img" src="<?= SITE ?>img/about/about.line-art.png" alt=" hotel VashuInternationalhotel about lineart image">

    <div class="container">

        <div class="row justify-content-center align-items-center">
            <div class="col-lg-6 col-md-12 col-sm-12 mb-3">
                <div class="imgContent">
                    <img src="<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($cmsHome['aboutImg1'] ?? 'img/about/bar_outside_view.jpg')) ?>" alt=" hotel VashuInternationalhotel bar image" class="img1">
                    <img src="<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($cmsHome['aboutImg2'] ?? 'img/about/bar-area.jpg')) ?>" alt=" hotel VashuInternationalhotel bar image" class="img2">
                    <img src="<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($cmsHome['aboutImg3'] ?? 'img/about/theater-room.jpg')) ?>" alt="hotel VashuInternationalhotel theater hall image" class="img3">
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="about-content s-about-content  wow fadeInRight  animated pl-30" data-animation="fadeInRight" data-delay=".4s">
                    
                    <div class="about-title second-title pb-25">
                        <h5><?= htmlspecialchars($cmsHome['aboutSubtitle'] ?? 'About Us') ?></h5>
                        <h2><?= nl2br(htmlspecialchars($cmsHome['aboutTitle'] ?? "Welcome To The Golden <br/> Leaf Resort")) ?></h2>
                    </div>
                    <p><?= nl2br(htmlspecialchars($cmsHome['aboutP1'] ?? 'We have 9 years of experiences in planning and organizing beautiful weddings and events.')) ?></p>
                    <p><?= nl2br(htmlspecialchars($cmsHome['aboutP2'] ?? 'A well decorated destination for your wedding to create a unique experience ever.')) ?></p>
                   

                </div>
            </div>

        </div>
    </div>
</section>
