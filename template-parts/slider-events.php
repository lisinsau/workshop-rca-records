<?php
    //Récupération des 5 évènements à venir les plus récents
    $today = date('Y-m-d H:i:s');

    $events = new WP_Query([
        'post_type' => 'tribe_events',
        'posts_per_page' => 5,
        'meta_query' => [
            [
                'key' => '_EventEndDate',
                'value' => $today,
                'compare' => '>=',
                'type' => 'DATETIME'
            ]
        ],
        'meta_key' => '_EventStartDate',
        'orderby' => 'meta_value',
        'order' => 'ASC',
    ]);
?>

<section class="hero-slider">
    <div class="slider-container">

        <?php if ($events->have_posts()) : while ($events->have_posts()) : $events->the_post(); ?>

                <div class="slide">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php endif; ?>

                    <div class="slide-content">
                        <h2><?php the_title(); ?></h2>
                        <div class="wp-block-buttons">
                            <div class="wp-block-button">
                                <a class="wp-block-button__link has-small-font-size has-text-align-center has-custom-font-size wp-element-button" href="<?php the_permalink(); ?>" style="border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:8px;padding-right:16px;padding-bottom:8px;padding-left:16px">Voir l'évènement</a>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

        <?php else : ?>
            <p>Aucun événement pour le moment...</p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>
    <div class="slider-dots"></div>
</section>