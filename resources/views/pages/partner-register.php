<?php

declare(strict_types=1);

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$old = isset($old) && is_array($old) ? $old : [];

$registrationError = isset($registrationError) && is_string($registrationError)
    ? $registrationError
    : null;

?>

<section class="partner-register-page">
    <div class="partner-register-container">

        <div class="partner-register-heading">
            <span class="partner-register-eyebrow">ETHIOPIA ÉLITE PARTNER PROGRAM</span>
            <h1>Become a Partner</h1>
            <p>
                Join our network of exceptional Ethiopian tourism businesses
                and connect your services with travelers from around the world.
            </p>
        </div>

        <?php if ($registrationSuccess): ?>
            <div class="partner-register-success" role="status">
                <h2>Application Submitted Successfully</h2>
                <p>
                    Thank you for applying to become an ETHIOPIA ÉLITE partner.
                    Your application and verification documents have been submitted
                    for administrative review.
                </p>
                <p>
                    Your partner account will remain pending until your application
                    has been reviewed and approved.
                </p>
            </div>
        <?php else: ?>

            <?php if ($registrationError !== null): ?>
                <div class="partner-register-error" role="alert">
                    <?= $e($registrationError) ?>
                </div>
            <?php endif; ?>

            <form
                class="partner-register-form"
                method="POST"
                action="/partner/register"
                enctype="multipart/form-data"
                id="partnerRegistrationForm"
            >
                <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

                <div class="partner-form-section">
                    <h2>Business Information</h2>
                    <p>Tell us about your tourism business.</p>

                    <div class="partner-form-grid">
                        <div class="partner-form-field">
                            <label for="business_name">Business Name *</label>
                            <input
                                type="text"
                                id="business_name"
                                name="business_name"
                                value="<?= $e($old['business_name'] ?? '') ?>"
                                maxlength="200"
                                autocomplete="organization"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="business_type">Business Type *</label>
                            <select id="business_type" name="business_type" required>
                                <option value="">Select business type</option>
                                <?php
                                $businessTypes = [
                                    'hotel' => 'Hotel',
                                    'resort' => 'Resort',
                                    'lodge' => 'Lodge',
                                    'guesthouse' => 'Guesthouse',
                                    'tour_operator' => 'Tour Operator',
                                    'travel_agency' => 'Travel Agency',
                                    'tour_guide' => 'Tour Guide',
                                    'transportation' => 'Transportation',
                                    'experience_provider' => 'Experience Provider',
                                    'restaurant' => 'Restaurant',
                                    'attraction' => 'Tourist Attraction',
                                    'other' => 'Other',
                                ];
                                ?>
                                <?php foreach ($businessTypes as $value => $label): ?>
                                    <option
                                        value="<?= $e($value) ?>"
                                        <?= ($old['business_type'] ?? '') === $value ? 'selected' : '' ?>
                                    >
                                        <?= $e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="partner-form-field">
                            <label for="registration_number">Business Registration Number</label>
                            <input
                                type="text"
                                id="registration_number"
                                name="registration_number"
                                value="<?= $e($old['registration_number'] ?? '') ?>"
                                maxlength="120"
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="website">Website</label>
                            <input
                                type="url"
                                id="website"
                                name="website"
                                value="<?= $e($old['website'] ?? '') ?>"
                                placeholder="https://example.com"
                                maxlength="255"
                            >
                        </div>
                    </div>
                </div>

                <div class="partner-form-section">
                    <h2>Contact Information</h2>

                    <div class="partner-form-grid">
                        <div class="partner-form-field">
                            <label for="name">Account Holder's Full Name *</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="<?= $e($old['name'] ?? '') ?>"
                                maxlength="180"
                                autocomplete="name"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="contact_person">Business Contact Person *</label>
                            <input
                                type="text"
                                id="contact_person"
                                name="contact_person"
                                value="<?= $e($old['contact_person'] ?? '') ?>"
                                maxlength="180"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="email">Account Email Address *</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= $e($old['email'] ?? '') ?>"
                                maxlength="255"
                                autocomplete="email"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="contact_email">Business Email Address *</label>
                            <input
                                type="email"
                                id="contact_email"
                                name="contact_email"
                                value="<?= $e($old['contact_email'] ?? '') ?>"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="contact_phone">Business Phone Number *</label>
                            <input
                                type="tel"
                                id="contact_phone"
                                name="contact_phone"
                                value="<?= $e($old['contact_phone'] ?? '') ?>"
                                maxlength="40"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="country">Country *</label>
                            <input
                                type="text"
                                id="country"
                                name="country"
                                value="<?= $e($old['country'] ?? 'Ethiopia') ?>"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="region">Region / State *</label>
                            <input
                                type="text"
                                id="region"
                                name="region"
                                value="<?= $e($old['region'] ?? '') ?>"
                                maxlength="120"
                                required
                            >
                        </div>

                        <div class="partner-form-field">
                            <label for="city">City *</label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                value="<?= $e($old['city'] ?? '') ?>"
                                maxlength="120"
                                required
                            >
                        </div>

                        <div class="partner-form-field partner-form-full">
                            <label for="address">Business Address *</label>
                            <textarea id="address" name="address" rows="3" required><?= $e($old['address'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="partner-form-section">
                    <h2>About Your Business</h2>
                    <div class="partner-form-field">
                        <label for="business_description">Business Description *</label>
                        <textarea
                            id="business_description"
                            name="business_description"
                            rows="6"
                            maxlength="20000"
                            placeholder="Describe your business, services, experience and what makes it special..."
                            required
                        ><?= $e($old['business_description'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="partner-form-section partner-document-section">
                    <h2>Verification Documents</h2>
                    <p>
                        Upload at least one document to support your application.
                        You can provide additional documents to help our team verify
                        your business.
                    </p>

                    <div class="partner-document-notice">
                        Accepted formats: PDF, JPG, PNG and WebP. Maximum file size:
                        10 MB per document. Your files are stored privately and can
                        only be accessed by authorized administrators.
                    </div>

                    <div class="partner-form-grid">
                        <div class="partner-form-field">
                            <label for="registration_certificate">
                                Business Registration Certificate
                            </label>
                            <input
                                type="file"
                                id="registration_certificate"
                                name="documents[registration_certificate]"
                                accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                            >
                            <small>Upload your official business registration certificate.</small>
                        </div>

                        <div class="partner-form-field">
                            <label for="operating_license">Operating Licence</label>
                            <input
                                type="file"
                                id="operating_license"
                                name="documents[operating_license]"
                                accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                            >
                            <small>Upload your current tourism or operating licence, if applicable.</small>
                        </div>

                        <div class="partner-form-field">
                            <label for="identity_document">Owner / Representative Identification</label>
                            <input
                                type="file"
                                id="identity_document"
                                name="documents[identity_document]"
                                accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                            >
                            <small>Upload identification for the authorized representative.</small>
                        </div>

                        <div class="partner-form-field">
                            <label for="supporting_document">Additional Supporting Document</label>
                            <input
                                type="file"
                                id="supporting_document"
                                name="documents[supporting_document]"
                                accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                            >
                            <small>Optional supporting evidence relevant to your business.</small>
                        </div>
                    </div>
                </div>

                <div class="partner-form-section">
                    <h2>Create Your Partner Account</h2>
                    <p>Your account will remain pending until your application is approved.</p>

                    <div class="partner-form-grid">
                        <div class="partner-form-field">
                            <label for="password">Password *</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                minlength="12"
                                maxlength="4096"
                                autocomplete="new-password"
                                required
                            >
                            <small>Use at least 12 characters.</small>
                        </div>

                        <div class="partner-form-field">
                            <label for="password_confirmation">Confirm Password *</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                minlength="12"
                                maxlength="4096"
                                autocomplete="new-password"
                                required
                            >
                        </div>
                    </div>
                </div>

                <div class="partner-register-notice">
                    By submitting this application, you confirm that the information
                    provided is accurate and that you are authorized to represent this business.
                </div>

                <button type="submit" class="partner-register-submit">
                    Submit Partner Application
                </button>

                <p class="partner-register-login">
                    Already registered? <a href="/login">Sign in</a>
                </p>
            </form>
        <?php endif; ?>
    </div>
</section>

<script>
(() => {
    const form = document.getElementById('partnerRegistrationForm');

    if (!form) {
        return;
    }

    const fileInputs = Array.from(form.querySelectorAll('input[type="file"]'));
    const maximumSize = 10 * 1024 * 1024;
    const allowedExtensions = /\.(pdf|jpe?g|png|webp)$/i;

    form.addEventListener('submit', (event) => {
        const selectedFiles = fileInputs
            .map((input) => input.files && input.files[0])
            .filter(Boolean);

        if (selectedFiles.length === 0) {
            event.preventDefault();
            window.alert('Please upload at least one verification document.');
            fileInputs[0]?.focus();
            return;
        }

        for (const file of selectedFiles) {
            if (!allowedExtensions.test(file.name)) {
                event.preventDefault();
                window.alert('Please upload documents in PDF, JPG, PNG or WebP format only.');
                return;
            }

            if (file.size < 1 || file.size > maximumSize) {
                event.preventDefault();
                window.alert('Each verification document must be 10 MB or smaller.');
                return;
            }
        }
    });
})();
</script>
