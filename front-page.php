<?php get_header(); ?>

<main class="rca-container">
    <div class="section-hero">
        <img src="/wordpress/wp-content/uploads/2026/02/rca-logo.svg"/>
        <h2>Records. Culture. Art.</h2>
        <p>Retrouvez l'actualité de vos artistes préférés et participez en avant-première à leurs évènements.</p>
    </div>
    <div class="section-title">
        <h2>Évènements</h2>
        <div class="wp-block-buttons">
            <div class="wp-block-button">
                <a class="wp-block-button__link has-small-font-size has-text-align-center has-custom-font-size wp-element-button" href="/wordpress/events/liste/" style="border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:8px;padding-right:16px;padding-bottom:8px;padding-left:16px">Voir tout</a>
            </div>
        </div>
    </div>
    <?php get_template_part('template-parts/slider', 'events'); ?>

    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
            the_content();
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>
