<?php
/** Template Name: CareFirst Academy Platform */
if (!defined('ABSPATH')) { exit; }
$catalog = shortcode_exists('carefirst_courses') ? do_shortcode('[carefirst_courses]') : '';
get_header();
?>
<main id="main-content" class="lakecare-page lc-academy-page lc-academy-platform">
  <section class="lc-academy-hero"><div class="lc-academy-wrap">
    <span class="lc-academy-eyebrow">CareFirst Academy platform</span>
    <h1>Explore Courses</h1>
    <p>Course descriptions, enrollment options, and current pricing are shown within the Academy platform. Course access is provided through an individual student account.</p>
    <p><a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url(wp_login_url(function_exists('carefirst_lms_dashboard_url') ? carefirst_lms_dashboard_url() : home_url('/student-dashboard/'))); ?>">Student Login</a></p>
  </div></section>
  <section class="lc-academy-courses"><div class="lc-academy-wrap">
    <?php if ($catalog) : ?>
      <?php echo $catalog; // The course plugin escapes and renders published course data. ?>
    <?php else : ?>
      <p class="lc-academy-empty">There are no courses open for enrollment right now. <a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare</a> if you need assistance.</p>
    <?php endif; ?>
  </div></section>
  <p class="lc-academy-wrap"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Back to CareFirst Academy</a></p>
</main>
<?php get_footer(); ?>
