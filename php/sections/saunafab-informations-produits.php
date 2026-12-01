<?php
/** Shared information sections. The current WordPress page slug selects the content. */
defined('ABSPATH') || exit;

(static function () {
    $sauna_details = [
        'Dimensions et aménagement' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        'Matériaux et finitions' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
        'Options et configuration' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.',
    ];
    $pages = [
        'test-sauna-baril' => [
            'title' => 'Sauna baril',
            'intro' => 'Un sauna extérieur à la silhouette cylindrique.',
            'product' => 'nos-saunas-baril-copie',
            'photos' => ['2026/10/sauna-baril-edited.png'],
            'details' => $sauna_details,
        ],
        'test-sauna-cube' => [
            'hero_cover' => '2026/12/sf-cube-04.png',
            'title' => 'Sauna cube',
            'intro' => 'Un sauna compact aux lignes droites, avec deux hauteurs de banc.',
            'product' => 'nos-saunas-cube-copie',
            'photos' => ['2026/10/sauna-cube-2-edited.png'],
            'details' => $sauna_details,
        ],
        'test-sauna-cube-coin-rond' => [
            'hero_cover' => '2026/12/sf-cube-coin-rond-02.png',
            'title' => 'Sauna cube à coins ronds',
            'intro' => 'La silhouette du cube avec des angles arrondis.',
            'product' => 'nos-saunas-cube-coin-rond-copie',
            'details' => $sauna_details,
        ],
        'test-douche' => [
            'title' => 'Douche extérieure',
            'hero_kicker' => 'Fabriquées au Québec',
            'hero_suffix' => 'en cèdre.',
            'hero_cover' => '2026/11/douche-1.png',
            'detail_heading' => 'Une douche à ciel ouvert ou à l’abri des regards.',
            'cta_heading' => 'Parlons de votre douche extérieure.',
            'cta_text' => 'Consultez le modèle ou indiquez-nous où vous souhaitez l’installer et le type de plafond que vous préférez.',
            'intro' => 'Une douche en cèdre, à ciel ouvert ou à l’abri des regards.',
            'product' => 'douche-copie',
            'photos' => ['2026/11/douche-2.png', '2026/11/douche-1.png'],
            'details' => [
                'Dimensions' => 'La douche mesure 7 pi de hauteur et 42 po de diamètre.',
                'Choix du plafond' => 'Le plafond ouvert donne sur le ciel. Le plafond fermé offre plus d’intimité.',
                'Installation' => 'La plomberie est vendue séparément.',
            ],
        ],
        'test-bain-froid' => [
            'title' => 'Bain froid',
            'hero_kicker' => 'Bain extérieur',
            'hero_suffix' => 'SaunaFab.',
            'intro' => 'Un bain d’immersion pour votre espace extérieur, seul ou à côté de votre sauna. Découvrez le modèle et discutez des options avec notre équipe.',
            'cta_heading' => 'Prêt à choisir votre bain froid?',
            'cta_text' => 'Consultez les options du modèle ou envoyez-nous vos questions sur la configuration et l’installation.',
            'installation_intro' => 'Des photos et des mesures de l’espace aideront l’équipe à discuter de l’installation avec vous.',
            'product' => 'bain-froid-copie-2',
            'detail_heading' => 'Un bain froid pour votre espace extérieur.',
            'detail_text' => 'Installez-le près de votre sauna ou aménagez-lui un coin à part. Si les options affichées ne correspondent pas à votre installation, l’équipe peut discuter d’une configuration personnalisée.',
            'detail_photo' => '2026/11/bain-froid-2.png',
            'detail_button' => 'Consulter les options du bain',
            'photos' => ['2026/11/bain-froid-1.png', '2026/11/bain-froid-2.png', '2026/11/bain-froid-3.png'],
            'details' => [
                'Emplacement' => 'Choisissez un emplacement stable qui laisse de la place pour entrer dans le bain et en sortir.',
                'Configuration' => 'L’équipe peut discuter d’une configuration adaptée si les options affichées ne conviennent pas à votre installation.',
            ],
        ],
        'test-foyer' => [
            'hero_cover' => '2026/12/sf-foyer-03.png',
            'detail_photo' => '2026/12/sf-foyer-03.png',
            'title' => 'Foyers pour sauna',
            'intro' => 'Comparez les modèles électriques et au bois Harvia.',
            'photos' => ['2026/12/sf-foyer-01.png', '2026/12/sf-foyer-02.png', '2026/12/sf-foyer-03.png', '2026/12/sf-foyer-05.png', '2026/12/sf-foyer-06.png', '2026/12/sf-foyer-07.png'],
            'items' => [
                ['Cilindro', 'Foyer électrique autoportant en acier inoxydable.'],
                ['KIP', 'Foyer électrique mural proposé en versions de 6 et 8 kW.'],
                ['M3', 'Foyer au bois avec porte vitrée et chargement frontal.'],
                ['M3 SL', 'Foyer au bois à chargement depuis une pièce adjacente ou l’extérieur.'],
            ],
        ],
        'test-accessoire' => [
            'title' => 'Accessoires pour sauna',
            'intro' => 'Des accessoires pour aménager votre sauna et compléter votre installation.',
            'photos' => ['2024/10/461438436_2308098469535596_7459543548102236226_n-1024x768.jpg', '2024/10/photo-1678988227223-45112511eca2-1024x683.jpg'],
            'items' => [
                ['Appui-tête en bois', 'Un support pour la tête et la nuque sur le banc.', '/product/appui-tete/'],
                ['Kit de départ', 'Un ensemble avec seau, louche, thermomètre et hygromètre.', '/product/kit-de-depart-sceau-louche-thermometre-hygrometre/'],
                ['Lumière', 'Consultez les détails de l’éclairage proposé pour le sauna.', '/product/lumiere/'],
                ['Porte-bûches', 'Gardez le bois à portée de main.', '/product/porte-buche/'],
            ],
        ],
    ];

    $section_content = [
        'bain-froid' => [
            'engagements' => [
                ['Options personnalisables', 'Discutez avec l’équipe des options qui conviendraient à votre projet.'],
                ['Emplacement', 'Faites valider les dimensions disponibles et l’accès à votre espace.'],
                ['Livraison et entretien', 'Confirmez la livraison et demandez les consignes d’entretien pour la configuration choisie.'],
            ],
            'installation' => [
                ['Choisir la base', 'Identifiez une surface stable et de niveau. Faites confirmer qu’elle peut supporter le bain rempli.'],
                ['Mesurer le passage', 'Notez la largeur du portail, les marches et les virages sur le trajet entre la rue et l’emplacement.'],
                ['Prévoir le remplissage et la vidange', 'Repérez l’accès à l’eau et demandez à l’équipe de confirmer les exigences de votre configuration.'],
            ],
            'faq' => [
                ['Puis-je personnaliser mon bain froid?', 'Oui. Si la configuration souhaitée ne figure pas parmi les options du produit, communiquez avec l’équipe pour en discuter.'],
                ['Comment choisir son emplacement?', 'Prévoyez une base stable, un accès pour la livraison et un moyen de remplir et de vider le bain. L’équipe peut examiner les photos et les dimensions de votre espace.'],
                ['Quel entretien faut-il prévoir?', 'Demandez les consignes de nettoyage et d’entretien de l’eau qui correspondent à votre configuration et à votre utilisation.'],
            ],
        ],
        'douches' => [
            'engagements' => [
                ['Fabriquée au Québec', 'Des artisans d’ici façonnent le cèdre, un bois choisi pour sa résistance à l’humidité.'],
                ['Finitions à choisir', 'Choisissez le type de plafond, les finitions et les accessoires adaptés à votre aménagement.'],
                ['Plomberie séparée', 'La plomberie est vendue à part pour vous laisser choisir l’équipement qui convient à votre installation.'],
            ],
            'installation' => [
                ['Choisir la base', 'Identifiez une surface stable et de niveau. Faites valider l’espace nécessaire autour de la douche.'],
                ['Mesurer le passage', 'Notez la largeur du portail, les marches et les virages sur le trajet entre la rue et l’emplacement.'],
                ['Prévoir l’arrivée d’eau et l’évacuation', 'Repérez l’arrivée d’eau et l’endroit où elle s’écoulera. Demandez à l’équipe de confirmer les besoins de votre configuration.'],
            ],
            'faq' => [
                ['Puis-je personnaliser ma douche?', 'Oui. Vous pouvez discuter du type de plafond, des finitions et des accessoires avec l’équipe.'],
                ['Comment choisir son emplacement?', 'Prévoyez une base stable, un accès pour la livraison, une arrivée d’eau et un endroit où l’eau pourra s’écouler.'],
                ['La plomberie est-elle incluse?', 'La plomberie est vendue séparément. Confirmez les raccords et accessoires nécessaires pour votre installation.'],
            ],
        ],
        'saunas' => [
            'engagements' => [
                ['Fabrication québécoise', 'Matériaux québécois, bois séché au séchoir, vitrage trempé et plancher à double base.'],
                ['Garanties', 'Le sauna est garanti trois ans. Le foyer est couvert un an par son fabricant.'],
                ['Livraison et soutien', 'Choisissez une livraison préassemblée, un assemblage sur place ou un ensemble à monter. L’équipe offre aussi du soutien technique.'],
            ],
            'installation' => [
                ['Choisir une base stable', 'Une dalle de béton, des pavés, une terrasse adaptée ou un lit de pierre peuvent convenir. Vérifiez que la base est de niveau et adaptée au modèle.'],
                ['Mesurer le passage', 'Mesurez le point le plus étroit, incluant les portails et les virages. Confirmez le dégagement requis pour votre modèle.'],
                ['Confirmer le mode de livraison', 'Si l’accès est restreint, demandez si l’assemblage sur place ou la livraison en kit convient à votre projet.'],
            ],
            'faq' => [
                ['Puis-je personnaliser mon sauna?', 'Oui. Si vous ne trouvez pas la configuration souhaitée sur la fiche du modèle, communiquez avec l’équipe pour discuter des options.'],
                ['Des dalles individuelles peuvent-elles servir de base?', 'Pour certains modèles, des dalles de 16 po ou de 24 po placées sous les appuis peuvent convenir. Faites confirmer leur nombre et leur disposition pour votre modèle et votre terrain.'],
                ['Quel foyer choisir?', 'Discutez des options au bois et électriques avec l’équipe. L’emplacement, l’accès à l’électricité et les exigences d’installation peuvent orienter votre choix.'],
                ['Puis-je voir un sauna avant de commander?', 'Les visites à Acton Vale se font sur rendez-vous. Communiquez avec l’équipe pour connaître les modèles disponibles à voir.'],
            ],
        ],
        'catalogue' => [
            'engagements' => [
                ['Comparer les options', 'Explorez les produits adaptés à votre sauna.'],
                ['Vérifier la compatibilité', 'Confirmez les dimensions et les exigences de votre installation.'],
                ['Obtenir du soutien', 'Notre équipe peut vous aider à choisir.'],
            ],
            'installation' => [
                ['Identifier votre modèle', 'Notez le modèle et les dimensions de votre sauna.'],
                ['Vérifier les exigences', 'Consultez les instructions du fabricant et confirmez les dégagements ou raccords requis.'],
                ['Poser vos questions', 'Contactez l’équipe pour vérifier la compatibilité avant de commander.'],
            ],
            'faq' => [
                ['Comment vérifier la compatibilité?', 'Indiquez à l’équipe le modèle de votre sauna et le produit qui vous intéresse.'],
                ['Où trouver les détails?', 'Consultez la sélection ci-dessus ou communiquez avec l’équipe.'],
            ],
        ],
    ];

    // Resolve each page once, even when several sections request the same photos.
    $current_page = static function ($attributes) use ($pages, $section_content) {
        static $resolved = [];
        $attributes = shortcode_atts(['produit' => ''], $attributes);
        $slug = $attributes['produit'] === ''
            ? get_post_field('post_name', get_queried_object_id())
            : 'test-' . str_replace('_', '-', $attributes['produit']);
        if ($slug === 'test-accessoires') {
            $slug = 'test-accessoire';
        } elseif ($slug === 'test-foyers') {
            $slug = 'test-foyer';
        }
        if (!isset($pages[$slug])) {
            return null;
        }
        if (isset($resolved[$slug])) {
            return $resolved[$slug];
        }
        $page = $pages[$slug];
        $group = match ($slug) {
            'test-bain-froid' => 'bain-froid',
            'test-douche' => 'douches',
            'test-sauna-baril', 'test-sauna-cube', 'test-sauna-cube-coin-rond' => 'saunas',
            default => 'catalogue',
        };
        $page += $section_content[$group];
        $photos = [];
        if ($slug !== 'test-bain-froid' && !empty($page['product']) && function_exists('wc_get_product')) {
            $post = get_page_by_path($page['product'], OBJECT, 'product');
            $product = $post && $post->post_status === 'publish' ? wc_get_product($post->ID) : null;
            if ($product) {
                $ids = array_unique(array_filter(array_merge([$product->get_image_id()], $product->get_gallery_image_ids())));
                foreach ($ids as $id) {
                    $url = wp_get_attachment_image_url($id, 'large');
                    if ($url) {
                        $photos[$url] = get_post_meta($id, '_wp_attachment_image_alt', true) ?: $page['title'];
                    }
                }
            }
        }
        if (!$photos) {
            foreach ($page['photos'] ?? [] as $file) {
                $photos[home_url('/wp-content/uploads/' . $file)] = $page['title'];
            }
        }
        $page['images'] = $photos;
        $page['purchase_url'] = empty($page['product']) ? '' : home_url('/product/' . $page['product'] . '/');
        $page['contact_url'] = home_url('/test-contact/');
        return $resolved[$slug] = $page;
    };

    add_shortcode('saunafab_produit_hero', static function ($attributes = []) use ($current_page) {
        $page = $current_page($attributes);
        if (!$page) {
            return '';
        }
        $photo = isset($page['hero_cover'])
            ? home_url('/wp-content/uploads/' . $page['hero_cover'])
            : array_key_first($page['images']);
        ob_start();
        ?>
        <section class="sf-product-info sf-section-block sf-saunas sf-saunas--hero sf-saunas--dark" aria-label="<?php echo esc_attr($page['title']); ?>">
            <?php if ($photo) : ?><img class="sf-saunas__cover" src="<?php echo esc_url($photo); ?>" alt="" fetchpriority="high"><?php endif; ?>
            <div class="sf-width sf-saunas__hero-copy">
                <p class="sf-kicker sf-kicker-light"><?php echo esc_html($page['hero_kicker'] ?? 'SaunaFab'); ?></p>
                <h1><?php echo esc_html($page['title']); ?><?php if (isset($page['hero_suffix'])) : ?><br><em><?php echo esc_html($page['hero_suffix']); ?></em><?php endif; ?></h1>
                <p><?php echo esc_html($page['intro']); ?></p>
                <div class="sf-saunas__actions">
                    <a class="sf-button sf-saunas__primary" href="<?php echo esc_url($page['purchase_url'] ?: '#sf-info-details'); ?>"><?php echo esc_html($page['purchase_url'] ? 'Voir le prix et les options' : 'Découvrir la sélection'); ?> <span aria-hidden="true">↓</span></a>
                    <a class="sf-button sf-button-outline" href="<?php echo esc_url($page['contact_url']); ?>">Parler à l’équipe</a>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    });

    add_shortcode('saunafab_produit', static function ($attributes = []) use ($current_page) {
        $page = $current_page($attributes);
        if (!$page) {
            return '';
        }
        $photo = isset($page['detail_photo'])
            ? home_url('/wp-content/uploads/' . $page['detail_photo'])
            : array_key_first($page['images']);
        ob_start();
        ?>
        <section class="sf-product-info sf-section-block sf-saunas sf-saunas--light" id="sf-info-details" aria-labelledby="sf-info-details-title">
            <div class="sf-width<?php echo $photo ? ' sf-saunas__split' : ''; ?>">
                <div class="sf-saunas__heading">
                    <p class="sf-kicker">Le modèle</p>
                    <h2 class="sf-title" id="sf-info-details-title"><?php echo esc_html($page['detail_heading'] ?? (isset($page['items']) ? 'Explorer les options' : 'Configuration et options')); ?></h2>
                    <p><?php echo esc_html($page['detail_text'] ?? (implode(' ', $page['details'] ?? []) ?: $page['intro'])); ?></p>
                    <?php if ($page['purchase_url']) : ?>
                        <a class="sf-button sf-button-blue" href="<?php echo esc_url($page['purchase_url']); ?>"><?php echo esc_html($page['detail_button'] ?? 'Voir le prix et les options'); ?> <span aria-hidden="true">→</span></a>
                    <?php endif; ?>
                </div>
                <?php if ($photo) : ?>
                    <div class="sf-saunas__model">
                        <img src="<?php echo esc_url($photo); ?>" alt="<?php echo esc_attr($page['images'][$photo] ?? $page['title']); ?>" loading="lazy" decoding="async">
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($page['items'])) : ?>
                <div class="sf-width">
                    <div class="sf-product-info__items">
                        <?php foreach ($page['items'] as $item) : ?>
                            <article>
                                <h3><?php echo esc_html($item[0]); ?></h3>
                                <p><?php echo esc_html($item[1]); ?></p>
                                <?php if (isset($item[2])) : ?>
                                    <a href="<?php echo esc_url(home_url($item[2])); ?>" aria-label="<?php echo esc_attr('Voir la fiche : ' . $item[0]); ?>">Voir la fiche <span aria-hidden="true">→</span></a>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>
        <?php
        return ob_get_clean();
    });

    add_shortcode('saunafab_produit_engagements', static function ($attributes = []) use ($current_page) {
        $page = $current_page($attributes);
        if (!$page) {
            return '';
        }
        ob_start();
        ?>
        <section class="sf-product-info sf-section-block sf-saunas sf-saunas--dark" aria-label="Configuration, installation et service">
            <div class="sf-width sf-saunas__stack">
                <div class="sf-saunas__heading">
                    <p class="sf-kicker sf-kicker-light">Pourquoi SaunaFab</p>
                    <h2 class="sf-title">Configuration, installation et service</h2>
                </div>
                <div class="sf-benefit-grid sf-saunas__benefits">
                    <?php
                    $icons = [
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7M7 11v9h10v-9M10 20v-6h4v6M12 2v2M3 6l2 2m16-2-2 2"/></svg>',
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V4h16v16Z"/><path d="M8 16l8-8m-3 0h3v3M8 13v3h3"/></svg>',
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h11v12H3Zm11 5h4l3 4v3h-7M3 10H1m2 4H1"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg>',
                    ];
                    foreach ($page['engagements'] as $index => [$heading, $text]) :
                    ?>
                        <article class="sf-benefit">
                            <span class="sf-benefit-icon"><?php echo $icons[$index]; ?></span>
                            <div><h3><?php echo esc_html($heading); ?></h3><p><?php echo esc_html($text); ?></p></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    });

    add_shortcode('saunafab_produit_installation', static function ($attributes = []) use ($current_page) {
        $page = $current_page($attributes);
        if (!$page) {
            return '';
        }
        ob_start();
        ?>
        <section class="sf-product-info sf-section-block sf-saunas sf-saunas--cream" aria-label="Préparer l’installation">
            <div class="sf-width sf-saunas__split">
                <div class="sf-saunas__heading">
                    <p class="sf-kicker">Avant la livraison</p>
                    <h2 class="sf-title">Préparer l’emplacement</h2>
                    <p><?php echo esc_html($page['installation_intro'] ?? 'Prenez les mesures de votre espace et vérifiez les exigences du produit avant de commander.'); ?></p>
                    <a class="sf-button sf-button-blue" href="<?php echo esc_url($page['contact_url']); ?>">Valider mon emplacement <span aria-hidden="true">→</span></a>
                </div>
                <ol class="sf-saunas__steps">
                    <?php foreach ($page['installation'] as [$heading, $text]) : ?>
                        <li><h3><?php echo esc_html($heading); ?></h3><p><?php echo esc_html($text); ?></p></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </section>
        <?php
        return ob_get_clean();
    });

    add_shortcode('saunafab_produit_galerie', static function ($attributes = []) use ($current_page) {
        $page = $current_page($attributes);
        if (!$page) {
            return '';
        }
        $photos = $page['images'];
        if (!$photos) {
            return '';
        }
        $id = wp_unique_id('sf-product-info-gallery-');
        ob_start();
        ?>
        <section class="sf-product-info sf-sauna-gallery<?php echo count($photos) < 3 ? ' sf-product-info--photos-' . count($photos) : ''; ?>" id="<?php echo esc_attr($id); ?>" aria-label="Galerie du produit">
            <div class="sf-sauna-gallery__controls" hidden>
                <button type="button" data-step="-1" aria-controls="<?php echo esc_attr($id); ?>-photos" aria-label="Photo précédente"><span aria-hidden="true">←</span></button>
                <button type="button" data-step="1" aria-controls="<?php echo esc_attr($id); ?>-photos" aria-label="Photo suivante"><span aria-hidden="true">→</span></button>
            </div>
            <ul class="sf-sauna-gallery__track" id="<?php echo esc_attr($id); ?>-photos" tabindex="0" aria-label="Photos du produit">
                <?php foreach ($photos as $photo_url => $description) : ?>
                    <li><img src="<?php echo esc_url($photo_url); ?>" alt="<?php echo esc_attr($description); ?>" loading="lazy" decoding="async"></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <script>
        (() => {
            const gallery = document.getElementById(<?php echo wp_json_encode($id); ?>);
            if (!gallery) return;

            const track = gallery.querySelector('.sf-sauna-gallery__track');
            const controls = gallery.querySelector('.sf-sauna-gallery__controls');
            const photos = [...track.children];
            if (photos.length < 2) return;
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            let scrollTimer;
            let currentPhoto = 0;

            // Buffer both ends with decorative copies so wrapping has no visible jump.
            function copyPhoto(photo) {
                const copy = photo.cloneNode(true);
                copy.setAttribute('aria-hidden', 'true');
                copy.querySelector('img').alt = '';
                return copy;
            }

            track.prepend(...photos.map(copyPhoto));
            track.append(...photos.map(copyPhoto));

            function photoWidth() {
                return photos[0].getBoundingClientRect().width;
            }

            function snapToOriginal() {
                const width = photoWidth();
                if (!width) return;
                const index = Math.round(track.scrollLeft / width) - photos.length;
                currentPhoto = (index % photos.length + photos.length) % photos.length;
                if (index !== currentPhoto) {
                    track.scrollLeft = (photos.length * photoWidth()) + currentPhoto * width;
                }
            }

            track.scrollLeft = (photos.length * photoWidth());
            track.addEventListener('scroll', () => {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(snapToOriginal, 140);
            }, { passive: true });
            window.addEventListener('resize', () => {
                track.scrollLeft = (photos.length * photoWidth()) + currentPhoto * photoWidth();
            });

            controls.addEventListener('click', (event) => {
                const button = event.target.closest('button[data-step]');
                if (!button) return;

                const width = photoWidth();
                if (!width) return;
                const position = Math.round(track.scrollLeft / width) + Number(button.dataset.step);
                track.scrollTo({
                    left: position * width,
                    behavior: reducedMotion.matches ? 'instant' : 'smooth',
                });
            });

            controls.hidden = false;
        })();
        </script>
        <?php
        return ob_get_clean();
    });

    add_shortcode('saunafab_produit_faq', static function ($attributes = []) use ($current_page) {
        $page = $current_page($attributes);
        if (!$page) {
            return '';
        }
        ob_start();
        ?>
        <section class="sf-product-info sf-section-block sf-saunas sf-saunas--light" aria-label="Questions fréquentes">
            <div class="sf-width sf-saunas__split">
                <div class="sf-saunas__heading">
                    <p class="sf-kicker">Questions fréquentes</p>
                    <h2 class="sf-title">Avant de commander</h2>
                </div>
                <div class="sf-saunas__faq">
                    <?php foreach ($page['faq'] as [$heading, $text]) : ?>
                        <details><summary><?php echo esc_html($heading); ?></summary><p><?php echo esc_html($text); ?></p></details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    });

    add_shortcode('saunafab_produit_cta', static function ($attributes = []) use ($current_page) {
        $page = $current_page($attributes);
        if (!$page) {
            return '';
        }
        ob_start();
        ?>
        <section class="sf-product-info sf-section-block sf-saunas sf-saunas--dark sf-saunas--cta" aria-label="Options et contact">
            <div class="sf-width sf-saunas__split">
                <div class="sf-saunas__heading">
                    <p class="sf-kicker sf-kicker-light">Votre projet</p>
                    <h2 class="sf-title"><?php echo esc_html($page['cta_heading'] ?? 'Parlons de votre projet.'); ?></h2>
                    <p><?php echo esc_html($page['cta_text'] ?? 'L’équipe peut vous aider à choisir les options adaptées à votre espace.'); ?></p>
                </div>
                <div class="sf-saunas__actions">
                    <?php if ($page['purchase_url']) : ?>
                    <a class="sf-button sf-saunas__primary" href="<?php echo esc_url($page['purchase_url']); ?>">Voir le prix et les options <span aria-hidden="true">→</span></a>
                    <?php endif; ?>
                    <a class="sf-button sf-button-outline" href="<?php echo esc_url($page['contact_url']); ?>">Discuter de mon projet</a>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    });

    // Keep existing Elementor pages working while the new sections are installed.
    foreach ([
        'saunafab_info_hero' => 'saunafab_produit_hero',
        'saunafab_info_details' => 'saunafab_produit',
        'saunafab_info_galerie' => 'saunafab_produit_galerie',
        'saunafab_info_cta' => 'saunafab_produit_cta',
    ] as $alias => $tag) {
        add_shortcode($alias, static function () use ($tag) {
            return do_shortcode('[' . $tag . ']');
        });
    }
})();
