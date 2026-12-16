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
        <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>These clearly marked demo cards preview the course layout only. They are not available courses and do not accept enrollment.</p></div>
      <?php endif; ?>
      <div class="cfl-wrap lc-academy-demo-grid"><div class="cfl-grid">
        <article class="cfl-card cfl-card-demo">
          <img class="cfl-card-img" src="<?php echo esc_url(get_theme_file_uri('/companion-plugin/carefirst-courses/assets/img/faith-spiritual-growth.jpg')); ?>" alt="" width="650" height="366" loading="lazy" decoding="async">
          <div class="cfl-card-body"><div class="cfl-badges"><span class="cfl-badge">Demo · Layout preview</span></div><h3>Demo Course: Foundations for Growth</h3><p>Preview how a high-level course summary and course image will appear in the Academy.</p></div>
        </article>
        <article class="cfl-card cfl-card-demo">
          <img class="cfl-card-img" src="<?php echo esc_url(get_theme_file_uri('/companion-plugin/carefirst-courses/assets/img/personal-development.jpg')); ?>" alt="" width="650" height="366" loading="lazy" decoding="async">
          <div class="cfl-card-body"><div class="cfl-badges"><span class="cfl-badge">Demo · Layout preview</span></div><h3>Demo Course: Learning with Purpose</h3><p>Sample placeholder copy to demonstrate the course-card structure. Replace it with approved information.</p></div>
        </article>
        <article class="cfl-card cfl-card-demo">
          <img class="cfl-card-img" src="<?php echo esc_url(get_theme_file_uri('/companion-plugin/carefirst-courses/assets/img/professional-development.jpg')); ?>" alt="" width="650" height="366" loading="lazy" decoding="async">
          <div class="cfl-card-body"><div class="cfl-badges"><span class="cfl-badge">Demo · Layout preview</span></div><h3>Demo Course: Skills for the Journey</h3><p>Sample placeholder copy to demonstrate course imagery and summary placement; no real course is offered here.</p></div>
        </article>
      </div></div>
    <?php endif; ?>
  </div></section>
  <p class="lc-academy-wrap"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Back to CareFirst Academy information</a></p>
</main>
<?php get_footer(); ?>
