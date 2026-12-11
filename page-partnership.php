<?php
/** Template Name: Partnerships */
if (!defined('ABSPATH')) { exit; }
get_header();
$partnership_url = add_query_arg(array('inquiry_type' => 'Program Partnership', 'program_interest' => 'Organizational partnership and licensing'), home_url('/contact-us/')) . '#care-contact-form';
$access_url = add_query_arg('inquiry_type', 'Existing Partner Access', home_url('/contact-us/')) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page lc-partnership-page lc-partner">
  <section class="lc-hero"><div class="lc-container">
    <span class="lc-eyebrow">LakeCare organizational partnerships</span>
    <h1>Partnerships &amp; Organizational Licensing</h1>
    <p>LakeCare works with churches, schools, colleges, nonprofits, and community organizations to support people through thoughtful curriculum, facilitation, consulting, and implementation.</p>
    <a class="lc-btn" href="<?php echo esc_url($partnership_url); ?>">Start a Partnership Inquiry</a>
  </div></section>
  <section class="lc-section lc-partnership-capabilities"><div class="lc-container"><div class="lc-section-header"><h2 class="lc-section-title">Four Ways We Partner</h2><p class="lc-section-subtitle">The right approach depends on your organization, audience, and goals.</p></div>
    <div class="lc-offerings-grid">
      <article class="lc-offering-card"><h3>Curriculum Licensing</h3><p>Authorized access to selected LakeCare curriculum for organizational use, subject to licensing and implementation agreements.</p></article>
      <article class="lc-offering-card"><h3>Workshops &amp; Facilitation</h3><p>Facilitated learning experiences shaped for the people and goals of each partner organization.</p></article>
      <article class="lc-offering-card"><h3>Organizational &amp; Ministry Consulting</h3><p>Collaborative support for leaders clarifying program goals, structures, and implementation needs.</p></article>
      <article class="lc-offering-card"><h3>Facilitator Training &amp; Implementation Support</h3><p>Preparation and guidance for authorized facilitators delivering licensed materials.</p></article>
    </div>
  </div></section>
  <section id="partnership-tracks" class="lc-section lc-partnership-tracks"><div class="lc-container"><div class="lc-section-header"><h2 class="lc-section-title">Organizations We Serve</h2><p class="lc-section-subtitle">We tailor conversations to each organization’s audience and needs.</p></div><div class="lc-tracks-grid">
    <article class="lc-track"><h3>Churches &amp; Ministries</h3><p class="lc-track-desc">Spiritual and character formation, workshops, and ministry consulting.</p><ul class="lc-list"><li>Matters of the Heart</li><li>CARE Faith Youth</li><li>Facilitator preparation</li></ul></article>
    <article class="lc-track"><h3>Schools &amp; Colleges</h3><p class="lc-track-desc">Development opportunities for students, educators, and emerging leaders.</p><ul class="lc-list"><li>CARE Community Youth</li><li>Student workshops</li><li>Implementation guidance</li></ul></article>
    <article class="lc-track"><h3>Nonprofits &amp; Community Organizations</h3><p class="lc-track-desc">Relevant curriculum and workshops for community based programs.</p><ul class="lc-list"><li>CARE Community Youth</li><li>Group learning experiences</li><li>Program planning support</li></ul></article>
    <article class="lc-track"><h3>Correctional &amp; Reentry Organizations</h3><p class="lc-track-desc">Partnership conversations about appropriate personal development and learning pathways.</p><ul class="lc-list"><li>Audience and context review</li><li>Potential curriculum licensing</li><li>Implementation planning</li></ul></article>
    <article class="lc-track"><h3>Community Programs</h3><p class="lc-track-desc">Collaborative learning experiences for young people, families, and local communities.</p><ul class="lc-list"><li>Workshop planning</li><li>CARE Community Youth</li><li>Facilitator support</li></ul></article>
    <article class="lc-track"><h3>Organizations &amp; Employers</h3><p class="lc-track-desc">Consulting and development conversations tailored to organizational goals.</p><ul class="lc-list"><li>Leadership and communication</li><li>Organizational consulting</li><li>Facilitated learning</li></ul></article>
  </div></div></section>
  <section class="lc-section lc-partnership-process"><div class="lc-container"><div class="lc-section-header"><h2 class="lc-section-title">How Partnership Begins</h2><p class="lc-section-subtitle">A clear process from first conversation to an agreed implementation plan.</p></div><div class="lc-steps">
    <article class="lc-step"><div class="lc-step-num">1</div><h3>Inquiry</h3><p>Share your organization, program interests, estimated participant numbers, timeline, and goals.</p></article>
    <article class="lc-step"><div class="lc-step-num">2</div><h3>Alignment</h3><p>LakeCare reviews fit, audience needs, available offerings, and implementation requirements.</p></article>
    <article class="lc-step"><div class="lc-step-num">3</div><h3>Agreement</h3><p>Licensing, access permissions, scope, and terms are confirmed before any materials are shared.</p></article>
    <article class="lc-step"><div class="lc-step-num">4</div><h3>Implementation</h3><p>Authorized resources and appropriate facilitator support are provided after agreement.</p></article>
  </div></div></section>
  <section id="partner-access-status" class="lc-section lc-partnership-access"><div class="lc-container"><div class="lc-cta">
    <h2>Organizational Resource Access</h2>
    <p>A secure partner portal is not currently available for verification. Licensed materials are not available for public download. Contact LakeCare to discuss authorization and next steps.</p>
    <div class="lc-hero-actions"><a href="<?php echo esc_url($partnership_url); ?>" class="lc-btn">Ask About Licensing</a><a href="<?php echo esc_url($access_url); ?>" class="lc-btn-outline">Existing Partner Access Inquiry</a></div>
  </div></div></section>
</main>
<?php get_footer(); ?>
