<?php
/** Fallback template for non-landing content. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page" style="min-height:100vh;background:#F8FAFC;padding:72px 24px">
  <div style="max-width:900px;margin:auto">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article <?php post_class(); ?>>
        <h1><?php the_title(); ?></h1>
        <div><?php the_content(); ?></div>
      </article>
    <?php endwhile; else : ?>
      <h1><?php esc_html_e('Welcome to LakeCare', 'lakecare'); ?></h1>
      <p><?php esc_html_e('Choose a page from the WordPress Pages screen to get started.', 'lakecare'); ?></p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
