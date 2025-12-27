<?php

$heading = get_sub_field('heading');
$cta_button = get_sub_field('cta_button') ? get_sub_field('cta_button') : '';

?>

<section class="call-to-action call-to-action-default with-button-arrow content-align-center call-to-action-in-footer">
    <div class="container pb-5">
        <div class="row py-5">
            <?php if ($cta_button) : ?>
                <div class="col-md-9 col-lg-9">
                    <div class="call-to-action-content">
                        <h2 class="font-weight-normal text-6 mb-0"><?php echo $heading; ?></h2>

                    </div>
                </div>

                <div class="col-md-3 col-lg-3">
                    <div class="call-to-action-btn">
                        <a href="<?php echo esc_url($cta_button['url']); ?>" target="<?php echo esc_attr($cta_button['target']); ?>" class="btn btn-primary text-3 font-weight-semibold"><?php echo $cta_button['title']; ?></a><span class="arrow hlb d-none d-md-block" data-appear-animation="rotateInUpLeft" style="top: -40px; left: 70%;"></span>
                    </div>
                </div>
            <?php else : ?>
                <div class="col-12">
                    <div class="call-to-action-content">
                        <h2 class="font-weight-normal text-6 mb-0 text-center"><?php echo $heading; ?></h2>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>