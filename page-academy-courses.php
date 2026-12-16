<?php
/** Template Name: CareFirst Academy Courses */
if (!defined('ABSPATH')) { exit; }
get_header();
$academy_platform_available = shortcode_exists('carefirst_courses') && shortcode_exists('carefirst_dashboard');
$academy_dashboard_url = function_exists('carefirst_lms_dashboard_url') ? carefirst_lms_dashboard_url() : home_url('/student-dashboard/');
$academy_login_url = wp_login_url($academy_dashboard_url);
$academy_catalog = $academy_platform_available ? trim((string) do_shortcode('[carefirst_courses]')) : '';
?>
<main id="main-content" class="lakecare-page lc-academy-page lc-academy-platform">
  <section class="lc-academy-hero"><div class="lc-academy-wrap">
    <span class="lc-academy-eyebrow">CareFirst Academy</span>
    <h1>Explore Courses</h1>
    <p>Course descriptions, detailed learning information, pricing, and enrollment are provided within the Academy platform.</p>
    <div class="lc-academy-actions">
      <a class="lc-academy-button" href="<?php echo esc_url($academy_login_url); ?>">Student Login</a>
      <a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url(home_url('/partnership/#partner-access-status')); ?>">Organizational Partner Access</a>
    </div>
  </div></section>
  <section class="lc-academy-courses"><div class="lc-academy-wrap lc-academy-course-catalog">
    <?php if ($academy_catalog !== '') : ?>
      <?php echo $academy_catalog; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted CareFirst Courses shortcode output. ?>
    <?php elseif (!$academy_platform_available) : ?>
      <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>The Academy course platform is currently unavailable. Course browsing, enrollment, and student sign-in require the Academy platform to be active. <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy', home_url('/contact-us/')) . '#care-contact-form'); ?>">Contact LakeCare</a> for assistance.</p></div>
    <?php else : ?>
      <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>No courses are currently listed. Please check back or <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy', home_url('/contact-us/')) . '#care-contact-form'); ?>">contact LakeCare</a> for information.</p></div>
    <?php endif; ?>
  </div></section>
  <p class="lc-academy-wrap"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Back to CareFirst Academy information</a></p>
</main>
<?php get_footer(); ?>
