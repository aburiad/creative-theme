<head>
    <meta name="description" content="Creative theme is use learning for themes">
    <?php wp_head(); ?>
</head>

<body <?php body_class();?>>

<?php
    do_action('creative_before_header');
?>
<header>
    <?php do_action('creative_header_layout');?>
</header>
<?php
    do_action('creative_after_header');
?>
