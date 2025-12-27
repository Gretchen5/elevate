<?php

$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
$subheading = get_sub_field('subheading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
$image = get_sub_field('image') ? get_sub_field('image') : '';

?>

<div class="container pt-5">

    <div class="row py-4 mb-2">
        <div class="col-md-7 order-2">
            <div class="overflow-hidden">
                <h2 class="text-color-dark font-weight-bold text-12 mb-2 pt-0 mt-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="300"><?php echo $title; ?></h2>
            </div>
            <div class="overflow-hidden mb-3">
                <p class="font-weight-bold text-primary text-uppercase mb-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="500"><?php echo $subtitle; ?></p>
                <p><?php echo $subheading; ?></p>
            </div>
            <p class="lead appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="700"><?php echo $description; ?></p>
            <hr class="solid my-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="900">
            <div class="row align-items-center appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1000">
                <div class="col-lg-6">
                    <a href="<?php echo esc_url($cta_button['url']); ?>" target="<?php echo esc_attr($cta_button['target']); ?>" class="btn btn-modern btn-dark mt-3"><?php echo $cta_button['title']; ?></a>

                </div>
                <div class="col-sm-6 text-lg-end my-4 my-lg-0">
                    <strong class="text-uppercase text-1 me-3 text-dark">follow me</strong>
                    <ul class="social-icons float-lg-end">
                        <?php if (have_rows('social_media_repeater')) : ?>
                            <?php while (have_rows('social_media_repeater')) :
                                $class = get_sub_field('class');
                                $social_link = get_sub_field('social_link') ? get_sub_field('social_link') : '';
                                $social_icon = get_sub_field('social_icon') ? get_sub_field('social_icon') : '';

                                the_row(); ?>
                                <li class="social-icons-<?php echo esc_attr($class); ?>">
                                    <a href="<?php echo esc_url($social_link['url']); ?>" target="_blank" title="<?php echo esc_attr($social_link['title']); ?>" target="_blank">
                                        <i class="fab fa-<?php echo $social_icon; ?>"></i>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        <!-- <li class="social-icons-facebook"><a href="http://www.facebook.com/" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                        <li class="social-icons-x"><a href="http://www.x.com/" target="_blank" title="X"><i class="fab fa-x-twitter"></i></a></li>
                        <li class="social-icons-linkedin"><a href="http://www.linkedin.com/" target="_blank" title="Linkedin"><i class="fab fa-linkedin-in"></i></a></li> -->
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-5 order-md-2 mb-4 mb-lg-0 appear-animation" data-appear-animation="fadeInRightShorter">
            <img src="<?php echo esc_url($image['url']); ?>" class="img-fluid mb-2" alt="<?php echo esc_attr($image['alt']); ?>">
        </div>
    </div>
</div>