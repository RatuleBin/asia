<?php
/** Template Name: CARE Media */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page care-media-wrapper">
  <div class="care-media-container">
    <header class="cm-hero">
      <div class="cm-eyebrow"><span class="cm-eyebrow-line"></span><span>LakeCare Storytelling Division</span><span class="cm-eyebrow-line"></span></div>
      <h1>CARE Media</h1>
      <div class="cm-tagline">Real People. Real Stories. Real Conversations.</div>
      <div class="cm-intro-copy">
        <p>CARE Media is the documentary and storytelling division of LakeCare, dedicated to exploring the human experience through authentic storytelling and meaningful conversations.</p>
        <p>Through original series, documentary films and creative media projects, we create space for individuals and communities to share their experiences in their own voices.</p>
        <p>Our purpose is to deepen understanding, amplify perspectives, encourage reflection and bring visibility to stories that deserve to be heard.</p>
      </div>
    </header>

    <section class="cm-originals-section" aria-label="Upcoming Original Productions">
      <div class="cm-section-head"><span class="cm-section-kicker">Original Slate</span><h2>Upcoming Original Productions</h2><p>Editorial previews of productions currently in development. Key art and screening updates will be added as assets are finalized.</p></div>
      <article class="cm-production-feature">
        <div class="cm-editorial-frame">
          <div class="cm-frame-top"><span>Production 01</span><span>Editorial Still Frame</span></div>
          <div class="cm-frame-center"><div class="cm-frame-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="14" height="14" rx="2"></rect><polygon points="16 10 22 7 22 17 16 14 16 10"></polygon></svg></div><span class="cm-frame-caption">Production imagery in development</span></div>
          <div class="cm-frame-bottom">How I Got Here &bull; Documentary Series</div>
        </div>
        <div class="cm-production-body">
          <div class="cm-prod-meta"><span>Documentary Series</span><span class="cm-dot">|</span><span>In Development</span></div>
          <h3>HOW I GOT HERE</h3><p class="cm-prod-logline">Every outcome has a story.</p>
          <p>How I Got Here explores the lives of individuals from various backgrounds, allowing them to share their experiences honestly and in their own words. Through authentic storytelling, the series examines the circumstances, relationships, decisions and life experiences that have shaped their journeys.</p>
          <p>The series seeks to deepen understanding of individuals and communities whose experiences are often misunderstood, overlooked or reduced to assumptions.</p>
        </div>
      </article>
      <article class="cm-production-feature is-reversed">
        <div class="cm-editorial-frame">
          <div class="cm-frame-top"><span>Production 02</span><span>Editorial Still Frame</span></div>
          <div class="cm-frame-center"><div class="cm-frame-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a3 3 0 0 0-3 3v6a3 3 0 0 0 6 0V6a3 3 0 0 0-3-3Z"></path><path d="M19 10v2a7 7 0 0 1-14 0v-2"></path><line x1="12" y1="19" y2="22"></line></svg></div><span class="cm-frame-caption">Series imagery in development</span></div>
          <div class="cm-frame-bottom">Hear Us Out &bull; CARE Talks: Youth Edition</div>
        </div>
        <div class="cm-production-body">
          <div class="cm-prod-meta"><span>CARE Talks: Youth Edition</span><span class="cm-dot">|</span><span>In Development</span></div>
          <h3>HEAR US OUT</h3><p class="cm-prod-logline">Our voices. Our experiences. Our perspectives.</p>
          <p>Hear Us Out creates space for young people to speak openly about their experiences, challenges, perspectives and the issues affecting their generation through honest and meaningful conversations.</p>
          <p>The series seeks to amplify youth voices, encourage understanding and create opportunities for intergenerational dialogue.</p>
        </div>
      </article>
    </section>

    <section class="cm-future-section" aria-label="More Stories to Come">
      <div class="cm-section-head is-centered"><span class="cm-section-kicker">Future Productions</span><h2>More Stories to Come</h2><p>Original series, documentary films, meaningful conversations and collaborative storytelling projects.</p></div>
      <div class="cm-future-grid">
        <div class="cm-future-card"><span class="cm-future-tag">Future Slate</span><h3>Original Series</h3><p>Ongoing multi-part conversations and human-centered series developed as CARE Media expands.</p></div>
        <div class="cm-future-card"><span class="cm-future-tag">Future Slate</span><h3>Documentary Films</h3><p>Independent and community-rooted films spotlighting lived experiences and lasting impact.</p></div>
        <div class="cm-future-card"><span class="cm-future-tag">Future Slate</span><h3>Collaborative Projects</h3><p>Creative media partnerships shaped alongside storytellers, organizations, and local voices.</p></div>
      </div>
    </section>

    <section class="cm-inquiry-box" aria-label="Media Inquiries and Creative Collaborations">
      <span class="cm-section-kicker">Connect With CARE Media</span><h2>Media Inquiries &amp; Creative Collaborations</h2>
      <p>Interested in collaborating on a storytelling project, sharing a story, or reaching out with press and media inquiries? We welcome creative partnerships with filmmakers, organizations, and community voices.</p>
      <div class="cm-inquiry-actions">
        <button type="button" class="cm-btn-primary" data-cm-topic="Media / Press Inquiry"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>Media Inquiries</button>
        <button type="button" class="cm-btn-secondary" data-cm-topic="Creative Collaboration">Creative Collaborations</button>
      </div>
      <form id="cmInquiryForm" class="cm-inline-form" action="mailto:info@lakecare.com" method="post" enctype="text/plain">
        <div class="cm-form-row">
          <div class="cm-form-group"><label for="cmName">Your Name</label><input type="text" id="cmName" name="name" class="cm-form-control" placeholder="Full name" maxlength="120" autocomplete="name" required></div>
          <div class="cm-form-group"><label for="cmEmail">Email Address</label><input type="email" id="cmEmail" name="email" class="cm-form-control" placeholder="you@example.com" maxlength="254" autocomplete="email" required></div>
        </div>
        <div class="cm-form-group"><label for="cmTopic">Inquiry Focus</label><select id="cmTopic" name="topic" class="cm-form-control"><option value="Media / Press Inquiry">Media / Press Inquiry</option><option value="Creative Collaboration">Creative Collaboration</option><option value="Storytelling &amp; Community Voices">Storytelling &amp; Community Voices</option></select></div>
        <div class="cm-form-group"><label for="cmMessage">Message</label><textarea id="cmMessage" name="message" rows="3" class="cm-form-control" maxlength="1000" placeholder="Share details about your media inquiry or creative collaboration idea..." required></textarea></div>
        <div class="cm-form-footer"><span class="cm-form-note">Opens your email client addressed to info@lakecare.com.</span><button type="submit" class="cm-btn-primary">Prepare Email</button></div>
      </form>
    </section>
  </div>
</main>
<?php get_footer(); ?>
