<?php

$contact_form = get_sub_field('contact_form');
$address = get_sub_field('address');
$phone = get_sub_field('phone');
$description = get_sub_field('description');

?>

<section class="component--contact-us-section">
    <div class="container" style="padding-top: 40px;">

        <div class="row py-4">
            <div class="col-lg-6">

                <?php echo $contact_form; ?>

            </div>
            <div class="col-lg-6">

                <div class="appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="800">
                    <h4 class="mt-2 mb-1">Our <strong>Office</strong></h4>
                    <ul class="list list-icons list-icons-style-2 mt-2">
                        <li><i class="fas fa-map-marker-alt top-6"></i> <strong class="text-dark"></strong> <a class="footer-link-hover" href="https://share.google/1EYtVGMTS9NPK18Uc" target="_blank"><?php echo $address; ?></a></li>
                        <li><i class="fas fa-envelope top-6"></i> <strong class="text-dark"></strong> invest@elevateim.com</li>
                        <li><i class="fas fa-phone top-6"></i> <strong class="text-dark"></strong> <?php echo $phone; ?></li>
                    </ul>
                </div>

                <div class="appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="950">
                    <h4 class="pt-5">Business <strong>Hours</strong></h4>
                    <ul class="list list-icons list-dark mt-2">
                        <li><i class="far fa-clock top-6"></i> By Appointment Only</li>
                    </ul>
                </div>

                <h4 class="pt-5">Get in <strong>Touch</strong></h4>
                <p class="lead mb-0 text-4"><?php echo $description; ?></p>

            </div>

        </div>

    </div>
</section>