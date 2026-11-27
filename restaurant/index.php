<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="The VashuInternationalhotel- Best resort in jamshedpur">
    <meta name="keywords" content="VashuInternationalhotel is a popular  located in Jamshedpur Jharkhand,  Book now for a premium stay and exceptional service">
    <title>VashuInternationalhotel || Restaurant</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php 
    include('../screen/link.php');
    $restaurantCms = \Gl\Site\ContentFacade::restaurant();
    ?>
</head>

<body>
    <?php include('../screen/nav.php') ?>

    <main>

        <section class="breadcrumb-area d-flex align-items-center" style="background-image:url(<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($restaurantCms['bannerImg'] ?? '', SITE)) ?>);">
            <div class="banner-bottom-pattern"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="breadcrumb-wrap text-left">
                            <div class="breadcrumb-title">
                                <h2>Restaurant</h2>
                                <div class="breadcrumb-wrap">

                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?= SITE ?>">Home</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">Restaurant</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>



        <section class="bg-about bg-section" id="restaurent_about">
            <div class="container-fluid">
                <h1 class="container-h1"></h1>

                <div class="row pb-3">
                    <div class="col-sm-5">
                        <div class="hov-img">
                            <img src="<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($restaurantCms['aboutImg'] ?? '', SITE)) ?>" alt="VashuInternationalhotel resturant image">
                        </div>

                    </div>

                    <div class="col-sm-7">
                        <div class="row">
                            <div class="restaurant-history slideanim text-center">
                                <h3 class="section-heading"><?= htmlspecialchars($restaurantCms['mainHeading'] ?? 'The Woods !') ?></h3>
                                <p class="about-history first"><?= nl2br(htmlspecialchars($restaurantCms['storyText'] ?? '')) ?></p>
                                <a class="button secBg" href="<?= SITE . 'contact' ?>" >Contact us</a>
                                <div id="demo" class="collapse">
                                    <p class="about-history"> Thanks to Boulanger and his imitators, these soups moved from the category of remedy into the category of health food and ultimately into the category of ordinary food. Their existence was predicated on health, not gustatory, requirements.</p>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-4 col-sm-6 col-xs-12 mb-3">
                        <div class="hov-img">
                            <img src="<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($restaurantCms['feature1Img'] ?? '', SITE)) ?>" alt="VashuInternationalhotel resturant image" class="hov-img-bottom img-fluid">
                            <div class="hov-img-top hov-img-slideup">
                            </div>
                        </div>
                        <h5><?= htmlspecialchars($restaurantCms['feature1Title'] ?? 'Dining') ?></h5>
                        <p><?= htmlspecialchars($restaurantCms['feature1Desc'] ?? 'Step into our dining realm, where experience filled with flavor, laughter, and maybe just a pinch of silliness') ?></p>
                    </div>

                    <div class="col-md-4 col-sm-6 col-xs-12 mb-3">
                        <div class="hov-img">
                            <img src="<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($restaurantCms['feature2Img'] ?? '', SITE)) ?>" alt="VashuInternationalhotel bar image" class="hov-img-bottom img-fluid">
                            <div class="hov-img-top hov-img-slideup">
                            </div>
                        </div>
                        <h5><?= htmlspecialchars($restaurantCms['feature2Title'] ?? 'Bar & Lounge') ?></h5>
                        <p><?= htmlspecialchars($restaurantCms['feature2Desc'] ?? 'We take our drinks seriously, but not ourselves, Cheers to unforgettable nights at the "Golden Sips') ?></p>
                    </div>

                    <div class="col-md-4 col-sm-6 col-xs-12 mb-3">
                        <div class="hov-img">
                            <img src="<?= htmlspecialchars(\Gl\Site\ContentFacade::imageUrl($restaurantCms['feature3Img'] ?? '', SITE)) ?>" alt="VashuInternationalhotel resturant spcial drink image" class="hov-img-bottom img-fluid">
                            <div class="hov-img-top hov-img-slideup">
                            </div>
                        </div>
                        <h5><?= htmlspecialchars($restaurantCms['feature3Title'] ?? 'Cocktails & Light Fare') ?></h5>
                        <p><?= htmlspecialchars($restaurantCms['feature3Desc'] ?: 'Welcome to the land where the cocktails are as fabulous as the sunsets and the light fare is lighter than your vacation worrie') ?></p>
                    </div>

                </div>
            </div>
        </section>

        <section class="bg-menu bg-section mb-4" id="restaurent_menu">
            <div class="container-fluid">
                <h1 class="container-h1">Menu</h1>
                <div class="row">

                    <!-- Nav pills -->
                    <ul class="nav nav-pills" role="tablist">
                        <li class="nav-item">
                            <a class="rastaurantLink nav-link active" data-target="breakfast" href="#breakfast">Breakfast</a>
                        </li>
                        <li class="nav-item">
                            <a class="rastaurantLink nav-link" data-target="lunch" href="#lunch">Small Bites</a>
                        </li>
                        <li class="nav-item">
                            <a class="rastaurantLink nav-link" data-target="dinner" href="#dinner">Pizza</a>
                        </li>
                        <li class="nav-item">
                            <a class="rastaurantLink nav-link" data-target="dessert" href="#dessert">Dessert</a>
                        </li>
                        <li class="nav-item">
                            <a class="rastaurantLink nav-link" data-target="salads" href="#salads">Salads</a>
                        </li>
                        <li class="nav-item">
                            <a class="rastaurantLink nav-link" data-target="drinks" href="#drinks">Drinks</a>
                        </li>
                    </ul>


                   
                    <div class="tab-content slideanim">
                        <div id="breakfast" class="tab-pane fade show active">
                            <div class="row">
                                <div class="col-sm-7">
                                    <ul class="list-group">
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Baked Beans<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">Your Choice will be served on the bed of crisp toast, served with mash potato and saute vegetable</p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">The Joggers Choice<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">Fresh juice, low fat curd, sprouts, cut fruits bowl, cereals with hot and cold milk, boiled egg or egg yolk omelette with toast, tea and coffee</p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">American Breakfast<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">A perfect breakfast of fresh juice, morning bakeries, cut fruit bowls with preservatives, cboice of 2 eggs to order, bowl of cereals, tea/ coffee
                                            </p>
                                        </li>


                                    </ul>
                                    <ul style="padding: 20px 0;">
                                        <li><a class="button secBg" href="" data-bs-toggle="modal" data-bs-target="#menuReport" id="menubtn">Menu Card</a></li>
                                    </ul>
                                </div>

                                <div class="col-sm-5">
                                    <div class="right-cover">
                                        <h3>Breakfast</h3>
                                        <img src="https://vashuinternationalresorts.com/img/resturant/breakfast.jpg" class="menu-img img-fluid" alt=" hotel golden resort food image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="lunch" class="tab-pane fade">
                            <div class="row">
                                <div class="col-sm-7">
                                    <ul class="list-group">
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">French Fries<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">potatoes, olive oil, </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Potato Wafer<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">potatoes, olive oil, Maris Piper, flour, mayonnaise, </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Pop Corn<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"> olive oil, Chicken ,free-range eggs
                                            </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading"> Kathi Rolls<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">cloves of garlic, fresh basil, olive oil, plum tomatoes, skinless free-range chicken breasts, </p>
                                        </li>

                                    </ul>
                                    <ul style="padding: 20px 0;">
                                        <li><a class="button secBg" href="" data-bs-toggle="modal" data-bs-target="#menuReport">Menu Card</a></li>
                                    </ul>
                                </div>
                                <div class="col-sm-5">
                                    <div class="right-cover">
                                        <h3>Small Bites</h3>
                                        <img src="https://vashuinternationalresorts.com/img/resturant/lunch.jpg" class="menu-img img-fluid" alt=" hotel VashuInternationalhotel brekfast-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="dinner" class="tab-pane fade">
                            <div class="row">
                                <div class="col-sm-7">
                                    <ul class="list-group">
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Margherita<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">tomato,onion, olive oil, </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Roasted Veg<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"> tomato,onion, olive oil, Maris Piper, flour, olive oil,mayonnaise, </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Barbeque Chicken Pizza<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">tomato,onion, olive oil, Maris Piper, flour, olive oil,mayonnaise,chicken
                                            </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Chicken Kabab Pizza<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">onion, olive oil, Maris Piper, flour, olive oil,mayonnaise,chicken garlic,plum tomatoes,</p>
                                        </li>

                                    </ul>
                                    <ul style="padding: 20px 0;">
                                        <li><a class="button secBg" href="" data-bs-toggle="modal" data-bs-target="#menuReport">Menu Card</a></li>
                                    </ul>
                                </div>
                                <div class="col-sm-5">
                                    <div class="right-cover">
                                        <h3>PIzza</h3>
                                        <img src="https://vashuinternationalresorts.com/img/resturant/dinner.jpg" class="menu-img img-fluid" alt="hotel golden resort food image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="dessert" class="tab-pane fade">
                            <div class="row">
                                <div class="col-sm-7">
                                    <ul class="list-group">
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading"> Gulab Jamun<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"></p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Hot Chocolate Brownie<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"> brownies, homemade hot chocolate sauce, powdered sugar and vanilla ice cream</p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading"> Brownie Cake<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"> brownies, homemade hot chocolate sauce,
                                            </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading"> Apple Toffe<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"> apple ,sugar,ice</p>
                                        </li>

                                    </ul>
                                    <ul style="padding: 20px 0;">
                                        <li><a class="button secBg" href="" data-bs-toggle="modal" data-bs-target="#menuReport">Menu Card</a></li>
                                    </ul>
                                </div>
                                <div class="col-sm-5">
                                    <div class="right-cover">
                                        <h3>Dessert</h3>
                                        <img src="https://vashuinternationalresorts.com/img/resturant/dessert.jpg" class="menu-img img-fluid" alt=" hotel golden resort food image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="salads" class="tab-pane fade">
                            <div class="row">
                                <div class="col-sm-7">
                                    <ul class="list-group">
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Onion Salad<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"> onion, olive oil, solt</p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Kachumbar Salad<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">cucumbers, onions, unripe mangoes, lemon juice, and sometimes, chili peppers </p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Rusian Salad<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">potatoes, carrot, and eggs mixed with pickles, ham, and peas in a mayonnaise
                                            </p>
                                        </li>


                                    </ul>
                                    <ul style="padding: 20px 0;">
                                        <li><a class="button secBg" href="" data-bs-toggle="modal" data-bs-target="#menuReport">Menu Card</a></li>
                                    </ul>
                                </div>
                                <div class="col-sm-5">
                                    <div class="right-cover">
                                        <h3>Salads</h3>
                                        <img src="https://vashuinternationalresorts.com/img/resturant/salads.jpg" class="menu-img img-fluid" alt="hotel golden resort food image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="drinks" class="tab-pane fade">
                            <div class="row">
                                <div class="col-sm-7">
                                    <ul class="list-group">
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Tea<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">Green tea, Herbal tea, Black Tea, Ice Tea</p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Hot Cofee<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text"> hot cofee, cold cofee</p>
                                        </li>
                                        <li class="list-group-item">
                                            <h4 class="list-group-item-heading">Mango lassi<span class="badge pull-right"></span></h4>
                                            <p class="list-group-item-text">green cardamom pods , optional, ripe mangos, low-fat natural yoghurt, ice cubes, runny honey
                                            </p>
                                        </li>

                                    </ul>
                                    <ul style="padding: 20px 0;">
                                        <li><a class="button secBg" href="" data-bs-toggle="modal" data-bs-target="#menuReport">Menu Card</a></li>
                                    </ul>
                                </div>
                                <div class="col-sm-5">
                                    <div class="right-cover">
                                        <h3>Drink</h3>
                                        <img src="https://vashuinternationalresorts.com/img/resturant/hotel_spcial_drink.jpg" class="menu-img img-fluid" alt="VashuInternationalhotel special drink image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-service bg-section" id="restaurent_service">
            <div class="container-fluid text-center">
                <h1 class="container-h1">Service</h1>

                <div class="row service-round-3 slideanim">
                    <div class="col-sm-4 text-center round">
                        <div class="service-round b-party">
                            <i class="fa fa-4x fa fa-birthday-cake sr-icons"></i>
                        </div>
                        <h4>Birthday party</h4>
                        <p>For more information please contact us.</p>
                    </div>
                    <div class="col-sm-4 text-center round">
                        <div class="service-round wedding">
                            <i class="fa fa-4x fa fa-heart sr-icons"></i>
                        </div>
                        <h4>Wedding</h4>
                        <p>For more information please contact us</p>
                    </div>
                    <div class="col-sm-4 text-center round">
                        <div class="service-round b-dinner">
                            <i class="fa fa-4x fa fa-suitcase  sr-icons"></i>
                        </div>
                        <h4>Business dinner</h4>
                        <p>For more information please contact us.</p>
                    </div>
                </div>
                <a href="<?= SITE . 'contact' ?>" class="button secBg">Contact us</a>
            </div>
        </section>

        <section id="restaurent_gallery" class="bg-gallery no-padding mb-4">
            <div class="container-fluid">
                <hr class="hr-h3s">
                <div class="row no-gutter gallery slideanim">

                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/bar_outside_view.jpg" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/bar_outside_view.jpg" class="img-fluid " alt="hotel VashuInternationalhotel bar image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/bar-img.jpg" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/bar-img.jpg" class="img-fluid" alt="hotel VashuInternationalhotel bar image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/hotel_spcial_drink.jpg" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/hotel_spcial_drink.jpg" class="img-fluid" alt="hotel VashuInternationalhotel special drink image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/guest_image.jpg" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/guest_image.jpg" class="img-fluid" alt="hotel VashuInternationalhotel restaurant image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/cafe-area.jpg" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/cafe-area.jpg" class="img-fluid" alt="hotel VashuInternationalhotel  cafeteria image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/mocktail-drink.jpg" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/mocktail-drink.jpg" class="img-fluid" alt="hotel VashuInternationalhotel restaurant special drink image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/vashuinternational-restaurant.webp" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/vashuinternational-restaurant.webp" class="img-fluid" alt="hotel VashuInternationalhotel restaurant  image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/vashuinternational_restaurant.webp" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/vashuinternational_restaurant.webp" class="img-fluid" alt="hotel VashuInternationalhotel restaurant  image">
                        </a>
                    </div>
                    <div class="col-sm-4 portfolio-item">
                        <a href="https://vashuinternationalresorts.com/img/resturant/cafeArea-vashuinternational.webp" data-fancybox="restaurantImg" class="portfolio-link">
                            <div class="caption">
                                <div class="caption-content">
                                    <i class="fa fa-instagram fa-3x"></i>
                                </div>
                            </div>
                            <img src="https://vashuinternationalresorts.com/img/resturant/cafeArea-vashuinternational.webp" class="img-fluid" alt="hotel VashuInternationalhotel restaurant  image">
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal custom-modal fade" id="menuReport" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <embed src="https://vashuinternationalresorts.com/img/menu/food-menu.pdf" width="100%" height="550px" type="application/pdf">
                        <div class="modal-btn delete-action">
                            <div class="row">

                                <div class="col-6"><a href="javascript:void(0);" data-bs-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </main>

    <?php include('../screen/footer.php') ?>

    <?php include('../screen/script.php') ?>

    <script>
        $('.restaurantactive').addClass('active');

        $('[data-fancybox="restaurantImg"]').fancybox({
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

        $(function() {

            var nav = $('.navbar'),
                doc = $(document),
                win = $(window);

            win.scroll(function() {

                if (doc.scrollTop() > 80) {
                    nav.addClass('scrolled');
                } else {
                    nav.removeClass('scrolled');
                }

            });

            win.scroll();

        });


        $('.rastaurantLink').on('click', function(e) {
            e.preventDefault();
            var filterData = $(this).data('target');

            $('.rastaurantLink').removeClass('active');
            $('.tab-pane').removeClass('show').removeClass('active');

            $(this).addClass('active');
            $('#' + filterData).addClass('show').addClass('active');

        });
        
        var hashFragment = window.location.hash.substr(1);
        if(hashFragment == 'menubutton'){
             console.log(hashFragment);
             document.getElementById('menubtn').click();
        $()
        }
    </script>
</body>



</html>