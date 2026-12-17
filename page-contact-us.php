<?php
/** Template Name: Contact LakeCare */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-contact-page">
  <section class="lc-contact-intro"><div class="lc-contact-inner">
    <span class="lc-contact-eyebrow">Get in touch with LakeCare</span>
    <h1>Contact Us</h1>
    <p>Choose the inquiry type that best fits your needs. Individual service questions, organizational partnerships, media inquiries, and workshop requests are routed separately.</p>
  </div></section>
  <div class="lc-contact-inner lc-contact-layout">
    <section id="<?php echo shortcode_exists('care_contact_form') ? 'contact-form-slot' : 'care-contact-form'; ?>" class="lc-contact-form-slot" aria-label="LakeCare inquiry form">
      <?php if (shortcode_exists('care_contact_form')) : ?>
        <?php echo do_shortcode('[care_contact_form]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted LakeCare Forms shortcode output. ?>
      <?php else : ?>
        <div class="lc-contact-plugin-note"><h2>Online inquiries temporarily unavailable</h2><p>The website contact and intake forms are currently disabled. Please check back later for updates.</p><?php if (current_user_can('manage_options')) : ?><p class="lc-contact-admin-note">To restore online submissions, install and activate the standalone LakeCare Forms plugin from Plugins.</p><?php endif; ?></div>
      <?php endif; ?>
    </section>
    <aside class="lc-contact-details" aria-label="LakeCare inquiry guidance"><h2>Choose a pathway</h2>
      <p><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Individual Service Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>">Individual service inquiry</a></p>
      <p><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Program Partnership', home_url('/contact-us/')) . '#care-contact-form'); ?>">Organizational partnership</a></p>
      <p><a href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnership information</a></p>
    </aside>
  </div>
</main>
<?php get_footer(); ?>
