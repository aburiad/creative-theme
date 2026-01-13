<?php
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 5,
    'post_status'    => 'publish'
);

$query = new WP_Query( $args );

if ( $query->have_posts() ) :
    while ( $query->have_posts() ) :
        $query->the_post();
        ?>
        
        <article class="post-item">

            <h2 class="post-title">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h2>

            <!-- Author Meta -->
            <div class="post-meta">
                <span class="post-author">
                    👤 <?php the_author_posts_link(); ?>
                </span>

                <span class="post-date">
                    📅 <?php echo get_the_date(); ?>
                </span>
                <span class="post-category">
                    🏷️ <?php the_category(', '); ?>
                </span>
            </div>

            <div class="post-excerpt">
                <?php the_excerpt(); ?>
            </div>

        </article>

        <?php
    endwhile;
else :
    get_template_part( 'template-parts/content', 'none' );
endif;

wp_reset_postdata();
?>
