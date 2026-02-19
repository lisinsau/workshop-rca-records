<?php get_header(); ?>

<main class="rca-container">
    <?php while ( have_posts() ) : the_post(); ?>

        <article class="artist-detail">
            <header class="artist-hero">
                <div class="artist-image-wrapper">
                    <?php if (has_post_thumbnail()) : 
                        the_post_thumbnail('large', ['class' => 'artist-featured-img']); 
                    endif; ?>
                </div>
                <div class="artist-title-box">
                    <h1 class="artist-name"><?php the_title(); ?></h1>
                </div>
            </header>

            <div class="artist-grid">
                <section class="artist-bio">
                    <h2 class="section-title">Biographie</h2>
                    <div class="entry-content">
                        <?php echo get_field("description"); ?>
                    </div>
                </section>

                <aside class="artist-sidebar">
                    <h2 class="section-title">Évènements</h2>
                    <div class="event-ticker">
                        <?php
                        $artist_id = get_the_ID();
                        $today = date('Y-m-d H:i:s');
                        
                        //Récupérer les 5 derniers évènements à venir de l'artiste
                        $events = new WP_Query([
                            'post_type' => 'tribe_events',
                            'meta_query' => [
                                [
                                    'key'     => 'artiste_lie',
                                    'value'   => $artist_id,
                                    'compare' => '=',
                                ], 
                                [
                                    'key' => '_EventEndDate',
                                    'value' => $today,
                                    'compare' => '>=',
                                    'type' => 'DATETIME'
                                ]
                            ],
                            'posts_per_page' => 5,
                            'meta_key'       => '_EventStartDate',
                            'orderby'        => 'meta_value',
                            'order'          => 'ASC',
                        ]);

                        if ( $events->have_posts() ) :
                            while ( $events->have_posts() ) : $events->the_post();
                                $event_date = tribe_get_start_date(null, false, 'd M');
                                $event_year = tribe_get_start_date(null, false, 'Y');
                                ?>
                                <a href="<?php the_permalink(); ?>" class="event-row">
                                    <div class="event-date">
                                        <span class="day"><?php echo $event_date; ?></span>
                                        <span class="year"><?php echo $event_year; ?></span>
                                    </div>
                                    <div class="event-info">
                                        <span class="event-name"><?php the_title(); ?></span>
                                    </div>
                                </a>
                            <?php endwhile;
                            wp_reset_postdata();
                        else :
                            echo '<p class="no-events">Pas d\'évènements à venir</p>';
                        endif;
                        ?>
                    </div>
                </aside>
            </div>
        </article>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>