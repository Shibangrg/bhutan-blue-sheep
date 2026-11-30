<?php
/**
 * Individual Tour Package Template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$tours_archive_url = get_post_type_archive_link('bsbm_tour') ?: home_url('/tour-packages/');
$bs_links          = function_exists('blue_sheep_get_contact_links') ? blue_sheep_get_contact_links() : array();
$current_tour_id   = get_queried_object_id();
?>

<main id="main-content" class="tour-single">

    <?php
    while (have_posts()) :
        the_post();

        $tour_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
    ?>

        <article <?php post_class('tour-detail'); ?>>

            <section
                class="bs-single-hero tour-hero <?php echo $tour_image ? 'bs-single-hero--image' : 'bs-single-hero--pattern'; ?>"
                <?php if ($tour_image) : ?>
                    style="background-image: url('<?php echo esc_url($tour_image); ?>');"
                <?php endif; ?>
            >
                <div class="bs-single-hero__overlay">
                    <div class="site-container" data-reveal="up">

                        <a class="bs-breadcrumb-pill" href="<?php echo esc_url($tours_archive_url); ?>">
                            ← <?php esc_html_e('All Tour Packages', 'blue-sheep'); ?>
                        </a>

                        <p class="bs-single-hero__eyebrow">
                            <?php esc_html_e('Bhutan Blue Sheep Tours & Travels', 'blue-sheep'); ?>
                        </p>

                        <h1 class="bs-single-hero__title">
                            <?php the_title(); ?>
                        </h1>

                    </div>
                </div>
            </section>

            <section class="bs-single-body tour-detail-section">
                <div class="site-container">

                    <div class="bs-single-layout">

                        <div class="bs-single-main" data-reveal="up">

                            <div class="bs-single-heading">
                                <p class="bs-eyebrow"><?php esc_html_e('Discover Your Journey', 'blue-sheep'); ?></p>
                                <h2><?php esc_html_e('Experience Bhutan Your Way', 'blue-sheep'); ?></h2>
                            </div>

                            <div class="bs-prose tour-detail__content">
                                <?php the_content(); ?>
                            </div>

                        </div>

                        <aside class="bs-single-sidebar" data-reveal="up" data-reveal-delay="120">

                            <div class="bs-enquiry-panel">

                                <p class="bs-enquiry-panel__eyebrow">
                                    <?php esc_html_e('Tailored Quotation', 'blue-sheep'); ?>
                                </p>

                                <h2>
                                    <?php esc_html_e('Interested in This Journey?', 'blue-sheep'); ?>
                                </h2>

                                <p>
                                    <?php
                                    esc_html_e(
                                        'Every route can be customized around your travel dates, pace, and interests. Request a personalized itinerary and quotation directly from our team in Bhutan.',
                                        'blue-sheep'
                                    );
                                    ?>
                                </p>

                                <ul class="bs-enquiry-panel__highlights">
                                    <li><?php esc_html_e('100% private & customizable dates', 'blue-sheep'); ?></li>
                                    <li><?php esc_html_e('Bhutan visa & SDF arranged smoothly', 'blue-sheep'); ?></li>
                                    <li><?php esc_html_e('Certified local guide & private transport', 'blue-sheep'); ?></li>
                                </ul>

                                <a
                                    class="bs-btn-gold bs-btn-gold--full"
                                    href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                                >
                                    <?php esc_html_e('Request Custom Quote', 'blue-sheep'); ?>
                                </a>

                                <?php if (!empty($bs_links['whatsapp_url'])) : ?>
                                    <a
                                        class="bs-btn-ghost bs-btn-ghost--full"
                                        href="<?php echo esc_url($bs_links['whatsapp_url']); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <?php esc_html_e('Ask on WhatsApp', 'blue-sheep'); ?>
                                    </a>
                                <?php endif; ?>

                            </div>

                        </aside>

                    </div>

                </div>
            </section>

        </article>

    <?php endwhile; ?>

    <section class="bs-related-section tour-related">
        <div class="site-container">

            <div class="bs-related-heading" data-reveal="up">
                <p class="bs-eyebrow"><?php esc_html_e('More to Explore', 'blue-sheep'); ?></p>
                <h2><?php esc_html_e('Discover Other Journeys', 'blue-sheep'); ?></h2>
            </div>

            <?php
            $related_tours = new WP_Query(array(
                'post_type'      => 'bsbm_tour',
                'posts_per_page' => 3,
                'post__not_in'   => array($current_tour_id),
                'orderby'        => 'rand',
                'post_status'    => 'publish',
            ));

            if ($related_tours->have_posts()) :
            ?>
                <div class="tour-grid">
                    <?php
                    while ($related_tours->have_posts()) :
                        $related_tours->the_post();
                    ?>
                        <article <?php post_class('tour-card'); ?>>
                            <a class="tour-card__image" href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php endif; ?>
                            </a>

                            <div class="tour-card__content">
                                <h2>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <p>
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?>
                                </p>

                                <a class="tour-card__link" href="<?php the_permalink(); ?>">
                                    <?php esc_html_e('Explore Tour', 'blue-sheep'); ?> →
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php
                wp_reset_postdata();
            else :
            ?>
                <div class="tours-empty">
                    <p><?php esc_html_e('More journeys will be added soon.', 'blue-sheep'); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>