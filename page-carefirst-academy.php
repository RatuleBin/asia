<?php
/**
 * CareFirst Academy page template.
 * The Academy course catalogue is provided by the bundled CareFirst Courses plugin.
 */
if (!defined('ABSPATH')) { exit; }
get_header();
$academy_dashboard = function_exists('carefirst_lms_dashboard_url')
    ? carefirst_lms_dashboard_url()
    : home_url('/student-dashboard/');
$academy_login = wp_login_url($academy_dashboard);
$academy_courses = shortcode_exists('carefirst_courses') ? do_shortcode('[carefirst_courses]') : '';
?>
<main id="main-content" class="lakecare-page lc-academy-page">
  <section class="lc-academy-hero" aria-labelledby="academy-title">
    <div class="lc-academy-wrap lc-academy-hero-grid">
      <div class="lc-academy-hero-copy">
        <span class="lc-academy-eyebrow">Online learning from LakeCare</span>
        <h1 id="academy-title">Welcome to <span>CareFirst Academy</span></h1>
        <p class="lc-academy-lead">CareFirst Academy is the online school of LakeCare. We provide faith centered, practical learning that helps people grow personally, spiritually and professionally. Learn at your own pace in a private online classroom, with your own account and dashboard.</p>
        <div class="lc-academy-actions">
          <a class="lc-academy-button" href="#academy-courses">Explore courses <span aria-hidden="true">&#8594;</span></a>
          <a class="lc-academy-button lc-academy-button-outline" href="<?php echo esc_url($academy_login); ?>">Student login</a>
        </div>
        <p class="lc-academy-note">Learn on your schedule, from any device.</p>
      </div>
      <div class="lc-academy-hero-art" aria-hidden="true">
        <div class="lc-academy-art-orbit lc-academy-art-orbit-one"></div>
        <div class="lc-academy-art-orbit lc-academy-art-orbit-two"></div>
        <div class="lc-academy-art-card">
          <span class="lc-academy-art-mark">CF</span>
          <span class="lc-academy-art-label">Your learning journey</span>
          <strong>Grow with purpose</strong>
          <span class="lc-academy-art-progress"><i></i></span>
          <span class="lc-academy-art-caption">A little progress, every day</span>
        </div>
        <span class="lc-academy-art-chip lc-academy-art-chip-top">Learn at your pace</span>
        <span class="lc-academy-art-chip lc-academy-art-chip-bottom">Faith. Growth. Purpose.</span>
      </div>
    </div>
  </section>

  <section class="lc-academy-mission" aria-labelledby="academy-mission-title">
    <div class="lc-academy-wrap lc-academy-mission-grid">
      <div>
        <span class="lc-academy-kicker">Our educational mission</span>
        <h2 id="academy-mission-title">Learning that supports a whole and purposeful life.</h2>
      </div>
      <p>To equip people with the understanding, character and practical skills they need to live whole, purposeful lives, and to make quality learning accessible wherever they are.</p>
    </div>
  </section>

  <section class="lc-academy-features" aria-labelledby="academy-features-title">
    <div class="lc-academy-wrap">
      <header class="lc-academy-section-heading">
        <span class="lc-academy-kicker">Built for real life</span>
        <h2 id="academy-features-title">A flexible way to keep growing</h2>
        <p>Thoughtful learning tools help you stay focused and move forward with confidence.</p>
      </header>
      <div class="lc-academy-feature-grid">
        <article class="lc-academy-feature-card">
          <span class="lc-academy-feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg></span>
          <h3>Self paced lessons</h3><p>Video and written lessons you can take on your own schedule, from any device.</p>
        </article>
        <article class="lc-academy-feature-card">
          <span class="lc-academy-feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 4.5h14v15H5z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg></span>
          <h3>Knowledge checks</h3><p>Short quizzes help you confirm what you have learned as you go.</p>
        </article>
        <article class="lc-academy-feature-card">
          <span class="lc-academy-feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 19V5m0 14h17"/><path d="m7 15 4-4 3 2 6-7"/><path d="M16 6h4v4"/></svg></span>
          <h3>Progress you can see</h3><p>Your progress is saved, so you can pick up where you left off on any device.</p>
        </article>
        <article class="lc-academy-feature-card">
          <span class="lc-academy-feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.5-3.4 3.2-5.5 7-5.5s6.5 2.1 7 5.5"/><path d="M19 5v4m-2-2h4"/></svg></span>
          <h3>Your student dashboard</h3><p>Sign in to your private learning space and return to the courses you are taking.</p>
        </article>
      </div>
    </div>
  </section>

  <section id="academy-courses" class="lc-academy-courses" aria-labelledby="academy-courses-title">
    <div class="lc-academy-wrap">
      <header class="lc-academy-section-heading">
        <span class="lc-academy-kicker">Find your next step</span>
        <h2 id="academy-courses-title">Courses</h2>
        <p>Choose a course, enroll, and start learning in your student dashboard.</p>
      </header>
      <?php if ($academy_courses) : ?>
        <div class="lc-academy-course-catalog"><?php echo $academy_courses; // The plugin escapes course data while rendering each card. ?></div>
      <?php elseif (shortcode_exists('carefirst_courses')) : ?>
        <div class="lc-academy-empty"><span aria-hidden="true">&#10003;</span><p>New courses are being prepared. Please check back soon.</p></div>
      <?php else : ?>
        <div class="lc-academy-empty"><span aria-hidden="true">&#10003;</span><p>Our course catalogue is being set up. Please check back soon.</p></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="lc-academy-audience" aria-labelledby="academy-audience-title">
    <div class="lc-academy-wrap">
      <header class="lc-academy-section-heading">
        <span class="lc-academy-kicker">Learning together</span>
        <h2 id="academy-audience-title">Who the Academy serves</h2>
        <p>CareFirst Academy welcomes individuals seeking growth, and the organizations that walk alongside them.</p>
      </header>
      <ul class="lc-academy-audience-list">
        <li>Churches</li><li>Schools</li><li>Colleges</li><li>Nonprofits</li>
        <li>Correctional facilities</li><li>Workforce programs</li><li>Community organizations</li>
      </ul>
      <p class="lc-academy-partner-note">Organizations interested in partnering with the Academy are welcome to <a href="<?php echo esc_url(home_url('/contact-us/')); ?>">get in touch</a>.</p>
    </div>
  </section>

  <section class="lc-academy-cta" aria-labelledby="academy-cta-title">
    <div class="lc-academy-wrap lc-academy-cta-inner">
      <div><span class="lc-academy-kicker">Your next step starts here</span><h2 id="academy-cta-title">Already a student?</h2><p>Sign in to reach your dashboard and the courses you are taking.</p></div>
      <a class="lc-academy-button" href="<?php echo esc_url($academy_login); ?>">Student login <span aria-hidden="true">&#8594;</span></a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
