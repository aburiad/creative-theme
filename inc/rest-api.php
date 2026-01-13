<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register REST Routes
 */
add_action( 'rest_api_init', 'creative_register_rest_routes' );
function creative_register_rest_routes() {

    // GET settings
    register_rest_route(
        'creative/v1',
        '/theme-settings',
        array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => 'creative_get_theme_settings',
            'permission_callback' => '__return_true',
        )
    );

    // UPDATE settings
    register_rest_route(
        'creative/v1',
        '/theme-settings',
        array(
            'methods'             => WP_REST_Server::EDITABLE,
            'callback'            => 'creative_update_theme_settings',
            'permission_callback' => 'creative_rest_permission_check',
        )
    );
}

/**
 * Get Theme Settings (Customizer → REST)
 */
function creative_get_theme_settings() {
    return array(
        'creative_header_layout_option' => get_theme_mod(
            'creative_header_layout_option',
            'layout-1'
        ),
        'header_enabled' => (bool) get_theme_mod(
            'creative_header_enabled',
            true
        ),
    );
}

/**
 * Permission Check
 */
function creative_rest_permission_check() {
    return current_user_can( 'edit_theme_options' );
}

/**
 * Update Theme Settings (REST → Customizer)
 */
function creative_update_theme_settings( WP_REST_Request $request ) {

    // Receive values using Customizer ID
    $layout  = sanitize_text_field(
        $request->get_param( 'creative_header_layout_option' )
    );

    $enabled = (bool) $request->get_param( 'header_enabled' );

    // Validation
    if ( ! in_array( $layout, array( 'layout-1', 'layout-2' ), true ) ) {
        return new WP_Error(
            'invalid_layout',
            __( 'Invalid header layout', 'creative' ),
            array( 'status' => 400 )
        );
    }

    // Save to theme_mod (Customizer compatible)
    set_theme_mod( 'creative_header_layout_option', $layout );
    set_theme_mod( 'creative_header_enabled', $enabled );

    return array(
        'success' => true,
        'creative_header_layout_option' => $layout,
        'header_enabled' => $enabled,
    );
}
