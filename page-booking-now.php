<?php
/** Template Name: LakeCare Booking */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-booking-page">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <section class="lc-booking-intro"><div class="lc-booking-inner">
      <span class="lc-booking-eyebrow">Schedule with LakeCare</span>
      <h1><?php the_title(); ?></h1>
          <p>Choose a session and a time that works for you. Times are shown in the LakeCare booking timezone. Avoid including sensitive medical, crisis, or payment details in optional booking notes.</p>
    </div></section>
    <div class="lc-booking-inner lc-booking-widget">
      <?php if (shortcode_exists('session_booking')) : ?>
        <?php
        $booking_content = (string) get_post_field('post_content', get_the_ID());
        the_content();
        if (!has_shortcode($booking_content, 'session_booking')) {
            echo do_shortcode('[session_booking]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output is trusted plugin HTML.
        }
        ?>
      <?php else : ?>
        <section class="lc-booking-unavailable" role="status" aria-labelledby="lc-booking-unavailable-title">
          <h2 id="lc-booking-unavailable-title">Online booking is unavailable</h2>
          <p>You can still contact LakeCare to ask about scheduling. Booking requests are not being accepted until the Session Booking service is active.</p>
          <?php if (current_user_can('activate_plugins')) : ?>
            <p class="lc-booking-admin-note">The booking service is not active yet. You can set up the bundled plugin here without uploading a separate plugin file.</p>
            <?php if (current_user_can('install_plugins')) : ?>
              <?php $booking_setup_url = wp_nonce_url(admin_url('admin-post.php?action=lakecare_setup_companion_plugins'), 'lakecare_setup_companion_plugins'); ?>
              <a class="lc-booking-setup" href="<?php echo esc_url($booking_setup_url); ?>">Install and activate required plugins</a>
            <?php else : ?>
              <a class="lc-booking-setup" href="<?php echo esc_url(admin_url('plugins.php')); ?>">Open Plugins to activate Session Booking</a>
            <?php endif; ?>
          <?php endif; ?>
          <a class="lc-booking-contact" href="<?php echo esc_url(home_url('/contact-us/?inquiry_type=Booking%20Request')); ?>">Contact LakeCare</a>
        </section>
      <?php endif; ?>
    </div>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
