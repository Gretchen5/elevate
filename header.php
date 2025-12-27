<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<?php wp_head(); ?>

	<!-- Web Fonts  -->
	<link id="googleFonts" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800%7CShadows+Into+Light%7CPlayfair+Display:400&display=swap" rel="stylesheet" type="text/css">

	<!-- Vendor CSS -->
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/vendor/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/vendor/animate/animate.compat.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/vendor/simple-line-icons/css/simple-line-icons.min.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/vendor/owl.carousel/assets/owl.carousel.min.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/vendor/owl.carousel/assets/owl.theme.default.min.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/vendor/magnific-popup/magnific-popup.min.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/css/theme.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/css/theme-elements.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/css/theme-blog.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/css/theme-shop.css">
	<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/_assets/fontawesome/all.min.css">


	<!-- Skin CSS -->
	<link id="skinCSS" rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/css/skins/skin-corporate-16.css">

	<!-- Theme Custom CSS -->
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/_assets/css/custom.css">


</head>

<?php

$header_logo = get_field('header_logo', 'option');

?>


<body data-plugin-page-transition>
	<a href="#main" class="visually-hidden-focusable"><?php esc_html_e('Skip to main content', 'elevate'); ?></a>
	<div class="body">
		<header id="header" class="header-transparent header-semi-transparent header-effect-shrink" data-plugin-options="{'stickyEnabled': true, 'stickyEffect': 'shrink', 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': false, 'stickyChangeLogo': true, 'stickyStartAt': 30, 'stickyHeaderContainerHeight': 70}">
			<div class="header-body border-top-0 bg-dark box-shadow-none">
				<div class="header-container container">
					<div class="header-row">
						<div class="header-column">
							<div class="header-row">
								<div class="header-logo">
									<a href="/">
										<img alt="Porto" width="182" height="40" src="<?php echo esc_url($header_logo['url']); ?>" alt="Elevate Logo">
									</a>
								</div>
							</div>
						</div>
						<div class="header-column justify-content-end">
							<div class="header-row">
								<div class="header-nav header-nav-links header-nav-dropdowns-dark header-nav-light-text order-2 order-lg-1">
									<div class="header-nav-main header-nav-main-mobile-dark header-nav-main-square header-nav-main-font-md header-nav-main-dropdown-no-borders header-nav-main-effect-2 header-nav-main-sub-effect-1">
										<nav class="collapse">
											<?php
											wp_nav_menu([
												'theme_location' => 'main-menu',
												'container'      => '',
												'menu_id'        => 'mainNav',            // <ul id="mainNav">
												'menu_class'     => 'nav nav-pills',      // <ul class="nav nav-pills">
												'depth'          => 2,                    // supports one dropdown level
												'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
												'walker'         => new WP_Bootstrap_Navwalker(), // adds .dropdown, .dropdown-menu, .dropdown-item, etc.
											]);

											?>
										</nav>
									</div>
									<button class="btn header-btn-collapse-nav" data-bs-toggle="collapse" data-bs-target=".header-nav-main nav">
										<i class="fas fa-bars"></i>
									</button>
								</div>
								<!-- <div class="header-nav-features header-nav-features-light header-nav-features-no-border header-nav-features-lg-show-border order-1 order-lg-2">
									<div class="header-nav-feature header-nav-features-search d-inline-flex">
										<a href="#" class="header-nav-features-toggle text-decoration-none" data-focus="headerSearch" aria-label="Search"><i class="fas fa-search header-nav-top-icon"></i></a>
										<div class="header-nav-features-dropdown header-nav-features-dropdown-mobile-fixed" id="headerTopSearchDropdown">
											<form role="search" action="page-search-results.html" method="get">
												<div class="simple-search input-group">
													<input class="form-control text-1" id="headerSearch" name="q" type="search" value="" placeholder="Search...">
													<button class="btn" type="submit" aria-label="Search">
														<i class="fas fa-search header-nav-top-icon text-color-dark"></i>
													</button>
												</div>
											</form>
										</div>
									</div>
								</div> -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>

		<div role="main" class="main">