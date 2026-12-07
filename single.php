<?php
/**
 * Single Blog Post template.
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
				<p class="eyebrow">
					<?php echo esc_html( get_the_date() ); ?>
					<?php
					$cats = get_the_category();
					if ( ! empty( $cats ) ) {
						echo ' &nbsp;/&nbsp; ' . esc_html( $cats[0]->name );
					}
					?>
				</p>
				<h1 class="h2"><?php the_title(); ?></h1>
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
							'before' => '<nav class="page-links">',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<div class="entry-tags">
						<?php the_tags( '<span class="eyebrow">' . esc_html__( 'Tags', 'denson-construction' ) . '</span> ', ' ' ); ?>
					</div>
				<?php endif; ?>

				<nav class="post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'denson-construction' ); ?>">
					<div class="post-nav__prev"><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
					<div class="post-nav__next"><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
				</nav>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_footer();
