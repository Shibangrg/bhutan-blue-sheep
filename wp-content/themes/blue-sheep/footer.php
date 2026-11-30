<?php
if (!defined('ABSPATH')) {
    exit;
}

$bs_links = function_exists('blue_sheep_get_contact_links')
    ? blue_sheep_get_contact_links()
    : array();

$dest_url    = get_post_type_archive_link('bsbm_destination') ?: home_url('/destinations/');
$tours_url   = get_post_type_archive_link('bsbm_tour') ?: home_url('/tour-packages/');
$exp_url     = get_post_type_archive_link('bsbm_experience') ?: home_url('/experiences/');
$journal_url = get_post_type_archive_link('bsbm_journal') ?: home_url('/travel-journal/');
?>

<footer class="site-footer bs-footer">

    <!-- Layered Himalayan Ridge Transition -->
    <div class="bs-footer__ridge" aria-hidden="true">
        <svg viewBox="0 0 1440 96" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M0,76 L150,42 L290,64 L470,22 L640,56 L820,14 L1010,54 L1190,26 L1335,52 L1440,34 L1440,96 L0,96 Z"
                fill="#173d32"
                fill-opacity="0.45"
            />
            <path
                d="M0,84 L195,50 L365,72 L560,34 L745,68 L945,28 L1135,64 L1305,38 L1440,60 L1440,96 L0,96 Z"
                fill="#0c221b"
            />
        </svg>
    </div>

    <div class="bs-footer__body">
        <div class="site-container">
            <div class="bs-footer__grid">

                <!-- Column 1: Brand Identity -->
                <div class="bs-footer__col bs-footer__brand-col">
                    <a class="bs-footer__brand" href="<?php echo esc_url(home_url('/')); ?>">
                        <img
                            class="bs-footer__logo"
                            src="<?php echo esc_url(get_theme_file_uri('/assets/images/logo.png')); ?>"
                            alt=""
                            loading="lazy"
                        >
                        <span class="bs-footer__brand-name">Bhutan Blue Sheep</span>
                    </a>

                    <p class="bs-footer__tagline">
                        Locally crafted journeys across the Kingdom of Bhutan—weaving sacred festivals, Himalayan valleys, and authentic Bhutanese hospitality into every itinerary.
                    </p>

                    <div class="bs-footer__license">
                        <span class="bs-footer__license-dot" aria-hidden="true"></span>
                        <span>Licensed Local Bhutan Tour Operator</span>
                    </div>
                </div>

                <!-- Column 2: Explore -->
                <div class="bs-footer__col">
                    <h3 class="bs-footer__heading">Explore Bhutan</h3>
                    <ul class="bs-footer__links">
                        <li><a href="<?php echo esc_url($dest_url); ?>">Destinations</a></li>
                        <li><a href="<?php echo esc_url($tours_url); ?>">Tour Packages</a></li>
                        <li><a href="<?php echo esc_url($exp_url); ?>">Experiences</a></li>
                        <li><a href="<?php echo esc_url($journal_url); ?>">Travel Journal</a></li>
                        <li><a href="<?php echo esc_url(home_url('/gallery/')); ?>">Photo Gallery</a></li>
                    </ul>
                </div>

                <!-- Column 3: Company -->
                <div class="bs-footer__col">
                    <h3 class="bs-footer__heading">Plan With Us</h3>
                    <?php if (has_nav_menu('footer')) : ?>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'bs-footer__links',
                            'depth'          => 1,
                        ));
                        ?>
                    <?php else : ?>
                        <ul class="bs-footer__links">
                            <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">Our Story</a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Request a Custom Quote</a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Bhutan Visa & SDF Guidance</a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Festival & Group Enquiries</a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Column 4: Direct Contact & Socials -->
                <div class="bs-footer__col">
                    <h3 class="bs-footer__heading">Get in Touch</h3>

                    <ul class="bs-footer__contact-list">
                        <li>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            </svg>
                            <span>Thimphu, Kingdom of Bhutan</span>
                        </li>

                        <?php if (!empty($bs_links['gmail_url']) && !empty($bs_links['gmail'])) : ?>
                            <li>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <a href="<?php echo esc_url($bs_links['gmail_url']); ?>">
                                    <?php echo esc_html($bs_links['gmail']); ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (!empty($bs_links['whatsapp_url'])) : ?>
                            <li>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.34 1.78.65 2.62a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.46-1.22a2 2 0 0 1 2.11-.45c.84.31 1.72.53 2.62.65A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <a href="<?php echo esc_url($bs_links['whatsapp_url']); ?>" target="_blank" rel="noopener noreferrer">
                                    Chat Directly on WhatsApp
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <div class="bs-footer__socials" aria-label="<?php esc_attr_e('Social media links', 'blue-sheep'); ?>">
                        <?php if (!empty($bs_links['facebook'])) : ?>
                            <a class="bs-footer__social bs-footer__social--fb" href="<?php echo esc_url($bs_links['facebook']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 22v-8.2h2.8l.42-3.2H13.5V8.55c0-.93.26-1.56 1.6-1.56h1.7V4.12c-.3-.04-1.31-.12-2.5-.12-2.47 0-4.16 1.5-4.16 4.27v2.33H7.35v3.2h2.79V22h3.36Z"/></svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($bs_links['instagram'])) : ?>
                            <a class="bs-footer__social bs-footer__social--ig" href="<?php echo esc_url($bs_links['instagram']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5Zm9.65 1.4a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4Z"/></svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($bs_links['gmail_url'])) : ?>
                            <a class="bs-footer__social bs-footer__social--mail" href="<?php echo esc_url($bs_links['gmail_url']); ?>" aria-label="Email">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 3.2-8 5-8-5V6l8 5 8-5v1.2Z"/></svg>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($bs_links['whatsapp_url'])) : ?>
                            <a class="bs-footer__social bs-footer__social--wa" href="<?php echo esc_url($bs_links['whatsapp_url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.24-1.64a11.9 11.9 0 0 0 5.82 1.48h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.25-6.2-3.51-8.4Zm-8.46 18.34h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.7.97.99-3.6-.24-.37a9.87 9.87 0 0 1-1.52-5.26c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.91a9.84 9.84 0 0 1 2.9 7c0 5.47-4.44 9.9-9.93 9.9Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <div class="bs-footer__bottom">
                <p class="bs-footer__copyright">
                    © <?php echo esc_html(wp_date('Y')); ?>
                    <?php bloginfo('name'); ?>.
                    <?php esc_html_e('All rights reserved.', 'blue-sheep'); ?>
                </p>

                <p class="bs-footer__craft">
                    Crafted in Thimphu · Kingdom of Bhutan
                </p>
            </div>
        </div>
    </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>