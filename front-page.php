<?php
/** LakeCare homepage. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-home">
  <section class="lc-home-hero">
    <div class="lc-home-hero-inner">
      <span class="lc-home-eyebrow">Welcome to LakeCare</span>
      <h1>Rooted in healing.<br><em>Built for growth.</em></h1>
      <p>Explore LakeCare programs and initiatives supporting spiritual formation, youth development, personal growth, and authentic storytelling.</p>
      <div class="lc-home-actions"><a class="lc-home-primary" href="<?php echo esc_url(home_url('/care-next/')); ?>">Explore CARE Next</a><a class="lc-home-secondary" href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">Explore CARE Advocacy</a></div>
    </div>
  </section>
  <section class="lc-home-sections" aria-labelledby="lc-home-explore-title">
    <div class="lc-home-section-heading"><span>Explore LakeCare</span><h2 id="lc-home-explore-title">Programs and pathways for meaningful growth</h2></div>
    <div class="lc-home-grid">
      <a class="lc-home-card" href="<?php echo esc_url(home_url('/care-advocacy/')); ?>"><span class="lc-home-card-kicker">Faith-based division</span><h3>CARE Advocacy</h3><p>Spiritual formation, inner healing, and Christlike character development.</p><span class="lc-home-card-link">Explore CARE Advocacy <b aria-hidden="true">→</b></span></a>
      <a class="lc-home-card" href="<?php echo esc_url(home_url('/care-next/')); ?>"><span class="lc-home-card-kicker">Youth &amp; young adult development</span><h3>CARE Next</h3><p>Faith and community pathways that equip the next generation to grow and lead with purpose.</p><span class="lc-home-card-link">Explore CARE Next <b aria-hidden="true">→</b></span></a>
      <a class="lc-home-card" href="<?php echo esc_url(home_url('/care-media/')); ?>"><span class="lc-home-card-kicker">Storytelling division</span><h3>CARE Media</h3><p>Real people and real stories shared through documentary storytelling and meaningful conversation.</p><span class="lc-home-card-link">Explore CARE Media <b aria-hidden="true">→</b></span></a>
      <a class="lc-home-card" href="<?php echo esc_url(home_url('/partnership/')); ?>"><span class="lc-home-card-kicker">Organizations &amp; communities</span><h3>Partnerships</h3><p>Curriculum licensing, workshops, consulting, and implementation support for organizations.</p><span class="lc-home-card-link">Explore Partnerships <b aria-hidden="true">→</b></span></a>
    </div>
    <div class="lc-home-bottom-cta"><div><h2>Ready to take the next step?</h2><p>Connect with LakeCare to explore programs, partnerships, or booking inquiries.</p></div><a class="lc-home-primary" href="<?php echo esc_url(home_url('/booking-now/')); ?>">Booking Now</a></div>
  </section>
</main>
<?php get_footer(); ?>
