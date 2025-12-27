<?php

/**
 * Sidebar Template with HTML Theme Styling
 */

if (is_active_sidebar('primary_widget_area') || is_archive() || is_single()) :
?>
	<div id="sidebar" class="col-md-4 order-md-first col-sm-12 order-sm-last">
		<aside class="sidebar">
			<?php
			// Primary widget area (includes search and other widgets)
			if (is_active_sidebar('primary_widget_area')) :
			?>
				<div id="widget-area" class="widget-area" role="complementary">
					<?php
					dynamic_sidebar('primary_widget_area');
					// Display styled categories widget if active
					if (is_active_sidebar('styled_categories')) :
						dynamic_sidebar('styled_categories');
					endif;

					// Display popular/recent posts widget if active  
					if (is_active_sidebar('popular_recent_posts')) :
						dynamic_sidebar('popular_recent_posts');
					endif;

					// Display about section widget if active
					if (is_active_sidebar('about_section')) :
						dynamic_sidebar('about_section');
					endif;

					if (current_user_can('manage_options')) :
					?>
						<span class="edit-link"><a href="<?php echo esc_url(admin_url('widgets.php')); ?>" class="badge bg-secondary"><?php esc_html_e('Edit', 'elevate'); ?></a></span>
					<?php
					endif;
					?>
				</div><!-- /.widget-area -->
			<?php
			endif;



			// Fallback: If custom widgets aren't set up, show basic versions
			if (!is_active_sidebar('styled_categories') && (is_archive() || is_single())) :
			?>
				<!-- Fallback Categories -->
				<h5 class="font-weight-semi-bold pt-4">Categories</h5>
				<ul class="nav nav-list flex-column mb-5">
					<?php
					$categories = get_categories(array('hide_empty' => true));
					foreach ($categories as $category) :
						$category_link = get_category_link($category->term_id);
						$post_count = $category->count;
						$current_class = (is_category() && $category->term_id == get_queried_object_id()) ? 'active' : '';
					?>
						<li class="nav-item">
							<a class="nav-link <?php echo $current_class; ?>" href="<?php echo esc_url($category_link); ?>">
								<?php echo esc_html($category->name); ?> (<?php echo $post_count; ?>)
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php
			endif;

			if (!is_active_sidebar('popular_recent_posts') && (is_archive() || is_single())) :
			?>
				<!-- Fallback Popular/Recent Posts -->
				<div class="tabs tabs-dark mb-4 pb-2">
					<ul class="nav nav-tabs">
						<li class="nav-item">
							<a class="nav-link show active text-1 font-weight-bold text-uppercase" href="#popularPosts" data-bs-toggle="tab">Popular</a>
						</li>
						<li class="nav-item">
							<a class="nav-link text-1 font-weight-bold text-uppercase" href="#recentPosts" data-bs-toggle="tab">Recent</a>
						</li>
					</ul>
					<div class="tab-content">
						<div class="tab-pane active" id="popularPosts">
							<ul class="simple-post-list">
								<?php
								$popular_posts = new WP_Query(array(
									'posts_per_page' => 3,
									'orderby' => 'comment_count',
									'order' => 'DESC'
								));

								if ($popular_posts->have_posts()) :
									while ($popular_posts->have_posts()) : $popular_posts->the_post();
								?>
										<li>
											<div class="post-image">
												<div class="img-thumbnail img-thumbnail-no-borders d-block">
													<a href="<?php the_permalink(); ?>">
														<?php if (has_post_thumbnail()) : ?>
															<?php the_post_thumbnail('thumbnail', array('width' => 50, 'height' => 50)); ?>
														<?php else : ?>
															<div class="default-thumbnail" style="width: 50px; height: 50px;">
																<?php echo substr(get_the_title(), 0, 2); ?>
															</div>
														<?php endif; ?>
													</a>
												</div>
											</div>
											<div class="post-info">
												<a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), 6); ?></a>
												<div class="post-meta">
													<?php echo get_the_date('M j, Y'); ?>
												</div>
											</div>
										</li>
								<?php
									endwhile;
								endif;
								wp_reset_postdata();
								?>
							</ul>
						</div>
						<div class="tab-pane" id="recentPosts">
							<ul class="simple-post-list">
								<?php
								$recent_posts = new WP_Query(array(
									'posts_per_page' => 3,
									'orderby' => 'date',
									'order' => 'DESC'
								));

								if ($recent_posts->have_posts()) :
									while ($recent_posts->have_posts()) : $recent_posts->the_post();
								?>
										<li>
											<div class="post-image">
												<div class="img-thumbnail img-thumbnail-no-borders d-block">
													<a href="<?php the_permalink(); ?>">
														<?php if (has_post_thumbnail()) : ?>
															<?php the_post_thumbnail('thumbnail', array('width' => 50, 'height' => 50)); ?>
														<?php else : ?>
															<div class="default-thumbnail" style="width: 50px; height: 50px;">
																<?php echo substr(get_the_title(), 0, 2); ?>
															</div>
														<?php endif; ?>
													</a>
												</div>
											</div>
											<div class="post-info">
												<a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), 6); ?></a>
												<div class="post-meta">
													<?php echo get_the_date('M j, Y'); ?>
												</div>
											</div>
										</li>
								<?php
									endwhile;
								endif;
								wp_reset_postdata();
								?>
							</ul>
						</div>
					</div>
				</div>
			<?php
			endif;

			if (!is_active_sidebar('about_section')) :
			?>
				<!-- Fallback About Section -->
				<h5 class="font-weight-semi-bold pt-4">About Us</h5>
				<p>
					<?php
					$about_text = get_theme_mod('sidebar_about_text', '');
					if (empty($about_text)) {
						$about_text = get_bloginfo('description');
					}
					if (empty($about_text)) {
						$about_text = 'Welcome to our website. Stay updated with our latest posts and discoveries. We share insights, stories, and knowledge on various topics that matter to our community.';
					}
					echo wp_kses_post($about_text);
					?>
				</p>
			<?php
			endif;
			?>
		</aside>
	</div><!-- /#sidebar -->
<?php
endif;
?>