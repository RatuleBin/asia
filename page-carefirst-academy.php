<?php
/** Informational public landing page for CareFirst Academy. Course details and enrollment live in the Academy platform. */
if (!defined('ABSPATH')) { exit; }
get_header();
$academy_learner_image = get_theme_file_uri('/assets/images/carefirst-academy-learning.jpg');
$academy_community_image = get_theme_file_uri('/assets/images/carefirst-academy-community.jpg');
?>
<main id="main-content" class="lakecare-page lc-academy-page">
  <section class="lc-academy-hero" aria-labelledby="academy-title"><div class="lc-academy-wrap lc-academy-hero-grid">
    <div class="lc-academy-hero-copy">
      <span class="lc-academy-eyebrow">LakeCare’s learning division</span>
      <h1 id="academy-title">CareFirst Academy</h1>
      <p class="lc-academy-lead">CareFirst Academy shares information about learning that supports spiritual, personal, and practical growth. The online course and student-account features are currently unavailable. Contact LakeCare for current program information.</p>
      <div class="lc-academy-actions"><a class="lc-academy-button" href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy Program Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>">Ask About Programs <span aria-hidden="true">&#8594;</span></a><a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnerships</a></div>
    </div>
    <div class="lc-academy-hero-visual">
      <figure class="lc-academy-photo-main"><img src="<?php echo esc_url($academy_learner_image); ?>" alt="An adult learner studying online with a laptop and notebook" width="1536" height="1024" fetchpriority="high" decoding="async"><figcaption>Learning for growth</figcaption></figure>
      <figure class="lc-academy-photo-inset"><img src="<?php echo esc_url($academy_community_image); ?>" alt="Adult learners collaborating around a table with a facilitator" width="1536" height="1024" loading="lazy" decoding="async"><figcaption>Learn together</figcaption></figure>
      <span class="lc-academy-photo-badge">CareFirst Academy <span aria-hidden="true">·</span> LakeCare</span>
    </div>
  </div></section>
  <section class="lc-academy-mission"><div class="lc-academy-wrap lc-academy-mission-grid"><div><span class="lc-academy-kicker">Our role</span><h2>Learning that supports a purposeful life.</h2></div><p>CareFirst Academy is one of LakeCare’s four divisions. It provides an online learning environment for individual students, with organizational use discussed separately through licensing.</p></div></section>
  <section class="lc-academy-features"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">Learning experience</span><h2>Learn in a supported environment</h2><p>The online course platform is currently unavailable. Contact LakeCare for current Academy information.</p></header>
    <div class="lc-academy-feature-grid">
      <article class="lc-academy-feature-card"><h3>Flexible learning</h3><p>Ask LakeCare about available learning experiences and participation options.</p></article>
      <article class="lc-academy-feature-card"><h3>Program information</h3><p>Our team can share current program details and next steps.</p></article>
      <article class="lc-academy-feature-card"><h3>Individual support</h3><p>Contact LakeCare to discuss individual learning opportunities.</p></article>
      <article class="lc-academy-feature-card"><h3>Organizational partnerships</h3><p>Churches, schools, nonprofits, and community organizations can inquire about licensing.</p></article>
    </div>
  </div></section>
  <section class="lc-academy-audience"><div class="lc-academy-wrap">
    <header class="lc-academy-section-heading"><span class="lc-academy-kicker">Who we serve</span><h2>Individuals and organizations</h2></header>
    <ul class="lc-academy-audience-list"><li>Individuals</li><li>Churches and ministries</li><li>Schools and colleges</li><li>Nonprofits</li><li>Community organizations</li></ul>
    <p class="lc-academy-partner-note">For organizational licensing, visit <a href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnerships</a>.</p>
  </div></section>
  <section class="lc-academy-cta"><div class="lc-academy-wrap lc-academy-cta-inner"><div><span class="lc-academy-kicker">CareFirst Academy</span><h2>Ask about current programs</h2><p>The online course and student-account platform is currently unavailable. Contact LakeCare for information.</p></div><a class="lc-academy-button" href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy Program Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>">Contact Us <span aria-hidden="true">&#8594;</span></a></div></section>
</main>
<?php get_footer(); ?>
