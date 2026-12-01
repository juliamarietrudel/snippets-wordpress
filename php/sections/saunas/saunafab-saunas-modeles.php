<?php
/** Standalone Saunas section for Elementor. */
defined('ABSPATH') || exit;

add_shortcode('saunafab_saunas_modeles', static function () {
    $models = [
        'test-sauna-baril' => ['Sauna baril', 'nos-saunas-baril-copie', 'sauna-baril-edited.png'],
        'test-sauna-cube' => ['Sauna cube', 'nos-saunas-cube-copie', 'sauna-cube-2-edited.png'],
        'test-sauna-cube-coin-rond' => ['Sauna cube à coins ronds', 'nos-saunas-cube-coin-rond-copie', ''],
    ];
    $page_slug = get_post_field('post_name', get_queried_object_id());
    if (isset($models[$page_slug])) {
        [$title, $product_slug, $fallback_photo] = $models[$page_slug];
        $product_path = '/product/' . $product_slug . '/';
        $local_preview = defined('SAUNAFAB_LOCAL_PREVIEW') && SAUNAFAB_LOCAL_PREVIEW;
        $product = $local_preview ? null : get_page_by_path($product_slug, OBJECT, 'product');
        $photo = $product && $product->post_status === 'publish'
            ? get_the_post_thumbnail_url($product->ID, 'large')
            : '';
        if (!$photo && $fallback_photo) {
            $photo = ($local_preview ? '/snippets-wordpress/images/' : home_url('/wp-content/uploads/2026/10/')) . $fallback_photo;
        }
        ob_start();
        ?>
        <section class="sf-section-block sf-saunas sf-saunas--light" id="sf-saunas-modeles" aria-labelledby="sf-sauna-info-title">
            <div class="sf-width sf-saunas__stack">
                <div class="sf-saunas__heading">
                    <p class="sf-kicker">Informations additionnelles</p>
                    <h2 class="sf-title" id="sf-sauna-info-title"><?php echo esc_html($title); ?></h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
                <?php if ($photo) : ?>
                    <div class="sf-saunas__model">
                        <img src="<?php echo esc_url($photo); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy" decoding="async">
                    </div>
                <?php endif; ?>
                <div class="sf-saunas__columns">
                    <article><h3>Dimensions et aménagement</h3><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p></article>
                    <article><h3>Matériaux et finitions</h3><p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p></article>
                    <article><h3>Options et configuration</h3><p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p></article>
                </div>
                <div class="sf-saunas__actions">
                    <a class="sf-button sf-button-blue" href="<?php echo esc_url(home_url($product_path)); ?>">Voir le prix et les options <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    $media_base = defined('SAUNAFAB_LOCAL_PREVIEW') && SAUNAFAB_LOCAL_PREVIEW
        ? '/snippets-wordpress/images/'
        : home_url('/wp-content/uploads/2026/10/');
    ob_start();
    ?>
    <section class="sf-section-block sf-saunas sf-saunas--light" id="sf-saunas-modeles" aria-label="Comparer les saunas">
        <div class="sf-width sf-saunas__stack">
            <div class="sf-saunas__heading">
                <p class="sf-kicker">Les modèles</p>
                <h2 class="sf-title">Trois formes de sauna</h2>
                <p>Comparez leur forme et leur aménagement avant d’explorer les options.</p>
            </div>
            <div class="sf-saunas__models">
                <article class="sf-saunas__model" id="sf-sauna-baril">
                    <img src="<?php echo esc_url($media_base . 'sauna-baril-edited.png'); ?>" alt="Sauna baril SaunaFab" loading="lazy">
                    <div class="sf-saunas__card-body">
                        <h3>Sauna baril</h3>
                        <p>Sa forme arrondie réduit le volume à chauffer. Son format compact facilite la livraison préassemblée lorsque l’accès le permet.</p>
                        <a class="sf-button sf-button-blue" href="<?php echo esc_url(home_url('/product/nos-saunas-baril-copie/')); ?>">Voir les saunas baril <span aria-hidden="true">→</span></a>
                    </div>
                </article>
                <article class="sf-saunas__model" id="sf-sauna-cube">
                    <img src="<?php echo esc_url($media_base . 'sauna-cube-2-edited.png'); ?>" alt="Sauna cube SaunaFab" loading="lazy">
                    <div class="sf-saunas__card-body">
                        <h3>Sauna cube</h3>
                        <p>Des lignes droites et un format compact. Ses deux hauteurs de banc permettent de choisir où s’asseoir selon la chaleur recherchée.</p>
                        <a class="sf-button sf-button-blue" href="<?php echo esc_url(home_url('/product/nos-saunas-cube-copie/')); ?>">Voir les saunas cube <span aria-hidden="true">→</span></a>
                    </div>
                </article>
                <article class="sf-saunas__model" id="sf-sauna-cube-coins-ronds">
                    <div class="sf-saunas__card-body">
                        <h3>Sauna cube à coins ronds</h3>
                        <p>La silhouette du cube avec des coins arrondis.</p>
                        <a class="sf-button sf-button-blue" href="<?php echo esc_url(home_url('/product/nos-saunas-cube-coin-rond-copie/')); ?>">Voir le modèle <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
});
