<?php
/** Standalone Saunas section for Elementor. */
defined('ABSPATH') || exit;

add_shortcode('saunafab_saunas_hero', static function () {
    $titles = [
        'test-sauna-baril' => 'Sauna baril',
        'test-sauna-cube' => 'Sauna cube',
        'test-sauna-cube-coin-rond' => 'Sauna cube à coins ronds',
    ];
    $title = $titles[get_post_field('post_name', get_queried_object_id())] ?? '';
    // Use the homepage hero photo from the Media Library on WordPress.
    $image = defined('SAUNAFAB_LOCAL_PREVIEW') && SAUNAFAB_LOCAL_PREVIEW
        ? '/snippets-wordpress/images/sauna-square-edited.png'
        : home_url('/wp-content/uploads/2026/10/sauna-square-edited.png');
    ob_start();
    ?>
    <section class="sf-section-block sf-saunas sf-saunas--hero sf-saunas--dark" aria-label="<?php echo esc_attr($title ?: 'Saunas extérieurs SaunaFab'); ?>">
        <img class="sf-saunas__cover" src="<?php echo esc_url($image); ?>" alt="" fetchpriority="high">
        <div class="sf-width sf-saunas__hero-copy">
            <p class="sf-kicker sf-kicker-light">Fabriqués au Québec</p>
            <?php if ($title) : ?>
                <h1><?php echo esc_html($title); ?></h1>
            <?php else : ?>
                <h1>Saunas extérieurs<br><em>en cèdre.</em></h1>
                <p>Baril ou cube, trouvez un sauna qui convient à votre espace. Notre équipe vous accompagne du choix du modèle à l’installation.</p>
            <?php endif; ?>
            <div class="sf-saunas__actions">
                <a class="sf-button sf-saunas__primary" href="#sf-saunas-modeles"><?php echo $title ? 'Découvrir le modèle' : 'Comparer les modèles'; ?> <span aria-hidden="true">↓</span></a>
                <a class="sf-button sf-button-outline" href="<?php echo esc_url(home_url('/elementor-2911/')); ?>">Parler à l’équipe</a>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
});
