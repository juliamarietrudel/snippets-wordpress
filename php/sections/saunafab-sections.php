<?php
/**
 * Independent SaunaFab sections. Enable this snippet once, then arrange its shortcodes in Elementor.
 * Load saunafab-variables.css and saunafab-sections.css for these sections.
 */
defined('ABSPATH') || exit;

add_shortcode('saunafab_hero', static function () {
    $hero_image = 'https://saunafab.ca/wp-content/uploads/2026/12/0880816C-B9FD-4E40-ADB0-E35007E95753.png';
    ob_start();
    ?>
    <div class="sf-section-block">
        <section class="sf-hero" id="sf-hero" aria-labelledby="sf-hero-title">
            <img src="<?php echo esc_url($hero_image); ?>" alt="Sauna SaunaFab">
            <div class="sf-width sf-hero-content">
                <div class="sf-hero-copy">
                    <p class="sf-kicker sf-kicker-light">Un espace pour vous</p>
                    <h1 id="sf-hero-title">La chaleur<br>de la nature,<br><em>chez vous.</em></h1>
                    <p class="sf-hero-lede">Saunas en cèdre fabriqués au Québec, conçus pour votre bien-être.</p>
                    <div class="sf-actions">
                        <a class="sf-button sf-button-primary" href="<?php echo esc_url(is_front_page() ? '#sf-sur-mesure' : home_url('/#sf-sur-mesure')); ?>">Créer mon sauna <span aria-hidden="true">→</span></a>
                        <a class="sf-button sf-button-outline" href="<?php echo esc_url(is_front_page() ? '#sf-univers' : home_url('/#sf-univers')); ?>">Voir nos modèles</a>
                    </div>
                </div>
            </div>
            <a class="sf-scroll" href="<?php echo esc_url(is_front_page() ? '#sf-engagement' : home_url('/#sf-engagement')); ?>">Défiler pour découvrir</a>
        </section>
    </div>
    <?php
    return ob_get_clean();
});

$saunafab_univers_shortcode = static function () {
    $uploads = 'https://saunafab.ca/wp-content/uploads/';
    $product_photos = [
        'sauna' => $uploads . '2026/10/sauna-baril-edited.png',
        'cube' => $uploads . '2026/10/sauna-cube-2-edited.png',
        'rounded_cube' => $uploads . '2026/12/sf-cube-coin-rond-02.png',
        'cold' => $uploads . '2026/11/bain-froid-1.png',
        'shower' => $uploads . '2026/11/douche-2.png',
        'heater' => $uploads . '2026/12/sf-foyer-03.png',
    ];
    ob_start();
    ?>
    <div class="sf-section-block">
        <section class="sf-section sf-blue-section" id="sf-univers" aria-labelledby="sf-univers-title">
            <div class="sf-width">
                <div class="sf-universe-intro"><div><p class="sf-kicker sf-kicker-light">Nos produits</p><h2 class="sf-title" id="sf-univers-title">Votre espace détente,<br><em>à votre façon.</em></h2></div><p>Saunas, bains froids, douches et foyers : découvrez nos produits pour créer un espace de bien-être qui vous ressemble.</p></div>
                <div class="sf-universe-grid">
                    <a class="sf-card sf-universe-card" href="<?php echo esc_url(home_url('/test-sauna-baril/')); ?>"><img src="<?php echo esc_url($product_photos['sauna']); ?>" alt="" loading="lazy" decoding="async"><div class="sf-card-copy"><h3>Sauna baril</h3><p>Le classique tout en rondeur.</p></div></a>
                    <a class="sf-card sf-universe-card" href="<?php echo esc_url(home_url('/test-sauna-cube/')); ?>"><img src="<?php echo esc_url($product_photos['cube']); ?>" alt="" loading="lazy" decoding="async"><div class="sf-card-copy"><h3>Sauna cube</h3><p>Des lignes droites et sobres.</p></div></a>
                    <a class="sf-card sf-universe-card" href="<?php echo esc_url(home_url('/test-sauna-cube-coin-rond/')); ?>"><img src="<?php echo esc_url($product_photos['rounded_cube']); ?>" alt="" loading="lazy" decoding="async"><div class="sf-card-copy"><h3>Sauna cube à coins ronds</h3><p>La silhouette du cube avec des coins arrondis.</p></div></a>
                    <a class="sf-card sf-universe-card" href="<?php echo esc_url(home_url('/test-bain-froid/')); ?>"><img src="<?php echo esc_url($product_photos['cold']); ?>" alt="" loading="lazy" decoding="async"><div class="sf-card-copy"><span>Récupération</span><h3>Bains froids</h3><p>Stimuler. Respirer. Recommencer.</p></div></a>
                    <a class="sf-card sf-universe-card" href="<?php echo esc_url(home_url('/test-douche/')); ?>"><img src="<?php echo esc_url($product_photos['shower']); ?>" alt="" loading="lazy" decoding="async"><div class="sf-card-copy"><span>En plein air</span><h3>Douches</h3><p>Le cèdre, jusque sous la pluie.</p></div></a>
                    <a class="sf-card sf-universe-card" href="<?php echo esc_url(home_url('/test-foyer/')); ?>"><img src="<?php echo esc_url($product_photos['heater']); ?>" alt="" loading="lazy" decoding="async"><div class="sf-card-copy"><span>La chaleur</span><h3>Foyers</h3><p>Bois ou électrique, à votre rythme.</p></div></a>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
};

