<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Read authentic guest reviews for Vashu International Hotel in Nawada, Bihar.">
    <meta name="keywords" content="Vashu International Hotel reviews, guest testimonials Nawada Bihar">
    <title>Guest Reviews | Vashu International Hotel - Nawada, Bihar</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('components/link.php') ?>

    <style>
        .single-testimonial {
            border: 1px solid black;
            padding: 25px 15px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: start;
            justify-content: center;
        }

        #testimonialSec {
            position: relative;
            padding: 50px 0;
        }

        #testimonialSec .ta-info h6 {
            text-transform: capitalize;
            font-size: 26px;
            margin-top: 5px;
            margin-bottom: 5px;
            color: #644222;
            font-weight: 700;
        }

        #testimonialSec .ta-info span {
            color: #644222;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <?php include('components/nav.php') ?>
    <main>


        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url(../img/bg/bdrc-bg.jpg)">
            <div class="banner-bottom-pattern"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-center">
                            <div class="breadcrumb-title">
                                <h2>Testimonial</h2>
                                <div class="breadcrumb-wrap">

                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Testimonial</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>



        <section id="testimonialSec">
            <div class="container">
                <div class="testimonial">

                    <div class="row">
                        <?php
                        foreach ($testimonialData as $t) {
                            $name = htmlspecialchars($t['name']);
                            $degi = htmlspecialchars($t['degi']);
                            $desc = htmlspecialchars($t['desc']);
                            $img = htmlspecialchars($t['img']);

                            echo '
                                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                    <div class="single-testimonial vashu-compact-card">
                                        <div class="testi-header">
                                            <div class="testi-author-compact">
                                                <img src="' . SITE . $img . '" alt="' . $name . '" class="vashu-author-img">
                                                <div class="ta-info-compact">
                                                    <h6>' . $name . '</h6>
                                                    <span>' . $degi . '</span>
                                                </div>
                                            </div>
                                            <div class="vashu-stars">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                        </div>
                                        <p class="vashu-testi-desc">' . $desc . '</p>
                                    </div>
                                </div>
                            ';
                        }
                        ?>
                    </div>

                </div>
            </div>
            </div>
        </section>




    </main>

    <?php include('components/footer.php') ?>

    <?php include('components/script.php') ?>
    <script>
        $('.contactactive').addClass('active');
    </script>
</body>

</html>