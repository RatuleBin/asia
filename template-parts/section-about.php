<?php
/**
 * 05 / Meet the Founder & Certifications section.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$photo = dcs_founder_photo();
$certs = dcs_split_lines( dcs_opt( 'certs_list' ) );
?>
<!-- ================= 05 / MEET THE FOUNDER ================= -->
<section class="section section--warm" id="about" aria-labelledby="aboutTitle">
	<div class="container">
		<div class="founder">
			<div class="founder__photo reveal">
				<img
					src="<?php echo esc_url( $photo['url'] ); ?>"
					alt="<?php echo esc_attr( $photo['alt'] ); ?>"
					width="<?php echo esc_attr( (string) $photo['width'] ); ?>"
					height="<?php echo esc_attr( (string) $photo['height'] ); ?>"
					loading="lazy"
				>
			</div>
			<div class="founder__content reveal">
				<p class="eyebrow"><?php echo esc_html( dcs_opt( 'founder_eyebrow' ) ); ?></p>
				<h2 class="h2" id="aboutTitle">
					<?php echo esc_html( dcs_opt( 'founder_title_line1' ) ); ?><br><?php echo esc_html( dcs_opt( 'founder_title_line2' ) ); ?>
				</h2>
				<h3 class="founder__name"><?php echo esc_html( dcs_opt( 'founder_name' ) ); ?></h3>
				<p class="eyebrow"><?php echo esc_html( dcs_opt( 'founder_role' ) ); ?></p>
				<div class="founder__bio">
					<?php if ( dcs_opt( 'founder_bio_p1' ) ) : ?>
						<p><?php echo esc_html( dcs_opt( 'founder_bio_p1' ) ); ?></p>
					<?php endif; ?>
					<?php if ( dcs_opt( 'founder_bio_p2' ) ) : ?>
						<p><?php echo esc_html( dcs_opt( 'founder_bio_p2' ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="degrees">
					<div class="degree">
						<div class="degree__abbr"><?php echo esc_html( dcs_opt( 'founder_deg1_abbr' ) ); ?></div>
						<div class="degree__field"><?php echo esc_html( dcs_opt( 'founder_deg1_field' ) ); ?></div>
						<div class="degree__school"><?php echo esc_html( dcs_opt( 'founder_deg1_school' ) ); ?></div>
					</div>
					<div class="degree">
						<div class="degree__abbr"><?php echo esc_html( dcs_opt( 'founder_deg2_abbr' ) ); ?></div>
						<div class="degree__field"><?php echo esc_html( dcs_opt( 'founder_deg2_field' ) ); ?></div>
						<div class="degree__school"><?php echo esc_html( dcs_opt( 'founder_deg2_school' ) ); ?></div>
					</div>
				</div>
				<button class="link-arrow" type="button" id="openBio">
					<?php echo esc_html( dcs_opt( 'founder_more_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
				</button>
			</div>
		</div>

		<div class="certs reveal" id="certifications">
			<div class="certs__head">
				<h3 class="certs__title"><?php echo esc_html( dcs_opt( 'certs_title' ) ); ?></h3>
				<a class="link-arrow" href="<?php echo esc_url( dcs_capability_pdf_url() ); ?>" target="_blank" rel="noopener">
					<?php echo esc_html( dcs_opt( 'certs_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&darr;</span>
				</a>
			</div>
			<?php if ( ! empty( $certs ) ) : ?>
				<ul class="certs__pills" aria-label="<?php esc_attr_e( 'Certifications and insurance', 'denson-construction' ); ?>">
					<?php foreach ( $certs as $pill ) : ?>
						<li class="cert-pill"><?php echo esc_html( $pill ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
