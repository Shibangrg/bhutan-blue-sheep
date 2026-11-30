<?php
/**
 * Individual Experience Detail Template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$exp_archive_url       = get_post_type_archive_link('bsbm_experience') ?: home_url('/experiences/');
$bs_links              = function_exists('blue_sheep_get_contact_links') ? blue_sheep_get_contact_links() : array();
$current_experience_id = get_queried_object_id();
?>

<main id="main-content" class="experience-single">

    <?php
    while (have_posts()) :
        the_post();

        $experience_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
    ?>

        <article <?php post_class('experience-detail'); ?>>

            <section
                class="bs-single-hero experience-hero <?php echo $experience_image ? 'bs-single-hero--image' : 'bs-single-hero--pattern'; ?>"
                <?php if ($experience_image) : ?>
                    style="background-image: url('<?php echo esc_url($experience_image); ?>');"
                <?php endif; ?>
            >
                <div class="bs-single-hero__overlay">
                    <div class="site-container" data-reveal="up">

                        <a class="bs-breadcrumb-pill" href="<?php echo esc_url($exp_archive_url); ?>">
                            ← <?php esc_html_e('All Experiences', 'blue-sheep'); ?>
                        </a>

                        <p class="bs-single-hero__eyebrow">
                            <?php esc_html_e('Experience Bhutan', 'blue-sheep'); ?>
                        </p>

                        <h1 class="bs-single-hero__title">
                            <?php the_title(); ?>
                        </h1>

                    </div>
                </div>
            </section>

            <section class="bs-single-body experience-detail-section">
                <div class="site-container">

                    <div class="bs-single-layout">

                        <div class="bs-single-main" data-reveal="up">

                            <div class="bs-single-heading">
                                <p class="bs-eyebrow"><?php esc_html_e('Discover Something Special', 'blue-sheep'); ?></p>
                                <h2><?php esc_html_e('A Closer Look at Bhutan', 'blue-sheep'); ?></h2>
                            </div>

                            <div class="bs-prose experience-detail__content">
                                <?php the_content(); ?>
                            </div>

                        </div>

                        <aside class="bs-single-sidebar" data-reveal="up" data-reveal-delay="120">

                            <div class="bs-enquiry-panel">

                                <p class="bs-enquiry-panel__eyebrow">
                                    <?php esc_html_e('Plan Your Experience', 'blue-sheep'); ?>
                                </p>

                                <h2>
                                    <?php esc_html_e('Make This Part of Your Journey', 'blue-sheep'); ?>
                                </h2>

                                <p>
                                    <?php
                                    esc_html_e(
                                        'Interested in experiencing this part of Bhutan? Share your preferred dates and our local team will arrange authentic access and guidance.',
                                        'blue-sheep'
                                    );
                                    ?>
                                </p>

                                <a
                                    class="bs-btn-gold bs-btn-gold--full"
                                    href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                                >
                                    <?php esc_html_e('Enquire Now', 'blue-sheep'); ?>
                                </a>

                                <?php if (!empty($bs_links['whatsapp_url'])) : ?>
                                    <a
                                        class="bs-btn-ghost bs-btn-ghost--full"
                                        href="<?php echo esc_url($bs_links['whatsapp_url']); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <?php esc_html_e('Chat on WhatsApp', 'blue-sheep'); ?>
                                    </a>
                                <?php endif; ?>

                            </div>

                        </aside>

                    </div>

                </div>
            </section>

        </article>

    <?php endwhile; ?>

    <section class="bs-related-section experience-related">
        <div class="site-container">

            <div class="bs-related-heading" data-reveal="up">
                <p class="bs-eyebrow"><?php esc_html_e('Continue Exploring', 'blue-sheep'); ?></p>
                <h2><?php esc_html_e('Discover More Experiences', 'blue-sheep'); ?></h2>
            </div>

            <?php
            $related_experiences = new WP_Query(array(
                'post_type'      => 'bsbm_experience',
                'posts_per_page' => 3,
                'post__not_in'   => array($current_experience_id),
                'orderby'        => 'rand',
                'post_status'    => 'publish',
            ));

            if ($related_experiences->have_posts()) :
            ?>
                <div class="experience-grid">
                    <?php
                    while ($related_experiences->have_posts()) :
                        $related_experiences->the_post();
                    ?>
                        <article <?php post_class('experience-card'); ?>>
                            <a class="experience-card__image" href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php else : ?>
                                    <span class="experience-card__placeholder">
                                        <?php esc_html_e('Bhutan Experience', 'blue-sheep'); ?>
                                    </span>
                                <?php endif; ?>
                            </a>

                            <div class="experience-card__content">
                                <h2>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <p>
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?>
                                </p>

                                <a class="experience-card__link" href="<?php the_permalink(); ?>">
                                    <?php esc_html_e('Discover Experience', 'blue-sheep'); ?> →
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php
                wp_reset_postdata();
            else :
            ?>
                <div class="experiences-empty">
                    <p><?php esc_html_e('More experiences will be added soon.', 'blue-sheep'); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>