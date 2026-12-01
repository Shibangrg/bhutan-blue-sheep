<?php

if (!defined('ABSPATH')) {
    exit;
}

function blue_sheep_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'blue-sheep'),
        'footer'  => __('Footer Navigation', 'blue-sheep'),
    ));
}
add_action('after_setup_theme', 'blue_sheep_theme_setup');

function blue_sheep_get_default_announcements(): array {
    $contact_url = home_url('/contact-us/');

    return array(
        array(
            'tag'  => 'FESTIVAL',
            'text' => 'PUNAKHA DRUBCHEN & TSHECHU: FEB 13-18, 2027 — EARLY BOOKINGS OPEN',
            'url'  => $contact_url,
        ),
        array(
            'tag'  => 'HOT',
            'text' => 'PARO TSHECHU AT RINPUNG DZONG: MAR 18-22, 2027 — RESERVE YOUR CUSTOM ITINERARY',
            'url'  => $contact_url,
        ),
        array(
            'tag'  => 'AUTUMN',
            'text' => 'THIMPHU TSHECHU (OCT 10-12) & BLACK-NECKED CRANE FESTIVAL (NOV 11, 2027)',
            'url'  => $contact_url,
        ),
        array(
            'tag'  => 'CUSTOM',
            'text' => 'PRIVATE HANDCRAFTED BHUTAN JOURNEYS — REQUEST A TAILORED QUOTATION TODAY',
            'url'  => $contact_url,
        ),
    );
}

function blue_sheep_get_chrome_settings(): array {
    $defaults = array(
        'banner_enabled'   => 1,
        'announcements'    => blue_sheep_get_default_announcements(),
        'facebook_url'     => 'https://www.facebook.com/bhutanbluesheeptours',
        'instagram_url'    => 'https://www.instagram.com/bhutanbluesheeptours',
        'gmail_address'    => 'bhutanbluesheeptours@gmail.com',
        'whatsapp_number'  => '97517000000',
        'whatsapp_message' => 'Hello Bhutan Blue Sheep! I would like to enquire about planning a trip to Bhutan.',
    );

    $saved = get_option('bs_chrome_settings', null);

    if (!is_array($saved)) {
        return $defaults;
    }

    $settings = wp_parse_args($saved, $defaults);

    if (!isset($settings['announcements']) || !is_array($settings['announcements'])) {
        $settings['announcements'] = array();
    }

    return $settings;
}

function blue_sheep_is_ticker_enabled(): bool {
    $settings = blue_sheep_get_chrome_settings();
    return !empty($settings['banner_enabled']) && !empty($settings['announcements']);
}

function blue_sheep_get_contact_links(): array {
    $settings = blue_sheep_get_chrome_settings();

    $whatsapp_digits  = preg_replace('/\D+/', '', (string) $settings['whatsapp_number']);
    $whatsapp_message = rawurlencode((string) $settings['whatsapp_message']);
    $gmail_address    = sanitize_email((string) $settings['gmail_address']);

    return array(
        'facebook'     => (string) $settings['facebook_url'],
        'instagram'    => (string) $settings['instagram_url'],
        'gmail'        => $gmail_address,
        'gmail_url'    => $gmail_address !== ''
            ? 'mailto:' . $gmail_address . '?subject=' . rawurlencode('Bhutan Tour Enquiry')
            : '',
        'whatsapp_url' => $whatsapp_digits !== ''
            ? 'https://wa.me/' . $whatsapp_digits . ($whatsapp_message !== '' ? '?text=' . $whatsapp_message : '')
            : '',
    );
}

function blue_sheep_get_ticker_announcements(): array {
    $settings = blue_sheep_get_chrome_settings();
    return $settings['announcements'];
}

function blue_sheep_register_chrome_admin_page(): void {
    add_menu_page(
        __('Banner & Socials', 'blue-sheep'),
        __('Banner & Socials', 'blue-sheep'),
        'manage_options',
        'bs-banner-socials',
        'blue_sheep_render_chrome_admin_page',
        'dashicons-megaphone',
        58
    );
}
add_action('admin_menu', 'blue_sheep_register_chrome_admin_page');

