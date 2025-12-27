<section class="section section-height-3 bg-light border border-bottom-0 m-0" style="background-image: url(<?php echo get_template_directory_uri(); ?>/_assets/img/patterns/tiling.png); background-repeat: repeat;">
    <div class="container">
        <div class="row featured-boxes featured-boxes-style-4">
            <?php if (have_rows('card_repeater')): ?>
                <?php while (have_rows('card_repeater')): the_row();
                    $icon = get_sub_field('icon');
                    $heading = get_sub_field('heading');
                    $description = get_sub_field('description');
                    $animation_delay = get_sub_field('animation_delay');

                ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="featured-box featured-box-primary featured-box-effect-4 appear-animation" <?php echo get_sub_field('animation_delay'); ?>>
                            <div class="box-content px-4">
                                <i class="icon-featured <?php echo $icon; ?> text-12"></i>
                                <h4 class="font-weight-bold text-color-dark pb-1 mb-2"><?php echo $heading; ?></h4>
                                <p class="mb-0"><?php echo $description; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</section>