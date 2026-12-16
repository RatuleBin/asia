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
$academy_learning_image = get_theme_file_uri('/assets/images/carefirst-academy-learning.jpg');
?>
<main id="main-content" class="lakecare-page lc-academy-page lc-academy-platform">
  <section class="lc-academy-hero lc-academy-platform-hero" aria-labelledby="academy-courses-title">
    <div class="lc-academy-wrap lc-academy-platform-hero-grid">
      <div class="lc-academy-platform-hero-copy">
        <span class="lc-academy-eyebrow">CareFirst Academy</span>
        <h1 id="academy-courses-title">Explore Courses</h1>
        <p class="lc-academy-lead">Find a learning experience that supports your next step. Browse available courses and continue your learning in the student dashboard.</p>
        <div class="lc-academy-actions">
          <a class="lc-academy-button" href="#academy-course-catalog">Browse the catalog <span aria-hidden="true">&#8595;</span></a>
          <a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url($academy_student_url); ?>"><?php echo esc_html($academy_student_label); ?></a>
        </div>
        <a class="lc-academy-platform-partner-link" href="<?php echo esc_url(home_url('/partnership/#partner-access-status')); ?>">Looking for organizational partner access? <span aria-hidden="true">&#8594;</span></a>
      </div>
      <figure class="lc-academy-platform-hero-image">
        <img src="<?php echo esc_url($academy_learning_image); ?>" alt="A learner studying online and taking notes" fetchpriority="high">
        <figcaption><span class="lc-academy-platform-image-mark" aria-hidden="true">CF</span><span><strong>Keep learning</strong><small>Explore your next step</small></span></figcaption>
      </figure>
    </div>
  </section>

  <section id="academy-course-catalog" class="lc-academy-courses lc-academy-platform-catalog" aria-labelledby="academy-course-catalog-title">
    <div class="lc-academy-wrap lc-academy-course-catalog">
      <header class="lc-academy-catalog-heading">
        <span class="lc-academy-kicker">Find your next course</span>
        <h2 id="academy-course-catalog-title">Course catalog</h2>
        <p>Explore approved courses, review the details, and choose an available enrollment option.</p>
      </header>
      <?php if ($academy_catalog !== '') : ?>
        <?php echo $academy_catalog; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted CareFirst Courses shortcode output. ?>
      <?php else : ?>
        <?php if (!$academy_platform_available) : ?>
          <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>The Academy course catalog is temporarily unavailable. <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy', home_url('/contact-us/')) . '#care-contact-form'); ?>">Contact LakeCare</a> for help.</p></div>
        <?php else : ?>
          <div class="lc-academy-empty" role="status"><span aria-hidden="true">i</span><p>There are no approved courses available to enroll in right now. When courses are published, their details, prices, and enrollment options will appear here. <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy', home_url('/contact-us/')) . '#care-contact-form'); ?>">Ask us about course availability</a>.</p></div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>

  <section class="lc-academy-platform-steps" aria-labelledby="academy-enrollment-title">
    <div class="lc-academy-wrap">
      <header class="lc-academy-section-heading">
        <span class="lc-academy-kicker">A simple path to learning</span>
        <h2 id="academy-enrollment-title">How enrollment works</h2>
        <p>Create an account, choose a course, then learn from your dashboard.</p>
      </header>
      <ol class="lc-academy-platform-step-grid">
        <li class="lc-academy-platform-step"><span class="lc-academy-platform-step-number">01</span><div><h3>Create your account</h3><p>Register for free or sign in to an existing student account. Account creation alone does not include course access.</p></div></li>
        <li class="lc-academy-platform-step"><span class="lc-academy-platform-step-number">02</span><div><h3>Enroll in a course</h3><p>Choose an open course. Paid checkout uses Stripe; approved complimentary courses do not require payment.</p></div></li>
        <li class="lc-academy-platform-step"><span class="lc-academy-platform-step-number">03</span><div><h3>Start learning</h3><p>New students receive an email to set a password. Sign in to open your dashboard and course materials.</p></div></li>
      </ol>
      <p class="lc-academy-platform-payment-note"><span aria-hidden="true">&#128274;</span> Payment options are shown securely during Stripe checkout when paid enrollment is available.</p>
    </div>
  </section>

  <?php if ($academy_platform_available) : ?>
  <section id="academy-account" class="lc-academy-platform-account" aria-labelledby="academy-account-title">
    <div class="lc-academy-wrap lc-academy-platform-account-grid">
      <div class="lc-academy-platform-account-copy">
        <span class="lc-academy-kicker">New to CareFirst Academy?</span>
        <h2 id="academy-account-title">Ready to start learning?</h2>
        <p>Registration is free. After you set your password, return to the catalog to enroll in an available course.</p>
        <p class="lc-academy-platform-account-login">Already have an account? <a href="<?php echo esc_url($academy_login_url); ?>">Sign in here</a>.</p>
      </div>
      <div class="lc-academy-platform-register">
        <?php echo do_shortcode('[carefirst_student_register]'); ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <div class="lc-academy-platform-back"><div class="lc-academy-wrap"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>"><span aria-hidden="true">&#8592;</span> Back to CareFirst Academy information</a></div></div>
</main>
<?php get_footer(); ?>
