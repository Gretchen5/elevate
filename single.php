<?php

/**
 * The Template for displaying all single posts.
 */

get_header(); ?>
<?php

$heading = get_field('heading', 'option');
$subheading = get_field('subheading', 'option');
$about_us_sidebar = get_field('about_us_sidebar', 'option');
$facebook_link = get_field('facebook_link', 'option');

?>

<section class="component--simple-masthead bg-light-100 pt-150 pb-4">
	<div class="container py-3">
		<div class="row justify-content-center text-center">
			<div class="col-8 px-0">
				<h1 class="text-9 font-weight-bold mb-0"><?php echo $heading; ?></h1>
				<p class="lead"><?php echo $subheading; ?></p>
			</div>
		</div>
	</div>
</section>
<div class="container py-5">

	<div class="row">
		<div class="col-lg-3 order-lg-2">
			<aside class="sidebar">
				<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
					<div class="input-group mb-3 pb-1">
						<input
							class="form-control text-1"
							placeholder="Search..."
							name="s"
							id="s"
							type="text"
							value="<?php echo esc_attr(get_search_query()); ?>">
						<button type="submit" class="btn btn-primary text-1 p-2">
							<i class="fas fa-search m-2"></i>
						</button>
					</div>
					<input type="hidden" name="post_type" value="post"><!-- remove if you want pages included -->
				</form>

				<h5 class="font-weight-semi-bold pt-4">Categories</h5>
				<?php
				// Figure out current category context (for "active" class)
				$current = get_queried_object();
				$current_term_id = ($current instanceof WP_Term && $current->taxonomy === 'category') ? (int) $current->term_id : 0;

				// Get top-level categories
				$top_cats = get_terms([
					'taxonomy'   => 'category',
					'hide_empty' => true,
					'parent'     => 0,
				]);
				?>
				<ul class="nav nav-list flex-column mb-5">
					<?php if (! is_wp_error($top_cats) && $top_cats) : ?>
						<?php foreach ($top_cats as $cat) :
							$is_active = $current_term_id
								? ($current_term_id === (int) $cat->term_id || term_is_ancestor_of($cat->term_id, $current_term_id, 'category'))
								: false;

							$children = get_terms([
								'taxonomy'   => 'category',
								'hide_empty' => true,
								'parent'     => $cat->term_id,
							]);
						?>
							<li class="nav-item">
								<a class="nav-link<?php echo $is_active ? ' active' : ''; ?>" href="<?php echo esc_url(get_term_link($cat)); ?>">
									<?php echo esc_html($cat->name); ?> (<?php echo (int) $cat->count; ?>)
								</a>

								<?php if (! is_wp_error($children) && $children) : ?>
									<ul>
										<?php foreach ($children as $child) :
											$child_active = $current_term_id === (int) $child->term_id;
										?>
											<li class="nav-item">
												<a class="nav-link<?php echo $child_active ? ' active' : ''; ?>" href="<?php echo esc_url(get_term_link($child)); ?>">
													<?php echo esc_html($child->name); ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					<?php else : ?>
						<li class="nav-item"><span class="nav-link"><?php esc_html_e('No categories found.', 'your-textdomain'); ?></span></li>
					<?php endif; ?>
				</ul>

				<div class="tabs tabs-dark mb-4 pb-2">
					<ul class="nav nav-tabs">
						<li class="nav-item"><a class="nav-link show active text-1 font-weight-bold text-uppercase" href="#popularPosts" data-bs-toggle="tab">Popular</a></li>
						<li class="nav-item"><a class="nav-link text-1 font-weight-bold text-uppercase" href="#recentPosts" data-bs-toggle="tab">Recent</a></li>
					</ul>
					<div class="tab-content">
						<?php
						// Helper: tiny 50x50 fallback image if a post has no thumbnail.
						$fallback = get_template_directory_uri() . '/assets/img/placeholder-50x50.png'; // change path if needed

						// Query 3 most popular by comment count
						$popular_q = new WP_Query([
							'post_type'           => 'post',
							'posts_per_page'      => 3,
							'ignore_sticky_posts' => true,
							'orderby'             => 'comment_count',
							'order'               => 'DESC',
						]);
						?>
						<div class="tab-pane active" id="popularPosts">
							<ul class="simple-post-list">
								<?php if ($popular_q->have_posts()) : while ($popular_q->have_posts()) : $popular_q->the_post(); ?>
										<li>
											<div class="post-image">
												<div class="img-thumbnail img-thumbnail-no-borders d-block">
													<a href="<?php echo esc_url(get_permalink()); ?>">
														<?php
														if (has_post_thumbnail()) {
															// Use your theme’s 50x50 (or closest) size to preserve layout
															the_post_thumbnail([50, 50], ['width' => 50, 'height' => 50, 'alt' => esc_attr(get_the_title())]);
														} else {
															echo '<img src="' . esc_url($fallback) . '" width="50" height="50" alt="">';
														}
														?>
													</a>
												</div>
											</div>
											<div class="post-info">
												<a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a>
												<div class="post-meta">
													<?php echo esc_html(get_the_date('M j, Y')); ?>
												</div>
											</div>
										</li>
									<?php endwhile;
									wp_reset_postdata();
								else : ?>
									<li>
										<div class="post-info"><span><?php esc_html_e('No posts found.', 'your-textdomain'); ?></span></div>
									</li>
								<?php endif; ?>
							</ul>
						</div>

						<?php
						// Query 3 most recent
						$recent_q = new WP_Query([
							'post_type'           => 'post',
							'posts_per_page'      => 3,
							'ignore_sticky_posts' => true,
							'orderby'             => 'date',
							'order'               => 'DESC',
						]);
						?>
						<div class="tab-pane" id="recentPosts">
							<ul class="simple-post-list">
								<?php if ($recent_q->have_posts()) : while ($recent_q->have_posts()) : $recent_q->the_post(); ?>
										<li>
											<div class="post-image">
												<div class="img-thumbnail img-thumbnail-no-borders d-block">
													<a href="<?php echo esc_url(get_permalink()); ?>">
														<?php
														if (has_post_thumbnail()) {
															the_post_thumbnail([50, 50], ['width' => 50, 'height' => 50, 'alt' => esc_attr(get_the_title())]);
														} else {
															echo '<img src="' . esc_url($fallback) . '" width="50" height="50" alt="">';
														}
														?>
													</a>
												</div>
											</div>
											<div class="post-info">
												<a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html(get_the_title()); ?></a>
												<div class="post-meta">
													<?php echo esc_html(get_the_date('M j, Y')); ?>
												</div>
											</div>
										</li>
									<?php endwhile;
									wp_reset_postdata();
								else : ?>
									<li>
										<div class="post-info"><span><?php esc_html_e('No posts found.', 'your-textdomain'); ?></span></div>
									</li>
								<?php endif; ?>
							</ul>
						</div>
					</div>

				</div>
				<h5 class="font-weight-semi-bold pt-4">About Us</h5>
				<p><?php echo $about_us_sidebar; ?></p>
				<?php
				$tags = get_the_tags();
				if ($tags && ! is_wp_error($tags)) : ?>
					<h5 class="font-weight-semi-bold pt-4 mb-2">Tags</h5>
					<div class="mb-3 pb-1">
						<?php foreach ($tags as $tag) : ?>
							<a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
								<span class="badge badge-dark badge-sm rounded-pill text-uppercase px-2 py-1 me-1">
									<?php echo esc_html($tag->name); ?>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<h5 class="font-weight-semi-bold pt-4">Find us on Facebook</h5>
				<div class="fb-page" data-href="<?php echo $facebook_link['url']; ?>" data-small-header="true" data-adapt-container-width="true" data-hide-cover="true" data-show-facepile="true">
					<blockquote cite="<?php echo $facebook_link['url']; ?>" class="fb-xfbml-parse-ignore"><a href="<?php echo $facebook_link['url']; ?>" target="_blank">Elevate Investment Management</a></blockquote>
				</div>
			</aside>
		</div>
		<div class="col-lg-9 order-lg-1">
			<div class="blog-posts single-post">
				<?php
				if (have_posts()) :
					while (have_posts()) :
						the_post();

						get_template_part('content', 'single');



					endwhile;
				endif;

				wp_reset_postdata();

				?>

			</div>
		</div>
	</div>

</div>

<?php get_footer();
