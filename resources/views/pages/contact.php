<?php

declare(strict_types=1);

/**
 * ETHIOPIA ÉLITE — Contact Page
 */

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};

if (session_status() !== PHP_SESSION_ACTIVE) {
    @session_start();
}

if (empty($_SESSION['contact_csrf_token'])) {
    $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = (string) $_SESSION['contact_csrf_token'];

$contactEmail = 'wabijabesa127@gmail.com';
$contactPhoneRaw = '+251942501020';
$contactPhoneDisplay = '+251 942 501 020';

$formStatus = $_SESSION['contact_form_status'] ?? null;

$formErrors = $_SESSION['contact_form_errors'] ?? [];

if (!is_array($formErrors)) {
    $formErrors = [];
}

$values = [
    'name' => '',
    'email' => '',
    'topic' => 'itinerary',
    'message' => '',
    'website' => '',
];

$submittedValues = $_SESSION['contact_form_values'] ?? [];

if (is_array($submittedValues)) {
    foreach (['name', 'email', 'topic', 'message'] as $field) {
        if (
            isset($submittedValues[$field])
            && is_string($submittedValues[$field])
        ) {
            $values[$field] = $submittedValues[$field];
        }
    }
}

// Remove temporary form messages after reading them.
unset(
    $_SESSION['contact_form_status'],
    $_SESSION['contact_form_errors'],
    $_SESSION['contact_form_values']
);

$allowedTopics = [
    'itinerary',
    'booking',
    'general',
    'press',
];

$topicLabels = [
    'itinerary' => 'Travel planning',
    'booking' => 'Booking enquiry',
    'general' => 'General question',
    'press' => 'Press & media',
];

if (!in_array($values['topic'], $allowedTopics, true)) {
    $values['topic'] = 'itinerary';
}
?>

<main class="contact-page">

    <!-- HERO -->
    <section class="contact-hero">
        <div class="contact-hero-image" aria-hidden="true"></div>

        <div class="contact-container contact-hero-content">

            <div class="contact-hero-copy">
                <span class="contact-eyebrow">
                    WE WOULD LOVE TO HEAR FROM YOU
                </span>

                <h1>
                    Let's make your
                    <em>Ethiopian journey</em>
                    extraordinary.
                </h1>

                <p>
                    Whether you are planning a visit, asking about a destination
                    or need help with a booking, our team is ready to hear from you.
                </p>

                <a href="#contact-form" class="contact-hero-button">
                    Start a conversation
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="contact-hero-caption">
                <span>ETHIOPIA ÉLITE</span>
                <span>Discover. Experience. Explore.</span>
            </div>

        </div>
    </section>


    <!-- INTRODUCTION -->
    <section class="contact-intro">
        <div class="contact-container contact-intro-grid">

            <div>
                <span class="contact-eyebrow">PERSONAL ASSISTANCE</span>
                <h2>
                    Every great journey
                    <em>begins with a conversation.</em>
                </h2>
            </div>

            <p>
                Ethiopia has extraordinary places waiting to be discovered.
                Tell us what you have in mind, and get in touch with us for
                information, travel guidance and booking enquiries.
            </p>

        </div>
    </section>


    <!-- CONTACT WORKSPACE -->
    <section class="contact-workspace" id="contact-form">
        <div class="contact-container">

            <div class="contact-section-heading">
                <div>
                    <span class="contact-eyebrow">GET IN TOUCH</span>
                    <h2>How can we help?</h2>
                </div>

                <p>
                    Send us a message or contact us directly.
                    We look forward to hearing from you.
                </p>
            </div>


            <div class="contact-main-grid">

                <!-- MESSAGE FORM -->
                <section class="contact-form-card">

                    <div class="contact-card-heading">
                        <span class="contact-card-number">01 / YOUR MESSAGE</span>
                        <h3>Send us an enquiry</h3>
                        <p>
                            Complete the form below and tell us a little
                            about what you need.
                        </p>
                    </div>


                    <?php if ($formStatus === 'sent'): ?>
                        <div class="contact-notice contact-notice-success" role="status">
                            <strong>Thank you for reaching out.</strong>
                            <span>
                                Your message has been sent successfully.
                                We look forward to speaking with you.
                            </span>
                        </div>

                    <?php elseif ($formStatus === 'fallback'): ?>
                        <div class="contact-notice contact-notice-warning" role="status">
                            <strong>Your message could not be sent from this server.</strong>
                            <span>
                                Please contact us directly at
                                <a href="mailto:<?= $escape($contactEmail) ?>">
                                    <?= $escape($contactEmail) ?>
                                </a>.
                            </span>
                        </div>
                    <?php endif; ?>


                    <?php if ($formErrors !== []): ?>
                        <div class="contact-notice contact-notice-error" role="alert">
                            <strong>Please check the following:</strong>
                            <ul>
                                <?php foreach ($formErrors as $error): ?>
                                    <?php if (is_string($error)): ?>
                                        <li><?= $escape($error) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>


                    <form
                        method="post"
                        action=""
                        class="contact-form"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $escape($csrfToken) ?>"
                        >

                        <!-- Spam honeypot -->
                        <div class="contact-honeypot" aria-hidden="true">
                            <label for="contact-website">Website</label>
                            <input
                                id="contact-website"
                                name="website"
                                type="text"
                                tabindex="-1"
                                autocomplete="off"
                                value=""
                            >
                        </div>


                        <div class="contact-form-row">

                            <div class="contact-field">
                                <label for="contact-name">Your name</label>
                                <input
                                    id="contact-name"
                                    name="name"
                                    type="text"
                                    required
                                    minlength="2"
                                    maxlength="120"
                                    autocomplete="name"
                                    placeholder="Enter your full name"
                                    value="<?= $escape($values['name']) ?>"
                                >
                            </div>

                            <div class="contact-field">
                                <label for="contact-email">Email address</label>
                                <input
                                    id="contact-email"
                                    name="email"
                                    type="email"
                                    required
                                    maxlength="255"
                                    autocomplete="email"
                                    placeholder="you@example.com"
                                    value="<?= $escape($values['email']) ?>"
                                >
                            </div>

                        </div>


                        <fieldset class="contact-topic-field">
                            <legend>What would you like to discuss?</legend>

                            <div class="contact-topic-options">

                                <?php foreach ($topicLabels as $key => $label): ?>
                                    <label class="contact-topic-option">
                                        <input
                                            type="radio"
                                            name="topic"
                                            value="<?= $escape($key) ?>"
                                            <?= $values['topic'] === $key ? 'checked' : '' ?>
                                        >
                                        <span><?= $escape($label) ?></span>
                                    </label>
                                <?php endforeach; ?>

                            </div>
                        </fieldset>


                        <div class="contact-field">
                            <div class="contact-message-label">
                                <label for="contact-message">Your message</label>
                                <span>Minimum 15 characters</span>
                            </div>

                            <textarea
                                id="contact-message"
                                name="message"
                                rows="7"
                                minlength="15"
                                maxlength="10000"
                                required
                                placeholder="Tell us about your travel plans, destination, preferred dates or question..."
                            ><?= $escape($values['message']) ?></textarea>
                        </div>


                        <div class="contact-submit-area">
                            <button
                                type="submit"
                                name="contact_submit"
                                value="1"
                                class="contact-submit-button"
                            >
                                Send your message
                                <span aria-hidden="true">↗</span>
                            </button>

                            <p>
                                Your information will only be used
                                to respond to your enquiry.
                            </p>
                        </div>

                    </form>

                </section>


                <!-- DIRECT CONTACT -->
                <aside class="contact-direct-column">

                    <section class="contact-direct-card">
                        <span class="contact-card-number">02 / DIRECT CONTACT</span>

                        <h3>Reach us directly.</h3>

                        <p class="contact-direct-intro">
                            Prefer to speak with us directly?
                            Use one of the contact details below.
                        </p>


                        <div class="contact-method">

                            <div class="contact-method-icon" aria-hidden="true">
                                <img src="/assets/images/icons/mail.svg" alt="">
                            </div>

                            <div>
                                <span class="contact-method-label">EMAIL US</span>

                                <a
                                    class="contact-method-value"
                                    href="mailto:<?= $escape($contactEmail) ?>"
                                >
                                    <?= $escape($contactEmail) ?>
                                </a>

                                <p>
                                    For travel questions and general enquiries.
                                </p>
                            </div>

                        </div>


                        <div class="contact-method">

                            <div class="contact-method-icon" aria-hidden="true">
                                <img src="/assets/images/icons/phone-log.svg" alt="">
                            </div>

                            <div>
                                <span class="contact-method-label">CALL US</span>

                                <a
                                    class="contact-method-value"
                                    href="tel:<?= $escape($contactPhoneRaw) ?>"
                                >
                                    <?= $escape($contactPhoneDisplay) ?>
                                </a>

                                <p>
                                    Contact us for direct assistance.
                                </p>
                            </div>

                        </div>


                        <div class="contact-direct-divider"></div>

                        <div class="contact-location">
                            <span class="contact-method-label">OUR HOME</span>

                            <div class="contact-location-heading">
                                <img src="/assets/images/icons/map-pin.svg" alt="">
                                <strong>Addis Ababa, Ethiopia</strong>
                            </div>
                        </div>

                    </section>


                    <section class="contact-help-card">
                        <span class="contact-card-number">03 / EXPLORE BEFORE YOU ASK</span>

                        <h3>Planning your visit?</h3>

                        <p>
                            Explore our travel resources to help prepare
                            for your Ethiopian adventure.
                        </p>

                        <a href="/discover">
                            Explore destinations
                            <span aria-hidden="true">↗</span>
                        </a>

                        <a href="/experiences">
                            Discover experiences
                            <span aria-hidden="true">↗</span>
                        </a>

                        <a href="/plan-your-visit">
                            Plan your visit
                            <span aria-hidden="true">↗</span>
                        </a>
                    </section>

                </aside>

            </div>
        </div>
    </section>


    <!-- CLOSING SECTION -->
    <section class="contact-closing">
        <div class="contact-container contact-closing-inner">

            <span class="contact-eyebrow">YOUR ETHIOPIA STORY STARTS HERE</span>

            <h2>
                A remarkable destination.
                <em>An unforgettable journey.</em>
            </h2>

            <p>
                We are here to help you take the first step.
            </p>

            <a href="/discover" class="contact-closing-button">
                Discover Ethiopia
                <span aria-hidden="true">↗</span>
            </a>

        </div>
    </section>

</main>
