<?php
/**
 * Fallback posts archive / blog index template.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'Updates & Insights', 'denson-construction' ); ?></p>
		<h1 class="h2">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				esc_html_e( 'Latest Articles', 'denson-construction' );
			}
			?>
		</h1>
		<?php if ( is_archive() && get_the_archive_description() ) : ?>
			<div class="page-hero__lede"><?php the_archive_description(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="post-card__media" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'dcs-card', array( 'loading' => 'lazy' ) ); ?>
							</a>
						<?php endif; ?>
						<p class="post-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="post-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
						<a class="link-arrow" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'Read article', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
						</a>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="wp-pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => '&larr; ' . __( 'Previous', 'denson-construction' ),
						'next_text' => __( 'Next', 'denson-construction' ) . ' &rarr;',
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<h2 class="h2"><?php esc_html_e( 'Nothing published yet.', 'denson-construction' ); ?></h2>
				<p><?php esc_html_e( 'Check back soon for updates from Detroit job sites, or head back to the homepage.', 'denson-construction' ); ?></p>
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to homepage', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
