<?php

if (!defined('ABSPATH')) {
    exit;
}

$modal_tours = get_posts(array(
    'post_type'      => 'bsbm_tour',
    'post_status'    => 'publish',
    'posts_per_page' => 50,
    'orderby'        => 'title',
    'order'          => 'ASC',
));

$modal_bg_path = get_theme_file_path('/assets/images/the-tigers-nest-monastery.jpg');
$modal_bg_url  = file_exists($modal_bg_path)
    ? get_theme_file_uri('/assets/images/the-tigers-nest-monastery.jpg')
    : get_theme_file_uri('/assets/images/home.jpg');
?>

<div
    id="bs-enquiry-modal"
    class="bs-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="bs-modal-title"
    aria-hidden="true"
    data-auto-open="true"
>
    <div class="bs-modal__backdrop" data-close-enquiry-modal></div>

    <div
        class="bs-modal__dialog"
        style="--bs-modal-bg: url('<?php echo esc_url($modal_bg_url); ?>');"
    >
        <button
            type="button"
            class="bs-modal__close"
            data-close-enquiry-modal
            aria-label="<?php esc_attr_e('Close trip planner popup', 'blue-sheep'); ?>"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
        </button>

        <div class="bs-modal__grid">

            <div class="bs-modal__showcase">
                <div class="bs-modal__showcase-top">
                    <span class="bs-modal__eyebrow">
                        BHUTAN BLUE SHEEP TOURS & TRAVELS
                    </span>

                    <h2 class="bs-modal__headline">
                        EXPLORE BHUTAN LIKE NEVER BEFORE
                    </h2>

                    <p class="bs-modal__subcopy">
                        Tailored cultural journeys, sacred festivals, and Himalayan adventures crafted locally in Bhutan.
                    </p>
                </div>

                <ul class="bs-modal__badges" aria-label="<?php esc_attr_e('Why travel with Bhutan Blue Sheep', 'blue-sheep'); ?>">
                    <li class="bs-modal__badge">
                        <span class="bs-modal__badge-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zm0 20l10-5M2 12l10 5 10-5"/></svg>
                        </span>
                        <span>100% Customisable Itineraries</span>
                    </li>
                    <li class="bs-modal__badge">
                        <span class="bs-modal__badge-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </span>
                        <span>Licensed Local Tour Operator</span>
                    </li>
                    <li class="bs-modal__badge">
                        <span class="bs-modal__badge-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm14 10v-2a4 4 0 0 0-3-3.87m-4-12a4 4 0 0 1 0 7.75"/></svg>
                        </span>
                        <span>Certified Bhutanese Guides</span>
                    </li>
                    <li class="bs-modal__badge">
                        <span class="bs-modal__badge-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </span>
                        <span>Visa & SDF Handled Smoothly</span>
                    </li>
                    <li class="bs-modal__badge">
                        <span class="bs-modal__badge-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3.08 5.18 2 2 0 0 1 5.06 3h3a2 2 0 0 1 2 1.72c.12.9.34 1.78.65 2.62a2 2 0 0 1-.45 2.11L9 10.7a16 16 0 0 0 4.3 4.3l1.25-1.26a2 2 0 0 1 2.11-.45c.84.31 1.72.53 2.62.65A2 2 0 0 1 22 16.92z"/></svg>
                        </span>
                        <span>Direct Personal Support</span>
                    </li>
                </ul>
            </div>

            <div class="bs-modal__form-card">
                <div class="bs-modal__form-header">
                    <h3 id="bs-modal-title">PLAN YOUR TRIP TO BHUTAN</h3>
                    <p>Share your details and our team will craft a personalized Bhutan itinerary and quotation.</p>
                </div>

                <form
                    class="bs-modal__form"
                    method="post"
                    action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                    data-bs-modal-form
                >
                    <input type="hidden" name="action" value="bsbm_submit_enquiry">
                    <input type="hidden" name="bsbm_source" value="<?php echo is_front_page() ? 'home' : 'modal'; ?>">
                    <?php wp_nonce_field('bsbm_submit_enquiry', 'bsbm_enquiry_nonce'); ?>
                    <input type="hidden" name="form_started_at" value="<?php echo esc_attr((string) time()); ?>">

                    <div class="bs-modal__honeypot" aria-hidden="true">
                        <label for="bs-modal-website">Website</label>
                        <input type="text" id="bs-modal-website" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="bs-modal__field">
                        <input
                            type="text"
                            name="full_name"
                            placeholder="Full Name *"
                            maxlength="190"
                            required
                        >
                    </div>

                    <div class="bs-modal__field">
                        <input
                            type="email"
                            name="email"
                            placeholder="Email Address *"
                            maxlength="254"
                            required
                        >
                    </div>

                    <div class="bs-modal__row">
                        <div class="bs-modal__field">
                            <input
                                type="tel"
                                name="phone"
                                placeholder="Phone / WhatsApp"
                                maxlength="50"
                            >
                        </div>

                        <div class="bs-modal__field">
                            <input
                                type="text"
                                name="country"
                                placeholder="Country"
                                maxlength="100"
                            >
                        </div>
                    </div>

                    <div class="bs-modal__field">
                        <select name="enquiry_type" data-bs-enquiry-type required>
                            <option value="custom_trip" selected>Custom Bhutan Trip</option>
                            <?php if (!empty($modal_tours)) : ?>
                                <option value="package_reservation">Tour Package Reservation</option>
                            <?php endif; ?>
                            <option value="general">General Enquiry</option>
                        </select>
                    </div>

                    <?php if (!empty($modal_tours)) : ?>
                        <div class="bs-modal__field bs-modal__tour-wrap" data-bs-tour-wrap hidden>
                            <select name="tour_id" data-bs-tour-select disabled>
                                <option value="">— Choose a Tour Package * —</option>
                                <?php foreach ($modal_tours as $tour) : ?>
                                    <option value="<?php echo esc_attr((string) $tour->ID); ?>">
                                        <?php echo esc_html($tour->post_title); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="bs-modal__trip-fields" data-bs-trip-fields>
                        <div class="bs-modal__row">
                            <div class="bs-modal__field">
                                <select data-bs-interest-select aria-label="<?php esc_attr_e('Type of Tour', 'blue-sheep'); ?>">
                                    <option value="">Type of Tour (Optional)</option>
                                    <option value="cultural_festival_tours">Cultural & Festival Tours</option>
                                    <option value="trekking_adventure">Trekking & Adventure</option>
                                    <option value="photography_travel">Photography Travel</option>
                                    <option value="family_holidays">Family Holidays</option>
                                    <option value="group_tours">Group Tours</option>
                                    <option value="transport_hotel">Transport & Hotels</option>
                                </select>
                            </div>

                            <div class="bs-modal__field">
                                <input
                                    type="number"
                                    name="traveller_count"
                                    value="2"
                                    min="1"
                                    max="500"
                                    placeholder="Travellers *"
                                    aria-label="<?php esc_attr_e('Number of travellers', 'blue-sheep'); ?>"
                                    data-bs-travellers
                                    required
                                >
                            </div>
                        </div>

                        <div class="bs-modal__row bs-modal__row--dates">
                            <div class="bs-modal__field">
                                <label class="bs-modal__label" for="bs-modal-start-date">Preferred Start Date</label>
                                <input
                                    type="date"
                                    id="bs-modal-start-date"
                                    name="preferred_start_date"
                                    min="<?php echo esc_attr(wp_date('Y-m-d')); ?>"
                                >
                            </div>

                            <div class="bs-modal__field bs-modal__checkbox-wrap">
                                <input type="hidden" name="dates_flexible" value="0">
                                <label class="bs-modal__checkbox">
                                    <input type="checkbox" name="dates_flexible" value="1" checked>
                                    <span>Flexible dates</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="bs-modal__field">
                        <textarea
                            name="additional_requirements"
                            rows="2"
                            maxlength="10000"
                            placeholder="Tell us about your dream Bhutan itinerary, places you'd like to visit, or any questions..."
                        ></textarea>
                    </div>

                    <button type="submit" class="bs-modal__submit">
                        Plan My Trip
                    </button>

                    <p class="bs-modal__footnote">
                        No online payment required. Receive a tailored itinerary & brochure directly by email.
                    </p>
                </form>
            </div>

        </div>
    </div>
</div>