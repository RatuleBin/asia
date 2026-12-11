<?php
/** LakeCare homepage. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-home-export">
  <section class="lc-home-what-we-do" aria-labelledby="lakecare-home-title"><div class="lc-home-export-wrap lc-home-what-grid">
    <div class="lc-home-what-copy"><span class="lc-home-export-kicker">LakeCare</span><h1 id="lakecare-home-title">Care that supports meaningful growth.</h1>
      <p class="lc-home-what-lead">LakeCare brings together learning, spiritual and character formation, youth development, and storytelling to support people and the organizations that serve them.</p>
      <p>We work with individuals, churches, ministries, schools, colleges, nonprofits, and community organizations.</p>
      <a class="lc-home-export-button" href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us <span aria-hidden="true">→</span></a>
    </div>
    <div class="lc-home-what-aside" aria-hidden="true"><span>Care first.<br><em>Growth follows.</em></span></div>
  </div></section>
  <section class="lc-home-programs" aria-labelledby="lakecare-divisions-title"><div class="lc-home-export-wrap">
    <header class="lc-home-section-heading"><span class="lc-home-export-kicker">One organization, four divisions</span><h2 id="lakecare-divisions-title">Explore LakeCare</h2></header>
    <div class="lc-home-program-grid">
      <article class="lc-home-program-card"><span class="lc-home-program-index">01</span><h3>CareFirst Academy</h3><p>Online learning for individuals and authorized organizational partners.</p><a class="lc-home-export-link" href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Explore Academy <span aria-hidden="true">→</span></a></article>
      <article class="lc-home-program-card"><span class="lc-home-program-index">02</span><h3>CARE Advocacy</h3><p>Christ centered spiritual and character formation, individual spiritual care, and ministry partnerships.</p><a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">Explore CARE Advocacy <span aria-hidden="true">→</span></a></article>
      <article class="lc-home-program-card"><span class="lc-home-program-index">03</span><h3>CARE Next</h3><p>Youth and young adult development through faith based and community based pathways.</p><a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-next/')); ?>">Explore CARE Next <span aria-hidden="true">→</span></a></article>
      <article class="lc-home-program-card"><span class="lc-home-program-index">04</span><h3>CARE Media</h3><p>Storytelling that makes space for real people, real stories, and real conversations.</p><a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-media/')); ?>">Explore CARE Media <span aria-hidden="true">→</span></a></article>
    </div>
  </div></section>
  <section class="lc-home-values" aria-labelledby="lc-home-partner-title"><div class="lc-home-export-wrap lc-home-values-grid">
    <article class="lc-home-value-card lc-home-value-mission"><span class="lc-home-export-kicker">How we work</span><h2 id="lc-home-partner-title">Partnership begins with listening.</h2><p>We learn about your audience, goals, and timing before discussing appropriate programs, licensing, workshops, or implementation support.</p><a class="lc-home-export-button" href="<?php echo esc_url(home_url('/partnership/')); ?>">Explore Partnerships <span aria-hidden="true">→</span></a></article>
    <article class="lc-home-value-card lc-home-value-tagline"><span class="lc-home-export-kicker">Connect</span><p>Individuals and organizations can send a focused inquiry to the LakeCare team.</p><a class="lc-home-export-button" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare <span aria-hidden="true">→</span></a></article>
  </div></section>
</main>
<?php get_footer(); ?>
