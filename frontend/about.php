<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Vashu International Hotel - Premier luxury hotel in Nawada, Bihar">
    <meta name="keywords" content="Vashu International Hotel, luxury hotel in Nawada Bihar, banquet hall Nawada, best stay near Kakolat Rajgir Bodh Gaya">
 
    <title>About Us | Vashu International Hotel - Nawada, Bihar</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php 
    include('components/link.php');
    $aboutCms = \Gl\Site\ContentFacade::about();
    ?>
</head>

<body>
    <?php include('components/nav.php') ?>
    <main>


        <section class="breadcrumb-area d-flex align-items-center " style="background-image:url(<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($aboutCms['bannerImg'] ?? 'assets/images/banners/about-banner.jpg', SITE)) ?>)">
            <div class="banner-bottom-pattern"></div>
            <div class="container">

                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-center">
                            <div class="breadcrumb-title">
                                <h2><?= htmlspecialchars($aboutCms['bannerTitle'] ?? 'About') ?></h2>
                                <div class="breadcrumb-wrap">

                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?= SITE ?>">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($aboutCms['bannerTitle'] ?? 'About') ?></li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <?php include('components/aboutdetails.php') ?>

        <section id="aboutMoreContent">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="d-flex justify-content-center align-items-center"><?= nl2br(htmlspecialchars($aboutCms['story1'] ?? '')) ?></h5>
                    </div>
                    <div class="col-md-6">
                        <h5 class="d-flex justify-content-center align-items-center"><?= nl2br(htmlspecialchars($aboutCms['story2'] ?? '')) ?></h5>
                    </div>
                    <div class="col-md-12">
                        <blockquote>
                            
                            <h6><?= htmlspecialchars($aboutCms['visionTitle'] ?? 'Our Vision:') ?><br>
                                <?= nl2br(htmlspecialchars($aboutCms['visionText'] ?? '')) ?></h6>
                        </blockquote>
                    </div>
                </div>
            </div>
        </section>



    </main>


    <?php include('components/footer.php') ?>

    <?php include('components/script.php') ?>
    <script>
        $('.aboutactive').addClass('active');
    </script>

</body>



</html>