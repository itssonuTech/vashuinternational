<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="The golden leaf resort- Best resort in jamshedpur">
    <meta name="keywords" content="The Golden Leaf Resort is a popular located in Jamshedpur Jharkhand,  Book now for a premium stay and exceptional service">
    <title>The Golden Leaf Resort || Testimonial</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('../screen/link.php') ?>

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

    <?php include('../screen/nav.php') ?>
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

                        foreach ($testimonialData as $iteam) {
                            $name = $iteam['name'];
                            $degi = $iteam['degi'];
                            $rating = $iteam['rating'];
                            $desc = $iteam['desc'];
                            $img = $iteam['img'];

                            echo '
                                
                                    <div class="col-md-4 col-sm-6 col-xs-12 mb-3">
                                        <div class="single-testimonial">
                                            <div class="testi-author">
                                                <img src="' . SITE . $img . '" alt="' . $name . ' reviw">
                                                <div class="ta-info">
                                                    <h6>' . $name . '</h6>
                                                    <span>' . $degi . '</span>

                                                </div>
                                            </div>
                                            <div class="review-icon">
                                                <img src="' . SITE . $rating . '" alt="img">
                                            </div>
                                            <p>' . $desc . '</p>

                                            <div class="qt-img">
                                                <img src="' . SITE . 'img/testimonial/qt-icon.png" alt="img">
                                            </div>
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

    <?php include('../screen/footer.php') ?>

    <?php include('../screen/script.php') ?>
    <script>
        $('.contactactive').addClass('active');
    </script>
</body>

</html>