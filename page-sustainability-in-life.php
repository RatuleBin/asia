<?php
/** Template Name: Sustainability in Life */
if (!defined('ABSPATH')) { exit; }
get_header();

$personal_inquiry_url = add_query_arg('inquiry_type', 'Personal Development', home_url('/contact-us/')) . '#care-contact-form';
$professional_inquiry_url = add_query_arg('inquiry_type', 'Professional Development', home_url('/contact-us/')) . '#care-contact-form';
$workshop_url = add_query_arg(
    array('inquiry_type' => 'Request a Workshop', 'workshop_topic' => 'Sustainability in Life'),
    home_url('/contact-us/')
) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page sustainability-page">
  <section class="sil-hero" aria-labelledby="sil-title">
    <div class="sil-hero-media" aria-hidden="true">
      <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/sustainability-life-hero.jpg')); ?>" alt="" fetchpriority="high" decoding="async">
    </div>
    <div class="sil-hero-shade" aria-hidden="true"></div>
    <div class="sil-hero-content">
      <p class="sil-eyebrow">LakeCare <span aria-hidden="true"></span> Personal &amp; Professional Development</p>
      <h1 id="sil-title">Sustainability in Life</h1>
      <p class="sil-hero-subtitle">Personal &amp; Professional Development</p>
      <p class="sil-hero-values">Personal Growth <span aria-hidden="true">·</span> Professional Readiness <span aria-hidden="true">·</span> Leadership <span aria-hidden="true">·</span> Sustainable Success</p>
      <p class="sil-hero-copy">Practical pathways to help you thrive through every stage of life, work, and leadership.</p>
      <div class="sil-hero-actions">
        <a class="sil-button sil-button-hero-primary" href="#sil-pathways">Explore our pathways <span aria-hidden="true">→</span></a>
        <a class="sil-button sil-button-hero-secondary" href="<?php echo esc_url($workshop_url); ?>">Request a workshop</a>
      </div>
    </div>
    <a class="sil-scroll-cue" href="#sil-pathways" aria-label="Explore our pathways"><span aria-hidden="true">↓</span></a>
  </section>

  <section class="sil-intro" aria-labelledby="sil-intro-title">
    <div class="sil-container sil-intro-inner">
      <div class="sil-intro-heading">
        <div class="sil-section-label">A stronger foundation for what comes next</div>
        <h2 id="sil-intro-title">Growth that lasts in life and in work.</h2>
      </div>
      <div class="sil-intro-copy">
        <p>Sustainability in Life is a LakeCare personal and professional development initiative, alongside the organization’s four primary divisions. It equips individuals with the mindset, habits, life skills, and practical tools needed to thrive in every stage of life.</p>
        <p>Whether navigating a life transition, entering the workforce, pursuing personal growth, or seeking greater balance and direction, our resources support long-term success and sustainable growth.</p>
        <p>By combining personal development with professional readiness, we help individuals build strong foundations for life, leadership, and career success.</p>
      </div>
    </div>
  </section>

  <section class="sil-pathways" id="sil-pathways" aria-labelledby="sil-pathways-title">
    <div class="sil-container">
      <header class="sil-section-heading">
        <span class="sil-section-label">Two connected pathways</span>
        <h2 id="sil-pathways-title">Our Pathways</h2>
        <p>Build from within, prepare for what’s ahead, and keep growing with purpose.</p>
      </header>

      <div class="sil-pathway-list">
        <article class="sil-pathway" id="personal-development">
          <div class="sil-pathway-image">
            <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/sustainability-personal-development.jpg')); ?>" alt="A mentor listening as a young adult reflects on personal goals" loading="lazy" decoding="async">
          </div>
          <div class="sil-pathway-content">
            <span class="sil-pathway-number">Pathway 01</span>
            <h3>Personal Development</h3>
            <p>Strengthen self awareness, emotional intelligence, critical thinking, personal responsibility, and character. Develop the practical skills to navigate life’s challenges, build healthy relationships, make wise decisions, and move forward with confidence and purpose.</p>
            <div class="sil-programs">
              <h4>Programs include</h4>
              <ul>
                <li>Personal growth resources</li>
              </ul>
            </div>
            <a class="sil-button sil-button-outline" href="<?php echo esc_url($personal_inquiry_url); ?>">Explore Personal Development <span aria-hidden="true">→</span></a>
          </div>
        </article>

        <article class="sil-pathway sil-pathway-reversed" id="professional-development">
          <div class="sil-pathway-image">
            <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/sustainability-professional-development.jpg')); ?>" alt="A career coach helping a learner practice workplace communication" loading="lazy" decoding="async">
          </div>
          <div class="sil-pathway-content">
            <span class="sil-pathway-number">Pathway 02</span>
            <h3>Professional Development</h3>
            <p>Build the confidence, skills, and workplace readiness to achieve and sustain professional success. Through interactive learning and practical application, discover your strengths, communicate your value, navigate the hiring process, and develop habits for long-term career growth.</p>
            <div class="sil-programs">
              <h4>Programs include</h4>
              <ul>
                <li>Foundational Career Readiness</li>
                <li>Keep the Job</li>
              </ul>
            </div>
            <a class="sil-button sil-button-outline" href="<?php echo esc_url($professional_inquiry_url); ?>">Explore Professional Development <span aria-hidden="true">→</span></a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="sil-cta-section" aria-labelledby="sil-cta-title">
    <div class="sil-container">
      <div class="sil-cta">
        <span class="sil-cta-kicker">Your next step starts here</span>
        <h2 id="sil-cta-title">Begin Your Journey</h2>
        <p>Whether you’re looking to grow personally, prepare professionally, or strengthen the lives of those you serve, Sustainability in Life offers practical pathways toward lasting growth and meaningful success.</p>
        <p class="sil-cta-prompt">Ready to connect?</p>
        <a class="sil-button sil-button-light" href="<?php echo esc_url($workshop_url); ?>">Request a Workshop <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
