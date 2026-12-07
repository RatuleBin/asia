<?php
/**
 * 05 / Meet the Founder, Certifications & Procurement NAICS Codes section.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$photo = dcs_founder_photo();
$certs = dcs_split_lines( dcs_opt( 'certs_list' ) );
$naics = dcs_get_naics_codes();
$quote = trim( (string) dcs_opt( 'founder_quote' ) );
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
				<div class="founder__photo-tag">
					<span><?php esc_html_e( 'Est. Dec 2010', 'denson-construction' ); ?></span>
					<span aria-hidden="true">&middot;</span>
					<span><?php esc_html_e( '3rd-Gen Builder', 'denson-construction' ); ?></span>
				</div>
			</div>
			<div class="founder__content reveal" style="--reveal-delay: 80ms;">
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
				<?php if ( '' !== $quote ) : ?>
					<blockquote class="founder__quote">
						&ldquo;<?php echo esc_html( $quote ); ?>&rdquo;
					</blockquote>
				<?php endif; ?>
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
				<div>
					<h3 class="certs__title"><?php echo esc_html( dcs_opt( 'certs_title' ) ); ?></h3>
					<p class="certs__sub"><?php esc_html_e( 'Federal, state, environmental and housing qualifications.', 'denson-construction' ); ?></p>
				</div>
				<div class="certs__actions">
					<button
						class="copy-chip"
						type="button"
						data-copy-text="2102203572"
						data-copy-label="<?php esc_attr_e( 'Copy MI Lic #', 'denson-construction' ); ?>"
					>
						<svg width="13" height="13" aria-hidden="true"><use href="#i-copy"/></svg>
						<span><?php esc_html_e( 'MI Lic #2102203572', 'denson-construction' ); ?></span>
					</button>
					<a class="link-arrow" href="<?php echo esc_url( dcs_capability_pdf_url() ); ?>" target="_blank" rel="noopener">
						<?php echo esc_html( dcs_opt( 'certs_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&darr;</span>
					</a>
				</div>
			</div>
			<?php if ( ! empty( $certs ) ) : ?>
				<ul class="certs__pills" aria-label="<?php esc_attr_e( 'Certifications and insurance', 'denson-construction' ); ?>">
					<?php foreach ( $certs as $pill ) : ?>
						<li class="cert-pill"><?php echo esc_html( $pill ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( ! empty( $naics ) ) : ?>
				<div class="naics-drawer" id="naicsDrawer">
					<button
						class="naics-drawer__toggle"
						type="button"
						id="naicsToggle"
						aria-expanded="false"
						aria-controls="naicsPanel"
					>
						<div>
							<span class="naics-drawer__title"><?php echo esc_html( dcs_opt( 'naics_title' ) ); ?></span>
							<span class="naics-drawer__meta">
								<?php
								echo esc_html(
									sprintf(
										/* translators: 1: number of NAICS codes, 2: subtitle */
										__( '%1$d codes · %2$s', 'denson-construction' ),
										count( $naics ),
										dcs_opt( 'naics_subtitle' )
									)
								);
								?>
							</span>
						</div>
						<span class="naics-drawer__icon" aria-hidden="true">
							<svg width="18" height="18"><use href="#i-chevron-down"/></svg>
						</span>
					</button>

					<div class="naics-drawer__panel" id="naicsPanel" aria-hidden="true">
						<div class="naics-drawer__inner">
							<div class="naics-grid">
								<?php foreach ( $naics as $entry ) : ?>
									<button
										class="naics-card"
										type="button"
										data-copy-text="<?php echo esc_attr( $entry['code'] ); ?>"
										title="<?php echo esc_attr( sprintf( __( 'Click to copy NAICS %s', 'denson-construction' ), $entry['code'] ) ); ?>"
									>
										<span class="naics-card__top">
											<strong class="naics-card__code"><?php echo esc_html( $entry['code'] ); ?></strong>
											<span class="naics-card__copy"><?php esc_html_e( 'Copy', 'denson-construction' ); ?></span>
										</span>
										<span class="naics-card__label"><?php echo esc_html( $entry['label'] ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
