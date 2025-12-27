<?php
$background_image = get_sub_field('background_image');
$heading = get_sub_field('heading');
$description = get_sub_field('description');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
?>

<section class="parallax section section-text-light section-parallax section-center overlay overlay-show overlay-op-8 my-0" data-plugin-parallax data-plugin-options="{'speed': 1.5}" data-image-src="<?php echo $background_image; ?>">
    <div class="container my-5 py-5">
        <div class="row justify-content-center text-center">
            <div class="col-8 px-0">
                <h2 class="text-9 font-weight-bold mb-4 lh-1"><?php echo $heading; ?></h2>
                <p class="mb-5 line-height-9"><?php echo $description; ?></p>

                <a href="<?php echo esc_url($cta_button['url']); ?>" target="<?php echo esc_attr($cta_button['alt']); ?>" class="btn btn-light-2 btn-outline font-weight-semibold px-4 btn-py-2 text-2"><?php echo $cta_button['title']; ?><i class="fas fa-arrow-right ms-2 ps-3 text-3"></i></a>
            </div>
        </div>
    </div>
</section>