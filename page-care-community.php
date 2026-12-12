<?php
/** Template Name: CARE Community Youth */
if (!defined('ABSPATH')) { exit; }
get_header();
$workshop_url = add_query_arg(array('inquiry_type' => 'Workshop Request', 'workshop_topic' => 'Friendships'), home_url('/contact-us/')) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page care-community-2027">
  <section class="care-hero"><div class="care-container">
    <div class="care-hero-content"><a class="care-badge" href="<?php echo esc_url(home_url('/care-next/')); ?>">CARE Next pathway</a>
      <h1 class="care-hero-title">CARE Community Youth</h1>
      <div class="care-hero-subtitle">Community Based Youth &amp; Young Adult Development</div>
      <p class="care-hero-desc">CARE Community Youth partners with schools, colleges, nonprofits, and community organizations to support young people’s personal and character development, emotional wellness, leadership, communication, career readiness, and practical life skills.</p>
      <div class="care-hero-buttons"><a href="#care-community-offerings" class="care-btn-primary">Explore Development Topics</a><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Program Partnership', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-outline">Discuss an Organizational Partnership</a></div>
    </div>
    <div class="care-hero-img-box"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/care-community-youth.jpg')); ?>" alt="Young people working together in a neighborhood garden" width="1536" height="1024" loading="eager" fetchpriority="high" decoding="async"></div>
  </div></section>
  <section id="care-community-offerings" class="care-section"><div class="care-container">
    <div class="care-section-header"><h2 class="care-section-title">Practical Skills for Life</h2><p class="care-section-subtitle">Workshop topics can be shaped with each school or community partner.</p></div>
    <div class="care-workshops-grid">
      <article class="care-workshop-card"><h3>Friendships</h3><p>Healthy connections, communication, boundaries, and supportive relationships.</p></article>
      <article class="care-workshop-card"><h3>Respect</h3><p>Mutual respect, responsibility, and positive communication in everyday settings.</p></article>
      <article class="care-workshop-card"><h3>Social Media</h3><p>Digital responsibility, online safety, and thoughtful choices.</p></article>
      <article class="care-workshop-card"><h3>Dress for Success</h3><p>Confidence, presentation, and preparation for school, work, and career opportunities.</p></article>
      <article class="care-workshop-card"><h3>Leadership and Career Readiness</h3><p>Practical experiences that build teamwork, decision making, and preparation for next steps.</p></article>
      <article class="care-workshop-card"><h3>Emotional Wellness and Life Skills</h3><p>Age appropriate tools for self awareness, resilience, relationships, and everyday responsibilities.</p></article>
    </div>
    <div class="care-workshop-cta-wrap"><a href="<?php echo esc_url($workshop_url); ?>" class="care-btn-primary">Request a Friendships Workshop</a></div>
  </div></section>
  <section class="care-section"><div class="care-container"><div class="care-workshop-cta-wrap"><h2>Partner with CARE Community Youth</h2><p>Tell us the workshop topic, audience, estimated participant count, and timing that would work for your organization.</p><a href="<?php echo esc_url(add_query_arg(array('inquiry_type' => 'Program Partnership', 'program_interest' => 'CARE Community Youth'), home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-primary">Start an Organizational Inquiry</a></div></div></section>
  <p class="care-container"><a href="<?php echo esc_url(home_url('/care-next/')); ?>">Back to CARE Next</a></p>
</main>
<?php get_footer(); ?>
