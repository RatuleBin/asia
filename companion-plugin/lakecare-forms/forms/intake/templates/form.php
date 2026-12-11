<?php
/**
 * Intake form markup. Variable: $opt (option lists from LakeCare_Intake_Form::options()).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Radio / checkbox chip. */
$care_choice = function ( $type, $name, $value, $required = false, $label = '' ) {
	$label = '' === $label ? $value : $label;
	printf(
		'<label class="care-choice"><input type="%1$s" name="%2$s" value="%3$s"%4$s><span>%5$s</span></label>',
		esc_attr( $type ),
		esc_attr( $name ),
		esc_attr( $value ),
		$required ? ' required' : '',
		esc_html( $label )
	);
};
?>
<div id="care-intake-form">
  <div class="care-shell">
    <div class="care-form-panel">
      <div class="care-form-heading">
        <h3>Care Advocacy Intake Form</h3>
        <p>For churches, faith-based organizations and faith non-profits. Fields marked with <span class="care-required">*</span> are required.</p>
      </div>

      <form id="careIntakeForm" novalidate enctype="multipart/form-data">
        <input type="hidden" name="lcf_nonce" value="<?php echo esc_attr( $form_nonce ); ?>">
        <div class="care-hp-field" aria-hidden="true">
          <label for="care_if_website_hp">Leave this field empty</label>
          <input type="text" name="website_hp" id="care_if_website_hp" tabindex="-1" autocomplete="off">
        </div>

        <!-- 1. Organization -->
        <fieldset class="care-section">
          <legend><span class="care-step">1</span> Your organization</legend>
          <div class="care-form-grid">
            <div class="care-form-group full-width">
              <label for="care_if_org" class="care-form-label">Organization name <span class="care-required">*</span></label>
              <input type="text" id="care_if_org" name="organization_name" class="care-control" placeholder="Name of your church or organization" autocomplete="organization" required>
            </div>

            <div class="care-form-group full-width" data-group>
              <span class="care-form-label">Organization type <span class="care-required">*</span></span>
              <div class="care-choices">
                <?php foreach ( $opt['organization_type'] as $v ) { $care_choice( 'radio', 'organization_type', $v, true ); } ?>
              </div>
            </div>

            <div class="care-form-group full-width" data-group>
              <span class="care-form-label">Ministry / group type <span class="care-required">*</span></span>
              <div class="care-choices">
                <?php foreach ( $opt['ministry_type'] as $v ) { $care_choice( 'radio', 'ministry_type', $v, true ); } ?>
              </div>
              <input type="text" name="ministry_other" id="care_if_ministry_other" class="care-control care-reveal" placeholder="Please specify your ministry or group type" hidden>
            </div>

            <div class="care-form-group full-width" data-group>
              <span class="care-form-label">Audience focus <span class="care-optional">Optional</span></span>
              <div class="care-choices">
                <?php foreach ( $opt['audience_focus'] as $v ) { $care_choice( 'radio', 'audience_focus', $v ); } ?>
              </div>
            </div>
          </div>
        </fieldset>

        <!-- 2. Contact -->
        <fieldset class="care-section">
          <legend><span class="care-step">2</span> Primary contact</legend>
          <div class="care-form-grid">
            <div class="care-form-group">
              <label for="care_if_contact" class="care-form-label">Full name <span class="care-required">*</span></label>
              <input type="text" id="care_if_contact" name="contact_name" class="care-control" placeholder="Primary contact’s full name" autocomplete="name" required>
            </div>
            <div class="care-form-group">
              <label for="care_if_title" class="care-form-label">Title / role <span class="care-optional">Optional</span></label>
              <input type="text" id="care_if_title" name="contact_title" class="care-control" placeholder="e.g. Pastor, Youth Director" autocomplete="organization-title">
            </div>
            <div class="care-form-group">
              <label for="care_if_email" class="care-form-label">Email address <span class="care-required">*</span></label>
              <input type="email" id="care_if_email" name="email_address" class="care-control" placeholder="you@example.com" autocomplete="email" required>
            </div>
            <div class="care-form-group">
              <label for="care_if_phone" class="care-form-label">Phone number <span class="care-optional">Optional</span></label>
              <input type="tel" id="care_if_phone" name="phone_number" class="care-control" placeholder="Your phone number" autocomplete="tel">
            </div>
          </div>
        </fieldset>

        <!-- 3. Programs -->
        <fieldset class="care-section">
          <legend><span class="care-step">3</span> Programs &amp; services</legend>
          <p class="care-section-note">Select everything you are interested in.</p>
          <div class="care-form-grid">

            <div class="care-form-group full-width">
              <span class="care-form-label">Core inner healing program</span>
              <div class="care-choices">
                <?php $care_choice( 'checkbox', 'core_program', '1', false, 'The Matters of the Heart' ); ?>
              </div>
              <div class="care-subpanel" id="care_if_matters_panel" hidden>
                <span class="care-form-label">How would you like to experience the course? <span class="care-required">*</span></span>
                <div class="care-cards" data-group>
                  <?php foreach ( $opt['matters_format'] as $title => $desc ) : ?>
                    <label class="care-card">
                      <input type="radio" name="matters_format" value="<?php echo esc_attr( $title ); ?>">
                      <span><strong><?php echo esc_html( $title ); ?></strong><em><?php echo esc_html( $desc ); ?></em></span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <div class="care-form-group full-width">
              <span class="care-form-label">Youth programs (CARE Next)</span>
              <div class="care-choices">
                <?php $care_choice( 'checkbox', 'care_next', '1', false, 'CARE Next Youth' ); ?>
              </div>
              <div class="care-subpanel" id="care_if_next_panel" hidden>
                <span class="care-form-label">Workshop focus areas</span>
                <div class="care-choices">
                  <?php foreach ( $opt['care_next_focus'] as $v ) { $care_choice( 'checkbox', 'care_next_focus[]', $v ); } ?>
                </div>
              </div>
            </div>

            <div class="care-form-group full-width">
              <span class="care-form-label">Speaking engagement <span class="care-optional">Preferred audience</span></span>
              <div class="care-choices">
                <?php foreach ( $opt['speaking_audience'] as $v ) { $care_choice( 'checkbox', 'speaking_audience[]', $v ); } ?>
              </div>
            </div>

            <div class="care-form-group full-width">
              <span class="care-form-label">Add-on services</span>
              <div class="care-choices">
                <?php foreach ( $opt['addons'] as $v ) { $care_choice( 'checkbox', 'addons[]', $v ); } ?>
              </div>
            </div>

            <div class="care-form-group full-width">
              <span class="care-form-label">Spiritual authority &amp; freedom training (CARE Law School)</span>
              <div class="care-choices">
                <?php foreach ( $opt['law_courses'] as $v ) { $care_choice( 'checkbox', 'law_courses[]', $v ); } ?>
              </div>
            </div>
          </div>
        </fieldset>

        <!-- 4. Details -->
        <fieldset class="care-section">
          <legend><span class="care-step">4</span> Group details</legend>
          <div class="care-form-grid">
            <div class="care-form-group full-width" data-group>
              <span class="care-form-label">Group size <span class="care-required">*</span></span>
              <div class="care-choices">
                <?php foreach ( $opt['group_size'] as $v ) { $care_choice( 'radio', 'group_size', $v, true ); } ?>
              </div>
            </div>

            <div class="care-form-group full-width" data-group>
              <span class="care-form-label">Preferred format <span class="care-required">*</span></span>
              <div class="care-choices">
                <?php foreach ( $opt['preferred_format'] as $v ) { $care_choice( 'radio', 'preferred_format', $v, true ); } ?>
              </div>
            </div>

            <div class="care-form-group full-width" data-group>
              <span class="care-form-label">Preferred start <span class="care-required">*</span></span>
              <div class="care-choices">
                <?php foreach ( $opt['start_timing'] as $v ) { $care_choice( 'radio', 'start_timing', $v, true ); } ?>
              </div>
            </div>

            <div class="care-form-group">
              <label for="care_if_start_date" class="care-form-label">Target start date <span class="care-optional">Optional</span></label>
              <input type="date" id="care_if_start_date" name="start_date" class="care-control">
            </div>
          </div>
        </fieldset>

        <!-- 5. Needs -->
        <fieldset class="care-section">
          <legend><span class="care-step">5</span> Needs &amp; goals</legend>
          <div class="care-form-grid">
            <div class="care-form-group full-width">
              <span class="care-form-label">Organization needs &amp; goals</span>
              <div class="care-choices">
                <?php foreach ( $opt['needs'] as $v ) { $care_choice( 'checkbox', 'needs[]', $v ); } ?>
              </div>
              <input type="text" name="needs_other" id="care_if_needs_other" class="care-control care-reveal" placeholder="Please tell us more" hidden>
            </div>

            <div class="care-form-group full-width">
              <label for="care_if_notes" class="care-form-label">Additional notes <span class="care-optional">Optional</span></label>
              <textarea id="care_if_notes" name="notes" class="care-control" placeholder="Anything else we should know about your organization or goals..."></textarea>
            </div>
          </div>
        </fieldset>

        <!-- 6. Signature -->
        <fieldset class="care-section">
          <legend><span class="care-step">6</span> Signature</legend>
          <div class="care-form-grid">
            <div class="care-form-group">
              <label for="care_if_signature" class="care-form-label">Upload your signature <span class="care-required">*</span></label>
              <label class="care-upload" for="care_if_signature">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                <span class="care-upload-text" data-default="Choose a file (JPG, PNG or PDF, max 5 MB)">Choose a file (JPG, PNG or PDF, max 5 MB)</span>
              </label>
              <input type="file" id="care_if_signature" name="signature" class="care-file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required>
            </div>
            <div class="care-form-group">
              <label for="care_if_sig_date" class="care-form-label">Date <span class="care-required">*</span></label>
              <input type="date" id="care_if_sig_date" name="signature_date" class="care-control" required>
            </div>
          </div>
        </fieldset>

        <div class="care-submit-wrap">
          <button type="submit" id="careIntakeSubmit" class="care-submit">
            <span>Submit intake form</span>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
          <p class="care-form-footnote">Your responses and signature are sent to LakeCare and may be saved in the site's WordPress database and uploads. Avoid including sensitive medical, crisis, or payment information. See our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</p>
        </div>
        <div id="careIntakeStatus" class="care-form-status" role="status" aria-live="polite"></div>
      </form>
    </div>
  </div>
</div>
