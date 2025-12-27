<?php
$heading_1 = get_sub_field('heading_1');
$heading_2 = get_sub_field('heading_2');
$description_1a = get_sub_field('description_1a');
$description_1b = get_sub_field('description_1b');
$description_2a = get_sub_field('description_2a');
$description_2b = get_sub_field('description_2b');
$image_1 = get_sub_field('image_1') ? get_sub_field('image_1') : '';
$image_2 = get_sub_field('image_2') ? get_sub_field('image_2') : '';

?>

<section class="section bg-light-100 section-height-3 border-0 mt-5 mb-0">
    <div class="container">

        <div class="row">
            <div class="col">

                <div class="row align-items-center pt-4 appear-animation" data-appear-animation="fadeInLeftShorter">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <img class="img-fluid scale-2 pe-5 pe-md-0 my-4" width="250" src="<?php echo esc_url($image_1['url']); ?>" alt="layout styles" />
                    </div>
                    <div class="col-md-8 ps-md-5">
                        <h2 class="font-weight-normal text-6 mb-3"><strong class="font-weight-extra-bold"><?php echo $heading_1; ?></strong></h2>
                        <p class="text-4"><?php echo $description_1a; ?></p>
                        <p><?php echo $description_1b; ?></p>
                    </div>
                </div>

                <hr class="solid my-5">

                <div class="row align-items-center pt-5 pb-3 appear-animation" data-appear-animation="fadeInRightShorter">
                    <div class="col-md-8 pe-md-5 mb-5 mb-md-0">
                        <h2 class="font-weight-normal text-6 mb-3"><strong class="font-weight-extra-bold"><?php echo $heading_2; ?></strong></h2>
                        <p class="text-4"><?php echo $description_2a; ?></p>
                        <p><?php echo $description_2b; ?></p>
                    </div>
                    <div class="col-md-4 px-5 px-md-3">
                        <img class="img-fluid scale-2 my-4" src="<?php echo esc_url($image_2['url']); ?>" alt="style switcher" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>