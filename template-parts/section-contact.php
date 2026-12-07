<?php
/**
 * 09 / Contact & Blueprint Quote Form section.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone         = dcs_opt( 'phone_display' );
$estimates     = dcs_opt( 'email_estimates' );
$project_types = dcs_split_lines( dcs_opt( 'form_project_types' ) );
?>
<!-- ================= 09 / CONTACT ================= -->
<section class="section section--warm" id="contact" aria-labelledby="contactTitle">
	<div class="container contact">
		<div class="contact__intro reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'contact_eyebrow' ) ); ?></p>
			<h2 class="h2" id="contactTitle">
				<?php echo esc_html( dcs_opt( 'contact_title_line1' ) ); ?><br><?php echo esc_html( dcs_opt( 'contact_title_line2' ) ); ?>
			</h2>
			<p><?php echo esc_html( dcs_opt( 'contact_lede' ) ); ?></p>
			<p class="contact__promise"><?php echo esc_html( dcs_opt( 'contact_promise' ) ); ?></p>
			<ol class="contact__points">
				<li><span>01</span> <?php echo esc_html( dcs_opt( 'contact_point_1' ) ); ?></li>
				<li><span>02</span> <?php echo esc_html( dcs_opt( 'contact_point_2' ) ); ?></li>
				<li><span>03</span> <?php echo esc_html( dcs_opt( 'contact_point_3' ) ); ?></li>
			</ol>
			<div class="contact__direct">
				<p class="contact__direct-label"><?php echo esc_html( dcs_opt( 'contact_direct_label' ) ); ?></p>
				<div class="contact__phone-row">
					<a class="contact__phone" href="<?php echo esc_url( dcs_phone_href( $phone ) ); ?>">
						<?php echo esc_html( $phone ); ?>
					</a>
					<a class="contact__sms-pill" href="<?php echo esc_url( dcs_sms_href( $phone ) ); ?>">
						<svg width="14" height="14" aria-hidden="true"><use href="#i-sms"/></svg>
						<span><?php echo esc_html( dcs_opt( 'contact_text_label' ) ); ?></span>
					</a>
				</div>
				<a class="contact__email" href="mailto:<?php echo esc_attr( $estimates ); ?>">
					<?php echo esc_html( $estimates ); ?>
				</a>
				<p class="booking-note"><?php esc_html_e( 'Walkthroughs and consultations are paid appointments. Review current pricing, access requirements and cancellation terms on Square before booking.', 'denson-construction' ); ?></p>
				<p class="contact__area"><?php echo esc_html( dcs_opt( 'area_served' ) ); ?> &middot; <?php esc_html_e( 'Downtown Detroit office (by appointment)', 'denson-construction' ); ?></p>
				<a class="link-arrow" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
					<?php echo esc_html( dcs_opt( 'contact_book_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
				</a>
			</div>
		</div>

		<div class="quote-card quote-card--elevated reveal" style="--reveal-delay: 80ms;">
			<noscript>
				<style>#quoteForm{display:none}</style>
				<h3><?php esc_html_e( 'Let’s discuss your project', 'denson-construction' ); ?></h3>
				<p><?php esc_html_e( 'The upload form needs JavaScript. You can still send project details and files directly by email, or call our team.', 'denson-construction' ); ?></p>
				<a class="btn btn--primary" href="mailto:<?php echo esc_attr( $estimates ); ?>"><?php esc_html_e( 'Email your project details', 'denson-construction' ); ?></a>
			</noscript>
			<form id="quoteForm" method="post" enctype="multipart/form-data" novalidate>
				<div class="quote-card__head">
					<h3 class="quote-card__title"><?php echo esc_html( dcs_opt( 'form_title' ) ); ?></h3>
					<span class="quote-card__badge">
						<svg width="13" height="13" aria-hidden="true"><use href="#i-clock"/></svg>
						<span><?php esc_html_e( '1-day reply', 'denson-construction' ); ?></span>
					</span>
				</div>
				<p class="quote-card__guidance"><?php esc_html_e( 'Start with what you have: a property address, a few photos, or a full set of drawings. Files are optional.', 'denson-construction' ); ?></p>
				<div class="hp-field" aria-hidden="true">
					<label for="q-website"><?php esc_html_e( 'Website', 'denson-construction' ); ?></label>
					<input id="q-website" name="website" type="text" tabindex="-1" autocomplete="off">
				</div>

				<div class="form-grid">
					<div class="field">
						<label for="q-name"><?php esc_html_e( 'Your name *', 'denson-construction' ); ?></label>
						<input id="q-name" name="name" type="text" placeholder="<?php esc_attr_e( 'Full name', 'denson-construction' ); ?>" autocomplete="name" required>
						<span class="field__error"><?php esc_html_e( 'Please enter your name.', 'denson-construction' ); ?></span>
					</div>
					<div class="field">
						<label for="q-company"><?php esc_html_e( 'Company or agency', 'denson-construction' ); ?></label>
						<input id="q-company" name="company" type="text" placeholder="<?php esc_attr_e( 'Optional', 'denson-construction' ); ?>" autocomplete="organization">
					</div>

					<div class="field">
						<label for="q-email"><?php esc_html_e( 'Email *', 'denson-construction' ); ?></label>
						<input id="q-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
						<span class="field__error"><?php esc_html_e( 'Please enter a valid email address.', 'denson-construction' ); ?></span>
					</div>
					<div class="field">
						<label for="q-phone"><?php esc_html_e( 'Phone *', 'denson-construction' ); ?></label>
						<input id="q-phone" name="phone" type="tel" placeholder="(313) 000-0000" autocomplete="tel" required>
						<span class="field__error"><?php esc_html_e( 'Please enter your phone number.', 'denson-construction' ); ?></span>
					</div>

					<div class="field field--full">
						<label for="q-type"><?php esc_html_e( 'Project type', 'denson-construction' ); ?></label>
						<select id="q-type" name="type">
							<option value="" selected disabled><?php esc_html_e( 'Select your project type', 'denson-construction' ); ?></option>
							<?php foreach ( $project_types as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="field field--full">
						<label for="q-address"><?php esc_html_e( 'Property address or ZIP', 'denson-construction' ); ?></label>
						<input id="q-address" name="address" type="text" placeholder="<?php esc_attr_e( 'Where will we be working?', 'denson-construction' ); ?>" autocomplete="street-address">
					</div>

					<label class="dropzone" id="dropzone" for="q-files">
						<input id="q-files" name="blueprints" type="file" multiple accept=".pdf,.dwg,.dxf,.jpg,.jpeg,.png,.heic">
						<span class="dropzone__icon-wrap" aria-hidden="true">
							<svg class="dropzone__icon" width="20" height="20"><use href="#i-upload"/></svg>
						</span>
						<span class="dropzone__title">
							<?php
							echo wp_kses(
								__( 'Drop your blueprints here, or <u>browse</u>', 'denson-construction' ),
								array( 'u' => array() )
							);
							?>
						</span>
						<span class="dropzone__hint"><?php esc_html_e( 'PDF, DWG, JPG or PNG · Up to 25 MB each', 'denson-construction' ); ?></span>
					</label>
					<ul class="file-list" id="fileList" aria-live="polite"></ul>

					<div class="field field--full">
						<label for="q-message"><?php esc_html_e( 'Scope, budget or deadline', 'denson-construction' ); ?></label>
						<textarea id="q-message" name="message" rows="1" placeholder="<?php esc_attr_e( 'A few details about your project...', 'denson-construction' ); ?>"></textarea>
					</div>

					<div class="form-alert" id="formAlert" role="alert" hidden></div>

					<button class="btn btn--primary btn--submit" id="quoteSubmit" type="submit">
						<span><?php echo esc_html( dcs_opt( 'form_submit_label' ) ); ?></span> <span class="arrow" aria-hidden="true">&#8599;</span>
					</button>
					<p class="quote-card__note"><?php echo esc_html( dcs_opt( 'form_note' ) ); ?></p>
				</div>
			</form>
		</div>
	</div>
</section>
