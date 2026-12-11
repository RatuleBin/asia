<?php
/** Template Name: CARE Faith */
if (!defined('ABSPATH')) { exit; }
get_header();
$workshop_url = add_query_arg('inquiry_type', 'Request a Workshop', home_url('/contact-us/')) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page care-faith-2027">
  <section class="care-hero-sec">
    <div class="care-wrap"><div class="care-hero-grid">
      <div>
        <span class="care-tag-pill">Spiritual Formation | Discipleship | Leadership | Identity &amp; Purpose</span>
        <h1>CARE Faith</h1>
        <div class="care-hero-subtitle">Faith-Based Youth &amp; Young Adult Development</div>
        <p class="care-hero-desc">CARE Faith is the faith-based development pathway of CARE Next, equipping the next generation with a strong biblical foundation, Christ-like character, and authentic community.</p>
        <p class="care-hero-desc care-hero-desc-last">Through biblical teaching, discipleship, and interactive forums, we prepare students and young adults to lead with wisdom, integrity, and compassion across their homes, schools, churches, and workplaces.</p>
        <div class="care-hero-actions">
          <a href="#care-faith-programs" class="care-btn-fill">Explore Programs<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9l-7 7-7-7"></path></svg></a>
          <a href="<?php echo esc_url($workshop_url); ?>" class="care-btn-line">Request a Workshop</a>
        </div>
      </div>
      <div class="care-hero-img-container"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&amp;fit=crop&amp;w=1200&amp;q=85" alt="Faith-based youth and young adults learning together" loading="eager" fetchpriority="high" decoding="async"></div>
    </div></div>
  </section>

  <section id="care-faith-programs" class="care-sec-tight"><div class="care-wrap">
    <div class="care-header-center"><h2>Our Programs</h2><p>Targeted discipleship pathways and interactive workshops tailored for every stage of youth and young adult growth.</p></div>
    <div class="care-programs-grid">
      <article class="care-prog-card"><div><div class="care-prog-header"><div class="care-prog-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg></div><div><span class="care-prog-format">Discipleship Program</span><h3>Faith Youth</h3></div></div><p>A Christ-centered discipleship pathway focused on deepening biblical understanding, building spiritual maturity, and cultivating healthy peer relationships rooted in identity in Christ.</p></div></article>
      <article class="care-prog-card"><div><div class="care-prog-header"><div class="care-prog-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg></div><div><span class="care-prog-format">Interactive Workshop &amp; Open Forum</span><h3>Saved, Now What?</h3></div></div><p>An open forum helping new and growing believers navigate everyday life after choosing to follow Christ—encouraging honest questions and practical biblical steps.</p></div></article>
      <article class="care-prog-card"><div><div class="care-prog-header"><div class="care-prog-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></div><div><span class="care-prog-format">Leadership Training</span><h3>Youth Leadership Development</h3></div></div><p>Equipping emerging leaders with servant leadership principles, communication skills, and ethical decision-making to lead effectively in schools, churches, and communities.</p></div></article>
      <article class="care-prog-card"><div><div class="care-prog-header"><div class="care-prog-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M16.24 7.76l-2.12 6.36-6.36 2.12 2.12-6.36 6.36-2.12z"></path></svg></div><div><span class="care-prog-format">Ages 18–25 Sessions</span><h3>Young Adult Growth Workshops</h3></div></div><p>Practical workshops designed to help young adults navigate adulthood transitions, discern purpose and calling, and maintain spiritual resilience in college and early career.</p></div></article>
    </div>
  </div></section>

  <section class="care-sec-tight care-faith-audience-section"><div class="care-wrap"><div class="care-audience-card">
    <div><span class="care-tag-pill">Who It Serves</span><h2>Who It’s For</h2><p>CARE Faith partners with students, families, and faith-based institutions to nurture spiritual growth across every stage of youth and young adulthood.</p></div>
    <div class="care-audience-pills"><span class="care-aud-badge">Middle School Students</span><span class="care-aud-badge">High School Students</span><span class="care-aud-badge">College Students</span><span class="care-aud-badge">Young Adults (Ages 18–25)</span><span class="care-aud-badge">Youth Ministries</span><span class="care-aud-badge">Churches</span><span class="care-aud-badge">Christian Schools</span><span class="care-aud-badge">Families</span></div>
  </div></div></section>

  <section class="care-sec-tight care-faith-cta-section"><div class="care-wrap"><div class="care-journey-cta">
    <h2>Begin Your Journey</h2><p>Whether you’re a student seeking to grow in your faith or a church, school, or ministry looking to invest in the next generation, CARE Faith provides practical, Christ-centered opportunities that inspire lifelong spiritual growth and leadership.</p>
    <a href="<?php echo esc_url($workshop_url); ?>" class="care-btn-fill">Request a Workshop</a>
  </div></div></section>
</main>
<?php get_footer(); ?>
