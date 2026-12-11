<?php
/** Template Name: Contact LakeCare */
if (!defined('ABSPATH')) { exit; }
get_header();
$inquiry_types = array(
    'General Inquiry',
    'Program Partnership',
    'Existing Partner Access',
    'Request a Workshop',
    'Personal Development',
    'Professional Development',
    'Matters of the Heart - Individual',
    'Matters of the Heart',
    'Free Course Access - The Matter at Hand',
    'Booking Request',
);
$requested_inquiry = isset($_GET['inquiry_type']) && is_scalar($_GET['inquiry_type'])
    ? sanitize_text_field(wp_unslash($_GET['inquiry_type']))
    : '';
if (!in_array($requested_inquiry, $inquiry_types, true)) {
    $requested_inquiry = 'General Inquiry';
}
?>
<main id="main-content" class="lakecare-page lc-contact-page">
  <section class="lc-contact-intro"><div class="lc-contact-inner">
    <span class="lc-contact-eyebrow">Get in touch</span>
    <h1>Contact LakeCare</h1>
    <p>Tell us how we can help. Choose an inquiry type and prepare a message to our team.</p>
  </div></section>

  <div class="lc-contact-inner lc-contact-layout">
    <section class="lc-contact-card" id="care-contact-form" aria-labelledby="lc-contact-form-title">
      <h2 id="lc-contact-form-title">Send an inquiry</h2>
      <p class="lc-contact-note">Your information is not stored on this site. The form prepares an email draft for you to review and send.</p>
      <form id="contact-form" class="lc-contact-form" action="mailto:info@lakecare.com" method="post" enctype="text/plain">
        <div class="lc-contact-form-row">
          <div class="lc-contact-field"><label for="lc-contact-name">Your name</label><input id="lc-contact-name" name="name" type="text" autocomplete="name" maxlength="120" required></div>
          <div class="lc-contact-field"><label for="lc-contact-email">Email address</label><input id="lc-contact-email" name="email" type="email" autocomplete="email" maxlength="254" required></div>
        </div>
        <div class="lc-contact-form-row">
          <div class="lc-contact-field"><label for="lc-contact-phone">Phone <span>(optional)</span></label><input id="lc-contact-phone" name="phone" type="tel" autocomplete="tel" maxlength="40"></div>
          <div class="lc-contact-field"><label for="lc-contact-organization">Organization <span>(optional)</span></label><input id="lc-contact-organization" name="organization" type="text" autocomplete="organization" maxlength="160"></div>
        </div>
        <div class="lc-contact-field"><label for="lc-contact-type">Inquiry type</label><select id="lc-contact-type" name="inquiry_type" required>
          <?php foreach ($inquiry_types as $type) : ?>
            <option value="<?php echo esc_attr($type); ?>" <?php selected($requested_inquiry, $type); ?>><?php echo esc_html($type); ?></option>
          <?php endforeach; ?>
        </select></div>
        <div class="lc-contact-field"><label for="lc-contact-message">Message</label><textarea id="lc-contact-message" name="message" rows="5" maxlength="1000" required></textarea></div>
        <button class="lc-contact-submit" type="submit">Prepare email</button>
      </form>
      <p id="lc-contact-status" class="lc-contact-status" role="status" aria-live="polite" tabindex="-1"></p>
      <p class="lc-contact-alternative">Prefer email? <a href="mailto:info@lakecare.com">info@lakecare.com</a></p>
    </section>

    <aside class="lc-contact-details" aria-label="LakeCare contact details">
      <h2>LakeCare</h2>
      <p>Los Angeles, California</p>
      <p><a href="tel:+17249132207">+1 (724) 913-2207</a></p>
      <p><a href="mailto:info@lakecare.com">info@lakecare.com</a></p>
      <p class="lc-contact-response-note">For program, partnership, and booking requests, include the audience and preferred timing in your message.</p>
    </aside>
  </div>
</main>
<?php get_footer(); ?>
