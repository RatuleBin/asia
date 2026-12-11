<?php
/** Template Name: CARE Faith Youth */
if (!defined('ABSPATH')) { exit; }
get_header();
$workshop_url = add_query_arg(array('inquiry_type' => 'Workshop Request', 'workshop_topic' => 'Saved, Now What?'), home_url('/contact-us/')) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page care-faith-2027">
  <section class="care-hero-sec"><div class="care-wrap"><div class="care-hero-grid">
    <div>
      <a class="care-tag-pill" href="<?php echo esc_url(home_url('/care-next/')); ?>">CARE Next pathway</a>
      <h1>CARE Faith Youth</h1>
      <div class="care-hero-subtitle">Faith Based Youth &amp; Young Adult Development</div>
      <p class="care-hero-desc">CARE Faith Youth partners with churches, youth ministries, and Christian schools to help young people grow in biblical understanding, identity in Christ, discipleship, spiritual and character formation, and servant leadership.</p>
      <p class="care-hero-desc care-hero-desc-last">We connect faith with everyday life through age appropriate learning, reflection, and supportive community.</p>
      <div class="care-hero-actions"><a href="#care-faith-programs" class="care-btn-fill">What We Offer</a><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Program Partnership', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-line">Ask About a Partnership</a></div>
    </div>
    <div class="care-hero-img-container"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/care-faith-youth.jpg')); ?>" alt="Young people and a facilitator sharing a discussion around open books" width="1536" height="1024" loading="eager" fetchpriority="high" decoding="async"></div>
  </div></div></section>
  <section id="care-faith-programs" class="care-sec-tight"><div class="care-wrap">
    <div class="care-header-center"><h2>Faith for Life</h2><p>Learning and group experiences shaped around the needs of each partner community.</p></div>
    <div class="care-programs-grid">
      <article class="care-prog-card"><h3>Biblical Foundations</h3><p>Build understanding of scripture and connect biblical teaching with daily choices.</p></article>
      <article class="care-prog-card"><h3>Identity and Discipleship</h3><p>Encourage identity in Christ, spiritual growth, and supportive peer relationships.</p></article>
      <article class="care-prog-card care-faith-workshop-featured"><span class="care-prog-format">Interactive workshop &amp; open forum</span><h3>Saved, Now What?</h3><p>An interactive workshop and open forum for honest questions and practical next steps in following Christ.</p><a href="<?php echo esc_url($workshop_url); ?>" class="care-btn-line">Request this workshop</a></article>
      <article class="care-prog-card"><h3>Faith, Character, and Leadership</h3><p>Explore how faith informs character, relationships, service, and leadership in everyday settings.</p></article>
    </div>
  </div></section>
  <section class="care-sec-tight care-faith-audience-section"><div class="care-wrap"><div class="care-audience-card">
    <div><span class="care-prog-format">Who We Serve</span><h2>Churches, youth ministries, and Christian schools</h2><p>We work with organizational leaders to shape a suitable learning experience. Youth program inquiries are not individual spiritual care appointments.</p><a href="<?php echo esc_url(add_query_arg('inquiry_type', 'Program Partnership', home_url('/contact-us/')) . '#care-contact-form'); ?>" class="care-btn-fill">Discuss a Youth Program</a></div>
  </div></div></section>
  <p class="care-wrap"><a href="<?php echo esc_url(home_url('/care-next/')); ?>">Back to CARE Next</a></p>
</main>
<?php get_footer(); ?>
