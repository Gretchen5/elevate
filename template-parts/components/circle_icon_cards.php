<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
$social_media_repeater = get_sub_field('social_media_repeater') ? get_sub_field('social_media_repeater') : '';
$card_repeater = get_sub_field('card_repeater') ? get_sub_field('card_repeater') : '';
?>

<section class="component--circle-icon-cards">
    <div class="container pb-1 pt-4">

        <div class="row pt-4">
            <div class="col">
                <div class="overflow-hidden mb-3">
                    <h2 class="font-weight-bold text-8 mb-0 appear-animation" data-appear-animation="maskUp">
                        <?php echo $heading; ?>
                    </h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10">
                <div class="overflow-hidden">
                    <p class="lead mb-0 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="200">
                        <?php echo $description; ?>
                    </p>
                </div>
            </div>

            <?php if ($cta_button): ?>
                <div class="col-lg-2 appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="500">
                    <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-primary mt-1" target="<?php echo esc_attr($cta_button['target']); ?>"><?php echo $cta_button['title']; ?></a>
                </div>
            <?php endif; ?>
        </div>

        <div class="row">
            <div class="col py-3">
                <hr class="solid mt-5 mb-2">
            </div>
        </div>
        <?php if ($card_repeater) : ?>
            <div class="row">
                <div class="featured-boxes featured-boxes-style-2">
                    <div class="row">
                        <?php if (have_rows('card_repeater')): ?>
                            <?php while (have_rows('card_repeater')): the_row();
                                $icon = get_sub_field('icon');
                                $heading = get_sub_field('heading');
                                $description = get_sub_field('description');
                                $animation_delay = get_sub_field('animation_delay');

                            ?>
                                <div class="col-md-6 col-lg-4 appear-animation" data-appear-animation="fadeInRightShorter" data-appear-animation-delay="<?php echo $animation_delay; ?>">
                                    <div class="featured-box featured-box-effect-4">
                                        <div class="box-content">
                                            <i class="icon-featured icons <?php echo esc_attr($icon); ?>"></i>
                                            <h4 class="font-weight-bold"><?php echo $heading; ?></h4>
                                            <p class="px-3"><?php echo $description; ?></p>
                                        </div>
                                    </div>
                                </div>

                            <?php endwhile; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>