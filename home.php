<?php
get_header();
?>
<div class="creative-page-container">
    <h1>Blog Page</h1>
    <?php
     get_template_part('template-parts/content',get_post_type()
        );
    ?>
</div>

<?php

get_footer();