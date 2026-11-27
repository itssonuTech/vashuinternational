<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Explore luxury rooms and suites at Vashu International Hotel in Nawada, Bihar.">
    <meta name="keywords" content="Vashu International Hotel rooms, luxury accommodation Nawada Bihar, Deluxe Room, Premium Suite Nawada">
    <title>Rooms & Suites | Vashu International Hotel - Nawada, Bihar</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('components/link.php') ?>
</head>

<body>
    <?php include('components/nav.php') ?>
    <main>

        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url(<?= SITE ?>assets/images/banners/room-banner.jpg)">
            <div class="banner-bottom-pattern"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-center">
                            <div class="breadcrumb-title">
                                <h2>Our Rooms & Suites</h2>
                                <div class="breadcrumb-wrap">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?= SITE ?>">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Rooms & Suites</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php include('components/room.php') ?>

    </main>

    <?php include('components/footer.php') ?>

    <?php include('components/script.php') ?>
    <script>$('.roomactive').addClass('active');</script>
</body>

</html>
