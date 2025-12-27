<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');

?>


<div class="component--content-block container py-3 my-5">
    <div class="row justify-content-center appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
        <div class="col">
            <?php if ($heading) : ?>
                <h2 class="text-10 font-weight-normal text-color-dark mb-4 line-height-4"><?php echo $heading; ?></h2>
            <?php endif; ?>
            <?php if ($description) : ?>
                <div class="col-md-10 col-lg-11 d-flex align-items-center justify-content-center justify-content-lg-start line-height-9">
                    <p class="opacity-9 ps-lg-2 pe-lg-4 mb-0 fs-24 text-black lh-2 text-center"><?php echo $description; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>