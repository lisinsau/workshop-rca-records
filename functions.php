<?php

// ENQUEUE STYLES ET SCRIPTS
function rca_enqueue_styles() {
    wp_enqueue_style('blocksy-parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style( 'artists-css', get_stylesheet_directory_uri() . '/assets/css/artist.css' );
    wp_enqueue_style( 'card-event-css', get_stylesheet_directory_uri() . '/assets/css/card-event.css' );
    wp_enqueue_style( 'slider-css', get_stylesheet_directory_uri() . '/assets/css/slider.css' );
    wp_enqueue_style('blocksy-child-style', get_stylesheet_uri(), array('blocksy-parent-style'));
}
add_action('wp_enqueue_scripts', 'rca_enqueue_styles');

function theme_scripts() {
    if (is_front_page()) {
     wp_enqueue_script('slider', get_stylesheet_directory_uri() . '/assets/js/slider.js', array(), null, true);
    }
}
add_action('wp_enqueue_scripts', 'theme_scripts');

// MODIFICATION DU TITRE DES ARCHIVES D'EVENEMENTS
add_filter('get_the_archive_title', function ($title) {
    if (is_post_type_archive('tribe_events')) {
        return 'Évènements';
    }
    return $title;
});

// AFFICHAGE DE L'ARTISTE LIE SUR LA PAGE SINGLE EVENT
add_action('tribe_events_single_event_after_the_title', function() {
    $artist = get_field('artiste_lie');

    if ($artist) {
        $artist_link = get_permalink($artist->ID);
        $artist_thumb = get_the_post_thumbnail($artist->ID, 'thumbnail');

        echo '<div class="event-artist">';
        echo '<a href="' . esc_url($artist_link) . '">' . $artist_thumb . '</a>';
        echo '<p><a href="' . esc_url($artist_link) . '">' . esc_html($artist->post_title) . '</a></p>';
        echo '</div>';
    }

});


// INSCRIPTION
// Ajout des champs
add_action('register_form', function() {
    ?>
    <p>
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password">
    </p>

    <p>
        <label for="password_confirm">Confirmer le mot de passe</label>
        <input type="password" name="password_confirm" id="password_confirm">
    </p>
    <?php
});

// Validation
add_filter('registration_errors', function($errors, $sanitized_user_login, $user_email) {

    if (!isset($_POST['password']) || !isset($_POST['password_confirm'])) {
        $errors->add('password_error', 'Veuillez entrer un mot de passe.');
        return $errors;
    }

    if (empty($_POST['password']) || empty($_POST['password_confirm'])) {
        $errors->add('password_error', 'Veuillez entrer un mot de passe.');
    }

    if ($_POST['password'] !== $_POST['password_confirm']) {
        $errors->add('password_error', 'Les mots de passe ne correspondent pas.');
    }

    return $errors;

}, 10, 3);

// Sauvegarde
add_action('user_register', function($user_id) {
    if (!empty($_POST['password'])) {
        wp_set_password($_POST['password'], $user_id);
    }
});

// HEADER : BTN CONNEXION / MES EVENEMENTS
function custom_login_header_button() {
    echo '<div class="header-user-links">
    <div class="header-container">';
        if (is_user_logged_in()) {
            echo '<a href="' . home_url('/index.php/mes-evenements/') . '" class="btn-header">Mes évènements</a>';
        } else {
            echo '<a href="' . wp_login_url() . '" class="btn-header">Connexion</a>';
        }
    echo '</div></div>';
}
add_action('blocksy:header:before', 'custom_login_header_button');


// GESTION ACCES PAGE 'MES EVENEMENTS'
function restrict_mes_evenements_page() {
    if (is_page('mes-evenements') && !is_user_logged_in()) {
        wp_redirect(wp_login_url(get_permalink()));
        exit;
    }
}
add_action('template_redirect', 'restrict_mes_evenements_page');


// REDIRECTION APRES CONNEXION
function custom_login_redirect($redirect_to, $request, $user) {

    if (isset($user->roles) && is_array($user->roles)) {

        if (in_array('subscriber', $user->roles)) {
            return home_url('/index.php/mes-evenements');
        }

        if (in_array('administrator', $user->roles)) {
            return admin_url();
        }
    }

    return home_url();
}
add_filter('login_redirect', 'custom_login_redirect', 10, 3);

?>