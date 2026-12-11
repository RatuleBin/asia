<?php
/** Informational public landing page for CareFirst Academy. Course details and enrollment live in the Academy platform. */
if (!defined('ABSPATH')) { exit; }
get_header();
$academy_dashboard = function_exists('carefirst_lms_dashboard_url') ? carefirst_lms_dashboard_url() : home_url('/student-dashboard/');
$academy_login = wp_login_url($academy_dashboard);
$academy_learner_image = get_theme_file_uri('/assets/images/carefirst-academy-learning.jpg');
$academy_community_image = get_theme_file_uri('/assets/images/carefirst-academy-community.jpg');
?>
<main id="main-content" class="lakecare-page lc-academy-page">
  <section class="lc-academy-hero" aria-labelledby="academy-title"><div class="lc-academy-wrap lc-academy-hero-grid">
    <div class="lc-academy-hero-copy">
      <span class="lc-academy-eyebrow">LakeCare’s learning division</span>
      <h1 id="academy-title">CareFirst Academy</h1>
      <p class="lc-academy-lead">CareFirst Academy provides online learning experiences that support spiritual, personal, and practical growth. Public information is shared here; individual course details, enrollment, and student learning are handled within the Academy platform. Organizational use is discussed separately through licensing.</p>
      <div class="lc-academy-actions"><a class="lc-academy-button" href="<?php echo esc_url(home_url('/academy-courses/')); ?>">Explore Courses <span aria-hidden="true">&#8594;</span></a><a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url($academy_login); ?>">Student Login</a></div>
    </div>
    <div class="lc-academy-hero-visual">
      <figure class="lc-academy-photo-main"><img src="<?php echo esc_url($academy_learner_image); ?>" alt="An adult learner studying online with a laptop and notebook" width="1536" height="1024" fetchpriority="high" decoding="async"><figcaption>Learning for growth</figcaption></figure>
      <figure class="lc-academy-photo-inset"><img src="<?php echo esc_url($academy_community_image); ?>" alt="Adult learners collaborating around a table with a facilitator" width="1536" height="1024" loading="lazy" decoding="async"><figcaption>Learn together</figcaption></figure>
      <span class="lc-academy-photo-badge">CareFirst Academy <span aria-hidden="true">·</span> LakeCare</span>
    </div>
  </div></section>
  <section class="lc-academy-mission"><div class="lc-academy-wrap lc-academy-mission-grid"><div><span class="lc-academy-kicker">Our role</span><h2>Learning that supports a purposeful life.</h2></div><p>CareFirst Academy is one of LakeCare’s four divisions. It provides an online learning environment for individual students, with organizational use discussed separately through licensing.</p></div></section>
  <section class="lc-academy-features"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">Learning experience</span><h2>Learn in a supported online environment</h2><p>Course content and enrollment information are available in the Academy platform.</p></header>
    <div class="lc-academy-feature-grid">
      <article class="lc-academy-feature-card"><h3>Flexible learning</h3><p>Access available learning experiences through an online student account.</p></article>
      <article class="lc-academy-feature-card"><h3>Progress tracking</h3><p>Return to your learning dashboard to continue where you left off.</p></article>
      <article class="lc-academy-feature-card"><h3>Individual access</h3><p>Enrollment and account access are managed within the Academy platform.</p></article>
      <article class="lc-academy-feature-card"><h3>Organizational partnerships</h3><p>Churches, schools, nonprofits, and community organizations can inquire about licensing.</p></article>
    </div>
  </div></section>
  <section class="lc-academy-audience"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">Who we serve</span><h2>Individuals and organizations</h2></header>
    <ul class="lc-academy-audience-list"><li>Individuals</li><li>Churches and ministries</li><li>Schools and colleges</li><li>Nonprofits</li><li>Community organizations</li></ul>
    <p class="lc-academy-partner-note">For organizational licensing, visit <a href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnerships</a>.</p>
  </div></section>
  <section class="lc-academy-cta"><div class="lc-academy-wrap lc-academy-cta-inner"><div><span class="lc-academy-kicker">CareFirst Academy platform</span><h2>Ready to explore?</h2><p>Course descriptions, enrollment options, and detailed learning information are available in the Academy platform.</p></div><a class="lc-academy-button" href="<?php echo esc_url(home_url('/academy-courses/')); ?>">Explore Courses <span aria-hidden="true">&#8594;</span></a></div></section>
</main>
<?php get_footer(); ?>
