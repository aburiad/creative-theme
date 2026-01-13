<?php
// register assets
add_action('wp_enqueue_scripts','assets_register',5);
function assets_register(){
    wp_register_style( 'creative-base-css', get_theme_file_uri('assets/css/creative-base.css'), wp_get_theme()->get('Version'),'all' );
    wp_register_style( 'header-layout-1', get_theme_file_uri('assets/css/header-layout-1.css'), wp_get_theme()->get('Version'),'all' );
    wp_register_style( 'header-layout-2', get_theme_file_uri('assets/css/header-layout-2.css'), wp_get_theme()->get('Version'),'all' );
    wp_register_script( 'header-js', get_theme_file_uri('assets/js/header.js'), [],true );

}
add_action('wp_enqueue_scripts','creative_enqueue_assets',10);
function creative_enqueue_assets(){
    // get header layout 
    $header_layout = get_theme_mod('creative_header_layout_option','layout-1');

    // base css 
    wp_enqueue_style('creative-base-css');

    // condition based load 
    if($header_layout === 'layout-1'){
        wp_enqueue_style('header-layout-1');
    }else if($header_layout === 'layout-2'){
        wp_enqueue_style('header-layout-2');
    }

    if($header_layout){
        wp_enqueue_script('header-js');
    }

    wp_localize_script(
        'header-js',
        'creativeData',
        [
            'rest_url' => rest_url( 'creative/v1/theme-settings' ),
            'nonce'    => wp_create_nonce( 'wp_rest' ),
        ]
    );


    // dynamic css 
    $dynamic_css = creative_dynamic_css();

    if(!empty($dynamic_css)){
        wp_add_inline_style( 'header-style', $dynamic_css );
    }
}