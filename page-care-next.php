<?php
/** Template Name: CARE Next */
if (!defined('ABSPATH')) { exit; }
$partnership_url = add_query_arg(
    array('inquiry_type' => 'Program Partnership', 'program_interest' => 'CARE Next'),
    home_url('/contact-us/')
) . '#care-contact-form';
get_header();
?>
<main id="main-content" class="lakecare-page lc-care-next-page">
  <section class="lc-hero lc-care-next-hero" aria-labelledby="care-next-title">
    <div class="lc-care-next-hero-grid">
      <div class="lc-care-next-hero-copy">
        <span class="lc-care-next-eyebrow">LakeCare · Youth &amp; young adult development</span>
        <h1 id="care-next-title">CARE Next — Youth &amp; Young Adult Development</h1>
        <p class="lc-care-next-lead">Equipping the Next Generation for Life, Leadership &amp; Purpose.</p>
        <p class="lc-care-next-lead">CARE Next equips young people with the internal foundations and practical skills needed to navigate life with confidence and purpose. We focus on the mindsets, character, decision-making, communication, and life skills that help youth and young adults sustain healthy relationships, academic progress, career readiness, and personal growth.</p>
        <p class="lc-care-next-audience"><strong>Who we serve:</strong> churches, youth ministries, Christian schools, schools, colleges, nonprofits, and community organizations.</p>
        <a class="lc-btn lc-care-next-partner-link" href="<?php echo esc_url($partnership_url); ?>">Discuss an organizational partnership <span aria-hidden="true">→</span></a>
      </div>
      <figure class="lc-care-next-hero-image">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/care-community-youth.jpg')); ?>" alt="Teenagers and young adults working together on a community project" width="1536" height="1024" fetchpriority="high" decoding="async">
        <figcaption>Two pathways. Shared purpose.</figcaption>
      </figure>
    </div>
  </section>

  <section class="lc-care-next-pathways" aria-labelledby="care-next-pathways-title">
    <div class="lc-care-next-wrap">
      <header class="lc-care-next-section-heading">
        <span class="lc-care-next-eyebrow">What we offer</span>
        <h2 id="care-next-pathways-title">Choose the pathway that fits your community.</h2>
        <p>Each pathway is shaped for its setting and delivered through organizational partnership.</p>
      </header>
      <div class="lc-care-next-grid">
        <article class="lc-care-next-card lc-care-next-card-faith">
          <span class="lc-care-next-card-kicker">Faith-based pathway</span>
          <h3>CARE Faith Youth</h3>
          <p>For churches, youth ministries, and Christian schools. Explore biblical foundations, identity, discipleship, spiritual and character formation, and servant leadership.</p>
          <a href="<?php echo esc_url(home_url('/care-next/care-faith/')); ?>">Explore CARE Faith Youth <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-care-next-card lc-care-next-card-community">
          <span class="lc-care-next-card-kicker">Community-based pathway</span>
          <h3>CARE Community Youth</h3>
          <p>For schools, colleges, nonprofits, and community organizations. Focus on personal growth, emotional wellness, leadership, relationships, career readiness, and practical life skills.</p>
          <a href="<?php echo esc_url(home_url('/care-next/care-community/')); ?>">Explore CARE Community Youth <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </div>
  </section>

  <section class="lc-care-next-partner" aria-labelledby="care-next-partner-title">
    <div class="lc-care-next-wrap lc-care-next-partner-card">
      <div><span class="lc-care-next-eyebrow">How organizations partner</span><h2 id="care-next-partner-title">Start with your community’s needs.</h2>
        <p>Share your audience, goals, timing, and the support you’re looking for. LakeCare will follow up about an appropriate pathway and next steps.</p>
      </div>
      <a class="lc-btn lc-care-next-partner-link" href="<?php echo esc_url($partnership_url); ?>">Start a CARE Next inquiry <span aria-hidden="true">→</span></a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
