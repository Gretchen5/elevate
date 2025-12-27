<?php

/**
 * Enqueue styles and scripts
 *
 * @package elevate
 */

if (! function_exists('elevate_enqueue_assets')) {
    /**
     * Enqueue theme styles and scripts
     *
     * @return void
     */
    function elevate_enqueue_assets()
    {


        // Vendor styles (depend on base theme styles)


        wp_enqueue_style(
            'fontawesome',
            get_template_directory_uri() . '/assets/vendor-theme/vendor/fontawesome-free/css/all.min.css',
            ['theme-base'],
            null
        );

        wp_enqueue_style(
            'animate',
            get_template_directory_uri() . '/assets/vendor-theme/vendor/animate/animate.compat.css',
            ['theme-base'],
            null
        );

        wp_enqueue_style(
            'simple-line-icons',
            get_template_directory_uri() . '/assets/vendor-theme/vendor/simple-line-icons/css/simple-line-icons.min.css',
            ['theme-base'],
            null
        );

        wp_enqueue_style(
            'owl-carousel',
            get_template_directory_uri() . '/assets/vendor-theme/vendor/owl.carousel/assets/owl.carousel.css',
            ['theme-base'],
            null
        );

        wp_enqueue_style(
            'owl-carousel-min',
            get_template_directory_uri() . '/assets/vendor-theme/vendor/owl.carousel/assets/owl.theme.default.min.css',
            ['theme-base'],
            null
        );


        wp_enqueue_style(
            'magnific-popup',
            get_template_directory_uri() . '/assets/vendor-theme/vendor/magnific-popup/magnific-popup.min.css',
            ['theme-base'],
            null
        );

        wp_enqueue_style(
            'theme-base',
            get_template_directory_uri() . '/assets/vendor-theme/css/theme.css',
            ['theme-blog', 'theme-elements'],
            null
        );

        wp_enqueue_style(
            'theme-elements',
            get_template_directory_uri() . '/assets/vendor-theme/css/theme-elements.css',
            [],
            null
        );

        // Base styles first (no dependencies)
        wp_enqueue_style(
            'theme-blog',
            get_template_directory_uri() . '/assets/vendor-theme/css/theme-blog.css',
            [],
            null
        );

        // Additional styles
        wp_enqueue_style(
            'theme-shop',
            get_template_directory_uri() . '/assets/vendor-theme/css/theme-shop.css',
            ['theme-base'],
            null
        );

        // Skin styles (load last)
        wp_enqueue_style(
            'corporate-16',
            get_template_directory_uri() . '/assets/vendor-theme/skins/skin-corporate-16.css',
            ['theme-base'],
            null
        );



        // JavaScript files
        wp_enqueue_script('jquery');

        // 1) Vendor bundle (has Owl, etc.)
        wp_enqueue_script(
            'vendor-plugins',
            get_template_directory_uri() . '/assets/vendor-theme/vendor/plugins/js/plugins.min.js',
            array('jquery'),
            null,
            true
        );

        // 2) Theme core
        wp_enqueue_script(
            'theme-js',
            get_template_directory_uri() . '/assets/vendor-theme/js/theme.js',
            array('vendor-plugins'),
            null,
            true
        );

        // 3) Your overrides (same position as HTML demo)
        wp_enqueue_script(
            'custom',
            get_template_directory_uri() . '/assets/vendor-theme/js/custom.js',
            array('theme-js'),
            null,
            true
        );

        // 4) Theme initialization (MUST come after custom)
        wp_enqueue_script(
            'theme-init',
            get_template_directory_uri() . '/assets/vendor-theme/js/theme.init.js',
            array('custom'),
            null,
            true
        );
    }
}

// Hook the function - THIS MUST BE OUTSIDE the function definition
add_action('wp_enqueue_scripts', 'elevate_enqueue_assets');
