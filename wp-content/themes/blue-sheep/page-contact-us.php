<?php
/**
 * Contact Us Page Template (Split Layout: Explore More Left + Enquiry Form Right).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$bs_links = function_exists('blue_sheep_get_contact_links')
    ? blue_sheep_get_contact_links()
    : array();

$dest_url    = get_post_type_archive_link('bsbm_destination') ?: home_url('/destinations/');
$tours_url   = get_post_type_archive_link('bsbm_tour') ?: home_url('/tour-packages/');
$exp_url     = get_post_type_archive_link('bsbm_experience') ?: home_url('/experiences/');
$journal_url = get_post_type_archive_link('bsbm_journal') ?: home_url('/travel-journal/');
$gallery_url = home_url('/gallery/');

// Pull up to 3 published Tours (falling back to Destinations) using get_posts()
// so the main page loop and the_content() remain completely untouched.
$explore_items = get_posts(array(
    'post_type'      => 'bsbm_tour',
    'post_status'    => 'publish',
    'posts_per_page' => 3,
    'orderby'        => 'date',
    'order'          => 'DESC',
));

$explore_label = __('Featured Tour Packages', 'blue-sheep');

if (empty($explore_items)) {
    $explore_items = get_posts(array(
        'post_type'      => 'bsbm_destination',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));
    $explore_label = __('Featured Destinations', 'blue-sheep');
}

while (have_posts()) :
    the_post();

    $contact_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<main id="main-content" class="contact-page">

    <!-- Contact Hero -->
    <section
        class="contact-hero <?php echo $contact_image ? 'contact-hero--image' : 'contact-hero--no-image'; ?>"
        <?php if ($contact_image) : ?>
            style="background-image: url('<?php echo esc_url($contact_image); ?>');"
        <?php endif; ?>
    >
        <div class="contact-hero__overlay">
            <div class="site-container">

                <p class="contact-hero__eyebrow">
                    Get in Touch
                </p>

                <h1><?php the_title(); ?></h1>

                <p class="contact-hero__description">
                    Have a question or thinking about visiting Bhutan?
                    We'd love to hear from you and help you start
                    planning your journey.
                </p>

            </div>
        </div>
    </section>

    <!-- Contact Main Split: Explore More (Left) + Enquiry Form (Right) -->
    <section class="contact-main">
        <div class="site-container">

            <div class="contact-layout">

                <!-- LEFT COLUMN: EXPLORE MORE -->
                <aside class="contact-explore" aria-label="<?php esc_attr_e('Explore more of Bhutan', 'blue-sheep'); ?>">

                    <div class="contact-explore__intro">
                        <p class="contact-section__eyebrow">
                            Explore More
                        </p>

                        <h2>Inspiration for Your Bhutan Journey</h2>

                        <p>
                            Still deciding where to go or which festival to witness? Browse our curated valleys, journeys, and cultural experiences while you put your enquiry together.
                        </p>
                    </div>

                    <!-- Quick Explore Cards -->
                    <div class="contact-explore__grid">
                        <a class="contact-explore-tile" href="<?php echo esc_url($dest_url); ?>">
                            <span class="contact-explore-tile__tag">Valleys & Dzongs</span>
                            <strong>Destinations</strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>

                        <a class="contact-explore-tile" href="<?php echo esc_url($tours_url); ?>">
                            <span class="contact-explore-tile__tag">Tailored Routes</span>
                            <strong>Tour Packages</strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>

                        <a class="contact-explore-tile" href="<?php echo esc_url($exp_url); ?>">
                            <span class="contact-explore-tile__tag">Living Culture</span>
                            <strong>Experiences</strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>

                        <a class="contact-explore-tile" href="<?php echo esc_url($gallery_url); ?>">
                            <span class="contact-explore-tile__tag">Visual Stories</span>
                            <strong>Photo Gallery</strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>
                    </div>

                    <!-- Live Featured Previews -->
                    <?php if (!empty($explore_items)) : ?>
                        <div class="contact-explore__featured">
                            <h3 class="contact-explore__subheading">
                                <?php echo esc_html($explore_label); ?>
                            </h3>

                            <div class="contact-explore__list">
                                <?php foreach ($explore_items as $item) :
                                    $item_thumb = get_the_post_thumbnail_url($item->ID, 'medium');
                                    $item_excerpt = wp_trim_words(get_the_excerpt($item->ID), 12, '...');
                                    ?>
                                    <a class="contact-explore-item" href="<?php echo esc_url(get_permalink($item->ID)); ?>">
                                        <span class="contact-explore-item__thumb">
                                            <?php if ($item_thumb) : ?>
                                                <img
                                                    src="<?php echo esc_url($item_thumb); ?>"
                                                    alt="<?php echo esc_attr(get_the_title($item->ID)); ?>"
                                                    loading="lazy"
                                                >
                                            <?php else : ?>
                                                <span class="contact-explore-item__fallback" aria-hidden="true"></span>
                                            <?php endif; ?>
                                        </span>

                                        <span class="contact-explore-item__body">
                                            <strong><?php echo esc_html(get_the_title($item->ID)); ?></strong>
                                            <?php if ($item_excerpt !== '') : ?>
                                                <span><?php echo esc_html($item_excerpt); ?></span>
                                            <?php endif; ?>
                                        </span>

                                        <span class="contact-explore-item__arrow" aria-hidden="true">→</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Direct Contact Channels -->
                    <div class="contact-explore__direct">
                        <h3 class="contact-explore__subheading">
                            Reach Us Directly
                        </h3>

                        <ul class="contact-direct-list">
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
                                        Chat with us on WhatsApp
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <p class="contact-explore__journal-link">
                            Looking for travel tips? <a href="<?php echo esc_url($journal_url); ?>">Read the Bhutan Travel Journal →</a>
                        </p>
                    </div>

                </aside>

                <!-- RIGHT COLUMN: ENQUIRY FORM CARD -->
                <div class="contact-form-column">
                    <div class="contact-content">
                        <div class="contact-form-header">
                            <p class="contact-section__eyebrow">
                                Start a Conversation
                            </p>
                            <h2>Let's Plan Your Bhutan Journey</h2>
                            <p>
                                Share your travel dates, group size, and interests below. We'll respond personally with a tailored itinerary and brochure.
                            </p>
                        </div>

                        <?php the_content(); ?>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Contact Call to Action -->
    <section class="contact-cta">
        <div class="site-container">

            <p class="contact-section__eyebrow">
                Discover the Kingdom of Happiness
            </p>

            <h2>Your Journey Begins with a Conversation</h2>

            <p>
                Share your ideas and let us help you explore
                the possibilities of travelling through Bhutan.
            </p>

        </div>
    </section>

</main>

<?php
endwhile;

get_footer();