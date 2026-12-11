<?php
/** Template Name: CARE Advocacy */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page care-advocacy-modern">
  <section class="care-hero-sec"><div class="care-wrap"><div class="care-hero-grid"><div>
    <span class="care-tag-pill"><span class="care-tag-dot"></span>LakeCare &bull; Faith-Based Division</span>
    <h1>CARE Advocacy</h1><div class="care-hero-subtitle">Cultivating Spiritual Maturity and Christlike Character</div>
    <div class="care-hero-actions"><a href="<?php echo esc_url(home_url('/matters-of-the-heart/')); ?>" class="care-btn-fill">Explore Matters of the Heart<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a><a href="<?php echo esc_url(home_url('/partnership/')); ?>" class="care-btn-line">Explore Programs &amp; Services</a></div>
  </div><div class="care-hero-visual"><div class="care-hero-img-container"><img src="https://images.unsplash.com/photo-1544027993-37dbfe43562a?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="CARE Advocacy faith community and spiritual formation" loading="eager"></div></div></div></div></section>

  <section class="care-sec-padding"><div class="care-wrap"><div class="care-editorial-grid">
    <article class="care-info-card"><div><h2>About CARE Advocacy</h2><p>CARE Advocacy is the faith-based division of LakeCare, dedicated to spiritual formation, inner healing, and character development.</p><p>Through intentional programs, spiritual care, and collaborative partnerships, we support individuals, churches, and ministries in cultivating spiritual maturity and meaningful inward transformation.</p></div></article>
    <article class="care-info-card"><div><h2>Our Purpose</h2><p>Our purpose is to help individuals become more like Christ.</p><p>We believe spiritual maturity extends beyond biblical knowledge and ministry participation. It is reflected in the condition of our hearts, how we think, how we respond, how we relate to others, and how we live.</p><p>Our approach is rooted in biblical truth, God’s love, and the transforming work of the Holy Spirit.</p></div><div class="care-scripture-quote">Romans 8:29 — Conformed to the image of His Son.</div></article>
  </div></div></section>

  <section class="care-sec-padding" style="padding-bottom:84px!important"><div class="care-wrap"><div class="care-premier-box"><div><span class="care-premier-kicker">Our Premier Program</span><h2>Matters of the Heart</h2><p>A Christ-centered spiritual and character formation program designed to help individuals recognize and address internal barriers to spiritual growth and cultivate Christlike character.</p></div><div class="care-premier-actions"><a href="<?php echo esc_url(home_url('/matters-of-the-heart/')); ?>" class="care-btn-fill">Explore Matters of the Heart<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a><a href="<?php echo esc_url(home_url('/partnership/')); ?>" class="care-btn-line">Explore Programs &amp; Services</a></div></div></div></section>

  <section id="care-advocacy-intake" class="lc-advocacy-intake" aria-labelledby="lc-advocacy-intake-title">
    <div class="care-wrap">
      <div class="lc-advocacy-intake-heading">
        <span class="care-premier-kicker">Churches &amp; faith-based organizations</span>
        <h2 id="lc-advocacy-intake-title">Explore an organizational pathway.</h2>
        <p>Share your organization’s focus and the programs you’re interested in. Our team can follow up about appropriate next steps.</p>
      </div>
      <?php if (shortcode_exists('care_intake_form')) : ?>
        <?php echo do_shortcode('[care_intake_form]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted LakeCare Forms shortcode output. ?>
      <?php else : ?>
        <div class="lc-advocacy-intake-fallback"><p>The organizational intake form is not available right now. Please contact LakeCare and mention CARE Advocacy.</p><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Program Partnership', home_url('/contact-us/')) . '#care-contact-form'); ?>">Contact LakeCare</a></div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
