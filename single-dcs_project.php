<?php
/**
 * Single Project SEO detail template (/projects/{slug}/) with filterable Before/During/After gallery.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$all_projects = dcs_get_projects();

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();
	$key     = get_post_meta( $post_id, '_dcs_project_key', true );
	if ( ! $key ) {
		$key = get_post_field( 'post_name', $post_id );
	}
	$proj   = isset( $all_projects[ $key ] ) ? $all_projects[ $key ] : null;
	$images = $proj ? $proj['images'] : array();
	$stages = array( 'All' );
	foreach ( $images as $im ) {
		if ( ! in_array( $im['stage'], $stages, true ) ) {
			$stages[] = $im['stage'];
		}
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<header class="page-hero page-hero--project">
			<div class="container">
				<p class="eyebrow">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'dcs_project' ) ); ?>"><?php esc_html_e( 'Projects', 'denson-construction' ); ?></a>
					<?php if ( $proj ) : ?>
						&nbsp;/&nbsp; <?php echo esc_html( $proj['type'] . ' · ' . $proj['location'] ); ?>
					<?php endif; ?>
				</p>
				<h1 class="h2"><?php the_title(); ?></h1>
				<?php if ( $proj && $proj['desc'] ) : ?>
					<p class="page-hero__lede"><?php echo esc_html( $proj['desc'] ); ?></p>
				<?php endif; ?>
				<div class="hero__actions" style="margin-top:24px;">
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
						<?php esc_html_e( 'Start a similar project', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
					<a class="btn btn--light" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Schedule an estimate', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
				</div>
			</div>
		</header>

		<?php if ( $proj && ! empty( $proj['cover'] ) ) : ?>
			<div class="container case-cover">
				<img src="<?php echo esc_url( $proj['cover'] ); ?>" alt="<?php echo esc_attr( $proj['cover_alt'] ); ?>" width="1200" height="800" fetchpriority="high">
				<dl class="case-facts">
					<div><dt><?php esc_html_e( 'Location', 'denson-construction' ); ?></dt><dd><?php echo esc_html( $proj['location'] ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Project', 'denson-construction' ); ?></dt><dd><?php echo esc_html( $proj['type'] ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Inside the build', 'denson-construction' ); ?></dt><dd><a href="#projectJourney"><?php echo esc_html( sprintf( __( '%d project photos', 'denson-construction' ), count( $images ) ) ); ?> &darr;</a></dd></div>
				</dl>
			</div>
		<?php endif; ?>

		<section class="section" id="projectJourney">
			<div class="container">
				<div class="section-head"><p class="eyebrow"><?php esc_html_e( 'The project journal', 'denson-construction' ); ?></p><h2 class="h2"><?php esc_html_e( 'See the work. Every stage.', 'denson-construction' ); ?></h2><p><?php esc_html_e( 'Filter the photos by construction stage, or open any image for a closer look.', 'denson-construction' ); ?></p></div>
				<?php if ( ! empty( $images ) ) : ?>
					<div class="gallery__filters project-page-filters" role="group" aria-label="<?php esc_attr_e( 'Filter photos by stage', 'denson-construction' ); ?>" data-page-gallery-filters>
						<?php foreach ( $stages as $idx => $stage ) :
							$count = ( 'All' === $stage )
								? count( $images )
								: count(
									array_filter(
										$images,
										static function ( $im ) use ( $stage ) {
											return $im['stage'] === $stage;
										}
									)
								);
							?>
							<button
								type="button"
								class="gallery__filter<?php echo 0 === $idx ? ' is-active' : ''; ?>"
								data-stage="<?php echo esc_attr( $stage ); ?>"
								aria-pressed="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
							>
								<?php echo esc_html( $stage . ' (' . $count . ')' ); ?>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="project-photo-grid" data-page-gallery-grid>
						<?php foreach ( $images as $i => $im ) : ?>
							<button
								type="button"
								class="project-photo-tile"
								data-stage="<?php echo esc_attr( $im['stage'] ); ?>"
								data-gallery="<?php echo esc_attr( $key ); ?>"
								data-gallery-index="<?php echo esc_attr( (string) $i ); ?>"
							>
								<img
									src="<?php echo esc_url( $im['src'] ); ?>"
									alt="<?php echo esc_attr( get_the_title() . ' — ' . $im['stage'] . ' ' . ( $i + 1 ) ); ?>"
									width="<?php echo esc_attr( (string) $im['w'] ); ?>"
									height="<?php echo esc_attr( (string) $im['h'] ); ?>"
									loading="lazy"
								>
								<span class="project-photo-tile__badge"><?php echo esc_html( $im['stage'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php
				$content = trim( get_the_content() );
				if ( '' !== $content && ( ! $proj || wp_strip_all_tags( $content ) !== $proj['desc'] ) ) :
					?>
					<div class="entry-content" style="margin-top:48px;">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<section class="section section--warm" aria-labelledby="relatedProjectsTitle">
			<div class="container">
				<div class="section-head"><p class="eyebrow"><?php esc_html_e( 'More Detroit transformations', 'denson-construction' ); ?></p><h2 class="h2" id="relatedProjectsTitle"><?php esc_html_e( 'Different properties. The same care.', 'denson-construction' ); ?></h2></div>
				<div class="case-related">
					<?php foreach ( $all_projects as $related_key => $related ) : if ( $related_key === $key ) { continue; } ?>
						<a class="case-related__card" href="<?php echo esc_url( $related['permalink'] ); ?>">
							<img src="<?php echo esc_url( $related['cover'] ); ?>" alt="<?php echo esc_attr( $related['cover_alt'] ); ?>" width="600" height="400" loading="lazy">
							<span class="eyebrow"><?php echo esc_html( $related['type'] ); ?></span><h3><?php echo esc_html( $related['title'] ); ?> <span aria-hidden="true">&#8599;</span></h3>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_template_part( 'template-parts/section-contact' );

get_footer();
