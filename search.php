<?php
/**
 * Search results template.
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
		<p class="eyebrow"><?php esc_html_e( 'Search', 'denson-construction' ); ?></p>
		<h1 class="h2">
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Results for “%s”', 'denson-construction' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="audience-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<a class="audience-row" href="<?php the_permalink(); ?>">
						<h2 class="audience-row__title"><?php the_title(); ?></h2>
						<span class="arrow" aria-hidden="true">&#8599;</span>
						<p class="audience-row__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
					</a>
				<?php endwhile; ?>
			</div>
			<div class="wp-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<h2 class="h2"><?php esc_html_e( 'No matching pages found.', 'denson-construction' ); ?></h2>
				<p><?php esc_html_e( 'Try another keyword or browse our services and Detroit projects.', 'denson-construction' ); ?></p>
				<div class="hero__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Return home', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
					<a class="btn btn--light" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
						<?php esc_html_e( 'Start a project', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
