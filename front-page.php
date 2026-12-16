<?php
/** LakeCare homepage. */
if (!defined('ABSPATH')) { exit; }
get_header();
$home_hero = get_template_directory_uri() . '/assets/images/lakecare-home-hero.jpg';
$home_partner_image = get_theme_file_uri('/assets/images/lakecare-home-partnership-retouched.jpg');
?>
<main id="main-content" class="lakecare-page lc-home-export">
  <section class="lc-home-hero lc-home-hero-redesign" aria-labelledby="lakecare-home-title">
    <div class="lc-home-export-wrap lc-home-hero-layout">
      <header class="lc-home-hero-copy">
        <span class="lc-home-export-kicker">LakeCare <span aria-hidden="true">·</span> Rooted in Healing. Built for Growth.</span>
        <h1 id="lakecare-home-title">Care and development for people and communities.</h1>
        <p class="lc-home-hero-lead">LakeCare develops intentional programs, resources and partnerships that support spiritual formation, character development, personal growth and life readiness. We believe meaningful, sustainable growth begins with addressing the internal foundations that shape how people think, respond, make decisions and navigate life.</p>
        <p class="lc-home-serving-note">We serve individuals, churches and ministries, schools, nonprofits, and community organizations through four connected divisions.</p>
        <div class="lc-home-hero-actions">
          <a class="lc-home-export-button" href="#lakecare-divisions">Explore our programs <span aria-hidden="true">↓</span></a>
          <a class="lc-home-text-link" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Talk with our team <span aria-hidden="true">→</span></a>
        </div>
      </header>
      <figure class="lc-home-hero-visual">
        <img src="<?php echo esc_url($home_hero); ?>" alt="Community members sharing ideas around a table in a welcoming learning space" width="1536" height="1024" fetchpriority="high">
        <figcaption>People first. Purpose always.</figcaption>
      </figure>
    </div>
  </section>

  <section class="lc-home-programs" id="lakecare-divisions" aria-labelledby="lakecare-divisions-title">
    <div class="lc-home-export-wrap">
      <header class="lc-home-section-heading">
        <span class="lc-home-export-kicker">Our four divisions</span>
        <h2 id="lakecare-divisions-title">Explore LakeCare’s work</h2>
        <p>Choose a division to learn about its programs and services.</p>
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
          <p>Christ centered spiritual and character formation, individual spiritual care, and ministry partnerships.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">Explore CARE Advocacy <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-home-program-card lc-home-card-next">
          <span class="lc-home-program-index">03 <span>Youth development</span></span>
          <h3>CARE Next</h3>
          <p>Faith based and community based pathways for youth and young adults to grow in life, leadership, and purpose.</p>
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

  <section class="lc-home-partnership lc-home-partnership-redesign" aria-labelledby="lc-home-partner-title">
    <div class="lc-home-export-wrap lc-home-partnership-inner">
      <figure class="lc-home-partnership-visual">
        <img src="<?php echo esc_url($home_partner_image); ?>" alt="Two community organization leaders planning outreach together" width="1536" height="1024" loading="lazy" decoding="async">
        <figcaption><span aria-hidden="true">✦</span> Shared work. Stronger communities.</figcaption>
      </figure>
      <div class="lc-home-partnership-copy">
        <span class="lc-home-export-kicker">Partner with LakeCare</span>
        <h2 id="lc-home-partner-title">Bring your community vision to life.</h2>
        <p>Bring us a goal, a challenge, or an idea. We’ll help you explore an approach that fits your people and priorities.</p>
        <h3 class="lc-home-partnership-options-title">Choose a way to start</h3>
        <ul class="lc-home-partnership-options">
          <li>Collaborative workshops</li>
          <li>Curriculum licensing</li>
          <li>Implementation support</li>
        </ul>
        <div class="lc-home-partnership-actions">
          <a class="lc-home-partnership-button" href="<?php echo esc_url(home_url('/partnership/')); ?>">View partnership options <span aria-hidden="true">→</span></a>
          <a class="lc-home-partnership-button lc-home-partnership-button-outline" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Start a conversation</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
