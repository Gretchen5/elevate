<div class="container">
    <div class="row py-5 my-5">
        <div class="col">

            <div class="owl-carousel testimonial-carousel owl-theme mb-0" data-plugin-options="{'responsive': {'0': {'items': 1}, '476': {'items': 1}, '768': {'items': 1}, '992': {'items': 1}, '1200': {'items': 1}}, 'autoplay': true, 'autoplayTimeout': 3000, 'dots': true}">
                <?php if (have_rows('testimonial_carousel')) : ?>
                    <?php while (have_rows('testimonial_carousel')) : the_row();
                        $testimonial = get_sub_field('testimonial');
                        $referral_name = get_sub_field('referral_name');
                    ?>
                        <div class="text-center">
                            <p style="font-size: 20px; font-weight: 600;"><?php echo $testimonial; ?></p>
                            <p style="font-size: 14px;"><?php echo $referral_name; ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>