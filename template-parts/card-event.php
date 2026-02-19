<article class="event-card">
    <a href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail('medium'); ?>
    </a>
    <p><?php echo tribe_get_start_date(); ?></p>
    <a href="<?php the_permalink(); ?>">
        <h2><?php the_title(); ?></h2>  
    </a>
</article>