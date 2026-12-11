<?php
/** Template Name: Matters of the Heart */
if (!defined('ABSPATH')) { exit; }
get_header();
$individual_url = add_query_arg('inquiry_type', 'Matters of the Heart - Individual', home_url('/contact-us/')) . '#care-contact-form';
$program_url = add_query_arg('inquiry_type', 'Matters of the Heart', home_url('/contact-us/')) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page care-moth-2027">
  <section class="care-hero-sec"><div class="care-wrap"><div class="care-hero-grid">
    <div>
      <span class="care-tag-pill"><span class="care-tag-dot"></span>LakeCare &bull; Spiritual &amp; Character Formation</span>
      <h1>Matters of the Heart</h1>
      <div class="care-hero-subtitle">Discover What God Wants to Transform</div>
      <p class="care-hero-desc">Developed by LakeCare, <em>Matters of the Heart</em> is a Christ-centered spiritual and character formation initiative focused on inward transformation beyond surface-level behavior—cultivating lasting maturity, self-awareness, and healthier relationships.</p>
      <div class="care-hero-actions"><a href="#participation-options" class="care-btn-fill">Explore Participation Options<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a><a href="#program-offerings" class="care-btn-line">View Program Offerings</a></div>
    </div>
    <div class="care-hero-visual"><div class="care-hero-img-container"><img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&amp;fit=crop&amp;w=1200&amp;q=80" alt="A classroom setting representing spiritual and character formation" fetchpriority="high" decoding="async"></div></div>
  </div></div></section>

  <section id="program-offerings" class="care-sec-padding"><div class="care-wrap">
    <div class="care-header-center"><h2>Program Offerings</h2><p>Begin with our complimentary introductory course or explore the premier Christ-centered spiritual and character formation program.</p></div>
    <div class="care-offerings-grid">
      <article class="care-offering-card"><div><span class="care-offering-badge">Complimentary Introductory Course</span><h3>The Matter at Hand</h3><p>Discover the biblical foundation of genuine spiritual and character formation beyond outward behavior and religious performance.</p></div><div><button type="button" class="care-btn-line" data-open-course-modal>Request Free Course Access<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></button><noscript><p>To request course access, email <a href="mailto:info@lakecare.com">info@lakecare.com</a>. LakeCare will provide next steps; this site does not grant access.</p></noscript></div></article>
      <article class="care-offering-card is-premier"><div><span class="care-offering-badge">Premier Program</span><h3>Matters of the Heart</h3><p>A Christ-centered spiritual and character formation program designed to cultivate inward transformation, spiritual maturity, and Christlike character.</p></div><div><a href="#participation-options" class="care-btn-fill">Explore Participation Options<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a></div></article>
    </div>
  </div></section>

  <section id="participation-options" class="care-sec-padding"><div class="care-wrap">
    <div class="care-header-center"><h2>Participation &amp; Implementation</h2><p>Separate pathways designed for personal spiritual formation and ministry-wide leadership rollout.</p></div>
    <div class="care-tracks-grid">
      <article class="care-track-card"><div>
        <div class="care-track-header"><div class="care-track-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div><span class="care-track-eyebrow">Individual Track</span></div>
        <h3>Individual Participation</h3><p>Designed for believers seeking intentional, Christ-centered spiritual and character formation in their personal walk. Contact LakeCare to ask about individual enrollment and access.</p>
        <ul class="care-track-list"><li>Focused on inward renewal, spiritual maturity, and Christlike character</li><li>Cultivates self-awareness and healthier relationships</li><li>Learning access details are provided directly by LakeCare after inquiry</li></ul>
      </div><div><div class="care-track-note">This site does not enroll participants or unlock course access. LakeCare will share the appropriate next steps after you inquire.</div><a href="<?php echo esc_url($individual_url); ?>" class="care-btn-fill">Inquire for Individual Access</a></div></article>

      <article class="care-track-card is-org"><div>
        <div class="care-track-header"><div class="care-track-icon" aria-hidden="true"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></div><span class="care-track-eyebrow">Organizational Track</span></div>
        <h3>Organizational Implementation</h3><p>Tailored for churches, ministries, small groups, and faith-based organizations equipping teams or congregations.</p>
        <ul class="care-track-list"><li>Supports cohesive group cohorts and ministry-wide formation</li><li>Aligns leaders and communities around lasting heart-level growth</li><li>Managed through our authorized organizational licensing pathway</li></ul>
      </div><div><div class="care-track-note">Organizational onboarding and licensing details are provided through our authorized licensing workflow.</div><a href="<?php echo esc_url(home_url('/partnership/')); ?>" class="care-btn-line">Inquire About Organizational Licensing</a></div></article>
    </div>
  </div></section>

  <section class="care-sec-padding"><div class="care-wrap"><div class="care-cta-box"><h2>Connect With LakeCare</h2><p>Have questions about individual enrollment or organizational implementation? Reach out to our team for guidance on the appropriate next step.</p><a href="<?php echo esc_url($program_url); ?>" class="care-btn-fill">Request Program Information</a></div></div></section>

  <div id="careFreeCourseModal" class="care-modal-backdrop" aria-hidden="true" data-course-modal>
    <section class="care-modal-card" role="dialog" aria-modal="true" aria-labelledby="careFreeCourseTitle" aria-describedby="careFreeCourseDescription" tabindex="-1">
      <button type="button" class="care-modal-close" aria-label="Close registration window" data-close-course-modal>&times;</button>
      <span class="care-offering-badge">Complimentary Introductory Course</span>
      <h3 id="careFreeCourseTitle">Request Access to The Matter at Hand</h3>
      <p id="careFreeCourseDescription" class="care-modal-sub">Enter your name and email to prepare an access request addressed to LakeCare. Your details are not saved on this site; they are included in an email draft for you to review and send.</p>
      <form id="careFreeCourseForm" action="mailto:info@lakecare.com" method="post" enctype="text/plain">
        <div class="care-field"><label for="careRegFirstName">First Name</label><input type="text" id="careRegFirstName" class="care-input" maxlength="100" name="first_name" autocomplete="given-name" required></div>
        <div class="care-field"><label for="careRegLastName">Last Name</label><input type="text" id="careRegLastName" class="care-input" maxlength="100" name="last_name" autocomplete="family-name" required></div>
        <div class="care-field"><label for="careRegEmail">Email Address</label><input type="email" id="careRegEmail" class="care-input" maxlength="254" name="email" autocomplete="email" required></div>
        <button type="submit" class="care-btn-fill care-submit-request">Prepare Access Request</button>
      </form>
      <div id="careFreeCourseStatus" class="care-access-notice" role="status" aria-live="polite" tabindex="-1"></div>
    </section>
  </div>
</main>
<?php get_footer(); ?>
