<?php
/** Template Name: Our Team */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-our-team-page">
  <section class="lc-team-hero" aria-labelledby="lc-team-title">
    <div class="lc-team-wrap">
      <span class="lc-team-eyebrow">The people behind LakeCare</span>
      <h1 id="lc-team-title">Our Team</h1>
      <p>Presented collectively in alignment with our approach to community, collaboration, and shared impact.</p>
    </div>
  </section>

  <section class="lc-team-section" aria-labelledby="lc-team-members-title">
    <div class="lc-team-wrap">
      <div class="lc-team-section-head">
        <span class="lc-team-kicker">People and purpose</span>
        <h2 id="lc-team-members-title">Meet the LakeCare team.</h2>
        <p>Our team brings together community program development, operations, content, and youth empowerment.</p>
      </div>

      <div class="lc-team-grid">
        <article class="lc-team-card">
          <div class="lc-team-portrait lc-team-portrait-kewa" aria-hidden="true"><span>KL</span></div>
          <div class="lc-team-card-body">
            <span class="lc-team-role">Founder <span aria-hidden="true">·</span> Community Program Developer</span>
            <h3>Kewa Lake</h3>
            <p>A Columbia, South Carolina native, Kewa carries her Southern roots and extends a spirit of hospitality into every space she serves.</p>
            <a class="lc-team-read-more" href="<?php echo esc_url(home_url('/our-team/kewa-lake/')); ?>" aria-label="Read Kewa Lake’s full profile">Read more <span aria-hidden="true">→</span></a>
          </div>
        </article>

        <article class="lc-team-card">
          <div class="lc-team-portrait lc-team-portrait-keziah" aria-hidden="true"><span>KK</span></div>
          <div class="lc-team-card-body">
            <span class="lc-team-role">Executive Assistant <span aria-hidden="true">·</span> Lead Content Writer</span>
            <h3>Keziah Kazi</h3>
            <p>Keziah is a freelance executive assistant, operations manager, and content writer.</p>
            <a class="lc-team-read-more" href="<?php echo esc_url(home_url('/our-team/keziah-kazi/')); ?>" aria-label="Read Keziah Kazi’s full profile">Read more <span aria-hidden="true">→</span></a>
          </div>
        </article>

        <article class="lc-team-card">
          <div class="lc-team-portrait lc-team-portrait-nason" aria-hidden="true"><span>NB</span></div>
          <div class="lc-team-card-body">
            <span class="lc-team-role">Youth Empowerment Leader</span>
            <h3>Nason Buchanan</h3>
            <p>Nason has received community awards from the NAACP Youth Council and Los Angeles Unsung Heroes.</p>
            <a class="lc-team-read-more" href="<?php echo esc_url(home_url('/our-team/nason-buchanan/')); ?>" aria-label="Read Nason Buchanan’s full profile">Read more <span aria-hidden="true">→</span></a>
          </div>
        </article>
      </div>

      <p class="lc-team-photo-note">Our work is collaborative, connecting people and communities through care, development, and shared purpose.</p>
    </div>
  </section>

  <section class="lc-team-cta">
    <div class="lc-team-wrap lc-team-cta-inner">
      <div><span class="lc-team-kicker">Work with LakeCare</span><h2>Let’s make room for growth.</h2><p>Connect with us about a program, partnership, or workshop.</p></div>
      <a class="lc-team-button" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare <span aria-hidden="true">→</span></a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
