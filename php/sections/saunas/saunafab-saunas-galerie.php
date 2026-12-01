<?php
/** Standalone, full-width photo gallery for the Saunas page. */
defined('ABSPATH') || exit;

add_shortcode('saunafab_saunas_galerie', static function () {
    $local_preview = defined('SAUNAFAB_LOCAL_PREVIEW') && SAUNAFAB_LOCAL_PREVIEW;
    $media_base = $local_preview
        ? '/snippets-wordpress/images/'
        : home_url('/wp-content/uploads/2026/10/');

    $default_photos = [
        'sauna-square-edited.png' => 'Sauna SaunaFab en extérieur',
        'sauna-baril-edited.png' => 'Sauna baril SaunaFab',
        'sauna-cube-2-edited.png' => 'Sauna cube SaunaFab',
        'saunas-baril-et-bains-edited.png' => 'Saunas baril et bains froids SaunaFab',
    ];
    $models = [
        'test-sauna-baril' => ['nos-saunas-baril-copie', 'sauna-baril-edited.png', 'Sauna baril'],
        'test-sauna-cube' => ['nos-saunas-cube-copie', 'sauna-cube-2-edited.png', 'Sauna cube'],
        'test-sauna-cube-coin-rond' => ['nos-saunas-cube-coin-rond-copie', '', 'Sauna cube à coins ronds'],
    ];
    $page_slug = get_post_field('post_name', get_queried_object_id());
    $photos = [];
    if (isset($models[$page_slug])) {
        [$product_slug, $fallback, $title] = $models[$page_slug];
        $post = !$local_preview && function_exists('wc_get_product') ? get_page_by_path($product_slug, OBJECT, 'product') : null;
        $product = $post && $post->post_status === 'publish' ? wc_get_product($post->ID) : null;
        if ($product) {
            $image_ids = array_unique(array_filter(array_merge([$product->get_image_id()], $product->get_gallery_image_ids())));
            foreach ($image_ids as $image_id) {
                $url = wp_get_attachment_image_url($image_id, 'large');
                if ($url) {
                    $photos[$url] = get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: $title;
                }
            }
        }
        if (!$photos && $fallback) {
            $photos[$media_base . $fallback] = $title;
        }
    } else {
        foreach ($default_photos as $filename => $description) {
            $photos[$media_base . $filename] = $description;
        }
    }
    if (!$photos) {
        return '';
    }
    $id = wp_unique_id('sf-saunas-galerie-');

    ob_start();
    ?>
    <section class="sf-sauna-gallery" id="<?php echo esc_attr($id); ?>" aria-label="Galerie de saunas">
        <div class="sf-sauna-gallery__controls" hidden>
            <button type="button" data-step="-1" aria-controls="<?php echo esc_attr($id); ?>-photos" aria-label="Photo précédente"><span aria-hidden="true">←</span></button>
            <button type="button" data-step="1" aria-controls="<?php echo esc_attr($id); ?>-photos" aria-label="Photo suivante"><span aria-hidden="true">→</span></button>
        </div>
        <ul class="sf-sauna-gallery__track" id="<?php echo esc_attr($id); ?>-photos" tabindex="0" aria-label="Photos de saunas">
            <?php foreach ($photos as $url => $description) : ?>
                <li<?php echo count($photos) === 1 ? ' style="flex-basis: 100%"' : ''; ?>><img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($description); ?>" loading="lazy" decoding="async"></li>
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