add_shortcode('saunafab_univers', $saunafab_univers_shortcode);
add_shortcode('saunafab_univers_v2', $saunafab_univers_shortcode);

add_shortcode('saunafab_sur_mesure', static function () {
    $images = [
        'custom' => defined('SAUNAFAB_LOCAL_PREVIEW') && SAUNAFAB_LOCAL_PREVIEW
            ? '/snippets-wordpress/images/saunas-baril-et-bains-edited.png'
            : 'https://saunafab.ca/wp-content/uploads/2026/10/saunas-baril-et-bains-edited.png',
    ];
    // Keep the SVG reference unique when this block is rendered more than once.
    $clip_id = wp_unique_id('sf-custom-wave-');
    ob_start();
    ?>
    <div class="sf-section-block">
        <svg class="sf-clip-defs" aria-hidden="true" focusable="false">
            <defs>
                <clipPath id="<?php echo esc_attr($clip_id); ?>" clipPathUnits="objectBoundingBox">
                    <path d="M0,0 H0.86 C0.68,0.33 1.04,0.67 0.78,1 H0 Z" />
                </clipPath>
            </defs>
        </svg>
        <section class="sf-section sf-custom" id="sf-sur-mesure" aria-labelledby="sf-custom-title">
            <div class="sf-width sf-custom-layout">
                <div class="sf-custom-copy" style="--sf-custom-clip: url(#<?php echo esc_attr($clip_id); ?>)">
                    <p class="sf-kicker">Sur mesure</p>
                    <h2 class="sf-title" id="sf-custom-title">Créez un sauna<br><em>à votre image.</em></h2>
                    <p class="sf-body-large">Discutez avec notre équipe des dimensions, de la façade, du foyer et des accessoires adaptés à votre espace.</p>
                    <div class="sf-actions" style="flex-direction: column; align-items: stretch; width: fit-content; max-width: 100%">
                        <a class="sf-button sf-button-primary" href="<?php echo esc_url(home_url('/product/nos-saunas-baril-copie/')); ?>">Sauna baril <span aria-hidden="true">→</span></a>
                        <a class="sf-button sf-button-primary" href="<?php echo esc_url(home_url('/product/nos-saunas-cube-copie/')); ?>">Sauna cube <span aria-hidden="true">→</span></a>
                        <a class="sf-button sf-button-primary" href="<?php echo esc_url(home_url('/product/nos-saunas-cube-coin-rond-copie/')); ?>">Sauna cube à coins ronds <span aria-hidden="true">→</span></a>
                    </div>

                </div>
                <div class="sf-custom-image"><img src="<?php echo esc_url($images['custom']); ?>" alt="Saunas baril et bains froids SaunaFab"></div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('saunafab_modeles', static function () {
    $images = [
        'baril' => defined('SAUNAFAB_LOCAL_PREVIEW') && SAUNAFAB_LOCAL_PREVIEW
            ? '/snippets-wordpress/images/sauna-baril-edited.png'
            : 'https://saunafab.ca/wp-content/uploads/2026/10/sauna-baril-edited.png',
        'cube' => defined('SAUNAFAB_LOCAL_PREVIEW') && SAUNAFAB_LOCAL_PREVIEW
            ? '/snippets-wordpress/images/sauna-cube-2-edited.png'
            : 'https://saunafab.ca/wp-content/uploads/2026/10/sauna-cube-2-edited.png',
    ];
    ob_start();
    ?>
    <div class="sf-section-block">
        <section class="sf-section sf-blue-section" id="sf-modeles" aria-labelledby="sf-modeles-title">
            <div class="sf-width">
                <div class="sf-heading-row">
                    <div><p class="sf-kicker sf-kicker-light">Nos saunas</p><h2 class="sf-title" id="sf-modeles-title">Des modèles pour<br><em>tous les espaces.</em></h2></div>
                </div>
                <div class="sf-model-grid">
                    <a class="sf-card" href="<?php echo esc_url(home_url('/test-sauna-baril/')); ?>"><img src="<?php echo esc_url($images['baril']); ?>" alt="Sauna baril en cèdre massif"><div class="sf-card-copy"><span>01 / Le classique</span><h3>Sauna baril</h3><p>Authentique et chaleureux.</p></div><span class="sf-round-arrow">→</span></a>
                    <a class="sf-card" href="<?php echo esc_url(home_url('/test-sauna-cube/')); ?>"><img src="<?php echo esc_url($images['cube']); ?>" alt="Sauna cube SaunaFab"><div class="sf-card-copy"><span>02 / La ligne pure</span><h3>Sauna cube</h3><p>Moderne et élégant.</p></div><span class="sf-round-arrow">→</span></a>
                    <a class="sf-card sf-card--rounded-cube" href="<?php echo esc_url(home_url('/test-sauna-cube-coin-rond/')); ?>"><div class="sf-card-copy"><h3>Sauna cube à coins ronds</h3><p>La silhouette du cube avec des coins arrondis.</p></div></a>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('saunafab_engagements', static function () {
    ob_start();
    ?>
    <div class="sf-section-block">
        <section class="sf-benefits" id="sf-engagement" aria-label="Engagements SaunaFab">
            <div class="sf-width sf-benefit-grid">
                <article class="sf-benefit"><span class="sf-benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7M7 11v9h10v-9M10 20v-6h4v6M12 2v2M3 6l2 2m16-2-2 2"/></svg></span><div><h3>Fabriqué au Québec</h3><p>Des pièces pensées et assemblées chez nous.</p></div></article>
                <article class="sf-benefit"><span class="sf-benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 19c-5-4-5-10 0-14 5 4 5 10 0 14Zm0-10v10M14 5h7v14h-7M17 8h4m-4 4h4m-4 4h4"/></svg></span><div><h3>Cèdre massif 1 ½ po</h3><p>Une matière noble, isolante et durable.</p></div></article>
                <article class="sf-benefit"><span class="sf-benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6Z"/><path d="m8 12 3 3 5-6"/></svg></span><div><h3>Garantie 3 ans</h3><p>La tranquillité d'esprit, naturellement.</p></div></article>
                <article class="sf-benefit"><span class="sf-benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h11v12H3Zm11 5h4l3 4v3h-7M3 10H1m2 4H1"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg></span><div><h3>Livraison disponible</h3><p>On vous accompagne jusqu'à la maison.</p></div></article>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('saunafab_avis', static function () {
    ob_start();
    ?>
    <div class="sf-section-block">
        <section class="sf-section sf-testimonials" aria-labelledby="sf-reviews-title">
            <div class="sf-width"><p class="sf-kicker">Ils en parlent</p><h2 class="sf-title" id="sf-reviews-title">Une chaleur qui<br><em>reste avec vous.</em></h2><div class="sf-testimonial-grid" style="margin-top:42px"><article class="sf-testimonial"><div class="sf-stars">★★★★★</div><blockquote>« J'ai fait l'achat d'un sauna chez SaunaFab : très bon choix qualité-prix, et que dire du service hors du commun. »</blockquote><cite>Christian Richer</cite></article><article class="sf-testimonial"><div class="sf-stars">★★★★★</div><blockquote>« Ils ont été d'une grande aide pour faire fonctionner l'appareil de chauffage de mon sauna. »</blockquote><cite>Geneviève Paré</cite></article><article class="sf-testimonial"><div class="sf-stars">★★★★★</div><blockquote>« Le produit est de qualité et Thomas est très réactif aux demandes. Je recommande vivement cette compagnie. »</blockquote><cite>Nicolas Lessard</cite></article></div></div>
        </section>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('saunafab_appel_contact', static function () {
    ob_start();
    ?>
    <div class="sf-section-block">
        <section class="sf-section sf-contact" id="sf-contact" aria-labelledby="sf-contact-title">
            <div class="sf-width sf-contact-grid">
                <div class="sf-contact-copy"><p class="sf-kicker sf-kicker-light">Nous joindre</p><h2 class="sf-title" id="sf-contact-title">Votre moment<br><em>commence ici.</em></h2><p>Une question sur un modèle, une installation ou une configuration sur mesure? Thomas et son équipe vous répondent avec plaisir.</p><div class="sf-contact-details"><a href="tel:8193145586">819-314-5586</a><a href="mailto:saunafab@gmail.com">saunafab@gmail.com</a><span>250 route 139, porte 3, Local 4<br>Acton Vale, Québec, J0H 1A0</span><span>Disponible sur rendez-vous</span></div></div>
                <div class="sf-form">
                    <h3 class="sf-form-title">Parlons de votre projet</h3>
                    <p>Décrivez-nous votre projet dans le formulaire de la page Contact.</p>
                    <a class="sf-button sf-button-primary" href="<?php echo esc_url(home_url('/elementor-2911/')); ?>">Accéder au formulaire <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('saunafab_footer', static function () {
    ob_start();
    ?>
    <div class="sf-section-block">
        <footer class="sf-footer"><div class="sf-width sf-footer-top"><a class="sf-brand" href="<?php echo esc_url(home_url('/')); ?>"><span>SaunaFab</span></a><p>La chaleur de la nature,<br><em>chez vous.</em></p></div><div class="sf-width sf-footer-bottom"><span>© <?php echo esc_html(date('Y')); ?> SaunaFab.</span><span>Saunas non échangeables et non remboursables.</span><a href="https://saunafab.ca/en/">English ↗</a></div></footer>
    </div>
    <?php
    return ob_get_clean();
});
