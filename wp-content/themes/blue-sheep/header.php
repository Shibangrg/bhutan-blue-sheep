<?php

if (!defined('ABSPATH')) {
    exit;
}

$bs_page_theme    = function_exists('blue_sheep_get_page_theme_class') ? blue_sheep_get_page_theme_class() : 'bs-theme-home';
$bs_contact_links = function_exists('blue_sheep_get_contact_links') ? blue_sheep_get_contact_links() : array();
$bs_show_ticker   = function_exists('blue_sheep_is_ticker_enabled') && blue_sheep_is_ticker_enabled();
$bs_announcements = $bs_show_ticker && function_exists('blue_sheep_get_ticker_announcements')
    ? blue_sheep_get_ticker_announcements()
    : array();

$bs_has_socials = !empty($bs_contact_links['facebook'])
    || !empty($bs_contact_links['instagram'])
    || !empty($bs_contact_links['gmail_url'])
    || !empty($bs_contact_links['whatsapp_url']);
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?> class="<?php echo esc_attr($bs_page_theme); ?>">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ($bs_show_ticker || $bs_has_socials) : ?>
<div class="bs-top-chrome" role="region" aria-label="<?php esc_attr_e('Latest updates and social links', 'blue-sheep'); ?>">
    <div class="bs-top-chrome__inner">

        <?php if ($bs_show_ticker) : ?>
            <div class="bs-ticker">
                <span class="bs-ticker__badge" aria-hidden="true">
                    <span class="bs-ticker__dot"></span>
                    LIVE
                </span>

                <div class="bs-ticker__viewport">
                    <div class="bs-ticker__track">
                        <?php for ($loop = 0; $loop < 2; $loop++) : ?>
                            <div class="bs-ticker__group"<?php echo $loop === 1 ? ' aria-hidden="true"' : ''; ?>>
                                <?php foreach ($bs_announcements as $item) : ?>
                                    <a
                                        class="bs-ticker__item"
                                        href="<?php echo esc_url($item['url']); ?>"
                                        <?php echo $loop === 1 ? 'tabindex="-1"' : ''; ?>
                                    >
                                        <span class="bs-ticker__tag">[<?php echo esc_html($item['tag']); ?>]</span>
                                        <span class="bs-ticker__text"><?php echo esc_html($item['text']); ?></span>
                                    </a>
                                    <span class="bs-ticker__sep" aria-hidden="true">◆</span>
                                <?php endforeach; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($bs_has_socials) : ?>
            <div class="bs-top-socials" aria-label="<?php esc_attr_e('Social and contact channels', 'blue-sheep'); ?>">
                <?php if (!empty($bs_contact_links['facebook'])) : ?>
                    <a
                        class="bs-social-link bs-social-link--facebook"
                        href="<?php echo esc_url($bs_contact_links['facebook']); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Facebook"
                        title="Follow us on Facebook"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor" d="M13.5 22v-8.2h2.8l.42-3.2H13.5V8.55c0-.93.26-1.56 1.6-1.56h1.7V4.12c-.3-.04-1.31-.12-2.5-.12-2.47 0-4.16 1.5-4.16 4.27v2.33H7.35v3.2h2.79V22h3.36Z"/>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (!empty($bs_contact_links['instagram'])) : ?>
                    <a
                        class="bs-social-link bs-social-link--instagram"
                        href="<?php echo esc_url($bs_contact_links['instagram']); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram"
                        title="Follow us on Instagram"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor" d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5Zm9.65 1.4a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4Z"/>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (!empty($bs_contact_links['gmail_url'])) : ?>
                    <a
                        class="bs-social-link bs-social-link--gmail"
                        href="<?php echo esc_url($bs_contact_links['gmail_url']); ?>"
                        aria-label="Email via Gmail"
                        title="Email us: <?php echo esc_attr($bs_contact_links['gmail']); ?>"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 3.2-8 5-8-5V6l8 5 8-5v1.2Z"/>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (!empty($bs_contact_links['whatsapp_url'])) : ?>
                    <a
                        class="bs-social-link bs-social-link--whatsapp"
                        href="<?php echo esc_url($bs_contact_links['whatsapp_url']); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp"
                        title="Chat on WhatsApp"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor" d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.24-1.64a11.9 11.9 0 0 0 5.82 1.48h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.25-6.2-3.51-8.4Zm-8.46 18.34h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.7.97.99-3.6-.24-.37a9.87 9.87 0 0 1-1.52-5.26c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.91a9.84 9.84 0 0 1 2.9 7c0 5.47-4.44 9.9-9.93 9.9Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>

<header class="site-header">
    <div class="site-header__inner">

        <a
            class="site-brand"
            href="<?php echo esc_url(home_url('/')); ?>"
            aria-label="<?php esc_attr_e('Bhutan Blue Sheep Tours and Travels Home', 'blue-sheep'); ?>"
        >
            <span class="site-brand__media">
                <img
                    class="site-brand__logo"
                    src="<?php echo esc_url(get_theme_file_uri('/assets/images/logo.png')); ?>"
                    alt=""
                >

                <video
                    class="site-brand__video"
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    aria-hidden="true"
                    tabindex="-1"
                >
                    <source
                        src="<?php echo esc_url(get_theme_file_uri('/assets/videos/header-transition.mp4')); ?>"
                        type="video/mp4"
                    >
                </video>
            </span>

            <span class="site-brand__name">
                Bhutan Blue Sheep
            </span>
        </a>

        <button
            class="site-navigation__toggle"
            type="button"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="primary-navigation"
        >
            <span class="menu-toggle__line"></span>
            <span class="menu-toggle__line"></span>
            <span class="menu-toggle__line"></span>
        </button>

        <nav
            id="primary-navigation"
            class="site-navigation"
            aria-label="<?php esc_attr_e('Primary navigation', 'blue-sheep'); ?>"
        >
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'fallback_cb'    => false,
            ));
            ?>
        </nav>

    </div>
</header>