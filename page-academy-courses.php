<?php
/** Template Name: CareFirst Academy Platform (Temporarily Unavailable) */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-academy-page lc-academy-platform">
  <section class="lc-academy-hero"><div class="lc-academy-wrap">
    <span class="lc-academy-eyebrow">CareFirst Academy</span>
    <h1>Courses Temporarily Unavailable</h1>
    <p>The online course catalogue, enrollment, student accounts, and progress tracking are currently disabled. Contact LakeCare for information about current programs.</p>
    <p><a class="lc-academy-button" href="<?php echo esc_url(add_query_arg('inquiry_type', 'CareFirst Academy Program Inquiry', home_url('/contact-us/')) . '#care-contact-form'); ?>">Ask About Programs</a></p>
  </div></section>
  <section class="lc-academy-courses"><div class="lc-academy-wrap">
    <p class="lc-academy-empty">The Academy online platform is not accepting enrollments or student sign-ins at this time. <a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare</a> for assistance.</p>
  </div></section>
  <p class="lc-academy-wrap"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Back to CareFirst Academy information</a></p>
</main>
<?php get_footer(); ?>
