<?php

/**
 * The template for displaying content in the index.php template.
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post post-medium'); ?>>
	<div class="row mb-3">
		<div class="col-lg-5">
			<div class="post-image">
				<a href="<?php the_permalink(); ?>" title="<?php printf(esc_attr__('Permalink to %s', 'elevate'), the_title_attribute(array('echo' => false))); ?>" rel="bookmark">
					<?php
					if (has_post_thumbnail()) {
						echo '<div class="img-fluid img-thumbnail img-thumbnail-no-borders rounded-0">' . get_the_post_thumbnail(get_the_ID(), 'xlarge') . '</div>';
					}
					?>
				</a>
			</div>
		</div>
		<div class="col-lg-7">
			<div class="post-content">

				<h2 class="font-weight-semibold pt-4 pt-lg-0 text-5 line-height-4 mb-2">
					<a href="<?php the_permalink(); ?>" title="<?php printf(esc_attr__('Permalink to %s', 'elevate'), the_title_attribute(array('echo' => false))); ?>" rel="bookmark"><?php the_title(); ?></a>
				</h2>
				<p class="mb-0">
					<?php
					if (is_search() || is_home()) {
						// Index & search: always excerpt (auto-falls back to trimmed content if no manual excerpt)
						the_excerpt();
					} else {
						// Single post (and anywhere else): full content
						the_content();
						// (optional) if you use <!--nextpage--> in posts:
						// wp_link_pages(['before'=>'<div class="page-links">','after'=>'</div>']);
					}
					?>

				</p>
			</div>
		</div>
	</div>
	<?php
	if ('post' === get_post_type()) :

		$author_id   = get_the_author_meta('ID');
		$author_name = get_the_author_meta('display_name', $author_id);
		$author_url  = get_author_posts_url($author_id);
	?>
		<div class="row">
			<div class="col">
				<div class="post-meta">
					<span><i class="far fa-calendar-alt"></i><?php echo get_the_date('F j, Y'); ?></span>
					<span><i class="far fa-user"></i> By <a href="<?php esc_url($author_url); ?>"><?php echo $author_name; ?></a></span>

					<span>
						<i class="far fa-folder"></i>
						<?php
						$categories = get_the_category();
						if (! empty($categories)) {
							$cats = array();
							foreach ($categories as $cat) {
								$cats[] = '<a href="' . esc_url(get_category_link($cat->term_id)) . '">'
									. esc_html($cat->name) . '</a>';
							}
							echo implode(', ', $cats);
						}
						?>
					</span>

					<span>
						<i class="far fa-comments"></i>
						<?php
						$num_comments = get_comments_number();

						if (comments_open() && $num_comments >= 1) :
							// Match your badge/classes + title format
							$title = sprintf(
								_n('%s Comment', '%s Comments', $num_comments, 'elevate'),
								number_format_i18n($num_comments)
							);
							echo '<a href="' . esc_url(get_comments_link()) . '" class="badge badge-pill bg-secondary" title="' . esc_attr($title) . '">'
								. number_format_i18n($num_comments) . '</a>';

						elseif (comments_open() && 0 === (int) $num_comments) :
							// Optional: show a prompt when open but none yet
							echo '<a href="' . esc_url(get_comments_link()) . '">' . esc_html__('Leave a Comment', 'elevate') . '</a>';

						elseif (! comments_open() && $num_comments > 0) :
							// Closed but existing comments (don’t link if closed)
							echo '<span class="text-muted">' . sprintf(
								esc_html(_n('%s Comment', '%s Comments', $num_comments, 'elevate')),
								number_format_i18n($num_comments)
							) . '</span>';
						endif;
						?>
					</span>

					<span class="d-block d-sm-inline-block float-sm-end mt-3 mt-sm-0">
						<a href="<?php the_permalink(); ?>" class="btn btn-xs btn-light text-1 text-uppercase">Read More</a>
					</span>
				</div><!-- /.post-meta -->
			</div><!-- /.col -->
		</div><!-- /.row -->
	<?php
	endif;
	?>
</article><!-- /#post-<?php the_ID(); ?> -->