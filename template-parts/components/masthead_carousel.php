<div class="mb-0" style="height: 800px;">
    <div class="owl-stage-outer h-100">
        <div class="owl-stage h-100">
            <?php if (have_rows('carousel_repeater')) :
                while (have_rows('carousel_repeater')) :
                    the_row();
                    $heading = get_sub_field('heading');
                    $description = get_sub_field('description');
                    $cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';
                    $background_image = get_sub_field('background_image') ? 'background-image: url(' . get_sub_field('background_image') . ');' : '';
            ?>
                    <!-- Carousel Slide 1 -->
                    <div class="owl-item position-relative overlay overlay-show overlay-op-7 h-100" style="<?php echo esc_attr($background_image); ?> background-size: cover; background-position: center;">
                        <div class="container position-relative z-index-3 h-100">
                            <div class="row align-items-center align-items-md-end justify-content-center justify-content-md-start h-100">
                                <div class="home-masthead-content col-sm-10 col-lg-6 offset-lg-6 text-center text-md-start ps-md-5 pb-4 pb-xl-5 pt-5 mt-5 mt-md-0">
                                    <h1 class="text-color-light tracking-wide font-weight-bold text-7 mb-3 appear-animation lh-1-2" data-appear-animation="fadeInLeftShorterPlus" data-appear-animation-delay="500" data-appear-animation-duration="500ms" data-plugin-options="{'minWindowWidth': 0}"><?php echo $heading; ?></h1>
                                    <p class="text-white font-weight-normal mb-4 appear-animation" data-appear-animation="fadeInLeftShorterPlus" data-appear-animation-delay="600" data-appear-animation-duration="600ms" data-plugin-options="{'minWindowWidth': 0}"><?php echo $description; ?></p>
                                    <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-dark btn-modern font-weight-bold text-2 py-3 px-5 mt-2 mb-2 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="500" data-plugin-options="{'minWindowWidth': 0}" target="<?php echo esc_attr($cta_button['target']); ?>"><?php echo $cta_button['title']; ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="position-absolute bottom-0 right-0 w-50pct z-index-2 appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="300" data-plugin-options="{'minWindowWidth': 0}">
                            <div class="d-none d-lg-block bg-primary opacity-9" data-dynamic-height="['450px','450px','450px','450px','450px']" style="height: 450px;"></div>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
    <!-- <div class="owl-nav ps-md-5 ms-md-5">
        <button type="button" role="presentation" class="owl-prev ms-md-4"></button>
        <button type="button" role="presentation" class="owl-next" aria-label="Next"></button>
    </div> -->
</div>