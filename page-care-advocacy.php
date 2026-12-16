<?php
/** Template Name: CARE Advocacy */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page care-advocacy-modern">
  <section class="care-hero-sec"><div class="care-wrap"><div class="care-hero-grid"><div>
    <span class="care-tag-pill"><span class="care-tag-dot"></span>LakeCare division</span>
    <h1>CARE Advocacy</h1><div class="care-hero-subtitle">Cultivating Spiritual Maturity and Christlike Character</div>
    <p class="care-hero-desc">CARE Advocacy supports spiritual and character formation through Christ-centered learning, individual spiritual care, and collaboration with churches and ministries.</p>
    <div class="care-hero-actions"><a href="#advocacy-offerings" class="care-btn-fill">Explore Programs &amp; Services</a><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Individual Service Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-line">Ask About Individual Support</a></div>
  </div><div class="care-hero-visual"><div class="care-hero-img-container"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/care-advocacy-support.jpg')); ?>" alt="A mentor listening with care during a one to one conversation" width="1536" height="1024" loading="eager" fetchpriority="high" decoding="async"></div></div></div></div></section>
  <section class="care-sec-padding"><div class="care-wrap"><div class="care-editorial-grid">
    <article class="care-info-card"><div><h2>Our Purpose</h2><p>Our purpose is to help individuals become more like Christ.</p><p>We believe spiritual maturity extends beyond biblical knowledge and ministry participation. It is reflected in the condition of our hearts, how we think, how we respond, how we relate to others, and how we live.</p><p>Our approach is rooted in biblical truth, God’s love, and the transforming work of the Holy Spirit.</p></div></article>
    <article class="care-info-card"><div><h2>Scripture Foundation</h2><p>Our work is grounded in the hope of inward transformation and a life shaped by Christ.</p></div><div class="care-scripture-quote">Romans 8:29 — Conformed to the image of His Son.</div></article>
  </div></div></section>
  <section id="advocacy-offerings" class="care-sec-padding care-advocacy-offerings"><div class="care-wrap">
    <header class="care-advocacy-section-heading"><span class="care-advocacy-kicker">How we serve</span><h2>Programs &amp; Services</h2><p>Distinct pathways for spiritual formation programs, individual spiritual care, and organizational partnership.</p></header>
    <div class="care-advocacy-program-grid">
      <article class="care-advocacy-program-card is-intro-course"><span class="care-advocacy-card-step">01 <span>Complimentary introduction</span></span><h3>The Matter at Hand: Beyond Performance</h3><p>Our complimentary introductory course invites participants to consider inward growth beyond outward performance.</p><div class="care-advocacy-card-actions"><a href="<?php echo esc_url(home_url('/matters-of-the-heart/')); ?>" class="care-btn-line">About the program</a><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy Program Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-advocacy-platform-link">Ask about the introductory program <span aria-hidden="true">→</span></a></div></article>
      <article class="care-advocacy-program-card"><span class="care-advocacy-card-step">02 <span>Spiritual formation</span></span><h3>Matters of the Heart</h3><p>Our flagship Christ-centered spiritual and character formation program.</p><a href="<?php echo esc_url(home_url('/matters-of-the-heart/')); ?>" class="care-btn-line">Explore the program</a></article>
      <article class="care-advocacy-program-card"><span class="care-advocacy-card-step">03 <span>Individual care</span></span><h3>Individual Inner Healing</h3><p>Ask about individual spiritual care and whether an appropriate service is available for your needs.</p><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Individual Service Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-line">Inquire about individual care</a></article>
      <article class="care-advocacy-program-card"><span class="care-advocacy-card-step">04 <span>Individual care</span></span><h3>Faith &amp; Spiritual Care</h3><p>Faith-based support and spiritual care inquiries for individuals.</p><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Individual Service Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-line">Send an individual inquiry</a></article>
      <article class="care-advocacy-program-card is-organizational"><span class="care-advocacy-card-step">05 <span>Organizational support</span></span><h3>Church &amp; Ministry Consulting</h3><p>Organizational conversations for churches and ministries exploring consulting, workshops, or curriculum licensing.</p><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Program Partnership', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-line">Start an organization inquiry</a></article>
      <article class="care-advocacy-program-card is-development"><span class="care-advocacy-card-step">06 <span>Future offering</span></span><h3>CARE Law School</h3><p>This offering is in development and is not accepting enrollment.</p><span class="care-advocacy-status">In Development</span></article>
    </div>
    <aside class="care-advocacy-youth-pathway"><h2>Youth &amp; young adult development</h2><p>CARE Faith Youth is a CARE Next pathway for churches, youth ministries, and Christian schools—not an adult CARE Advocacy service.</p><a href="<?php echo esc_url(home_url('/care-next/care-faith/')); ?>">Explore CARE Faith Youth <span aria-hidden="true">→</span></a></aside>
  </div></section>
</main>
<?php get_footer(); ?>
