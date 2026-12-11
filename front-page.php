<?php
/** LakeCare homepage. */
if (!defined('ABSPATH')) { exit; }
get_header();
$home_hero = get_template_directory_uri() . '/assets/images/lakecare-home-hero.jpg';
?>
<main id="main-content" class="lakecare-page lc-home-export">
  <section class="lc-home-hero" aria-labelledby="lakecare-home-title">
    <div class="lc-home-export-wrap lc-home-hero-grid">
      <div class="lc-home-hero-copy">
        <span class="lc-home-export-kicker">LakeCare <span aria-hidden="true">·</span> Learn. Care. Grow.</span>
        <h1 id="lakecare-home-title">Care that supports meaningful growth.</h1>
        <p class="lc-home-hero-lead">Learning, care, and community—brought together to help people and organizations move forward with purpose.</p>
        <p>We partner with individuals, churches, ministries, schools, colleges, nonprofits, and community organizations.</p>
        <div class="lc-home-hero-actions">
          <a class="lc-home-export-button" href="#lakecare-divisions">Explore LakeCare <span aria-hidden="true">↓</span></a>
          <a class="lc-home-text-link" href="<?php echo esc_url(home_url('/about-us/')); ?>">Get to know us <span aria-hidden="true">→</span></a>
        </div>
      </div>
      <figure class="lc-home-hero-visual">
        <img src="<?php echo esc_url($home_hero); ?>" alt="Community members sharing ideas around a table in a welcoming learning space" width="1536" height="1024" fetchpriority="high">
        <figcaption><span class="lc-home-image-mark" aria-hidden="true">L</span><span>People first. Purpose always.</span></figcaption>
      </figure>
    </div>
    <div class="lc-home-hero-orb lc-home-hero-orb-one" aria-hidden="true"></div>
    <div class="lc-home-hero-orb lc-home-hero-orb-two" aria-hidden="true"></div>
  </section>

  <section class="lc-home-programs" id="lakecare-divisions" aria-labelledby="lakecare-divisions-title">
    <div class="lc-home-export-wrap">
      <header class="lc-home-section-heading">
        <span class="lc-home-export-kicker">One organization. Four ways to serve.</span>
        <h2 id="lakecare-divisions-title">Find your path with LakeCare</h2>
        <p>Explore the work of each division and discover the right next step for you or your organization.</p>
      </header>
      <div class="lc-home-program-grid">
        <article class="lc-home-program-card lc-home-card-academy">
          <span class="lc-home-program-index">01 <span>Learning</span></span>
          <h3>CareFirst Academy</h3>
          <p>Learning and development experiences for individuals and authorized organizational partners.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Explore the Academy <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-home-program-card lc-home-card-advocacy">
          <span class="lc-home-program-index">02 <span>Care &amp; formation</span></span>
          <h3>CARE Advocacy</h3>
          <p>Christ-centered spiritual and character formation, individual spiritual care, and ministry partnerships.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">Explore CARE Advocacy <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-home-program-card lc-home-card-next">
          <span class="lc-home-program-index">03 <span>Youth development</span></span>
          <h3>CARE Next</h3>
          <p>Faith-based and community-based pathways for youth and young adults to grow in life, leadership, and purpose.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-next/')); ?>">Explore CARE Next <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-home-program-card lc-home-card-media">
          <span class="lc-home-program-index">04 <span>Stories &amp; media</span></span>
          <h3>CARE Media</h3>
          <p>Storytelling that makes space for real people, real stories, and real conversations.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-media/')); ?>">Explore CARE Media <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </div>
  </section>

  <section class="lc-home-partnership" aria-labelledby="lc-home-partner-title">
    <div class="lc-home-export-wrap lc-home-partnership-inner">
      <div>
        <span class="lc-home-export-kicker">For organizations and communities</span>
        <h2 id="lc-home-partner-title">Good work grows through partnership.</h2>
        <p>Tell us about your community, goals, and timing. We’ll help identify an appropriate path for collaboration, workshops, curriculum licensing, or implementation support.</p>
      </div>
      <div class="lc-home-partnership-actions">
        <a class="lc-home-export-button lc-home-export-button-light" href="<?php echo esc_url(home_url('/partnership/')); ?>">Explore partnerships <span aria-hidden="true">→</span></a>
        <a class="lc-home-partnership-contact" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare</a>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
