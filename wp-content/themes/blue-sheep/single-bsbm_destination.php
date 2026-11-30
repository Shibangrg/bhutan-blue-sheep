<?php
/**
 * Individual Destination Detail Template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$dest_archive_url = get_post_type_archive_link('bsbm_destination') ?: home_url('/destinations/');
$tours_url        = get_post_type_archive_link('bsbm_tour') ?: home_url('/tour-packages/');
$bs_links         = function_exists('blue_sheep_get_contact_links') ? blue_sheep_get_contact_links() : array();
$current_dest_id  = get_queried_object_id();
?>

<main id="main-content" class="destination-single">

    <?php
    while (have_posts()) :
        the_post();

        $destination_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
    ?>

        <article <?php post_class('destination-detail'); ?>>

            <section
                class="bs-single-hero destination-hero <?php echo $destination_image ? 'bs-single-hero--image' : 'bs-single-hero--pattern'; ?>"
                <?php if ($destination_image) : ?>
                    style="background-image: url('<?php echo esc_url($destination_image); ?>');"
                <?php endif; ?>
            >
                <div class="bs-single-hero__overlay">
                    <div class="site-container" data-reveal="up">

                        <a class="bs-breadcrumb-pill" href="<?php echo esc_url($dest_archive_url); ?>">
                            ← <?php esc_html_e('All Destinations', 'blue-sheep'); ?>
                        </a>

                        <p class="bs-single-hero__eyebrow">
                            <?php esc_html_e('Explore Bhutan', 'blue-sheep'); ?>
                        </p>

                        <h1 class="bs-single-hero__title">
                            <?php the_title(); ?>
                        </h1>

                    </div>
                </div>
            </section>

            <section class="bs-single-body destination-content-section">
                <div class="site-container">

                    <div class="bs-single-layout">

                        <div class="bs-single-main" data-reveal="up">

                            <div class="bs-single-heading">
                                <p class="bs-eyebrow"><?php esc_html_e('Discover the Destination', 'blue-sheep'); ?></p>
                                <h2>
                                    <?php
                                    echo esc_html(
                                        sprintf(__('Experience %s', 'blue-sheep'), get_the_title())
                                    );
                                    ?>
                                </h2>
                            </div>

                            <div class="bs-prose destination-content__body">
                                <?php the_content(); ?>
                            </div>

                        </div>

                        <aside class="bs-single-sidebar" data-reveal="up" data-reveal-delay="120">

                            <div class="bs-enquiry-panel">

                                <p class="bs-enquiry-panel__eyebrow">
                                    <?php esc_html_e('Visit This Valley', 'blue-sheep'); ?>
                                </p>

                                <h2>
                                    <?php
                                    echo esc_html(
                                        sprintf(__('Include %s in Your Trip', 'blue-sheep'), get_the_title())
                                    );
                                    ?>
                                </h2>

                                <p>
                                    <?php
                                    esc_html_e(
                                        'Want to spend time here as part of a cultural journey, festival visit, or scenic road trip? Tell us your travel dates and we will design the route around it.',
                                        'blue-sheep'
                                    );
                                    ?>
                                </p>

                                <a
                                    class="bs-btn-gold bs-btn-gold--full"
                                    href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                                >
                                    <?php esc_html_e('Plan Your Visit', 'blue-sheep'); ?>
                                </a>

                                <a
                                    class="bs-btn-ghost bs-btn-ghost--full"
                                    href="<?php echo esc_url($tours_url); ?>"
                                >
                                    <?php esc_html_e('Browse Tour Packages', 'blue-sheep'); ?>
                                </a>

                                <?php if (!empty($bs_links['whatsapp_url'])) : ?>
                                    <a
                                        class="bs-enquiry-panel__text-link"
                                        href="<?php echo esc_url($bs_links['whatsapp_url']); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <?php esc_html_e('Or chat with us on WhatsApp →', 'blue-sheep'); ?>
                                    </a>
                                <?php endif; ?>

                            </div>

                        </aside>

                    </div>

                </div>
            </section>

        </article>

    <?php endwhile; ?>

    <section class="bs-related-section destination-related">
        <div class="site-container">

            <div class="bs-related-heading" data-reveal="up">
                <p class="bs-eyebrow"><?php esc_html_e('Continue Exploring', 'blue-sheep'); ?></p>
                <h2><?php esc_html_e('Discover More Destinations', 'blue-sheep'); ?></h2>
            </div>

            <?php
            $related_destinations = new WP_Query(array(
                'post_type'      => 'bsbm_destination',
                'posts_per_page' => 3,
                'post__not_in'   => array($current_dest_id),
                'orderby'        => 'rand',
                'post_status'    => 'publish',
            ));

            if ($related_destinations->have_posts()) :
            ?>
                <div class="destination-grid">
                    <?php
                    while ($related_destinations->have_posts()) :
                        $related_destinations->the_post();
                    ?>
                        <article <?php post_class('destination-card'); ?>>
                            <a class="destination-card__image-link" href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php
                                    the_post_thumbnail(
                                        'large',
                                        array(
                                            'class'   => 'destination-card__image',
                                            'loading' => 'lazy',
                                        )
                                    );
                                    ?>
                                <?php else : ?>
                                    <div class="destination-card__placeholder">
                                        <?php esc_html_e('Image coming soon', 'blue-sheep'); ?>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="destination-card__content">
                                <h2 class="destination-card__title">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <div class="destination-card__description">
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 24, '...')); ?>
                                </div>

                                <a class="destination-card__link" href="<?php the_permalink(); ?>">
                                    <?php esc_html_e('Explore Destination', 'blue-sheep'); ?> →
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php
                wp_reset_postdata();
            else :
            ?>
                <div class="destinations-empty">
                    <p><?php esc_html_e('More destinations will be added soon.', 'blue-sheep'); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>