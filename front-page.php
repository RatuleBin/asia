<?php
/** LakeCare homepage. */
if (!defined('ABSPATH')) { exit; }
get_header();
$home_hero = get_template_directory_uri() . '/assets/images/lakecare-home-hero.jpg';
?>
<main id="main-content" class="lakecare-page lc-home-export">
  <section class="lc-home-hero" aria-labelledby="lakecare-home-title">
    <div class="lc-home-export-wrap lc-home-hero-grid">
      <div class="lc-home-hero-copy">
        <span class="lc-home-export-kicker">LakeCare <span aria-hidden="true">·</span> Learn. Care. Grow.</span>
        <h1 id="lakecare-home-title">Care that supports meaningful growth.</h1>
        <p class="lc-home-hero-lead">Learning, care, and community—brought together to help people and organizations move forward with purpose.</p>
        <p>We partner with individuals, churches, ministries, schools, colleges, nonprofits, and community organizations.</p>
        <div class="lc-home-hero-actions">
          <a class="lc-home-export-button" href="#lakecare-divisions">Explore LakeCare <span aria-hidden="true">↓</span></a>
          <a class="lc-home-text-link" href="<?php echo esc_url(home_url('/about-us/')); ?>">Get to know us <span aria-hidden="true">→</span></a>
        </div>
      </div>
      <figure class="lc-home-hero-visual">
        <img src="<?php echo esc_url($home_hero); ?>" alt="Community members sharing ideas around a table in a welcoming learning space" width="1536" height="1024" fetchpriority="high">
        <figcaption><span class="lc-home-image-mark" aria-hidden="true">L</span><span>People first. Purpose always.</span></figcaption>
      </figure>
    </div>
    <div class="lc-home-hero-orb lc-home-hero-orb-one" aria-hidden="true"></div>
    <div class="lc-home-hero-orb lc-home-hero-orb-two" aria-hidden="true"></div>
  </section>

  <section class="lc-home-programs" id="lakecare-divisions" aria-labelledby="lakecare-divisions-title">
    <div class="lc-home-export-wrap">
      <header class="lc-home-section-heading">
        <span class="lc-home-export-kicker">One organization. Four ways to serve.</span>
        <h2 id="lakecare-divisions-title">Find your path with LakeCare</h2>
        <p>Explore the work of each division and discover the right next step for you or your organization.</p>
      </header>
      <div class="lc-home-program-grid">
        <article class="lc-home-program-card lc-home-card-academy">
          <span class="lc-home-program-index">01 <span>Learning</span></span>
          <h3>CareFirst Academy</h3>
          <p>Learning and development experiences for individuals and authorized organizational partners.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Explore the Academy <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-home-program-card lc-home-card-advocacy">
          <span class="lc-home-program-index">02 <span>Care &amp; formation</span></span>
          <h3>CARE Advocacy</h3>
          <p>Christ-centered spiritual and character formation, individual spiritual care, and ministry partnerships.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">Explore CARE Advocacy <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-home-program-card lc-home-card-next">
          <span class="lc-home-program-index">03 <span>Youth development</span></span>
          <h3>CARE Next</h3>
          <p>Faith-based and community-based pathways for youth and young adults to grow in life, leadership, and purpose.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-next/')); ?>">Explore CARE Next <span aria-hidden="true">→</span></a>
        </article>
        <article class="lc-home-program-card lc-home-card-media">
          <span class="lc-home-program-index">04 <span>Stories &amp; media</span></span>
          <h3>CARE Media</h3>
          <p>Storytelling that makes space for real people, real stories, and real conversations.</p>
          <a class="lc-home-export-link" href="<?php echo esc_url(home_url('/care-media/')); ?>">Explore CARE Media <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </div>
  </section>

  <section class="lc-home-testimonials" aria-labelledby="lc-home-testimonials-title">
    <div class="lc-home-export-wrap">
      <header class="lc-home-section-heading">
        <span class="lc-home-export-kicker">Client voices</span>
        <h2 id="lc-home-testimonials-title">Experiences shared by our clients</h2>
        <p>Thank you to the clients who shared their experience.</p>
      </header>
      <div class="lc-home-testimonial-grid">
        <figure class="lc-home-testimonial-card">
          <blockquote><p>From the moment I found Kewanda on Facebook she has been extremely great to me. A few days after I found her initial posting, she conducted a consultative interview with me. We sat and talked about my resume and she gave be amazing advice on how I can change it up to get more interviews. With her help I was able to land amazing interviews with a companies that I have dreamed of working for, which resulted in me getting an amazing position! She has been my career advisor for the past two months and I must say that her work and determination to see me succeed made me believe in myself even more.</p></blockquote>
          <figcaption><strong>Jasmyn McDermott</strong><span>Client</span></figcaption>
        </figure>
        <figure class="lc-home-testimonial-card">
          <blockquote><p>They say your first impression is your lasting impression. Most believe your first impression starts with your firm handshake or professional demeanor and while those are very important, it actually starts with your resume. While I was determined to find the perfect job with salary to match, I knew was qualified for the positions I was applying for. However I never understood why I was unsuccessful in landing the job. Once I had the pleasure of meeting one on one with Kewanda she explained to me that it was my resume! It simply did not reflect who I was as a person. With her keen eye for tailoring your resume to make you stand out, she completely gave my resume a facelift and much needed upgrade. Eager to put her techniques to the test, I began using my new resume and the FIRST company I submitted it to hired me! Thanks to Kewanda I am at a job that I LOVE! I am a proud Property manager in Orange County for luxury apartments. If you want to make an outstanding first impression I HIGHLY recommend you have a session with her!</p></blockquote>
          <figcaption><strong>Rikayah Crawford</strong><span>Client</span></figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="lc-home-affiliates" aria-labelledby="lc-home-affiliates-title">
    <div class="lc-home-export-wrap">
      <header class="lc-home-section-heading">
        <span class="lc-home-export-kicker">Community &amp; career partners</span>
        <h2 id="lc-home-affiliates-title">Our Affiliates</h2>
      </header>
      <ul class="lc-home-affiliate-grid">
        <li><figure><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/affiliates/jvs-socal.png')); ?>" alt="JVS SoCal" width="500" height="500" loading="lazy" decoding="async"><figcaption>JVS SoCal</figcaption></figure></li>
        <li><figure><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/affiliates/south-bay-business-career-centers.png')); ?>" alt="South Bay Business &amp; Career Centers — America's Job Center of California" width="223" height="234" loading="lazy" decoding="async"><figcaption>South Bay Business &amp; Career Centers</figcaption></figure></li>
        <li><figure><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/affiliates/loyola-marymount-university.png')); ?>" alt="Loyola Marymount University" width="225" height="228" loading="lazy" decoding="async"><figcaption>Loyola Marymount University</figcaption></figure></li>
        <li><figure><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/affiliates/california-state-university-long-beach.jpg')); ?>" alt="California State University, Long Beach" width="225" height="219" loading="lazy" decoding="async"><figcaption>California State University, Long Beach</figcaption></figure></li>
      </ul>
    </div>
  </section>

  <section class="lc-home-partnership" aria-labelledby="lc-home-partner-title">
    <div class="lc-home-export-wrap lc-home-partnership-inner">
      <div>
        <span class="lc-home-export-kicker">For organizations and communities</span>
        <h2 id="lc-home-partner-title">Good work grows through partnership.</h2>
        <p>Tell us about your community, goals, and timing. We’ll help identify an appropriate path for collaboration, workshops, curriculum licensing, or implementation support.</p>
      </div>
      <div class="lc-home-partnership-actions">
        <a class="lc-home-export-button lc-home-export-button-light" href="<?php echo esc_url(home_url('/partnership/')); ?>">Explore partnerships <span aria-hidden="true">→</span></a>
        <a class="lc-home-partnership-contact" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare</a>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
