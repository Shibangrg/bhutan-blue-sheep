<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

function blue_sheep_get_homepage_items($post_type, $limit = 3) {
    return new WP_Query(array(
        'post_type'      => $post_type,
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));
}

$destinations = blue_sheep_get_homepage_items('bsbm_destination', -1);

$hero_slides = array();

if ($destinations->have_posts()) {
    while ($destinations->have_posts()) {
        $destinations->the_post();

        if (!has_post_thumbnail()) {
            continue;
        }

        $thumb_id  = get_post_thumbnail_id();
        $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');

        if (!$image_url) {
            continue;
        }

        $title     = get_the_title();
        $image_alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);

        $hero_slides[] = array(
            'image'    => $image_url,
            'location' => $title,
            'alt'      => $image_alt !== '' ? $image_alt : $title . ', Bhutan',
        );
    }

    $destinations->rewind_posts();
}

if (empty($hero_slides)) {
    $hero_slides = array(
        array(
            'image'    => get_theme_file_uri('/assets/images/home.jpg'),
            'location' => 'Punakha Dzong',
            'alt'      => 'Punakha Dzong nestled beside the Pho Chhu and Mo Chhu rivers in Bhutan',
        ),
        array(
            'image'    => get_theme_file_uri('/assets/images/the-tigers-nest-monastery.jpg'),
            'location' => 'Paro Taktsang',
            'alt'      => 'Tiger’s Nest Monastery perched high on a cliffside in Paro, Bhutan',
        ),
        array(
            'image'    => get_theme_file_uri('/assets/images/bhutanese-capital-with-traditional-prayer-flags.jpg'),
            'location' => 'Thimphu Valley',
            'alt'      => 'Traditional Bhutanese prayer flags overlooking Thimphu Valley',
        ),
        array(
            'image'    => get_theme_file_uri('/assets/images/central-bhutan-bumthang1.jpg'),
            'location' => 'Bumthang Valley',
            'alt'      => 'Serene landscapes and monasteries of Central Bhutan in Bumthang',
        ),
    );
}
?>

