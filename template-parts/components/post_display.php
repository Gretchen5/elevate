<section class="section section-background-half-primary-half-secondary section-no-border my-0">
    <div class="container">
        <div class="row">
            <div class="col">
                <?php

                $args = array(
                    'post_type'      => 'post',  // Only pull blog posts
                    'posts_per_page' => 3,       // Show 3 most recent posts
                    'orderby'        => 'date',  // Order by newest first
                    'order'          => 'DESC'
                );

                $category = get_field('post_category');
                if ($category) {
                    $args['tax_query'] = array(array(
                        'taxonomy' => 'category',
                        'field'    => 'term_id',
                        'terms'    => $category
                    ));
                }


                $recent_posts = new WP_Query($args);


                if ($recent_posts->have_posts()) : ?>

                    <div class="row text-center d-flex align-items-stretch">

                        <?php while ($recent_posts->have_posts()) : $recent_posts->the_post();

                            $excerpt = get_the_content();
                            $trimmed_excerpt = wp_trim_words($excerpt, 10, '...'); // Trim based on word count
                            $char_limit = 70; // Define the desired character length

                            if (strlen($trimmed_excerpt) > $char_limit) {
                                $trimmed_excerpt = substr($trimmed_excerpt, 0, $char_limit) . '...'; // Trimming by character length
                            }
                        ?>
                            <div class="col-md-4">
                                <div class="card bg-color-light border-0 py-3 h-100">
                                    <div class="card-body px-5 py-5">
                                        <h4 class="font-weight-semibold text-5 line-height-3 ls-0 mb-3"><a href="<?php the_permalink(); ?>" class="text-dark text-color-hover-primary text-decoration-none"><?php echo get_the_title(); ?></a></h4>
                                        <p class="mb-4"><?php echo $trimmed_excerpt; ?></p>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <img src="img/team/team-1.jpg" class="img-fluid rounded-circle me-2" width="25" alt="" />
                                            <strong class="text-color-dark text-2">by <?php the_author(); ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>
                    </div>
                <?php else : ?>
                    <p>No posts available.</p>
                <?php endif;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </div>
</section>