<?php
/**
 * Individual Travel Journal Story Template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$journal_archive_url = get_post_type_archive_link('bsbm_journal') ?: home_url('/travel-journal/');
$current_journal_id  = get_queried_object_id();
?>

<main id="main-content" class="journal-single">

    <?php
    while (have_posts()) :
        the_post();

        $journal_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
        $word_count    = str_word_count(wp_strip_all_tags(get_the_content()));
        $read_minutes  = max(1, (int) ceil($word_count / 200));
    ?>

        <article <?php post_class('journal-detail'); ?>>

            <section
                class="bs-single-hero journal-hero <?php echo $journal_image ? 'bs-single-hero--image' : 'bs-single-hero--pattern'; ?>"
                <?php if ($journal_image) : ?>
                    style="background-image: url('<?php echo esc_url($journal_image); ?>');"
                <?php endif; ?>
            >
                <div class="bs-single-hero__overlay">
                    <div class="site-container bs-single-hero__inner--narrow" data-reveal="up">

                        <a class="bs-breadcrumb-pill" href="<?php echo esc_url($journal_archive_url); ?>">
                            ← <?php esc_html_e('Back to Travel Journal', 'blue-sheep'); ?>
                        </a>

                        <div class="journal-hero__meta">
                            <span><?php echo esc_html(get_the_date('F j, Y')); ?></span>
                            <span aria-hidden="true">·</span>
                            <span>
                                <?php
                                echo esc_html(
                                    sprintf(
                                        _n('%d min read', '%d min read', $read_minutes, 'blue-sheep'),
                                        $read_minutes
                                    )
                                );
                                ?>
                            </span>
                        </div>

                        <h1 class="bs-single-hero__title">
                            <?php the_title(); ?>
                        </h1>

                    </div>
                </div>
            </section>

            <section class="bs-single-body journal-body-section">
                <div class="site-container">

                    <div class="journal-article-wrap">

                        <div class="bs-prose journal-detail__content" data-reveal="up">
                            <?php the_content(); ?>
                        </div>

                        <div class="journal-story-cta" data-reveal="up">
                            <div class="journal-story-cta__text">
                                <p class="bs-eyebrow"><?php esc_html_e('Inspired by This Story?', 'blue-sheep'); ?></p>
                                <h2><?php esc_html_e('Experience This Side of Bhutan Yourself', 'blue-sheep'); ?></h2>
                                <p>
                                    <?php
                                    esc_html_e(
                                        'Share what caught your eye and our team in Thimphu will weave it into a tailored Bhutan itinerary.',
                                        'blue-sheep'
                                    );
                                    ?>
                                </p>
                            </div>

                            <a class="bs-btn-gold" href="<?php echo esc_url(home_url('/contact-us/')); ?>">
                                <?php esc_html_e('Plan Your Trip', 'blue-sheep'); ?>
                            </a>
                        </div>

                    </div>

                </div>
            </section>

        </article>

    <?php endwhile; ?>

    <section class="bs-related-section journal-related">
        <div class="site-container">

            <div class="bs-related-heading" data-reveal="up">
                <p class="bs-eyebrow"><?php esc_html_e('Continue Reading', 'blue-sheep'); ?></p>
                <h2><?php esc_html_e('More Stories from the Kingdom', 'blue-sheep'); ?></h2>
            </div>

            <?php
            $related_journals = new WP_Query(array(
                'post_type'      => 'bsbm_journal',
                'posts_per_page' => 3,
                'post__not_in'   => array($current_journal_id),
                'orderby'        => 'date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
            ));

            if ($related_journals->have_posts()) :
            ?>
                <div class="journal-grid">
                    <?php
                    while ($related_journals->have_posts()) :
                        $related_journals->the_post();
                    ?>
                        <article <?php post_class('journal-card'); ?>>
                            <a class="journal-card__image" href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php else : ?>
                                    <span class="journal-card__placeholder">
                                        <?php esc_html_e('Bhutan Travel Journal', 'blue-sheep'); ?>
                                    </span>
                                <?php endif; ?>
                            </a>

                            <div class="journal-card__content">
                                <p class="journal-card__date">
                                    <?php echo esc_html(get_the_date('F j, Y')); ?>
                                </p>

                                <h2>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <p class="journal-card__excerpt">
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?>
                                </p>

                                <a class="journal-card__link" href="<?php the_permalink(); ?>">
                                    <?php esc_html_e('Read Story', 'blue-sheep'); ?> →
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php
                wp_reset_postdata();
            else :
            ?>
                <div class="journal-empty">
                    <p><?php esc_html_e('More stories from Bhutan will be added soon.', 'blue-sheep'); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>