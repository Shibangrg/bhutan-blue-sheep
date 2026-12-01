<?php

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

$contact_faqs = array(
    array(
        'question' => __('Do I need to pay anything when I submit an enquiry?', 'blue-sheep'),
        'answer'   => __('No. Submitting an enquiry is completely free and carries no obligation. We prepare a tailored itinerary and clear written quotation first, and you only move forward once you approve your final plan.', 'blue-sheep'),
    ),
    array(
        'question' => __('Why are tour prices not listed on the website?', 'blue-sheep'),
        'answer'   => __('Every Bhutan journey varies by travel season, group size, hotel category (certified 3-star, boutique, or luxury lodges), and route length. Quoting individually ensures you never overpay for inclusions you do not need and receive an exact breakdown of the Sustainable Development Fee (SDF) and services.', 'blue-sheep'),
    ),
    array(
        'question' => __('Do you handle Bhutan visas, permits, and flights?', 'blue-sheep'),
        'answer'   => __('Yes. Once your itinerary is confirmed, our Thimphu office processes your Bhutan tourist visa or regional entry permits, arranges SDF clearance, and coordinates Drukair or Bhutan Airlines flights into Paro International Airport.', 'blue-sheep'),
    ),
    array(
        'question' => __('Can both international travelers and Indian nationals book with you?', 'blue-sheep'),
        'answer'   => __('Yes. We design private cultural tours, treks, family holidays, and group journeys for both international guests and regional travelers from India, Bangladesh, and the Maldives.', 'blue-sheep'),
    ),
    array(
        'question' => __('How far in advance should I enquire?', 'blue-sheep'),
        'answer'   => __('For spring (March–May) and autumn (September–November)—especially around major festivals like Paro, Punakha, and Thimphu Tshechus—reaching out 3 to 6 months ahead secures the best boutique hotels and flight seats. For quieter winter or summer trips, 4 to 8 weeks is usually comfortable.', 'blue-sheep'),
    ),
);

