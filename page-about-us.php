<?php
/** Template Name: About Us */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-about-us-page">
  <section class="lc-about-us-hero" aria-labelledby="lc-about-us-title"><div class="lc-about-us-wrap lc-about-us-hero-grid">
    <div class="lc-about-us-copy"><span class="lc-about-us-eyebrow">About LakeCare</span>
      <h1 id="lc-about-us-title">Care that supports meaningful growth.</h1>
      <p class="lc-about-us-lead">LakeCare is a parent organization supporting individual growth and organizational development through four connected divisions.</p>
      <p>We work with people and organizations to create thoughtful pathways for spiritual formation, youth development, learning, and storytelling.</p>
      <div class="lc-about-us-actions"><a class="lc-about-us-button" href="<?php echo esc_url(home_url('/partnership/')); ?>">Explore Partnerships <span aria-hidden="true">→</span></a><a class="lc-about-us-button lc-about-us-button-light" href="<?php echo esc_url(home_url('/our-team/')); ?>">Meet Our Team <span aria-hidden="true">→</span></a></div>
    </div>
    <figure class="lc-about-us-visual"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/sustainability-life-hero.jpg')); ?>" alt="A diverse group collaborating during a learning workshop" fetchpriority="high" decoding="async"><figcaption>Care, learning, and meaningful growth.</figcaption></figure>
  </div></section>
  <section class="lc-about-us-audience" aria-labelledby="lc-about-us-divisions-title"><div class="lc-about-us-wrap">
    <div class="lc-about-us-section-head"><span class="lc-about-us-kicker">One organization, four divisions</span><h2 id="lc-about-us-divisions-title">How LakeCare serves</h2></div>
    <div class="lc-about-us-lists">
      <article class="lc-about-us-list-card lc-about-us-card-academy"><span class="lc-about-us-card-number" aria-hidden="true">01</span><h3 class="lc-about-us-card-label">CareFirst Academy</h3><p>Online learning for individual students and authorized organizational partners.</p><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Explore CareFirst Academy</a></article>
      <article class="lc-about-us-list-card lc-about-us-card-advocacy"><span class="lc-about-us-card-number" aria-hidden="true">02</span><h3 class="lc-about-us-card-label">CARE Advocacy</h3><p>Christ centered spiritual and character formation, individual spiritual care, and church and ministry partnerships.</p><a href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">Explore CARE Advocacy</a></article>
      <article class="lc-about-us-list-card lc-about-us-card-next"><span class="lc-about-us-card-number" aria-hidden="true">03</span><h3 class="lc-about-us-card-label">CARE Next</h3><p>Youth and young adult development through faith based and community based pathways.</p><a href="<?php echo esc_url(home_url('/care-next/')); ?>">Explore CARE Next</a></article>
      <article class="lc-about-us-list-card lc-about-us-card-media"><span class="lc-about-us-card-number" aria-hidden="true">04</span><h3 class="lc-about-us-card-label">CARE Media</h3><p>Storytelling that makes room for real people, real stories, and real conversations.</p><a href="<?php echo esc_url(home_url('/care-media/')); ?>">Explore CARE Media</a></article>
    </div>
  </div></section>
  <section class="lc-about-us-why" aria-labelledby="lc-about-us-audience-title"><div class="lc-about-us-wrap lc-about-us-why-grid">
    <div><span class="lc-about-us-kicker">Who we serve</span><h2 id="lc-about-us-audience-title">People and organizations seeking growth.</h2></div>
    <div class="lc-about-us-why-copy"><p>Our organizational audiences include churches, ministries, schools, colleges, nonprofits, and community organizations. We also support individuals through the appropriate programs and services.</p><p>Partnership conversations begin with understanding your audience, goals, timing, and the support you need.</p><a class="lc-about-us-text-link" href="<?php echo esc_url(home_url('/partnership/')); ?>">Start an organizational conversation <span aria-hidden="true">→</span></a></div>
  </div></section>
  <section class="lc-about-us-beliefs" aria-labelledby="lc-about-us-beliefs-title"><div class="lc-about-us-wrap">
    <div class="lc-about-us-section-head lc-about-us-section-head-inverse"><span class="lc-about-us-kicker">Our approach</span><h2 id="lc-about-us-beliefs-title">Care and development belong together.</h2></div>
    <ul class="lc-about-us-belief-grid">
      <li><span>01</span><h3>Listen first</h3><p>Understand people and organizations before shaping a response.</p></li>
      <li><span>02</span><h3>Make growth practical</h3><p>Support meaningful progress with clarity, respect, and useful next steps.</p></li>
      <li><span>03</span><h3>Honor trust</h3><p>Protect learning materials and provide access only as authorized.</p></li>
      <li><span>04</span><h3>Build together</h3><p>Shape partnerships around shared goals and agreed responsibilities.</p></li>
    </ul>
  </div></section>
  <section class="lc-about-us-cta"><div class="lc-about-us-wrap lc-about-us-cta-inner"><div><span class="lc-about-us-kicker">Connect with LakeCare</span><h2>Let’s find the right next step.</h2><p>Tell us whether you are seeking individual support, an organizational partnership, an Academy course, or a media collaboration.</p></div><a class="lc-about-us-button" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us <span aria-hidden="true">→</span></a></div></section>
</main>
<?php get_footer(); ?>
