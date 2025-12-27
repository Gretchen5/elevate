<?php

$heading = get_sub_field('heading');
$description = get_sub_field('description');

?>


<div class="component--featured-cards container py-75">
    <div class="overflow-hidden">
        <h2 class="text-color-dark font-weight-normal text-6 mb-0 appear-animation text-center" data-appear-animation="maskUp"><strong class="font-weight-extra-bold"><?php echo $heading; ?></strong></h2>
    </div>
    <div class="overflow-hidden mb-5">
        <p class="mb-0 appear-animation text-center" data-appear-animation="maskUp" data-appear-animation-delay="200"><?php echo $description; ?></p>
    </div>
    <div class="row gap-3 justify-content-center">
        <?php if (have_rows('card_repeater')): ?>
            <?php while (have_rows('card_repeater')): the_row();
                $card_description = get_sub_field('card_description');
            ?>
                <div class="col-sm-6 col-md-3 appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="200">
                    <div class="card border-0">
                        <div class="card-body p-0">
                            <p class="card-text text-black"><?php echo $card_description; ?></p>
                        </div>
                    </div>

                </div>
            <?php endwhile; ?>
        <?php endif; ?>

    </div>
</div>
</div>