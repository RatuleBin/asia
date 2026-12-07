<?php
/**
 * Theme footer: Pre-footer CTA banner, 4-column dark footer, copyright bar, interactive modals, wp_footer().
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url   = dcs_logo_url( 'full' );
$top_href   = is_front_page() ? '#top' : home_url( '/' );
$socials    = dcs_get_social_links( true );
$phone      = dcs_opt( 'phone_display' );
$email_info = dcs_opt( 'email_info' );
$email_est  = dcs_opt( 'email_estimates' );
$start_year = trim( (string) dcs_opt( 'footer_start_year' ) );
$cur_year   = gmdate( 'Y' );
?>
	</main>

	<!-- ================= FOOTER ================= -->
	<footer class="site-footer">
		<div class="container">
			<div class="footer-cta reveal">
				<div class="footer-cta__copy">
					<p class="eyebrow"><?php esc_html_e( 'Start your next Detroit build', 'denson-construction' ); ?></p>
					<h2 class="footer-cta__title"><?php esc_html_e( 'Ready to walk the property together?', 'denson-construction' ); ?></h2>
				</div>
				<div class="footer-cta__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
						<?php echo esc_html( dcs_opt( 'header_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
					<a class="btn btn--ghost-dark" href="<?php echo esc_url( dcs_phone_href( $phone ) ); ?>">
						<svg width="15" height="15" aria-hidden="true"><use href="#i-phone"/></svg>
						<span><?php echo esc_html( $phone ); ?></span>
					</a>
				</div>
			</div>

			<div class="footer__grid">
				<div class="footer__brand">
					<a class="footer__logo-tile" href="<?php echo esc_url( $top_href ); ?>" aria-label="<?php esc_attr_e( 'Back to top', 'denson-construction' ); ?>">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( dcs_opt( 'company_short' ) . ' ' . __( 'logo', 'denson-construction' ) ); ?>" width="260" height="260" loading="lazy">
					</a>
					<p class="footer__company"><?php echo esc_html( dcs_opt( 'company_short' ) ); ?></p>
					<p class="footer__tagline"><?php echo esc_html( dcs_opt( 'tagline' ) ); ?></p>
					<p class="footer__about"><?php echo esc_html( dcs_opt( 'footer_about' ) ); ?></p>

					<?php if ( ! empty( $socials ) ) : ?>
						<div class="footer__socials" aria-label="<?php esc_attr_e( 'Social profiles', 'denson-construction' ); ?>">
							<?php foreach ( $socials as $soc ) : ?>
								<a class="footer__social-pill" href="<?php echo esc_url( $soc['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $soc['label'] ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<nav class="footer__col" aria-label="<?php esc_attr_e( 'Explore', 'denson-construction' ); ?>">
					<h4><?php esc_html_e( 'Explore', 'denson-construction' ); ?></h4>
					<?php
					if ( has_nav_menu( 'footer_explore' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_explore',
								'container'      => false,
								'depth'          => 1,
							)
						);
					} else {
						dcs_footer_explore_fallback();
					}
					?>
				</nav>

				<nav class="footer__col" aria-label="<?php esc_attr_e( 'Services', 'denson-construction' ); ?>">
					<h4><?php esc_html_e( 'Services', 'denson-construction' ); ?></h4>
					<?php
					if ( has_nav_menu( 'footer_services' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_services',
								'container'      => false,
								'depth'          => 1,
							)
						);
					} else {
						dcs_footer_services_fallback();
					}
					?>
				</nav>

				<div class="footer__col footer__col--contact">
					<h4><?php esc_html_e( 'Get in touch', 'denson-construction' ); ?></h4>
					<address>
						<div class="footer__contact-row">
							<a class="footer__phone-link" href="<?php echo esc_url( dcs_phone_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
							<a class="footer__sms-tag" href="<?php echo esc_url( dcs_sms_href( $phone ) ); ?>"><?php esc_html_e( 'SMS', 'denson-construction' ); ?></a>
						</div>
						<a href="mailto:<?php echo esc_attr( $email_info ); ?>"><?php echo esc_html( $email_info ); ?></a>
						<a href="mailto:<?php echo esc_attr( $email_est ); ?>"><?php echo esc_html( $email_est ); ?></a>
						<span class="footer__address">
							<?php echo esc_html( dcs_opt( 'address_line1' ) ); ?><br>
							<?php if ( dcs_opt( 'address_line2' ) ) : ?>
								<?php echo esc_html( dcs_opt( 'address_line2' ) ); ?><br>
							<?php endif; ?>
							<?php echo esc_html( trim( dcs_opt( 'address_city' ) . ', ' . dcs_opt( 'address_state' ) . ' ' . dcs_opt( 'address_zip' ) ) ); ?>
						</span>
						<?php if ( dcs_opt( 'address_note' ) ) : ?>
							<span class="footer__note"><?php echo esc_html( dcs_opt( 'address_note' ) ); ?></span>
						<?php endif; ?>
						<a class="footer__pdf-link" href="<?php echo esc_url( dcs_capability_pdf_url() ); ?>" target="_blank" rel="noopener">
							<?php esc_html_e( 'Capability statement (PDF)', 'denson-construction' ); ?> &darr;
						</a>
					</address>
				</div>
			</div>

			<div class="footer__bottom">
				<div class="footer__legal">
					<span>
						&copy; <?php echo esc_html( $start_year ? $start_year : '2010' ); ?>&ndash;<span id="footerYear"><?php echo esc_html( $cur_year ); ?></span>
						<?php echo esc_html( dcs_opt( 'company_legal' ) ); ?>
					</span>
					<span class="footer__sep" aria-hidden="true">&middot;</span>
					<span><?php echo esc_html( dcs_opt( 'license_full' ) ); ?></span>
					<span class="footer__sep" aria-hidden="true">&middot;</span>
					<span><?php echo esc_html( dcs_opt( 'footer_credit' ) ); ?></span>
				</div>
				<a class="footer__top-btn" href="<?php echo esc_url( $top_href ); ?>" aria-label="<?php esc_attr_e( 'Back to top', 'denson-construction' ); ?>">
					<span><?php esc_html_e( 'Back to top', 'denson-construction' ); ?></span>
					<svg width="13" height="13" aria-hidden="true"><use href="#i-arrow-up"/></svg>
				</a>
			</div>
		</div>
	</footer>

	<?php get_template_part( 'template-parts/modals' ); ?>

	<?php wp_footer(); ?>
</body>
</html>
