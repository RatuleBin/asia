<?php
/** Template Name: CARE Media */
if (!defined('ABSPATH')) { exit; }
get_header();
$media_url = static function ($type) { return add_query_arg('inquiry_type', $type, home_url('/contact-us/')) . '#care-contact-form'; };
?>
<main id="main-content" class="lakecare-page care-media-wrapper">
  <div class="care-media-container">
    <header class="cm-hero">
      <div class="cm-eyebrow"><span class="cm-eyebrow-line"></span><span>LakeCare Storytelling Division</span><span class="cm-eyebrow-line"></span></div>
      <h1>CARE Media</h1>
      <div class="cm-tagline">Real People. Real Stories. Real Conversations.</div>
      <div class="cm-intro-copy"><p>CARE Media creates authentic stories and meaningful conversations that explore the experiences, decisions, and circumstances that shape people’s lives. Our original productions invite audiences to reflect on the stories behind outcomes and consider the impact of personal growth, awareness, and intentional choices.</p></div>
    </header>
    <section class="cm-originals-section" aria-label="Productions in development">
      <div class="cm-section-head"><span class="cm-section-kicker">Original Slate</span><h2>Productions in Development</h2></div>
      <article class="cm-production-feature cm-production-feature-text"><div class="cm-production-body"><div class="cm-prod-meta"><span>In Development · First Production Priority</span></div><h3>How I Got Here — Documentary Series</h3></div></article>
      <article class="cm-production-feature cm-production-feature-text"><div class="cm-production-body"><div class="cm-prod-meta"><span>In Development · Future Production</span></div><h3>Hear Us Out — CARE Talks: Youth Edition</h3></div></article>
    </section>
    <section class="cm-future-section" aria-label="Future productions"><div class="cm-section-head is-centered"><span class="cm-section-kicker">Future Productions</span><h2>More Stories to Come</h2><p>Future documentaries, original series, and collaborative projects will be shared here as they are confirmed.</p></div></section>
    <section class="cm-inquiry-box" aria-label="CARE Media inquiries">
      <span class="cm-section-kicker">Connect With CARE Media</span><h2>Media Inquiries and Collaborations</h2>
      <p>Contact us about press, creative collaborations, production partnerships, story submissions, or another media question.</p>
      <div class="cm-inquiry-actions">
        <a class="cm-btn-primary" href="<?php echo esc_url($media_url('Media and Press Inquiry')); ?>">Media and Press Inquiry</a>
        <a class="cm-btn-secondary" href="<?php echo esc_url($media_url('Creative Collaboration')); ?>">Creative Collaboration</a>
        <a class="cm-btn-secondary" href="<?php echo esc_url($media_url('Production Partnership')); ?>">Production Partnership</a>
        <a class="cm-btn-secondary" href="<?php echo esc_url($media_url('Story Submission')); ?>">Share a Story</a>
        <a class="cm-btn-secondary" href="<?php echo esc_url($media_url('Media General Inquiry')); ?>">General Media Inquiry</a>
      </div>
    </section>
  </div>
</main>
<?php get_footer(); ?>
