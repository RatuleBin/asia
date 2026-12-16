<?php
/** Template Name: CareFirst Academy Courses */
if (!defined('ABSPATH')) { exit; }
get_header();
$academy_platform_available = shortcode_exists('carefirst_courses') && shortcode_exists('carefirst_dashboard');
$academy_dashboard_url = function_exists('carefirst_lms_dashboard_url') ? carefirst_lms_dashboard_url() : home_url('/student-dashboard/');
$academy_login_url = function_exists('carefirst_lms_student_login_url') ? carefirst_lms_student_login_url($academy_dashboard_url) : wp_login_url($academy_dashboard_url);
$academy_student_url = is_user_logged_in() ? $academy_dashboard_url : $academy_login_url;
$academy_student_label = is_user_logged_in() ? 'Student Dashboard' : 'Student Login';
$academy_catalog = $academy_platform_available ? trim((string) do_shortcode('[carefirst_courses]')) : '';
?>
<main id="main-content" class="lakecare-page lc-academy-page lc-academy-platform">
  <section class="lc-academy-hero"><div class="lc-academy-wrap">
    <span class="lc-academy-eyebrow">CareFirst Academy</span>
    <h1>Explore Courses</h1>
    <p>Browse the course catalog below. Sign in whenever you’re ready to continue learning.</p>
    <div class="lc-academy-actions">
      <a class="lc-academy-button" href="<?php echo esc_url($academy_student_url); ?>"><?php echo esc_html($academy_student_label); ?></a>
      <a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url(home_url('/partnership/#partner-access-status')); ?>">Organizational Partner Access</a>
    </div>
  </div></section>
  <section id="academy-course-catalog" class="lc-academy-courses" aria-labelledby="academy-course-catalog-title"><div class="lc-academy-wrap lc-academy-course-catalog">
    <header class="lc-academy-catalog-heading"><span class="lc-academy-kicker">CareFirst Academy</span><h2 id="academy-course-catalog-title">Course catalog</h2><p>Choose a course card to review its learning information and available next steps. Demo cards are layout previews only.</p></header>
    <?php if ($academy_catalog !== '') : ?>
      <?php echo $academy_catalog; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted CareFirst Courses shortcode output. ?>
    <?php else : ?>
      <?php if (!$academy_platform_available) : ?>
        <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>The Academy course platform is currently unavailable. These cards are layout previews only; browsing, enrollment, and student sign-in require the platform to be active. <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy', home_url('/contact-us/')) . '#care-contact-form'); ?>">Contact LakeCare</a> for assistance.</p></div>
      <?php else : ?>
        <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>No approved courses are currently available in the Academy catalog.</p></div>
      <?php endif; ?>
      <p class="lc-academy-platform-note" role="status">Approved courses will appear here when the Academy platform is available. Course details, pricing, and enrollment are not displayed as public placeholders.</p>
    <?php endif; ?>
  </div></section>
  <p class="lc-academy-wrap"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Back to CareFirst Academy information</a></p>
</main>
<?php get_footer(); ?>
