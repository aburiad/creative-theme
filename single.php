<?php
get_header();
?>
<div class="creative-page-container">
    <h1 class="creative-single-title"><?php echo esc_html(get_the_title());?></h1>
    <div class="creative-single-desc">
        <?php echo wp_kses_post(get_the_content());?>
    </div>
    <div class="creative-single-thumb">
        <?php 
        if(has_post_thumbnail()){
            the_post_thumbnail('medium');
        }
        ?>
    </div>
</div>

<?php
get_footer();
?>