<?php

$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
$subheading = get_sub_field('subheading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
$image = get_sub_field('image') ? get_sub_field('image') : '';

?>

<div class="container pt-5">

    <div class="row pt-4 mb-2">
        <div class="col-md-7 order-2 pb-3">
            <div class="overflow-hidden">
                <h2 class="text-color-dark font-weight-bold text-8 mb-2 pt-0 mt-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="300"><?php echo $title; ?></h2>
            </div>
            <div class="overflow-hidden mb-3">
                <p class="font-weight-bold text-primary text-uppercase mb-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="500"><?php echo $subtitle; ?></p>
            </div>
            <p class="lead appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="700"><?php echo $subheading; ?></p>
            <p class="pb-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="800"><?php echo $description; ?></p>
            <hr class="solid my-4 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="900">
        </div>
        <div class="col-md-5 order-md-2 mb-4 mb-lg-0 appear-animation" data-appear-animation="fadeInRightShorter">
            <img src="<?php echo esc_url($image['url']); ?>" class="img-fluid mb-2" alt="<?php echo esc_attr($image['alt']); ?>">
            <div class="col-sm-6 my-4 my-lg-0">
                <p class="text-uppercase text-1 me-3 text-dark font-weight-medium mb-1">follow me</p>
                <ul class="social-icons">
                    <?php if (have_rows('social_media_repeater')) :
                        while (have_rows('social_media_repeater')) : the_row();
                            $social_media_class = get_sub_field('social_media_class');
                            $social_link = get_sub_field('social_link') ? get_sub_field('social_link') : '';
                            $social_icon = get_sub_field('social_icon') ? get_sub_field('social_icon') : '';
                    ?>
                            <li class="social-icons-<?php echo $social_media_class; ?>"><a href="<?php echo esc_url($social_link['url']); ?>" target="_blank" title="<?php echo esc_attr($social_link['title']); ?>"><i class="fab fa-<?php echo $social_icon; ?>"></i></a></li>
                    <?php endwhile;
                    endif; ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="row align-items-center appear-animation pb-5" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="1000">
        <div class="col-12 text-center">
            <a href="<?php echo esc_url($cta_button['url']); ?>" target="<?php echo esc_attr($cta_button['target']); ?>" class="btn btn-modern btn-primary mt-3"><?php echo $cta_button['title']; ?></a>
            <!-- <a href="#" class="btn btn-modern btn-primary mt-3">Hire Me</a> -->
        </div>

    </div>
</div>