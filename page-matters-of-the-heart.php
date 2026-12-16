<?php
/** Template Name: Matters of the Heart */
if (!defined('ABSPATH')) { exit; }
get_header();
$individual_url = add_query_arg('inquiry_type', 'Matters of the Heart - Individual', home_url('/contact-us/')) . '#care-contact-form';
$program_url = add_query_arg('inquiry_type', 'Matters of the Heart', home_url('/contact-us/')) . '#care-contact-form';
$course_url = add_query_arg('inquiry_type', 'CareFirst Academy Program Inquiry', home_url('/contact-us/')) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page care-moth-2027">
  <section class="care-hero-sec"><div class="care-wrap"><div class="care-hero-grid">
    <div>
      <span class="care-tag-pill"><span class="care-tag-dot"></span>LakeCare &bull; Spiritual &amp; Character Formation</span>
      <h1>Matters of the Heart</h1>
      <div class="care-hero-subtitle">Discover What God Wants to Transform</div>
      <p class="care-hero-desc">Matters of the Heart is a Christ-centered spiritual and character formation program designed to help believers identify and address the conditions of the heart that hinder spiritual maturity and growth in Christlikeness.</p>
      <p class="care-hero-desc">Through biblical teaching, guided reflection, and practical application, participants are encouraged to move beyond outward religious performance toward genuine inward transformation that reflects the character of Christ in their thoughts, attitudes, responses, and relationships.</p>
      <p class="care-hero-desc"><strong>Scripture Foundation:</strong> Romans 8:29 — Conformed to the image of His Son.</p>
      <div class="care-hero-actions"><a href="#participation-options" class="care-btn-fill">Explore Participation Options<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a><a href="#program-offerings" class="care-btn-line">View Program Offerings</a></div>
    </div>
    <div class="care-hero-visual"><div class="care-hero-img-container"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/matters-of-the-heart-reflection.jpg')); ?>" alt="A woman reflecting and writing in a journal beside a Bible" width="1536" height="1024" loading="eager" fetchpriority="high" decoding="async"></div></div>
  </div></div></section>

  <section id="program-offerings" class="care-sec-padding"><div class="care-wrap">
    <div class="care-header-center"><h2>Program Offerings</h2><p>Begin with our complimentary introductory course or explore the premier Christ-centered spiritual and character formation program.</p></div>
    <div class="care-offerings-grid">
      <article class="care-offering-card"><div><span class="care-offering-badge">Complimentary Introductory Course</span><h3>The Matter at Hand: Beyond Performance</h3><p>Discover the biblical foundation of genuine spiritual and character formation beyond outward behavior and religious performance.</p></div><div><a href="<?php echo esc_url($course_url); ?>" class="care-btn-line">Ask About the Introductory Program<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a></div></article>
      <article class="care-offering-card is-premier"><div><span class="care-offering-badge">Premier Program</span><h3>Matters of the Heart</h3><p>A Christ-centered spiritual and character formation program designed to cultivate inward transformation, spiritual maturity, and Christlike character.</p></div><div><a href="#participation-options" class="care-btn-fill">Explore Participation Options<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a></div></article>
    </div>
  </div></section>

  <section id="participation-options" class="care-sec-padding"><div class="care-wrap">
    <div class="care-header-center"><h2>Participation &amp; Implementation</h2><p>Separate pathways designed for personal spiritual formation and ministry wide leadership rollout.</p></div>
    <div class="care-tracks-grid">
      <article class="care-track-card"><div>
        <div class="care-track-header"><div class="care-track-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div><span class="care-track-eyebrow">Individual Track</span></div>
        <h3>Individual Participation</h3><p>Designed for believers seeking intentional, Christ-centered spiritual and character formation in their personal walk. Contact LakeCare to ask about individual enrollment and access.</p>
        <ul class="care-track-list"><li>Focused on inward renewal, spiritual maturity, and Christlike character</li><li>Cultivates self awareness and healthier relationships</li><li>Learning access details are provided directly by LakeCare after inquiry</li></ul>
      </div><div><div class="care-track-note">This site does not enroll participants or unlock course access. LakeCare will share the appropriate next steps after you inquire.</div><a href="<?php echo esc_url($individual_url); ?>" class="care-btn-fill">Inquire for Individual Access</a></div></article>

      <article class="care-track-card is-org"><div>
        <div class="care-track-header"><div class="care-track-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></div><span class="care-track-eyebrow">Organizational Track</span></div>
        <h3>Organizational Implementation</h3><p>Tailored for churches, ministries, small groups, and faith-based organizations equipping teams or congregations.</p>
        <ul class="care-track-list"><li>Supports cohesive group cohorts and ministry wide formation</li><li>Aligns leaders and communities around lasting heart level growth</li><li>Managed through our authorized organizational licensing pathway</li></ul>
      </div><div><div class="care-track-note">Organizational onboarding and licensing details are provided through our authorized licensing workflow.</div><a href="<?php echo esc_url(home_url('/partnership/')); ?>" class="care-btn-line">Inquire About Organizational Licensing</a></div></article>
    </div>
  </div></section>

  <section class="care-sec-padding"><div class="care-wrap"><div class="care-cta-box"><h2>Connect With LakeCare</h2><p>Have questions about individual enrollment or organizational implementation? Reach out to our team for guidance on the appropriate next step.</p><a href="<?php echo esc_url($program_url); ?>" class="care-btn-fill">Request Program Information</a></div></div></section>

</main>
<?php get_footer(); ?>
