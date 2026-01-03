<?php
add_action('customize_register','creative_customize_header');
function creative_customize_header($wp_customize){
    // header section 
    $wp_customize->add_section('creative_header_section',array(
        'title'     => 'Header Setting',
        'priority'  => 30,
    ));

    // creative theme show logo 
    $wp_customize->add_setting('creative_show_logo', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));

    $wp_customize->add_control('creative_show_logo', array(
        'label'   => 'Show Logo',
        'section' => 'creative_header_section',
        'type'    => 'checkbox',
    ));

    // creative theme show menu 
    $wp_customize->add_setting('creative_show_navigation',array(
        'default'               => true,
        'sanitize_callback'     => 'wp_validate_boolean'
    ));

    $wp_customize->add_control('creative_show_navigation',array(
        'label'         => 'Show Navigation',
        'section'       => 'creative_header_section',
        'type'          => 'checkbox'
    ));

    // cta button text 
    $wp_customize->add_setting('creative_show_btntext',array(
        'default'   => false,
        'sanitize_callback' => 'wp_validate_boolean'
    ));

    $wp_customize->add_control('creative_show_btntext',array(
        'label'     => 'Show CTA',
        'section'   => 'creative_header_section',
        'type'      => 'checkbox'
    ));

    $wp_customize->add_setting( 'creative_cta_text', array(
        'default'           => 'Get Started',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'creative_cta_text', array(
        'label'   => 'CTA Button Text',
        'section' => 'creative_header_section',
        'type'    => 'text',
    ) );

    // container width 
    $wp_customize->add_setting('site_width',array(
        'default'    => 1200,
        'sanitize_callback' => 'absint'
    ));

    $wp_customize->add_control('site_width',array(
        'label'     => 'Container Width',
        'section'   => 'creative_header_section',
        'type'      => 'number'
    ));

    // header background 
    $wp_customize->add_setting('creative_header_bg',array(
        'default'   => '#fff',
        'sanitize_callback' => 'sanitize_hex_color'
    ));

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'creative_header_bg',
            [
                'label'   => 'Header Background Color',
                'section' => 'creative_header_section',
            ]
        )
    );

    // header layout 
    $wp_customize->add_setting('creative_header_layout_option',array(
        'default'       => 'layout-1',
        'sanitize_callback'     => 'sanitize_text_field'
    ));

    $wp_customize->add_control('creative_header_layout_option',array(
        'label'     => 'Choose Header Layout',
        'section'   => 'creative_header_section',
        'type'      => 'select',
        'choices'   => [
            'layout-1'  => 'Header 1',
            'layout-2'  => 'Header 2    '
        ],
    ));


}