while (have_posts()) :
    the_post();

    $contact_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<main id="main-content" class="contact-page">

    <section
        class="contact-hero <?php echo $contact_image ? 'contact-hero--image' : 'contact-hero--no-image'; ?>"
        <?php if ($contact_image) : ?>
            style="background-image: url('<?php echo esc_url($contact_image); ?>');"
        <?php endif; ?>
    >
        <div class="contact-hero__overlay">
            <div class="site-container">

                <p class="contact-hero__eyebrow">
                    <?php esc_html_e('Thimphu, Bhutan • Licensed Local Operator Since 2014', 'blue-sheep'); ?>
                </p>

                <h1><?php the_title(); ?></h1>

                <p class="contact-hero__description">
                    <?php esc_html_e('Tell us when you hope to travel, what draws you to the Kingdom, and how you like to explore. Our team in Thimphu will craft a personalized itinerary and transparent quotation with zero obligation.', 'blue-sheep'); ?>
                </p>

            </div>
        </div>
    </section>

    <section class="contact-steps" aria-label="<?php esc_attr_e('How custom trip planning works', 'blue-sheep'); ?>">
        <div class="site-container">
            <div class="contact-steps__grid">
                <div class="contact-step-card">
                    <span class="contact-step-card__num">01</span>
                    <div class="contact-step-card__body">
                        <h3><?php esc_html_e('Share Your Ideas', 'blue-sheep'); ?></h3>
                        <p><?php esc_html_e('Send your preferred dates, group size, and interests—or pick a tour package as a starting point.', 'blue-sheep'); ?></p>
                    </div>
                </div>

                <div class="contact-step-card">
                    <span class="contact-step-card__num">02</span>
                    <div class="contact-step-card__body">
                        <h3><?php esc_html_e('Receive Your Tailored Proposal', 'blue-sheep'); ?></h3>
                        <p><?php esc_html_e('Within 24 hours, get a custom day-by-day itinerary and itemized PDF quotation covering SDF, permits, and stays.', 'blue-sheep'); ?></p>
                    </div>
                </div>

                <div class="contact-step-card">
                    <span class="contact-step-card__num">03</span>
                    <div class="contact-step-card__body">
                        <h3><?php esc_html_e('Refine at Your Pace', 'blue-sheep'); ?></h3>
                        <p><?php esc_html_e('Adjust hotels, pacing, or stops as many times as you like. Confirm only once every detail feels right.', 'blue-sheep'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-main">
        <div class="site-container">

            <div class="contact-layout">

                <aside class="contact-explore" aria-label="<?php esc_attr_e('Explore more of Bhutan', 'blue-sheep'); ?>">

                    <div class="contact-explore__direct">
                        <span class="contact-license-pill">
                            <?php esc_html_e('Department of Tourism License #1031195', 'blue-sheep'); ?>
                        </span>

                        <h3 class="contact-explore__subheading">
                            <?php esc_html_e('Reach Our Thimphu Office', 'blue-sheep'); ?>
                        </h3>

                        <ul class="contact-direct-list">
                            <li>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                <span><?php esc_html_e('Babesa Express Highway, Thimphu, Bhutan', 'blue-sheep'); ?></span>
                            </li>

                            <li>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                    <polyline points="12 7 12 12 15.5 14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span><?php esc_html_e('Mon – Sat, 9:00 AM – 6:00 PM (Bhutan Time, UTC+6)', 'blue-sheep'); ?></span>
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
                                        <?php esc_html_e('+975 17609980 (Phone / WhatsApp)', 'blue-sheep'); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <p class="contact-direct-promise">
                            <?php esc_html_e('Direct replies from our local travel specialists within 24 hours—no automated bots and no upfront payment required.', 'blue-sheep'); ?>
                        </p>

                        <p class="contact-explore__journal-link">
                            <?php esc_html_e('Looking for visa & festival tips?', 'blue-sheep'); ?>
                            <a href="<?php echo esc_url($journal_url); ?>">
                                <?php esc_html_e('Read the Bhutan Travel Journal', 'blue-sheep'); ?> →
                            </a>
                        </p>
                    </div>

                    <div class="contact-explore__intro">
                        <p class="contact-section__eyebrow">
                            <?php esc_html_e('Explore More', 'blue-sheep'); ?>
                        </p>

                        <h2><?php esc_html_e('Inspiration for Your Bhutan Journey', 'blue-sheep'); ?></h2>

                        <p>
                            <?php esc_html_e('Still deciding where to go or which festival to witness? Browse our curated valleys, journeys, and cultural experiences while you put your enquiry together.', 'blue-sheep'); ?>
                        </p>
                    </div>

                    <div class="contact-explore__grid">
                        <a class="contact-explore-tile" href="<?php echo esc_url($dest_url); ?>">
                            <span class="contact-explore-tile__tag"><?php esc_html_e('Valleys & Dzongs', 'blue-sheep'); ?></span>
                            <strong><?php esc_html_e('Destinations', 'blue-sheep'); ?></strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>

                        <a class="contact-explore-tile" href="<?php echo esc_url($tours_url); ?>">
                            <span class="contact-explore-tile__tag"><?php esc_html_e('Tailored Routes', 'blue-sheep'); ?></span>
                            <strong><?php esc_html_e('Tour Packages', 'blue-sheep'); ?></strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>

                        <a class="contact-explore-tile" href="<?php echo esc_url($exp_url); ?>">
                            <span class="contact-explore-tile__tag"><?php esc_html_e('Living Culture', 'blue-sheep'); ?></span>
                            <strong><?php esc_html_e('Experiences', 'blue-sheep'); ?></strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>

                        <a class="contact-explore-tile" href="<?php echo esc_url($gallery_url); ?>">
                            <span class="contact-explore-tile__tag"><?php esc_html_e('Visual Stories', 'blue-sheep'); ?></span>
                            <strong><?php esc_html_e('Photo Gallery', 'blue-sheep'); ?></strong>
                            <span class="contact-explore-tile__arrow" aria-hidden="true">→</span>
                        </a>
                    </div>

                    <?php if (!empty($explore_items)) : ?>
                        <div class="contact-explore__featured">
                            <h3 class="contact-explore__subheading">
                                <?php echo esc_html($explore_label); ?>
                            </h3>

                            <div class="contact-explore__list">
                                <?php foreach ($explore_items as $item) :
                                    $item_thumb   = get_the_post_thumbnail_url($item->ID, 'medium');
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

                </aside>

                <div class="contact-form-column">
                    <div class="contact-content">
                        <div class="contact-form-header">
                            <p class="contact-section__eyebrow">
                                <?php esc_html_e('Start a Conversation', 'blue-sheep'); ?>
                            </p>
                            <h2><?php esc_html_e("Let's Plan Your Bhutan Journey", 'blue-sheep'); ?></h2>
                            <p>
                                <?php esc_html_e("Share your travel dates, group size, and interests below. We'll respond personally with a tailored itinerary, transparent quotation, and brochure.", 'blue-sheep'); ?>
                            </p>
                        </div>

                        <?php the_content(); ?>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="contact-faq" aria-labelledby="contact-faq-heading">
        <div class="site-container">
            <div class="contact-faq__header">
                <p class="contact-section__eyebrow">
                    <?php esc_html_e('Before You Enquire', 'blue-sheep'); ?>
                </p>
                <h2 id="contact-faq-heading">
                    <?php esc_html_e('Frequently Asked Questions', 'blue-sheep'); ?>
                </h2>
                <p>
                    <?php esc_html_e('Quick answers on custom quotations, Bhutan visas, SDF clearance, and booking timelines.', 'blue-sheep'); ?>
                </p>
            </div>

            <div class="contact-faq__list">
                <?php foreach ($contact_faqs as $index => $faq) : ?>
                    <details class="contact-faq__item"<?php echo $index === 0 ? ' open' : ''; ?>>
                        <summary class="contact-faq__question">
                            <span><?php echo esc_html($faq['question']); ?></span>
                            <span class="contact-faq__icon" aria-hidden="true"></span>
                        </summary>
                        <div class="contact-faq__answer">
                            <p><?php echo esc_html($faq['answer']); ?></p>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="contact-cta">
        <div class="site-container">

            <p class="contact-section__eyebrow">
                <?php esc_html_e('Discover the Kingdom of Happiness', 'blue-sheep'); ?>
            </p>

            <h2><?php esc_html_e('Your Journey Begins with a Conversation', 'blue-sheep'); ?></h2>

            <p>
                <?php esc_html_e('Share your ideas and let us help you explore the possibilities of travelling through Bhutan.', 'blue-sheep'); ?>
            </p>

        </div>
    </section>

</main>

<?php
endwhile;

get_footer();