function blue_sheep_render_chrome_admin_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to access this page.', 'blue-sheep'));
    }

    $notice = '';

    if (
        isset($_SERVER['REQUEST_METHOD'])
        && strtoupper((string) $_SERVER['REQUEST_METHOD']) === 'POST'
        && isset($_POST['bs_save_chrome_settings'])
    ) {
        check_admin_referer('bs_save_chrome_settings_action', 'bs_chrome_settings_nonce');

        $banner_enabled = !empty($_POST['banner_enabled']) ? 1 : 0;

        $raw_tags  = isset($_POST['announcement_tag']) && is_array($_POST['announcement_tag'])
            ? wp_unslash($_POST['announcement_tag'])
            : array();
        $raw_texts = isset($_POST['announcement_text']) && is_array($_POST['announcement_text'])
            ? wp_unslash($_POST['announcement_text'])
            : array();
        $raw_urls  = isset($_POST['announcement_url']) && is_array($_POST['announcement_url'])
            ? wp_unslash($_POST['announcement_url'])
            : array();

        $announcements = array();
        $row_count     = max(count($raw_tags), count($raw_texts), count($raw_urls));

        for ($i = 0; $i < $row_count; $i++) {
            $tag  = isset($raw_tags[$i]) ? strtoupper(sanitize_text_field((string) $raw_tags[$i])) : '';
            $text = isset($raw_texts[$i]) ? sanitize_text_field((string) $raw_texts[$i]) : '';
            $url  = isset($raw_urls[$i]) ? esc_url_raw(trim((string) $raw_urls[$i])) : '';

            if ($text === '') {
                continue;
            }

            $announcements[] = array(
                'tag'  => $tag !== '' ? $tag : 'UPDATE',
                'text' => $text,
                'url'  => $url !== '' ? $url : home_url('/contact-us/'),
            );
        }

        $new_settings = array(
            'banner_enabled'   => $banner_enabled,
            'announcements'    => $announcements,
            'facebook_url'     => isset($_POST['facebook_url']) ? esc_url_raw(trim((string) wp_unslash($_POST['facebook_url']))) : '',
            'instagram_url'    => isset($_POST['instagram_url']) ? esc_url_raw(trim((string) wp_unslash($_POST['instagram_url']))) : '',
            'gmail_address'    => isset($_POST['gmail_address']) ? sanitize_email(trim((string) wp_unslash($_POST['gmail_address']))) : '',
            'whatsapp_number'  => isset($_POST['whatsapp_number']) ? preg_replace('/\D+/', '', (string) wp_unslash($_POST['whatsapp_number'])) : '',
            'whatsapp_message' => isset($_POST['whatsapp_message']) ? sanitize_text_field((string) wp_unslash($_POST['whatsapp_message'])) : '',
        );

        update_option('bs_chrome_settings', $new_settings);
        $notice = __('Banner announcements and social links saved.', 'blue-sheep');
    }

    $settings = blue_sheep_get_chrome_settings();
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('8-Bit Announcement Banner & Social Links', 'blue-sheep'); ?></h1>
        <p><?php esc_html_e('Manage the scrolling 8-bit updates shown at the top of your website and your social contact buttons.', 'blue-sheep'); ?></p>

        <?php if ($notice !== '') : ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo esc_html($notice); ?></p>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <?php wp_nonce_field('bs_save_chrome_settings_action', 'bs_chrome_settings_nonce'); ?>

            <h2 class="title"><?php esc_html_e('8-Bit Announcement Banner', 'blue-sheep'); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php esc_html_e('Display Banner', 'blue-sheep'); ?></th>
                    <td>
                        <label>
                            <input
                                type="checkbox"
                                name="banner_enabled"
                                value="1"
                                <?php checked(!empty($settings['banner_enabled'])); ?>
                            >
                            <?php esc_html_e('Show the 8-bit announcement ticker at the top of the website', 'blue-sheep'); ?>
                        </label>
                    </td>
                </tr>
            </table>

            <table class="widefat striped" id="bs-announcements-table" style="max-width: 1050px; margin-bottom: 12px;">
                <thead>
                    <tr>
                        <th style="width: 140px;"><?php esc_html_e('Tag (e.g. FESTIVAL)', 'blue-sheep'); ?></th>
                        <th><?php esc_html_e('Announcement Text', 'blue-sheep'); ?></th>
                        <th style="width: 260px;"><?php esc_html_e('Click Destination URL', 'blue-sheep'); ?></th>
                        <th style="width: 90px;"><?php esc_html_e('Action', 'blue-sheep'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rows = !empty($settings['announcements'])
                        ? $settings['announcements']
                        : array(array('tag' => 'NEW', 'text' => '', 'url' => home_url('/contact-us/')));

                    foreach ($rows as $row) :
                        ?>
                        <tr class="bs-announcement-row">
                            <td>
                                <input
                                    type="text"
                                    name="announcement_tag[]"
                                    value="<?php echo esc_attr($row['tag'] ?? ''); ?>"
                                    placeholder="FESTIVAL"
                                    class="regular-text"
                                    style="width: 100%;"
                                >
                            </td>
                            <td>
                                <input
                                    type="text"
                                    name="announcement_text[]"
                                    value="<?php echo esc_attr($row['text'] ?? ''); ?>"
                                    placeholder="Enter upcoming event or update..."
                                    class="large-text"
                                    style="width: 100%;"
                                >
                            </td>
                            <td>
                                <input
                                    type="url"
                                    name="announcement_url[]"
                                    value="<?php echo esc_attr($row['url'] ?? ''); ?>"
                                    placeholder="<?php echo esc_attr(home_url('/contact-us/')); ?>"
                                    class="regular-text"
                                    style="width: 100%;"
                                >
                            </td>
                            <td>
                                <button type="button" class="button bs-remove-row">
                                    <?php esc_html_e('Remove', 'blue-sheep'); ?>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p>
                <button type="button" class="button button-secondary" id="bs-add-announcement">
                    + <?php esc_html_e('Add Announcement', 'blue-sheep'); ?>
                </button>
            </p>

            <hr style="margin: 28px 0;">

            <h2 class="title"><?php esc_html_e('Social & Contact Links', 'blue-sheep'); ?></h2>
            <p class="description"><?php esc_html_e('Used in the top utility bar and the floating buttons on the right side of the website. Leave a field blank to hide that button.', 'blue-sheep'); ?></p>

            <table class="form-table" role="presentation" style="max-width: 820px;">
                <tr>
                    <th scope="row"><label for="bs-facebook-url"><?php esc_html_e('Facebook URL', 'blue-sheep'); ?></label></th>
                    <td>
                        <input
                            type="url"
                            id="bs-facebook-url"
                            name="facebook_url"
                            value="<?php echo esc_attr($settings['facebook_url']); ?>"
                            class="regular-text"
                            placeholder="https://www.facebook.com/yourpage"
                        >
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="bs-instagram-url"><?php esc_html_e('Instagram URL', 'blue-sheep'); ?></label></th>
                    <td>
                        <input
                            type="url"
                            id="bs-instagram-url"
                            name="instagram_url"
                            value="<?php echo esc_attr($settings['instagram_url']); ?>"
                            class="regular-text"
                            placeholder="https://www.instagram.com/yourhandle"
                        >
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="bs-gmail-address"><?php esc_html_e('Gmail / Email Address', 'blue-sheep'); ?></label></th>
                    <td>
                        <input
                            type="email"
                            id="bs-gmail-address"
                            name="gmail_address"
                            value="<?php echo esc_attr($settings['gmail_address']); ?>"
                            class="regular-text"
                            placeholder="bhutanbluesheeptours@gmail.com"
                        >
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="bs-whatsapp-number"><?php esc_html_e('WhatsApp Number', 'blue-sheep'); ?></label></th>
                    <td>
                        <input
                            type="text"
                            id="bs-whatsapp-number"
                            name="whatsapp_number"
                            value="<?php echo esc_attr($settings['whatsapp_number']); ?>"
                            class="regular-text"
                            placeholder="97517000000"
                        >
                        <p class="description"><?php esc_html_e('Include country code (e.g. 97517123456). Spaces and + signs are cleaned automatically.', 'blue-sheep'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="bs-whatsapp-message"><?php esc_html_e('Default WhatsApp Message', 'blue-sheep'); ?></label></th>
                    <td>
                        <input
                            type="text"
                            id="bs-whatsapp-message"
                            name="whatsapp_message"
                            value="<?php echo esc_attr($settings['whatsapp_message']); ?>"
                            class="large-text"
                        >
                    </td>
                </tr>
            </table>

            <p class="submit">
                <button type="submit" name="bs_save_chrome_settings" value="1" class="button button-primary">
                    <?php esc_html_e('Save Banner & Social Settings', 'blue-sheep'); ?>
                </button>
            </p>
        </form>
    </div>

    <script>
    (function () {
        const tbody = document.querySelector('#bs-announcements-table tbody');
        const addBtn = document.getElementById('bs-add-announcement');
        const defaultUrl = <?php echo wp_json_encode(home_url('/contact-us/')); ?>;

        if (!tbody || !addBtn) return;

        addBtn.addEventListener('click', function () {
            const tr = document.createElement('tr');
            tr.className = 'bs-announcement-row';
            tr.innerHTML =
                '<td><input type="text" name="announcement_tag[]" value="NEW" placeholder="FESTIVAL" class="regular-text" style="width:100%;"></td>' +
                '<td><input type="text" name="announcement_text[]" value="" placeholder="Enter upcoming event or update..." class="large-text" style="width:100%;"></td>' +
                '<td><input type="url" name="announcement_url[]" value="' + defaultUrl + '" class="regular-text" style="width:100%;"></td>' +
                '<td><button type="button" class="button bs-remove-row">Remove</button></td>';
            tbody.appendChild(tr);
        });

        tbody.addEventListener('click', function (e) {
            if (!e.target.classList.contains('bs-remove-row')) return;
            const rows = tbody.querySelectorAll('.bs-announcement-row');
            if (rows.length <= 1) {
                rows[0].querySelectorAll('input').forEach(function (inp) { inp.value = ''; });
                return;
            }
            e.target.closest('tr').remove();
        });
    })();
    </script>
    <?php
}

function blue_sheep_get_page_theme_class(): string {
    if (is_front_page()) {
        return 'bs-theme-home';
    }

    if (is_post_type_archive('bsbm_destination') || is_singular('bsbm_destination')) {
        return 'bs-theme-destinations';
    }

    if (is_post_type_archive('bsbm_tour') || is_singular('bsbm_tour')) {
        return 'bs-theme-tours';
    }

    if (is_post_type_archive('bsbm_experience') || is_singular('bsbm_experience')) {
        return 'bs-theme-experiences';
    }

    if (is_post_type_archive('bsbm_journal') || is_singular('bsbm_journal')) {
        return 'bs-theme-journal';
    }

    if (is_page('about-us')) {
        return 'bs-theme-about';
    }

    if (is_page('gallery')) {
        return 'bs-theme-gallery';
    }

    if (is_page('contact-us')) {
        return 'bs-theme-contact';
    }

    return 'bs-theme-home';
}

function blue_sheep_add_body_theme_class(array $classes): array {
    $classes[] = blue_sheep_get_page_theme_class();
    return $classes;
}
add_filter('body_class', 'blue_sheep_add_body_theme_class');

function blue_sheep_is_enquiry_success_request(): bool {
    return isset($_GET['bsbm_enquiry'])
        && is_string($_GET['bsbm_enquiry'])
        && sanitize_key(wp_unslash($_GET['bsbm_enquiry'])) === 'success';
}

function blue_sheep_enqueue_assets() {
    wp_enqueue_style(
        'blue-sheep-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Dancing+Script:wght@400;500;600;700&family=Silkscreen:wght@400;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'blue-sheep-style',
        get_stylesheet_uri(),
        array('blue-sheep-google-fonts'),
        wp_get_theme()->get('Version')
    );

    $mobile_deps = array('blue-sheep-style');

    $chrome_css = get_theme_file_path('/assets/css/chrome.css');
    if (file_exists($chrome_css)) {
        wp_enqueue_style(
            'blue-sheep-chrome',
            get_theme_file_uri('/assets/css/chrome.css'),
            array('blue-sheep-style'),
            filemtime($chrome_css)
        );
        $mobile_deps[] = 'blue-sheep-chrome';
    }

    $hero_anim_css = get_theme_file_path('/assets/css/hero-animations.css');
    if (file_exists($hero_anim_css)) {
        wp_enqueue_style(
            'blue-sheep-hero-animations',
            get_theme_file_uri('/assets/css/hero-animations.css'),
            array('blue-sheep-chrome'),
            filemtime($hero_anim_css)
        );
        $mobile_deps[] = 'blue-sheep-hero-animations';
    }

    $inner_css = get_theme_file_path('/assets/css/inner-pages.css');
    if (file_exists($inner_css)) {
        wp_enqueue_style(
            'blue-sheep-inner-pages',
            get_theme_file_uri('/assets/css/inner-pages.css'),
            array('blue-sheep-hero-animations'),
            filemtime($inner_css)
        );
        $mobile_deps[] = 'blue-sheep-inner-pages';
    }

    $single_css = get_theme_file_path('/assets/css/single-pages.css');
    if (file_exists($single_css)) {
        wp_enqueue_style(
            'blue-sheep-single-pages',
            get_theme_file_uri('/assets/css/single-pages.css'),
            array('blue-sheep-inner-pages'),
            filemtime($single_css)
        );
        $mobile_deps[] = 'blue-sheep-single-pages';
    }

    $header_transition_js = get_theme_file_path('/assets/js/header-transition.js');
    if (file_exists($header_transition_js)) {
        wp_enqueue_script(
            'blue-sheep-header-transition',
            get_theme_file_uri('/assets/js/header-transition.js'),
            array(),
            filemtime($header_transition_js),
            true
        );
    }

    wp_enqueue_script(
        'blue-sheep-prayer-flag-hover',
        get_theme_file_uri('/assets/js/prayer-flag-hover.js'),
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    wp_localize_script(
        'blue-sheep-prayer-flag-hover',
        'blueSheepPrayerFlag',
        array(
            'videoUrl' => get_theme_file_uri('/assets/videos/hover.mp4'),
            'imageUrl' => get_theme_file_uri('/assets/images/flag.png'),
        )
    );

    $scroll_js = get_theme_file_path('/assets/js/scroll-progress.js');
    if (file_exists($scroll_js)) {
        wp_enqueue_script(
            'blue-sheep-scroll-progress',
            get_theme_file_uri('/assets/js/scroll-progress.js'),
            array(),
            filemtime($scroll_js),
            true
        );
    }

    if (is_front_page()) {
        $hero_js = get_theme_file_path('/assets/js/hero-slider.js');
        if (file_exists($hero_js)) {
            wp_enqueue_script(
                'blue-sheep-hero-slider',
                get_theme_file_uri('/assets/js/hero-slider.js'),
                array(),
                filemtime($hero_js),
                true
            );
        }

        $dest_marquee_js = get_theme_file_path('/assets/js/destination-marquee.js');
        if (file_exists($dest_marquee_js)) {
            wp_enqueue_script(
                'blue-sheep-destination-marquee',
                get_theme_file_uri('/assets/js/destination-marquee.js'),
                array(),
                filemtime($dest_marquee_js),
                true
            );
        }

        $sakura_css = get_theme_file_path('/assets/css/sakura-backdrop.css');
        if (file_exists($sakura_css)) {
            wp_enqueue_style(
                'blue-sheep-sakura-backdrop',
                get_theme_file_uri('/assets/css/sakura-backdrop.css'),
                array('blue-sheep-hero-animations'),
                filemtime($sakura_css)
            );
            $mobile_deps[] = 'blue-sheep-sakura-backdrop';
        }

        $sakura_js = get_theme_file_path('/assets/js/sakura-backdrop.js');
        if (file_exists($sakura_js)) {
            wp_enqueue_script(
                'blue-sheep-sakura-backdrop',
                get_theme_file_uri('/assets/js/sakura-backdrop.js'),
                array(),
                filemtime($sakura_js),
                true
            );
        }
        $intro_heritage_css = get_theme_file_path('/assets/css/intro-heritage.css');
        if (file_exists($intro_heritage_css)) {
            wp_enqueue_style(
                'blue-sheep-intro-heritage',
                get_theme_file_uri('/assets/css/intro-heritage.css'),
                array('blue-sheep-hero-animations'),
                filemtime($intro_heritage_css)
            );
            $mobile_deps[] = 'blue-sheep-intro-heritage';
        }

        $intro_heritage_js = get_theme_file_path('/assets/js/intro-heritage.js');
        if (file_exists($intro_heritage_js)) {
            wp_enqueue_script(
                'blue-sheep-intro-heritage',
                get_theme_file_uri('/assets/js/intro-heritage.js'),
                array(),
                filemtime($intro_heritage_js),
                true
            );
        }

        $flight_css = get_theme_file_path('/assets/css/flight-journey.css');
        if (file_exists($flight_css)) {
            wp_enqueue_style(
                'blue-sheep-flight-journey',
                get_theme_file_uri('/assets/css/flight-journey.css'),
                array('blue-sheep-hero-animations'),
                filemtime($flight_css)
            );
            $mobile_deps[] = 'blue-sheep-flight-journey';
        }

        $flight_js = get_theme_file_path('/assets/js/flight-journey.js');
        if (file_exists($flight_js)) {
            wp_enqueue_script(
                'blue-sheep-flight-journey',
                get_theme_file_uri('/assets/js/flight-journey.js'),
                array(),
                filemtime($flight_js),
                true
            );
        }
    }

    $reveal_js = get_theme_file_path('/assets/js/scroll-reveal.js');
    if (file_exists($reveal_js)) {
        wp_enqueue_script(
            'blue-sheep-scroll-reveal',
            get_theme_file_uri('/assets/js/scroll-reveal.js'),
            array(),
            filemtime($reveal_js),
            true
        );
    }

    if (is_page('gallery')) {
        $lightbox_js = get_theme_file_path('/assets/js/gallery-lightbox.js');
        if (file_exists($lightbox_js)) {
            wp_enqueue_script(
                'blue-sheep-gallery-lightbox',
                get_theme_file_uri('/assets/js/gallery-lightbox.js'),
                array(),
                filemtime($lightbox_js),
                true
            );
        }
    }

    $modal_css = get_theme_file_path('/assets/css/modal.css');
    if (file_exists($modal_css)) {
        wp_enqueue_style(
            'blue-sheep-modal',
            get_theme_file_uri('/assets/css/modal.css'),
            array('blue-sheep-hero-animations'),
            filemtime($modal_css)
        );
        $mobile_deps[] = 'blue-sheep-modal';
    }

    $modal_js = get_theme_file_path('/assets/js/enquiry-modal.js');
    if (file_exists($modal_js)) {
        wp_enqueue_script(
            'blue-sheep-enquiry-modal',
            get_theme_file_uri('/assets/js/enquiry-modal.js'),
            array(),
            filemtime($modal_js),
            true
        );
    }

    if (blue_sheep_is_enquiry_success_request()) {
        $ack_css = get_theme_file_path('/assets/css/acknowledgement-modal.css');
        if (file_exists($ack_css)) {
            wp_enqueue_style(
                'blue-sheep-acknowledgement-modal',
                get_theme_file_uri('/assets/css/acknowledgement-modal.css'),
                array('blue-sheep-style'),
                filemtime($ack_css)
            );
            $mobile_deps[] = 'blue-sheep-acknowledgement-modal';
        }

        $ack_js = get_theme_file_path('/assets/js/acknowledgement-modal.js');
        if (file_exists($ack_js)) {
            wp_enqueue_script(
                'blue-sheep-acknowledgement-modal',
                get_theme_file_uri('/assets/js/acknowledgement-modal.js'),
                array(),
                filemtime($ack_js),
                true
            );
        }
    }

    $mobile_css = get_theme_file_path('/assets/css/mobile-responsive.css');
    if (file_exists($mobile_css)) {
        wp_enqueue_style(
            'blue-sheep-mobile-responsive',
            get_theme_file_uri('/assets/css/mobile-responsive.css'),
            $mobile_deps,
            filemtime($mobile_css)
        );
    }
}
add_action('wp_enqueue_scripts', 'blue_sheep_enqueue_assets');

function blue_sheep_render_floating_widgets(): void {
    $links = blue_sheep_get_contact_links();
    ?>
    <div class="bs-floating-dock" aria-label="<?php esc_attr_e('Quick social and navigation actions', 'blue-sheep'); ?>">
        <button
            type="button"
            id="bs-scroll-top"
            class="bs-scroll-top"
            aria-label="<?php esc_attr_e('Scroll back to top', 'blue-sheep'); ?>"
            title="<?php esc_attr_e('Back to top', 'blue-sheep'); ?>"
        >
            <svg class="bs-scroll-top__ring" viewBox="0 0 44 44" aria-hidden="true">
                <circle class="bs-scroll-top__track" cx="22" cy="22" r="19"></circle>
                <circle class="bs-scroll-top__progress" cx="22" cy="22" r="19"></circle>
            </svg>
            <svg class="bs-scroll-top__arrow" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 19V5m0 0l-6 6m6-6l6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        <?php if (!empty($links['facebook'])) : ?>
            <a
                class="bs-fab bs-fab--facebook"
                href="<?php echo esc_url($links['facebook']); ?>"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="<?php esc_attr_e('Follow Bhutan Blue Sheep on Facebook', 'blue-sheep'); ?>"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M13.5 22v-8.2h2.8l.42-3.2H13.5V8.55c0-.93.26-1.56 1.6-1.56h1.7V4.12c-.3-.04-1.31-.12-2.5-.12-2.47 0-4.16 1.5-4.16 4.27v2.33H7.35v3.2h2.79V22h3.36Z"/>
                </svg>
                <span class="bs-fab__tooltip">Follow on Facebook</span>
            </a>
        <?php endif; ?>

        <?php if (!empty($links['instagram'])) : ?>
            <a
                class="bs-fab bs-fab--instagram"
                href="<?php echo esc_url($links['instagram']); ?>"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="<?php esc_attr_e('Follow Bhutan Blue Sheep on Instagram', 'blue-sheep'); ?>"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5Zm9.65 1.4a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4Z"/>
                </svg>
                <span class="bs-fab__tooltip">Follow on Instagram</span>
            </a>
        <?php endif; ?>

        <?php if (!empty($links['whatsapp_url'])) : ?>
            <a
                class="bs-fab bs-fab--whatsapp"
                href="<?php echo esc_url($links['whatsapp_url']); ?>"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="<?php esc_attr_e('Chat with Bhutan Blue Sheep on WhatsApp', 'blue-sheep'); ?>"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.24-1.64a11.9 11.9 0 0 0 5.82 1.48h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.25-6.2-3.51-8.4Zm-8.46 18.34h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.7.97.99-3.6-.24-.37a9.87 9.87 0 0 1-1.52-5.26c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.91a9.84 9.84 0 0 1 2.9 7c0 5.47-4.44 9.9-9.93 9.9Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
                </svg>
                <span class="bs-fab__tooltip">Chat on WhatsApp</span>
            </a>
        <?php endif; ?>
    </div>
    <?php
}
add_action('wp_footer', 'blue_sheep_render_floating_widgets');

function blue_sheep_render_enquiry_modal(): void {
    get_template_part('template-parts/enquiry-modal');
}
add_action('wp_footer', 'blue_sheep_render_enquiry_modal');

function blue_sheep_render_acknowledgement_modal(): void {
    if (!blue_sheep_is_enquiry_success_request()) {
        return;
    }

    get_template_part('template-parts/enquiry-acknowledgement-modal');
}
add_action('wp_footer', 'blue_sheep_render_acknowledgement_modal');