<?php
/** Template Name: CARE Community Youth */
if (!defined('ABSPATH')) { exit; }
get_header();
$organizational_url = add_query_arg(
    array('inquiry_type' => 'Program Partnership', 'program_interest' => 'CARE Community Youth'),
    home_url('/contact-us/')
) . '#care-contact-form';
$workshop_urls = array();
foreach (array('Friendships', 'Respect', 'Social Media', 'Dress for Success') as $topic) {
    $workshop_urls[$topic] = add_query_arg(
        array('inquiry_type' => 'Workshop Request', 'workshop_topic' => $topic, 'program_interest' => 'CARE Community Youth'),
        home_url('/contact-us/')
    ) . '#care-contact-form';
}
?>
<main id="main-content" class="lakecare-page care-community-2027">
  <section class="care-hero care-community-hero" aria-labelledby="care-community-title">
    <div class="care-container care-community-hero-grid">
      <div class="care-community-hero-copy">
        <a class="care-badge" href="<?php echo esc_url(home_url('/care-next/')); ?>">CARE Next pathway</a>
        <h1 id="care-community-title" class="care-hero-title">CARE Community Youth</h1>
        <p class="care-community-lead">Practical, encouraging development for teenagers and young adults.</p>
        <p class="care-hero-desc">We partner with schools, colleges, nonprofits, and community organizations to help young people build confidence, strengthen relationships, and prepare for what comes next.</p>
        <div class="care-community-hero-actions">
          <a href="#care-community-focus" class="care-btn-primary">What youth develop <span aria-hidden="true">↓</span></a>
          <a href="<?php echo esc_url($organizational_url); ?>" class="care-btn-outline">Partner with CARE Next</a>
        </div>
      </div>
      <figure class="care-community-hero-photo">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/care-community-youth.jpg')); ?>" alt="Teenagers and young adults collaborating on a community garden project" width="1536" height="1024" fetchpriority="high" decoding="async">
        <figcaption>Learning together. Growing with purpose.</figcaption>
      </figure>
    </div>
  </section>

  <section class="care-community-focus" id="care-community-focus" aria-labelledby="care-community-focus-title">
    <div class="care-container">
      <header class="care-community-section-heading">
        <span class="care-community-eyebrow">Who we are · whom we serve</span>
        <h2 id="care-community-focus-title">Skills for life, relationships, and work.</h2>
        <p>CARE Community Youth is CARE Next’s community-based pathway. Sessions can be shaped with partner organizations for their young people and setting.</p>
      </header>
      <ul class="care-community-focus-list" aria-label="Development areas">
        <li>Personal and character development</li>
        <li>Emotional wellness</li>
        <li>Leadership development</li>
        <li>Communication and relationships</li>
        <li>Career readiness</li>
        <li>Practical life skills</li>
      </ul>
    </div>
  </section>

  <section class="care-community-workshops" aria-labelledby="care-community-workshops-title">
    <div class="care-container">
      <header class="care-community-section-heading">
        <span class="care-community-eyebrow">What we offer</span>
        <h2 id="care-community-workshops-title">Workshop topics</h2>
        <p>Choose a topic to send an inquiry with the workshop name already included.</p>
      </header>
      <div class="care-community-workshop-grid">
        <article class="care-community-workshop-card">
          <span class="care-community-card-number">01</span><h3>Friendships</h3>
          <p>Healthy connections, communication, boundaries, and supportive relationships.</p>
          <a href="<?php echo esc_url($workshop_urls['Friendships']); ?>">Request a Friendships workshop <span aria-hidden="true">→</span></a>
        </article>
        <article class="care-community-workshop-card">
          <span class="care-community-card-number">02</span><h3>Respect</h3>
          <p>Mutual respect, responsibility, and positive communication in everyday settings.</p>
          <a href="<?php echo esc_url($workshop_urls['Respect']); ?>">Request a Respect workshop <span aria-hidden="true">→</span></a>
        </article>
        <article class="care-community-workshop-card">
          <span class="care-community-card-number">03</span><h3>Social Media</h3>
          <p>Digital responsibility, online safety, and thoughtful choices.</p>
          <a href="<?php echo esc_url($workshop_urls['Social Media']); ?>">Request a Social Media workshop <span aria-hidden="true">→</span></a>
        </article>
        <article class="care-community-workshop-card">
          <span class="care-community-card-number">04</span><h3>Dress for Success</h3>
          <p>Confidence, presentation, and preparation for school, work, and career opportunities.</p>
          <a href="<?php echo esc_url($workshop_urls['Dress for Success']); ?>">Request a Dress for Success workshop <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </div>
  </section>

  <section class="care-community-partner" aria-labelledby="care-community-partner-title">
    <div class="care-container">
      <div class="care-community-partner-card">
        <div><span class="care-community-eyebrow">How organizations partner</span><h2 id="care-community-partner-title">Build a pathway for your young people.</h2>
          <p>Tell us about your organization, the young people you serve, and the outcomes you hope to support. We’ll follow up about fit, format, timing, and next steps.</p>
        </div>
        <a class="care-btn-primary" href="<?php echo esc_url($organizational_url); ?>">Start an organizational inquiry <span aria-hidden="true">→</span></a>
      </div>
      <a class="care-community-back" href="<?php echo esc_url(home_url('/care-next/')); ?>">← Back to CARE Next</a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
