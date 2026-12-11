<?php
/** Template Name: CARE Community */
if (!defined('ABSPATH')) { exit; }
get_header();
$workshop_url = add_query_arg('inquiry_type', 'Request a Workshop', home_url('/contact-us/')) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page care-community-2027">
  <section class="care-hero"><div class="care-container">
    <div class="care-hero-content"><span class="care-badge">Leadership | Life Skills | Emotional Wellness | Personal Growth</span>
      <h1 class="care-hero-title">CARE Community</h1>
      <p class="care-hero-desc">CARE Community offers personal development, leadership, emotional wellness, and practical life skills programs through partnerships with schools, nonprofits, and community organizations. Designed to empower the next generation, our pathways equip youth and young adults to build confidence, strengthen character, and thrive in every stage of life.</p>
      <div class="care-hero-buttons"><a href="#care-project" class="care-btn-primary">Explore Programs<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9l-7 7-7-7"></path></svg></a><a href="<?php echo esc_url(home_url('/partnership/')); ?>" class="care-btn-outline">Partner With Us</a></div>
    </div>
    <div class="care-hero-img-box"><img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&amp;fit=crop&amp;w=2000&amp;q=90" alt="Black youth and young adults gathered in fellowship" loading="eager" fetchpriority="high" decoding="async"></div>
  </div></section>

  <section id="care-project" class="care-section"><div class="care-container">
    <div class="care-section-header"><h2 class="care-section-title">Our Programs</h2><p class="care-section-subtitle">Dedicated pathways designed to equip, empower, and inspire lasting transformation.</p></div>
    <div class="care-programs-grid">
      <article class="care-program-card featured"><div class="care-program-img-wrap"><img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&amp;fit=crop&amp;w=1200&amp;q=90" alt="Students participating in the Empowerment Youth Project" loading="lazy"></div><div class="care-program-content"><div><span class="care-audience-tag">Ages 12–18</span><h3>Empowerment Youth Project</h3><p>Providing a safe, supportive environment where adolescents develop self awareness, emotional health, and practical tools to navigate peer pressure, academic stress, and personal growth.</p></div></div></article>
      <article class="care-program-card"><div class="care-program-img-wrap"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&amp;fit=crop&amp;w=1200&amp;q=90" alt="Students working together on the Rise and Lead College Project" loading="lazy"></div><div class="care-program-content"><div><span class="care-audience-tag">Ages 18–25</span><h3>Rise &amp; Lead College Project</h3><p>Bridging the gap between academic knowledge and real world leadership success through character formation and emotional intelligence.</p></div></div></article>
      <article class="care-program-card"><div class="care-program-img-wrap"><img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&amp;fit=crop&amp;w=1200&amp;q=90" alt="Ocean landscape representing renewal through Beyond the Bars" loading="lazy"></div><div class="care-program-content"><div><span class="care-audience-tag">Reentry &amp; Transformation</span><h3>Beyond the Bars</h3><p>Focusing on deep identity transformation, emotional healing, and practical life readiness to help justice involved individuals rebuild their lives.</p></div></div></article>
      <article class="care-program-card"><div class="care-program-img-wrap"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&amp;fit=crop&amp;w=1200&amp;q=90" alt="Young adults collaborating on The Breakthrough Project" loading="lazy"></div><div class="care-program-content"><div><span class="care-audience-tag">At Risk Youth &amp; Young Adults</span><h3>The Breakthrough Project</h3><p>Utilizing intensive mentorship and trauma informed guidance to empower young people facing hardship to break free from negative patterns.</p></div></div></article>
      <article class="care-program-card"><div class="care-program-img-wrap"><img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&amp;fit=crop&amp;w=1200&amp;q=90" alt="A team meeting for Youth Leadership Development" loading="lazy"></div><div class="care-program-content"><div><span class="care-audience-tag">Emerging Leaders</span><h3>Youth Leadership Development</h3><p>Equipping young advocates with public speaking, teamwork, conflict resolution, and ethical decision making principles.</p></div></div></article>
    </div>
  </div></section>

  <section id="additional-workshops" class="care-section care-workshops-section"><div class="care-container">
    <div class="care-section-header"><h2 class="care-section-title">Additional Workshops</h2><p class="care-section-subtitle">Practical, high impact learning experiences available for schools, youth groups, and community organizations.</p></div>
    <div class="care-workshops-grid">
      <article class="care-workshop-card"><h3>Friendships</h3><p>Explore the importance of healthy peer connections, learning how to recognize positive qualities, set boundaries, and maintain supportive relationships.</p></article>
      <article class="care-workshop-card"><h3>Respect</h3><p>Discover the role of respect in personal, academic, and professional relationships through mutual accountability and healthy communication tools.</p></article>
      <article class="care-workshop-card"><h3>Social Media</h3><p>Learn digital responsibility, online safety, and thoughtful decision making to build healthy digital habits in today’s connected world.</p></article>
      <article class="care-workshop-card"><h3>Dress for Success</h3><p>Understand how professional appearance, grooming, and self care influence confidence, first impressions, and future career opportunities.</p></article>
    </div>
    <div class="care-workshop-cta-wrap"><a href="<?php echo esc_url($workshop_url); ?>" class="care-btn-primary">Request a Workshop<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a></div>
  </div></section>

  <section class="care-academy-section"><div class="care-container"><div class="care-academy-banner">
    <img class="care-academy-img" src="https://images.unsplash.com/photo-1531545514256-b1400bc00f31?auto=format&amp;fit=crop&amp;w=1200&amp;q=90" alt="Student engaged with CAREFirst Academy online learning" loading="lazy">
    <div class="care-academy-content"><h2>Explore CAREFirst Academy</h2><p>Discover additional online courses, interactive workshops, and personal development programs available through CAREFirst Academy.</p><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>" class="care-btn-outline">Explore CAREFirst Academy</a></div>
  </div></div></section>
</main>
<?php get_footer(); ?>
