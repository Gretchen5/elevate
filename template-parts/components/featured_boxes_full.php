<section class="component--featured-boxes-full">
    <div class="container-fluid">
        <div class="row featured-boxes-full">
            <?php if (have_rows('card_repeater')): ?>
                <?php while (have_rows('card_repeater')): the_row();
                    $icon = get_sub_field('icon');
                    $heading = get_sub_field('heading');
                    $description = get_sub_field('description');
                    $background_color = get_sub_field('background_color');

                ?>
                    <div class="col-lg-3 featured-box-full <?php echo esc_attr($background_color); ?>">
                        <i class="<?php echo esc_attr($icon); ?>"></i>
                        <h4><?php echo $heading; ?></h4>
                        <p class="font-weight-light"><?php echo $description; ?></p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>

        </div>
    </div>
</section>