<section id="contact" class="contact-area after-none contact-bg pt-20 pb-25 p-relative fix">
    <div class="container">

        <div class="row justify-content-center align-items-center">

            <div class="col-lg-4 order-1">

                <div class="contact-info">
                    <div class="single-cta pb-30 mb-30 wow fadeInUp animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <div class="f-cta-icon">
                            <i class="far fa-map"></i>
                        </div>
                        <h5>Address</h5>
                        <p><?php echo $address . '' . $address2 .' '. $city .' '. $state .' '. $country .' '.$pincode;?></p>
                    </div>
                    <div class="single-cta pb-30 mb-30 wow fadeInUp animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <div class="f-cta-icon">
                            <i class="far fa-envelope-open"></i>
                        </div>
                        <h5> Our Email </h5>
                        <p><a href="mailto:<?php echo $hotelEmailId;?>"><?php echo $hotelEmailId;?></a></p>
                    </div>
                    <div class="single-cta wow fadeInUp animated" data-animation="fadeInDown animated" data-delay=".2s">
                        <div class="f-cta-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h5>Call Us Support 24/7</h5>
                        <p> <a href="tel:<?php echo $hotelPhoneNum; ?>">+91 <?php echo $hotelPhoneNum; ?></a><br><a href="tel:<?php echo '+91'.$waNum; ?>"> <?php echo '+91'.$waNum; ?></a></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 order-2">
                <div class="contact-bg02">
                    <div class="section-title center-align mb-40 text-center wow fadeInDown animated" data-animation="fadeInDown" data-delay=".4s">
                        <h2>
                            Get In Touch
                        </h2>
                    </div>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14705.464838499962!2d86.2051766!3d22.8629266!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f5e162c5ca0ab1%3A0xd20007731b3db635!2sGolden%20Leaf%20Resort!5e0!3m2!1sen!2sin!4v1703331781096!5m2!1sen!2sin" width="600" height="450" style="border:0; transform: scale(1)!important;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

            </div>
        </div>

    </div>

</section>