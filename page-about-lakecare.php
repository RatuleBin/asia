<?php
/** Template Name: About LakeCare */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-about-page">
  <section class="lc-about-hero" aria-labelledby="lc-about-title">
    <div class="lc-about-wrap lc-about-hero-grid">
      <div class="lc-about-hero-copy">
        <span class="lc-about-eyebrow">A division of LakeCare</span>
        <h1 id="lc-about-title">Care First.<br><span>Grow Well.</span></h1>
        <p class="lc-about-mantra">Healing <i aria-hidden="true">·</i> Character <i aria-hidden="true">·</i> Growth <i aria-hidden="true">·</i> Transformation</p>
        <p class="lc-about-lead">LakeCare helps individuals, youth, families, schools, churches, and organizations address challenges at the root while building strong foundations for lasting growth, restoration, and purpose.</p>
        <div class="lc-about-actions">
          <a class="lc-about-button" href="#lc-about-divisions">Explore our divisions <span aria-hidden="true">→</span></a>
          <a class="lc-about-button lc-about-button-outline" href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us <span aria-hidden="true">→</span></a>
        </div>
      </div>
      <figure class="lc-about-hero-image">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/sustainability-life-hero.jpg')); ?>" alt="A group learning together in a supportive workshop setting" fetchpriority="high" decoding="async">
        <figcaption>Growing together, with care at the center.</figcaption>
      </figure>
    </div>
  </section>

  <section class="lc-about-mission" aria-labelledby="lc-about-mission-title">
    <div class="lc-about-wrap lc-about-mission-grid">
      <div>
        <span class="lc-about-kicker">Our mission</span>
        <h2 id="lc-about-mission-title">Build strong foundations for lasting change.</h2>
      </div>
      <div class="lc-about-mission-copy">
        <p>We believe true transformation happens when people are equipped not only professionally, but personally, emotionally, spiritually, and relationally. Through a care first approach, we create spaces that foster healing, identity development, leadership, accountability, and lifelong growth.</p>
        <p>We help people move beyond temporary solutions toward sustainable transformation by combining practical development with authentic care, biblical principles, and character formation.</p>
      </div>
    </div>
  </section>

  <section id="lc-about-divisions" class="lc-about-divisions" aria-labelledby="lc-about-divisions-title">
    <div class="lc-about-wrap">
      <div class="lc-about-section-heading">
        <span class="lc-about-kicker">One care first mission</span>
        <h2 id="lc-about-divisions-title">Different pathways. A shared purpose.</h2>
        <p>Explore the LakeCare divisions and programs supporting growth across faith, community, learning, and storytelling.</p>
      </div>
      <div class="lc-about-division-grid">
        <article class="lc-about-division-card">
          <span class="lc-about-division-number">Division 01</span><h3>CARE Advocacy</h3>
          <p>Faith based spiritual care and formation supporting inner healing, biblical discipleship, and Christ centered character growth.</p>
          <a href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">Explore CARE Advocacy <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-about-division-card">
          <span class="lc-about-division-number">Division 02</span><h3>CARE Next</h3>
          <p>Youth and young adult development through leadership, workshops, mentoring, and practical life skills.</p>
          <a href="<?php echo esc_url(home_url('/care-next/')); ?>">Explore CARE Next <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-about-division-card">
          <span class="lc-about-division-number">Division 03</span><h3>CareFirst Academy</h3>
          <p>Online learning and development designed to equip people with knowledge and tools for lifelong growth.</p>
          <a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Explore CareFirst Academy <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-about-division-card">
          <span class="lc-about-division-number">Division 04</span><h3>CARE Media</h3>
          <p>Documentary and storytelling projects that bring forward meaningful stories and community voices.</p>
          <a href="<?php echo esc_url(home_url('/care-media/')); ?>">Explore CARE Media <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </div>
  </section>

  <section class="lc-about-ecosystem" aria-labelledby="lc-about-ecosystem-title">
    <div class="lc-about-wrap">
      <div class="lc-about-section-heading lc-about-section-heading-light">
        <span class="lc-about-kicker">Our ecosystem</span>
        <h2 id="lc-about-ecosystem-title">Care that meets people where they are.</h2>
      </div>
      <div class="lc-about-ecosystem-grid">
        <article><span>01</span><p>We address challenges at the root, not only the surface.</p></article>
        <article><span>02</span><p>We create multiple pathways for learning, healing, and development.</p></article>
        <article><span>03</span><p>We partner with individuals and communities to support meaningful change.</p></article>
        <article><span>04</span><p>We work toward stronger people and healthier communities equipped to grow with purpose.</p></article>
      </div>
    </div>
  </section>

  <section class="lc-about-cta">
    <div class="lc-about-wrap lc-about-cta-inner">
      <div><span class="lc-about-kicker">Start a conversation</span><h2>Let’s find the right next step.</h2><p>Tell us about your goals and how LakeCare may be able to support you or your organization.</p></div>
      <a class="lc-about-button" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare <span aria-hidden="true">→</span></a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
