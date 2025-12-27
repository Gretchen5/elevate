<?php

$heading = get_sub_field('heading');
$subheading = get_sub_field('subheading');

?>

<section class="component--simple-masthead bg-light-100 pt-150 pb-4">
    <div class="container py-3">
        <div class="row justify-content-center text-center">
            <div class="col-8 px-0">
                <h1 class="text-9 font-weight-bold mb-0"><?php echo $heading; ?></h1>
                <p class="lead pt-3"><?php echo $subheading; ?></p>
            </div>
        </div>
    </div>
</section>