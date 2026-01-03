<?php
function creative_dynamic_css() {
    $container_width = get_theme_mod( 'site_width', 1200 );
    $header_bg       = get_theme_mod( 'creative_header_bg', '#fff' );

    $css = '';

    // Container width
    if ( ! empty( $container_width ) ) {
        $css .= ".wp-theme-creative{max-width: {$container_width}px;}";
    }

    // Header background
    if ( ! empty( $header_bg ) ) {
        $css .= ".header-wrapper{background-color: {$header_bg};}";
    }

    return $css;
}
