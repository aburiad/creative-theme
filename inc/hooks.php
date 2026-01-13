<?php
// attach logo
add_action('creative_theme_logo','creative_theme_logo_setup',10);
function creative_theme_logo_setup(){

    if(! get_theme_mod('creative_show_logo',true)){
        return;
    }

    ?>
    <div class="site-logo-wrapper">
        <?php apply_filters('creative_logo',the_custom_logo());?>
    </div>
    <?php
}

// attach menu
add_action('creative_theme_menu','creative_theme_menu_setup');
function creative_theme_menu_setup(){
    if(! get_theme_mod('creative_show_navigation',true)){
        return;
    }
    wp_nav_menu(
        [
            'theme_location'    => 'primary-menu',
            'container'         => 'nav',
            'container_class'   => 'primary-nav'
        ]
    );
}

// attach cta button text 
add_filter( 'cta-btn-text', 'creative_cta_button_text',10,1);
function creative_cta_button_text($text){
    if(!get_theme_mod('creative_show_btntext',false)){
        return '';
    }

    $text = get_theme_mod('creative_cta_text','Test');
    $button = "<a href='#' class='btn'>".$text."</a>";
    return $button;
}

// header layout 
add_action('creative_header_layout','creative_header_layout_render');
function creative_header_layout_render(){

    $header_layout = get_theme_mod( 'creative_header_layout_option', 'layout-1' );

    if($header_layout === 'layout-2'){
        do_action('creative_header_layout_two');
    }else{
        do_action('creative_header_layout_one');
    }
    
}

// header layout 1 
add_action('creative_header_layout_one','creative_header_layout_one_render');
function creative_header_layout_one_render(){
    ?>
    <div class="header-wrapper">
        <div class="header-logo">
            <?php 
                do_action('creative_theme_logo');
            ?>
        </div>
        <div class="header-menu">
            <?php
                do_action('creative_theme_menu');
            ?>
        </div>
        <div class="header-button">
            <?php echo apply_filters( 'cta-btn-text', '<a href="#" class="btn">Get Started</a>'); ?>
        </div>
    </div>
    <?php
}
// header layout 2
add_action('creative_header_layout_two','creative_header_layout_two_render');
function creative_header_layout_two_render(){
    ?>
    <div class="header-wrapper">
        <div class="header-logo">
            <?php 
                do_action('creative_theme_logo');
            ?>
        </div>
        <div class="header-menu">
            <?php
                do_action('creative_theme_menu');
            ?>
        </div>
    </div>
    <?php
}

// cpt register 
