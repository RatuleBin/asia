<?php
/** Template Name: CARE Next */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lakecare-consulting-wrapper">
  <section class="lc-hero">
    <h1>CARE Next — Youth &amp; Young Adult Development</h1>
    <div class="lc-subtitle">Equipping the Next Generation for Life, Leadership &amp; Purpose.</div>
    <p>CARE Next is LakeCare’s youth and young adult development division. We partner with organizations to support young people as they build character, confidence, healthy relationships, practical skills, and a sense of purpose.</p>
  </section>
  <section class="lc-section-container" aria-label="CARE Next development pathways">
    <div class="lc-grid-2col">
      <article class="lc-feature-card">
        <div><span class="lc-card-tag">Faith based pathway</span><h2>CARE Faith Youth</h2>
          <p>Biblical foundations, identity in Christ, discipleship, spiritual and character formation, faith in everyday life, and servant leadership.</p>
          <p>For churches, youth ministries, and Christian schools.</p>
        </div><a href="<?php echo esc_url(home_url('/care-next/care-faith/')); ?>" class="lc-btn">Explore CARE Faith Youth</a>
      </article>
      <article class="lc-feature-card">
        <div><span class="lc-card-tag">Community based pathway</span><h2>CARE Community Youth</h2>
          <p>Personal and character development, emotional wellness, leadership, communication, relationships, career readiness, and practical life skills.</p>
          <p>For schools, colleges, nonprofits, and community organizations.</p>
        </div><a href="<?php echo esc_url(home_url('/care-next/care-community/')); ?>" class="lc-btn">Explore CARE Community Youth</a>
      </article>
    </div>
  </section>
  <section class="lc-journey-section">
    <h2>Partner with CARE Next</h2>
    <p>Tell us about your organization, the young people you serve, and the outcomes you hope to support.</p>
    <a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Program Partnership', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="lc-btn lc-journey-btn">Start an Organizational Inquiry</a>
  </section>
</main>
<?php get_footer(); ?>
