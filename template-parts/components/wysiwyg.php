<?php

$content = get_sub_field('content');
$social_media_repeater = get_sub_field('social_media_repeater') ? get_sub_field('social_media_repeater') : '';

?>

<section class="component--wysiwyg container pt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="overflow-hidden">
                    <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                        <?php echo $content; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if ($social_media_repeater) : ?>
            <div class="col-sm-6 my-4 my-lg-0">
                <p class="text-uppercase text-1 me-3 text-dark font-weight-medium mb-1">follow us</p>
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
        <?php endif; ?>
    </div>
</section>