<main id="main-content" class="homepage">

    <section class="hero-section" data-hero-slider>

        <div class="hero-slides" aria-hidden="true">
            <?php foreach ($hero_slides as $index => $slide) : ?>
                <div
                    class="hero-slide<?php echo $index === 0 ? ' is-active' : ''; ?>"
                    data-location="<?php echo esc_attr($slide['location']); ?>"
                >
                    <img
                        class="hero-slide__img"
                        src="<?php echo esc_url($slide['image']); ?>"
                        alt="<?php echo esc_attr($slide['alt']); ?>"
                        loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>"
                    >
                </div>
            <?php endforeach; ?>
        </div>

        <div class="hero-section__overlay"></div>

        <div class="hero-section__content site-container">

            <span class="hero-section__eyebrow" data-reveal="down" data-reveal-delay="50">
                BHUTAN BLUE SHEEP TOURS & TRAVELS
            </span>

            <h1 data-reveal="up" data-reveal-delay="120">
                Discover the Kingdom
                of Happiness
            </h1>

            <p data-reveal="up" data-reveal-delay="220">
                Experience the timeless beauty of Bhutan through
                its extraordinary landscapes, living traditions
                and meaningful journeys.
            </p>

            <div class="hero-section__actions" data-reveal="up" data-reveal-delay="320">

                <a
                    href="<?php echo esc_url(home_url('/tour-packages/')); ?>"
                    class="button button--gold"
                >
                    Explore Our Tours
                </a>

                <a
                    href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                    class="button button--outline"
                >
                    Plan Your Journey
                </a>

            </div>

        </div>

        <?php if (count($hero_slides) > 1) : ?>
            <div class="hero-controls" aria-label="<?php esc_attr_e('Hero gallery controls', 'blue-sheep'); ?>">
                <span class="hero-controls__location">
                    <?php echo esc_html($hero_slides[0]['location']); ?>
                </span>

                <div class="hero-controls__dots">
                    <?php foreach ($hero_slides as $index => $slide) : ?>
                        <button
                            type="button"
                            class="hero-controls__dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                            aria-label="<?php echo esc_attr(sprintf(__('Show %s', 'blue-sheep'), $slide['location'])); ?>"
                            aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </section>

    <div class="bs-flight-zone" data-flight-zone>

        <?php get_template_part('template-parts/flight-stage'); ?>

        <section class="intro-section section-padding">

            <?php get_template_part('template-parts/intro-heritage-backdrop'); ?>

            <div class="content-container" data-reveal="up">

                <span class="section-eyebrow">
                    WELCOME TO BHUTAN
                </span>

                <h2>
                    A Journey Beyond the Ordinary
                </h2>

                <p>
                    Discover Bhutan with journeys shaped around its
                    rich cultural heritage, breathtaking Himalayan
                    landscapes and the warmth of its people.
                </p>

                <p>
                    Whether you seek cultural exploration, mountain
                    adventures or a personalized holiday, we help
                    create meaningful travel experiences across
                    the Kingdom of Bhutan.
                </p>

                <a
                    href="<?php echo esc_url(home_url('/about-us/')); ?>"
                    class="text-link"
                >
                    Discover Our Story →
                </a>

            </div>

        </section>

        <?php if ($destinations->have_posts()) : ?>

            <section class="homepage-section destinations-section">

                <div class="site-container">

                    <div class="section-heading" data-reveal="up">

                        <div>
                            <span class="section-eyebrow">
                                EXPLORE BHUTAN
                            </span>

                            <h2>Discover Our Destinations</h2>
                        </div>

                        <div class="destinations-section__header-actions">
                            <div class="bs-dest-nav" aria-label="<?php esc_attr_e('Scroll destinations', 'blue-sheep'); ?>">
                                <button
                                    type="button"
                                    class="bs-dest-nav__btn"
                                    data-dest-prev
                                    aria-label="<?php esc_attr_e('Previous destination', 'blue-sheep'); ?>"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    class="bs-dest-nav__btn"
                                    data-dest-next
                                    aria-label="<?php esc_attr_e('Next destination', 'blue-sheep'); ?>"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>

                            <a
                                href="<?php echo esc_url(home_url('/destinations/')); ?>"
                                class="text-link"
                            >
                                View All Destinations →
                            </a>
                        </div>

                    </div>

                </div>

                <div class="bs-dest-marquee" data-destination-marquee data-reveal="up">
                    <div class="bs-dest-marquee__viewport">
                        <div class="bs-dest-marquee__track">

                            <?php while ($destinations->have_posts()) : ?>
                                <?php $destinations->the_post(); ?>

                                <article class="content-card bs-dest-marquee__card">

                                    <a
                                        href="<?php the_permalink(); ?>"
                                        class="content-card__image"
                                        draggable="false"
                                    >
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('large', array('draggable' => 'false')); ?>
                                        <?php else : ?>
                                            <div class="content-card__placeholder"></div>
                                        <?php endif; ?>
                                    </a>

                                    <div class="content-card__body">

                                        <h3>
                                            <a href="<?php the_permalink(); ?>" draggable="false">
                                                <?php the_title(); ?>
                                            </a>
                                        </h3>

                                        <p>
                                            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?>
                                        </p>

                                        <a
                                            href="<?php the_permalink(); ?>"
                                            class="text-link"
                                            draggable="false"
                                        >
                                            Explore Destination →
                                        </a>

                                    </div>

                                </article>

                            <?php endwhile; ?>

                        </div>
                    </div>
                </div>

            </section>

        <?php
        endif;
        wp_reset_postdata();
        ?>

        <?php
        $tours = blue_sheep_get_homepage_items('bsbm_tour', 3);

        if ($tours->have_posts()) :
            $tour_idx = 0;
        ?>

            <section class="homepage-section tours-section">

                <?php get_template_part('template-parts/airport-backdrop'); ?>

                <div class="site-container">

                    <div class="section-heading" data-reveal="up">

                        <div>
                            <span class="section-eyebrow">
                                FIND YOUR JOURNEY
                            </span>

                            <h2>Explore Our Tour Packages</h2>
                        </div>

                        <a
                            href="<?php echo esc_url(home_url('/tour-packages/')); ?>"
                            class="text-link"
                        >
                            View All Tours →
                        </a>

                    </div>

                    <div class="content-grid">

                        <?php while ($tours->have_posts()) : ?>
                            <?php $tours->the_post(); ?>

                            <article
                                class="content-card"
                                data-reveal="up"
                                data-reveal-delay="<?php echo esc_attr((string) (($tour_idx % 3) * 110)); ?>"
                            >

                                <a
                                    href="<?php the_permalink(); ?>"
                                    class="content-card__image"
                                >
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large'); ?>
                                    <?php else : ?>
                                        <div class="content-card__placeholder"></div>
                                    <?php endif; ?>
                                </a>

                                <div class="content-card__body">

                                    <h3>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>

                                    <p>
                                        <?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?>
                                    </p>

                                    <a
                                        href="<?php the_permalink(); ?>"
                                        class="text-link"
                                    >
                                        Discover This Tour →
                                    </a>

                                </div>

                            </article>

                            <?php $tour_idx++; ?>
                        <?php endwhile; ?>

                    </div>

                </div>

            </section>

        <?php
        endif;
        wp_reset_postdata();
        ?>

    </div>

    <?php
    $experiences = blue_sheep_get_homepage_items('bsbm_experience', 3);

    if ($experiences->have_posts()) :
        $exp_idx = 0;
    ?>

        <section class="homepage-section experiences-section">

            <?php get_template_part('template-parts/sakura-backdrop'); ?>

            <div class="site-container">

                <div class="section-heading" data-reveal="up">

                    <div>
                        <span class="section-eyebrow">
                            EXPERIENCE BHUTAN
                        </span>

                        <h2>Journeys Worth Remembering</h2>
                    </div>

                    <a
                        href="<?php echo esc_url(home_url('/experiences/')); ?>"
                        class="text-link"
                    >
                        Explore Experiences →
                    </a>

                </div>

                <div class="content-grid">

                    <?php while ($experiences->have_posts()) : ?>
                        <?php $experiences->the_post(); ?>

                        <article
                            class="content-card"
                            data-reveal="up"
                            data-reveal-delay="<?php echo esc_attr((string) (($exp_idx % 3) * 110)); ?>"
                        >

                            <a
                                href="<?php the_permalink(); ?>"
                                class="content-card__image"
                            >
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large'); ?>
                                <?php else : ?>
                                    <div class="content-card__placeholder"></div>
                                <?php endif; ?>
                            </a>

                            <div class="content-card__body">

                                <h3>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <p>
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?>
                                </p>

                                <a
                                    href="<?php the_permalink(); ?>"
                                    class="text-link"
                                >
                                    Discover More →
                                </a>

                            </div>

                        </article>

                        <?php $exp_idx++; ?>
                    <?php endwhile; ?>

                </div>

            </div>

        </section>

    <?php
    endif;
    wp_reset_postdata();
    ?>

    <section class="journey-cta">

        <div class="journey-cta__content" data-reveal="zoom">

            <span class="section-eyebrow">
                YOUR BHUTAN JOURNEY STARTS HERE
            </span>

            <h2>
                Let Us Help You Discover Bhutan
            </h2>

            <p>
                Tell us what you have in mind. We will help you
                plan a journey that reflects your interests,
                schedule and travel preferences.
            </p>

            <a
                href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                class="button button--gold"
            >
                Plan Your Trip
            </a>

        </div>

    </section>

</main>

<?php
get_footer();