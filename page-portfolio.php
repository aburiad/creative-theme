<?php
/* 
Template Name: Portfolio
*/
$args = array(
    'post_type'      => 'portfolio',
    'posts_per_page' => -1,
);

$query = new WP_Query( $args );

if ( $query->have_posts() ) :
    while ( $query->have_posts() ) :
        $query->the_post();
        ?>
        
        <div class="portfolio-item">

            <!-- Featured Image -->
            <div class="portfolio-thumb">
                <?php
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'medium' );
                }
                ?>
            </div>

            <!-- Title -->
            <h3 class="portfolio-title">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>

            <!-- Description -->
            <div class="portfolio-desc">
                <?php the_excerpt(); ?>
            </div>

        </div>

        <?php
    endwhile;
    wp_reset_postdata();
endif;