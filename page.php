<?php
/**
 * Standard WordPress Page template (supports Gutenberg blocks & wide/full alignments).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<header class="page-hero">
			<div class="container">
				<p class="eyebrow"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( dcs_opt( 'company_short' ) ); ?></a></p>
				<h1 class="h2"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="page-hero__lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<section class="section">
			<div class="container">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="page-featured-media">
						<?php the_post_thumbnail( 'dcs-hero' ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page navigation', 'denson-construction' ) . '">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_footer();
