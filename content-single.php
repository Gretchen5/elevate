<?php
// content-single.php (article only)

$single_post_image = get_field('single_post_image') ? get_field('single_post_image') : '';
?>
<article <?php post_class('post post-large blog-single-post border-0 m-0 p-0'); ?>>

	<div class="post-image ms-0">

		<img src="<?php echo esc_url($single_post_image['url']); ?>" class="img-fluid img-thumbnail img-thumbnail-no-borders rounded-0" alt="<?php echo esc_attr($single_post_image['alt']); ?>" />

	</div>



	<?php
	$day   = get_the_date('d');
	$month = get_the_date('M');
	?>
	<div class="post-date ms-0">
		<span class="day"><?php echo esc_html($day); ?></span>
		<span class="month"><?php echo esc_html($month); ?></span>
	</div>

	<div class="post-content ms-0">

		<h2 class="font-weight-semi-bold">
			<a href="<?php echo esc_url(get_permalink()); ?>">
				<?php echo esc_html(get_the_title()); ?>
			</a>
		</h2>

		<div class="post-meta">
			<span>
				<i class="far fa-user"></i>
				<?php esc_html_e('By', 'your-textdomain'); ?>
				<a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
					<?php echo esc_html(get_the_author()); ?>
				</a>
			</span>
			<span>
				<i class="far fa-folder"></i>
				<?php
				$cats = get_the_category();
				if ($cats) {
					$links = array_map(function ($c) {
						return '<a href="' . esc_url(get_category_link($c->term_id)) . '">' . esc_html($c->name) . '</a>';
					}, $cats);
					echo wp_kses_post(implode(', ', $links));
				}
				?>
			</span>
			<span>
				<i class="far fa-comments"></i>
				<a href="<?php echo esc_url(get_comments_link()); ?>">
					<?php
					$cnt = get_comments_number();
					printf(esc_html(_n('%d Comment', '%d Comments', $cnt, 'your-textdomain')), (int) $cnt);
					?>
				</a>
			</span>
		</div>

		<?php
		// Main content (supports blocks)
		the_content();

		// Pagination inside a single post (if you use <!--nextpage-->)
		wp_link_pages([
			'before' => '<div class="page-links">',
			'after'  => '</div>',
		]);
		?>


	</div>
</article>