<?php

/**
 * The Template for displaying Category Archive pages.
 */

get_header();

if (have_posts()) :

?>

	<section class="component--simple-masthead bg-light-100 pt-150">
		<div class="container py-3">
			<div class="row justify-content-center text-center">
				<div class="col-8 px-0">
					<h1 class="page-title"><?php printf(esc_html__('Category Archives: %s', 'elevate'), single_cat_title('', false)); ?></h1>
					<?php
					$category_description = category_description();
					if (! empty($category_description)) :
						echo apply_filters('category_archive_meta', '<div class="category-archive-meta">' . $category_description . '</div>');
					endif;
					?>
				</div>
			</div>
		</div>
	</section>

<?php
	get_template_part('index', 'content');
else :
	// 404.
	get_template_part('content', 'none');
endif;

wp_reset_postdata(); // End of the loop.

get_footer();
