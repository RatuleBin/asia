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
  <section class="lc-academy-enrollment-info" aria-labelledby="academy-enrollment-title"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">Student registration and access</span><h2 id="academy-enrollment-title">How Academy enrollment works</h2><p>Students can create a free account here or register during course enrollment. An account alone does not grant course access.</p></header>
    <div class="lc-academy-feature-grid">
      <article class="lc-academy-feature-card"><span class="lc-academy-kicker">01 · Choose</span><h3>Select a published course</h3><p>Course details, price, and enrollment status are shown here when a course is approved and available.</p></article>
      <article class="lc-academy-feature-card"><span class="lc-academy-kicker">02 · Register</span><h3>Start enrollment</h3><p>Create an account here or enter your details during course enrollment. An account does not grant course access. If you already have an account, use Student Login; complimentary enrollment with an existing account requires sign-in.</p></article>
      <article class="lc-academy-feature-card"><span class="lc-academy-kicker">03 · Access</span><h3>Continue in your dashboard</h3><p>For paid courses, secure Stripe checkout must be configured and the available payment methods appear there. Approved complimentary courses do not require payment. New students receive an email to set their password.</p></article>
    </div>
  </div></section>
  <?php if ($academy_platform_available) : ?>
  <section class="lc-academy-enrollment-info" aria-labelledby="academy-account-title"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">New to the Academy?</span><h2 id="academy-account-title">Create a student account</h2><p>Account registration is free and does not itself enroll you in a course. Enroll in an available course below to gain course access.</p></header>
    <?php echo do_shortcode('[carefirst_student_register]'); ?>
  </div></section>
  <?php endif; ?>
  <section id="academy-course-catalog" class="lc-academy-courses" aria-labelledby="academy-course-catalog-title"><div class="lc-academy-wrap lc-academy-course-catalog">
    <header class="lc-academy-catalog-heading"><span class="lc-academy-kicker">CareFirst Academy</span><h2 id="academy-course-catalog-title">Course catalog</h2><p>Approved course information and enrollment options appear here when they are published in the Academy platform.</p></header>
    <?php if ($academy_catalog !== '') : ?>
      <?php echo $academy_catalog; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted CareFirst Courses shortcode output. ?>
    <?php else : ?>
      <?php if (!$academy_platform_available) : ?>
        <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>The Academy course catalog is currently unavailable. <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy', home_url('/contact-us/')) . '#care-contact-form'); ?>">Contact LakeCare</a> for assistance.</p></div>
      <?php else : ?>
        <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>No approved courses are currently published in the Academy catalog. Enrollment buttons appear only for courses open to enrollment; paid checkout also requires Stripe configuration. Available payment methods are shown securely at checkout. <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy', home_url('/contact-us/')) . '#care-contact-form'); ?>">Contact LakeCare</a> for course availability information.</p></div>
      <?php endif; ?>
    <?php endif; ?>
  </div></section>
  <p class="lc-academy-wrap"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Back to CareFirst Academy information</a></p>
</main>
<?php get_footer(); ?>
