<?php
/** Informational public landing page for CareFirst Academy. Course details and enrollment live in the Academy platform. */
if (!defined('ABSPATH')) { exit; }
get_header();
$academy_learner_image = get_theme_file_uri('/assets/images/carefirst-academy-learning.jpg');
$academy_community_image = get_theme_file_uri('/assets/images/carefirst-academy-community.jpg');
$academy_courses_url = home_url('/academy-courses/');
$academy_dashboard_url = function_exists('carefirst_lms_dashboard_url') ? carefirst_lms_dashboard_url() : home_url('/student-dashboard/');
$academy_login_url = function_exists('carefirst_lms_student_login_url') ? carefirst_lms_student_login_url($academy_dashboard_url) : wp_login_url($academy_dashboard_url);
$academy_student_url = is_user_logged_in() ? $academy_dashboard_url : $academy_login_url;
$academy_student_label = is_user_logged_in() ? 'Student Dashboard' : 'Student Login';
$academy_platform_available = shortcode_exists('carefirst_courses') && shortcode_exists('carefirst_dashboard');
?>
<main id="main-content" class="lakecare-page lc-academy-page">
  <section class="lc-academy-hero" aria-labelledby="academy-title"><div class="lc-academy-wrap lc-academy-hero-grid">
    <div class="lc-academy-hero-copy">
      <span class="lc-academy-eyebrow">LakeCare’s learning division</span>
      <h1 id="academy-title">CareFirst Academy</h1>
      <p class="lc-academy-lead">Learning experiences that support spiritual, personal, and practical growth. Explore available courses or sign in to continue learning.</p>
      <div class="lc-academy-actions">
        <a class="lc-academy-button" href="<?php echo esc_url($academy_courses_url); ?>">Explore Courses <span aria-hidden="true">&#8594;</span></a>
        <a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url($academy_student_url); ?>"><?php echo esc_html($academy_student_label); ?></a>
        <a class="lc-academy-text-link" href="<?php echo esc_url(home_url('/partnership/#partner-access-status')); ?>">Organizational partner access &amp; licensing</a>
      </div>
      <?php if (!$academy_platform_available) : ?>
        <p class="lc-academy-platform-note" role="status">The online course platform is not currently available. Course access and student sign-in may be unavailable until the platform is enabled.</p>
      <?php endif; ?>
    </div>
    <div class="lc-academy-hero-visual">
      <figure class="lc-academy-photo-main"><img src="<?php echo esc_url($academy_learner_image); ?>" alt="An adult learner studying online with a laptop and notebook" width="1536" height="1024" fetchpriority="high" decoding="async"><figcaption>Learning for growth</figcaption></figure>
      <figure class="lc-academy-photo-inset"><img src="<?php echo esc_url($academy_community_image); ?>" alt="Adult learners collaborating around a table with a facilitator" width="1536" height="1024" loading="lazy" decoding="async"><figcaption>Learn together</figcaption></figure>
      <span class="lc-academy-photo-badge">CareFirst Academy <span aria-hidden="true">·</span> LakeCare</span>
    </div>
  </div></section>

  <section class="lc-academy-mission"><div class="lc-academy-wrap lc-academy-mission-grid"><div><span class="lc-academy-kicker">Our role</span><h2>Learning that supports a purposeful life.</h2></div><p>CareFirst Academy is one of LakeCare’s four divisions. It provides an online learning environment for individual students, with organizational use discussed separately through licensing.</p></div></section>

  <section class="lc-academy-features"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">Learning experience</span><h2>Learn in a supported environment</h2><p>Course descriptions, detailed learning information, pricing, and enrollment are available within the Academy platform.</p></header>
    <div class="lc-academy-feature-grid">
      <article class="lc-academy-feature-card"><h3>Flexible learning</h3><p>Explore learning experiences designed to support growth at different stages.</p><a class="lc-academy-feature-link" href="<?php echo esc_url($academy_courses_url); ?>">Browse courses <span aria-hidden="true">→</span></a></article>
      <article class="lc-academy-feature-card"><h3>Student learning space</h3><p>Students can sign in to access courses and continue their learning.</p><a class="lc-academy-feature-link" href="<?php echo esc_url($academy_student_url); ?>"><?php echo esc_html($academy_student_label); ?> <span aria-hidden="true">→</span></a></article>
      <article class="lc-academy-feature-card"><h3>Organizational learning</h3><p>Churches, schools, nonprofits, and community organizations can ask about curriculum licensing.</p><a class="lc-academy-feature-link" href="<?php echo esc_url(home_url('/partnership/#partner-access-status')); ?>">Ask about licensing <span aria-hidden="true">→</span></a></article>
    </div>
  </div></section>

  <section class="lc-academy-audience"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">Who we serve</span><h2>Individuals and organizations</h2></header>
    <ul class="lc-academy-audience-list"><li>Individual learners</li><li>Churches and ministries</li><li>Schools and colleges</li><li>Nonprofits</li><li>Community organizations</li></ul>
    <p class="lc-academy-partner-note">For organizational partner access and curriculum licensing, visit <a href="<?php echo esc_url(home_url('/partnership/#partner-access-status')); ?>">Partnerships</a>.</p>
  </div></section>
</main>
<?php get_footer(); ?>
