<?php
/** Template Name: Contact LakeCare */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-contact-page">
  <section class="lc-contact-intro"><div class="lc-contact-inner">
    <span class="lc-contact-eyebrow">Get in touch</span>
    <h1>Contact LakeCare</h1>
    <p>Tell us how we can help. Choose an inquiry type and share a few details with our team.</p>
  </div></section>

  <div class="lc-contact-inner lc-contact-layout">
    <section class="lc-contact-form-slot" aria-label="Contact form">
      <?php if (shortcode_exists('care_contact_form')) : ?>
        <?php echo do_shortcode('[care_contact_form]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted LakeCare Forms shortcode output. ?>
      <?php else : ?>
        <div class="lc-contact-plugin-note"><h2>Contact form temporarily unavailable</h2><p>Please email LakeCare directly and our team will be glad to help.</p><a href="mailto:info@lakecare.com">Email info@lakecare.com</a><p class="lc-contact-admin-note">The LakeCare Forms plugin needs to be installed and active to display the contact form.</p></div>
      <?php endif; ?>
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
