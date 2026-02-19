<?php
    get_header();

    if (!is_user_logged_in()) {
        echo '<p>Vous devez être connecté pour voir vos évènements.</p>';
        wp_login_form();
        get_footer();
        return;
    }

    $user_id = get_current_user_id();

    $rsvps = get_posts([
        'post_type' => 'tribe_rsvp_attendees',
        'author' => $user_id,
        'posts_per_page' => -1
    ]);
    $event_ids = [];

    foreach ($rsvps as $rsvp) {
        $event_id = get_post_meta($rsvp->ID, '_tribe_rsvp_event', true);

        if ($event_id) {
            $event_ids[] = $event_id;
        }
    }
?>

<main class="rca-container">
    <h1>Mes évènements</h1>

 <?php
    if (!empty($event_ids)) {

    $events = new WP_Query([
        'post_type' => 'tribe_events',
        'post__in' => $event_ids
    ]);

    if ($events->have_posts()) :
        echo '<div class="events-grid">';

        while ($events->have_posts()) : $events->the_post();
            get_template_part('template-parts/card-event');
        endwhile;

        echo '</div>';

    else :
        echo '<p>Aucun évènement trouvé.</p>';
    endif;

    wp_reset_postdata();

    } else {
        echo '<p>Vous n\'êtes inscrit à aucun évènement.</p>
            <div class="wp-block-buttons">
                <div class="wp-block-button">
                    <a class="wp-block-button__link has-small-font-size has-text-align-center has-custom-font-size wp-element-button" href="/wordpress/events/liste/" style="border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:8px;padding-right:16px;padding-bottom:8px;padding-left:16px">Voir les évènements</a>
                </div>
            </div>';
    }

?>

</main>

<?php get_footer(); ?>