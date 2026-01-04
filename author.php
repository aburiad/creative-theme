<?php
get_header();
?>
<div class="creative-page-container">
    <h1>Author Archive</h1>
    <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
            </a>
        <?php endwhile; ?>
</div>

<?php

get_footer();