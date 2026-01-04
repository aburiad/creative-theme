<?php
get_header();
?>
<div class="creative-page-container">
    <h1>Category Archive</h1>
    <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
            </a>
            <br>
            <a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ) ); ?>">Posts by <?php the_author(); ?></a>
            <br>


        <?php endwhile; ?>
</div>

<?php

get_footer();