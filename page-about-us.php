<?php
/** Template Name: About Us */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-about-us-page">
  <section class="lc-about-us-hero" aria-labelledby="lc-about-us-title">
    <div class="lc-about-us-wrap lc-about-us-hero-grid">
      <div class="lc-about-us-copy">
        <span class="lc-about-us-eyebrow">Who we are</span>
        <h1 id="lc-about-us-title">We believe transformation starts at the root.</h1>
        <p class="lc-about-us-lead">LakeCare is a care centered consulting and development organization committed to helping individuals, youth, and communities grow through healing, character formation, leadership development, and sustainable personal growth.</p>
        <p>We believe transformation happens when people are supported personally, emotionally, spiritually, relationally, and professionally. Our mission is to create environments where people can grow with clarity, confidence, accountability, purpose, and strong foundations for long term success.</p>
        <div class="lc-about-us-actions">
          <a class="lc-about-us-button" href="<?php echo esc_url(home_url('/partnership/')); ?>">Partner with us <span aria-hidden="true">→</span></a>
          <a class="lc-about-us-button lc-about-us-button-light" href="<?php echo esc_url(home_url('/our-team/')); ?>">Meet the LakeCare team <span aria-hidden="true">→</span></a>
        </div>
      </div>
      <figure class="lc-about-us-visual">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/sustainability-life-hero.jpg')); ?>" alt="A group taking part in a collaborative learning workshop" fetchpriority="high" decoding="async">
        <figcaption>Care, growth, and meaningful change—together.</figcaption>
      </figure>
    </div>
  </section>

  <section class="lc-about-us-audience" aria-labelledby="lc-about-us-audience-title">
    <div class="lc-about-us-wrap">
      <div class="lc-about-us-section-head">
        <span class="lc-about-us-kicker">How we partner</span>
        <h2 id="lc-about-us-audience-title">Built to serve people and the communities around them.</h2>
      </div>
      <div class="lc-about-us-lists">
        <article class="lc-about-us-list-card">
          <span class="lc-about-us-card-label">We work with</span>
          <ul>
            <li>Schools and educational institutions</li>
            <li>Nonprofits and community organizations</li>
            <li>Workforce development programs</li>
            <li>Youth and young adult programs</li>
            <li>Corporate teams and leadership groups</li>
          </ul>
        </article>
        <article class="lc-about-us-list-card lc-about-us-list-card-accent">
          <span class="lc-about-us-card-label">Partnership focus areas</span>
          <ul>
            <li>Personal and professional development</li>
            <li>Character and leadership development</li>
            <li>Emotional intelligence and life skills</li>
            <li>CARE Project program implementation</li>
            <li>Workshops, courses, and long term programming</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="lc-about-us-why" aria-labelledby="lc-about-us-why-title">
    <div class="lc-about-us-wrap lc-about-us-why-grid">
      <div>
        <span class="lc-about-us-kicker">Why we exist</span>
        <h2 id="lc-about-us-why-title">People deserve more than temporary relief.</h2>
      </div>
      <div class="lc-about-us-why-copy">
        <p>We created LakeCare to address the growing need for authentic care, identity development, mentorship, and sustainable growth in individuals, schools, communities, churches, and organizations.</p>
        <p>In a world driven by pressure, performance, image, and survival, many people are navigating life without the emotional, spiritual, and developmental foundations needed to grow in healthy and sustainable ways.</p>
        <p>Our goal is to create spaces that encourage healing, leadership, self awareness, responsibility, and purpose driven growth—helping people address challenges at the root rather than simply managing the symptoms.</p>
        <a class="lc-about-us-text-link" href="<?php echo esc_url(home_url('/booking-now/')); ?>">Book a conversation with LakeCare <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>

  <section class="lc-about-us-beliefs" aria-labelledby="lc-about-us-beliefs-title">
    <div class="lc-about-us-wrap">
      <div class="lc-about-us-section-head lc-about-us-section-head-inverse">
        <span class="lc-about-us-kicker">What guides us</span>
        <h2 id="lc-about-us-beliefs-title">Care and development belong together.</h2>
      </div>
      <ul class="lc-about-us-belief-grid">
        <li><span>01</span><p>Healing should address the root, not just the symptoms.</p></li>
        <li><span>02</span><p>Character matters as much as talent and achievement.</p></li>
        <li><span>03</span><p>Identity and purpose shape long term direction.</p></li>
        <li><span>04</span><p>Prevention and development create stronger communities.</p></li>
        <li><span>05</span><p>Sustainable growth requires both truth and care.</p></li>
      </ul>
      <p class="lc-about-us-belief-note">Our approach integrates personal development, youth empowerment, leadership, mentorship, emotional wellness, faith based guidance, and sustainable growth strategies to support the whole person.</p>
    </div>
  </section>

  <section class="lc-about-us-cta">
    <div class="lc-about-us-wrap lc-about-us-cta-inner">
      <div><span class="lc-about-us-kicker">Let’s build something meaningful</span><h2>Grow with care at the center.</h2><p>Connect with LakeCare to explore development programs, workshops, or a community partnership.</p></div>
      <a class="lc-about-us-button" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Start a conversation <span aria-hidden="true">→</span></a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
