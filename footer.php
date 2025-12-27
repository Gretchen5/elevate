</div>
<?php

$footer_logo = get_field('footer_logo', 'option');

?>
<footer id="footer" class="mt-0 bg-color-dark-grey border-0">
	<div class="container pt-4">
		<div class="row pt-5">
			<div class="col-6 col-lg-3 mb-5 mb-lg-0 me-lg-3">
				<a href="/">
					<img alt="Porto" width="100%" height="auto" src="<?php echo esc_url($footer_logo['url']); ?>" alt="Elevate Logo">
				</a>
			</div>
			<div class="col-md-6 col-lg-3 mb-5 mb-lg-0">
				<h5 class="text-5 text-transform-none font-weight-semibold text-color-white mb-4">Contact Info</h5>
				<h4 class="text-2 font-weight-bold mb-0 text-uppercase">Address</h4>
				<a class="footer-link-hover footer-link" href="https://share.google/1EYtVGMTS9NPK18Uc" target="_blank">
					<span class="m-0">Elevate Investment Management, LLC</span><br>
					<span class="m-0">16220 N Scottsdale Rd. Suite 300</span><br>
					<span class="m-0 lh-2">Scottsdale, AZ 85254</span>
				</a>
				<h4 class="text-2 pt-2 font-weight-bold mb-0 text-uppercase">Phone</h4>
				<p class="m-0">(480) 916-8620</p>
				<h4 class="text-2 pt-2 font-weight-bold mb-0 text-uppercase">Email</h4>
				<p class="m-0">invest@elevateim.com</p>
				<h4 class="text-2 pt-2 font-weight-bold mb-0 text-uppercase">Working Days/Hours</h4>
				<p class="m-0">By Appointment Only</p>
				<ul class="social-icons float-lg-start pt-3">
					<li class="social-icons-linkedin"><a class="bg-transparent" href="https://linkedin.com/company/elevateim/" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in  text-white"></i></a></li>
				</ul>
			</div>


			<div class="col-md-6 col-lg-2">
				<h5 class="text-5 text-transform-none font-weight-semibold text-white mb-4">Resources</h5>
				<?php
				wp_nav_menu([
					'theme_location' => 'footer-menu',
					'container'      => false,
					'menu_class'     => 'list list-icons list-icons-sm footer-menu-padding', // <ul class="list list-icons list-icons-sm">
					'depth'          => 1, // no dropdowns in footer
					'fallback_cb'    => false,
				]);
				?>

			</div>
			<div class="col-md-6 col-lg-2">
				<h5 class="text-5 text-transform-none font-weight-semibold text-white mb-4">Compliance</h5>
				<?php
				wp_nav_menu([
					'theme_location' => 'footer-compliance-menu',
					'container'      => false,
					'menu_class'     => 'list list-icons list-icons-sm footer-menu-padding', // <ul class="list list-icons list-icons-sm">
					'depth'          => 1, // no dropdowns in footer
					'fallback_cb'    => false,
				]);
				?>
			</div>
			<!-- <div class="col-md-6 col-lg-3">
				<h5 class="text-5 text-transform-none font-weight-semibold text-color-white mb-4">Recent News</h5>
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

					<ul class="list-unstyled mb-0">



						<?php while ($recent_posts->have_posts()) : $recent_posts->the_post();

							$excerpt = get_the_content();
							$trimmed_excerpt = wp_trim_words($excerpt, 10, '...'); // Trim based on word count
							$char_limit = 70; // Define the desired character length

							if (strlen($trimmed_excerpt) > $char_limit) {
								$trimmed_excerpt = substr($trimmed_excerpt, 0, $char_limit) . '...'; // Trimming by character length
							}
						?>

							<li class="mb-2 pb-1">
								<a href="#">
									<p class="text-3 text-color-hover-primary text-white mb-0"></i><strong class=" font-weight-regular"><?php echo get_the_title(); ?></strong></p>
									<p class="text-2 m-0 text-white"><?php echo get_the_date('F j, Y'); ?> in <?php the_category(', '); ?></p>
								</a>
							</li>

						<?php endwhile; ?>
					</ul>
				<?php else : ?>
					<p>No posts available.</p>
				<?php endif;
				wp_reset_postdata();
				?>

			</div> -->
		</div>
		<div class="footer-copyright bg-dark">
			<div class="container py-2">
				<div class="row pb-4">
					<div class="col mb-4 mb-lg-0 text-center text-white border-top border-color-primary w-50 mx-auto pt-4">
						<p class="text-white mt-0"><?php printf(esc_html__('&copy; %1$s %2$s.', ''), wp_date('Y'), get_bloginfo('name', 'display')); ?><br>All rights reserved.</p>
					</div>
				</div>
			</div>
		</div>
</footer>
</div>
<?php
wp_footer();
?>

<!-- Vendor -->
<script src="<?php echo get_template_directory_uri(); ?>/_assets/vendor/plugins/js/plugins.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/_assets/js/theme.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/_assets/js/custom.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/_assets/js/theme.init.js"></script>
<!-- this js file is for the contact page -->
<script src="<?php echo get_template_directory_uri(); ?>/_assets/js/views/view.contact.js"></script>

<script>
	document.addEventListener("DOMContentLoaded", function() {
		const trigger = document.querySelector(".open-login-modal");
		if (trigger) {
			trigger.addEventListener("click", function(e) {
				e.preventDefault();
				const modal = new bootstrap.Modal(document.getElementById("headerMenuModal"));
				modal.show();
			});
		}
	});
</script>


<!-- Modal -->
<?php
$modal_content = get_field('modal_content', 'option');
?>
<div class="modal fade" id="headerMenuModal" tabindex="-1" aria-labelledby="headerMenuModalLabel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-centered">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<?php echo $modal_content; ?>
			</div>

			<div class="modal-footer">
				<a class="btn btn-primary my-3" href="http://www.schwaballiance.com" target="_blank">Continue</a>
				<button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
			</div>

		</div>
	</div>
</div>


</body>

</html>