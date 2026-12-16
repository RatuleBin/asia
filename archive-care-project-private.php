<?php
/** Template Name: The CARE Project */
if (!defined('ABSPATH')) { exit; }
get_header();
$workshop_url = add_query_arg(
    array('inquiry_type' => 'Request a Workshop', 'workshop_topic' => 'The CARE Project'),
    home_url('/contact-us/')
) . '#care-contact-form';
?>
<main id="main-content" class="lakecare-page care-project-2027">
  <section class="care-hero-sec"><div class="care-wrap"><div class="care-hero-grid">
    <div>
      <span class="care-tag-pill"><span class="care-tag-dot"></span>LakeCare &bull; Sustainability in Life &bull; Personal Development</span>
      <h1>The CARE Project</h1>
      <div class="care-hero-subtitle">Creating Awareness. Restoring Empowerment.</div>
      <p class="care-hero-desc">The CARE Project is a personal development and empowerment initiative within LakeCare, created to help youth, young adults, and incarcerated individuals break cycles, build purpose, and live free from the limitations of their past. It responds to the emotional, social, and spiritual challenges facing this generation, which we call a war on youth.</p>
      <p class="care-hero-desc">In a world where young people are being shaped by social pressures, comparison, confusion, and pain, The CARE Project stands as a movement of restoration and resilience. It provides a safe space for healing, reflection, and growth. We teach that transformation begins with awareness and empowerment.</p>
      <div class="care-hero-actions">
        <a href="<?php echo esc_url($workshop_url); ?>" class="care-btn-fill">Request a Workshop<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a>
        <a href="#connected-initiatives" class="care-btn-line">Explore Initiatives</a>
      </div>
    </div>
    <div class="care-hero-visual"><div class="care-hero-img-container"><img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcRAudy5i8OFvxlSWdAA2EdL7V0MdHpAcS7ipg7X7PJdIHWvjAIN0GOVVo1aS1ResEhAhLpIGvJ_l9Hn-Xc" alt="Mentorship and group discussion supporting youth and community growth" fetchpriority="high" decoding="async"></div></div>
  </div></div></section>

  <section id="connected-initiatives" class="care-sec-padding"><div class="care-wrap">
    <div class="care-header-center"><h2>Four Connected Initiatives</h2><p>The CARE Project is made up of four connected initiatives, each serving a key life stage or environment where breakthrough and growth are needed most.</p></div>
    <div class="care-initiatives-grid">
      <article class="care-initiative-card"><div><div class="care-card-meta-row"><span class="care-initiative-kicker">Initiative 01 &bull; Ages 12 to 18</span></div><h3>The Empowerment Youth Project</h3><div class="care-initiative-tagline">Empowering teens to rise with confidence and purpose.</div><p>The Empowerment Youth Project is a preventative initiative designed to help teens ages 12 to 18 build confidence, resilience, and strong communication skills. This program addresses real challenges, assisting young people in developing emotional strength and healthy coping tools. Through interactive workshops, mentorship, and peer engagement, teens learn to manage emotions, express themselves clearly, and make positive decisions that align with their goals and values.</p></div><div class="care-initiative-mission">Our goal is to empower youth to rise above pressure, walk in confidence, and lead their generation with purpose.</div></article>
      <article class="care-initiative-card"><div><div class="care-card-meta-row"><span class="care-initiative-kicker">Initiative 02 &bull; Ages 18 to 25</span></div><h3>Sustained Success: Rise &amp; Lead College Project</h3><div class="care-initiative-tagline">Building leaders from the inside out.</div><p>The Sustained Success: Rise &amp; Lead College Project equips college students and young adults (ages 18 to 25) with the character and emotional intelligence needed to sustain success beyond the classroom. While many students gain technical skills, this program focuses on the intangible strengths that define true leadership. Participants engage in personal growth sessions, leadership development, and mentorship designed to help them navigate challenges in the workforce and life with confidence and maturity.</p></div><div class="care-initiative-mission">We help students not only rise to success and stay there through strong character and inner leadership.</div></article>
      <article class="care-initiative-card"><div><div class="care-card-meta-row"><span class="care-initiative-kicker">Initiative 03 &bull; Reentry &amp; Inner Freedom</span><span class="care-status-soon">Coming Soon</span></div><h3>Beyond the Bars</h3><div class="care-initiative-tagline">Serving those behind bars to help them become free from within.</div><p>Beyond the Bars is a restorative initiative dedicated to helping incarcerated men and women discover inner freedom and purpose. This program focuses on teaching participants that true freedom begins in the mind. Through guided workshops, faith-based mentorship, and personal development sessions, participants learn to break free from mental, emotional, and behavioral chains that once held them captive. The program also provides reentry support and community reintegration guidance to help them transition successfully after release.</p></div><div class="care-initiative-mission">Our mission is to help every participant find freedom in identity, peace in purpose, and strength for a new beginning.</div></article>
      <article class="care-initiative-card"><div><div class="care-card-meta-row"><span class="care-initiative-kicker">Initiative 04 &bull; Prevention &amp; Healing</span><span class="care-status-soon">Coming Soon</span></div><h3>The Breakthrough Project</h3><div class="care-initiative-tagline">Breaking cycles. Building purpose.</div><p>The Breakthrough Project serves at risk teens and young adults who face cycles of trauma, early pregnancy, incarceration, and generational struggles. This program focuses on prevention, healing, and empowerment. Through interactive group sessions, life coaching, and mentorship, participants learn how to overcome pain, make better choices, and create a future driven by purpose rather than circumstance.</p></div><div class="care-initiative-mission">We’re helping a generation break free from cycles of the past and build a future filled with hope, healing, and purpose.</div></article>
    </div>
  </div></section>

  <section class="care-sec-padding care-project-cta-section"><div class="care-wrap"><div class="care-cta-box">
    <h2>Bring The CARE Project to Your Community</h2><p>Partner with LakeCare to host interactive workshops, mentorship sessions, or restorative programming for youth, college students, or reentry participants.</p>
    <a href="<?php echo esc_url($workshop_url); ?>" class="care-btn-fill">Request a Workshop<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"></path></svg></a>
  </div></div></section>
</main>
<?php get_footer(); ?>
