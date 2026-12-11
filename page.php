<?php
/** Generic page template for pages without a dedicated layout. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-generic-page">
  <div class="lc-generic-page-inner">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article <?php post_class('lc-generic-page-card'); ?>>
        <span class="lc-generic-eyebrow">LakeCare</span>
        <h1><?php the_title(); ?></h1>
        <div class="lc-generic-content"><?php the_content(); ?></div>
        <?php if (trim((string) get_post_field('post_content', get_the_ID())) === '') : ?>
          <div class="lc-page-coming-soon">
            <p>More information for this page is being prepared.</p>
            <a class="lc-generic-cta" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare</a>
          </div>
        <?php endif; ?>
      </article>
    <?php endwhile; endif; ?>
  </div>
</main>
<?php get_footer(); ?>
