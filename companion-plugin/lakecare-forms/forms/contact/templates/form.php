<?php
/**
 * Form markup. Variables: $types (value => label), $selected (default value).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="care-contact-form">
  <div class="care-shell">
    <div class="care-form-panel">
      <div class="care-form-heading">
        <h3>Let’s find the right LakeCare pathway</h3>
        <p>Tell us which program or kind of support you’re interested in. We’ll review your message and follow up about relevant next steps. Fields marked with <span class="care-required">*</span> are required.</p>
      </div>

      <form id="careCustomContactForm" novalidate>
        <input type="hidden" name="lcf_nonce" value="<?php echo esc_attr( $form_nonce ); ?>">
        <div class="care-hp-field" aria-hidden="true">
          <label for="website_hp">Leave this field empty</label>
          <input type="text" name="website_hp" id="website_hp" tabindex="-1" autocomplete="off">
        </div>

        <div class="care-form-grid">
          <div class="care-form-group">
            <label for="full_name" class="care-form-label">Full name <span class="care-required">*</span></label>
            <input type="text" id="full_name" name="full_name" class="care-control" placeholder="Your full name" autocomplete="name" required>
          </div>

          <div class="care-form-group">
            <label for="organization_name" class="care-form-label">Organization <span class="care-optional">Optional</span></label>
            <input type="text" id="organization_name" name="organization_name" class="care-control" placeholder="School, church, nonprofit, or organization" autocomplete="organization">
          </div>

          <div class="care-form-group">
            <label for="email_address" class="care-form-label">Email address <span class="care-required">*</span></label>
            <input type="email" id="email_address" name="email_address" class="care-control" placeholder="you@example.com" autocomplete="email" required>
          </div>

          <div class="care-form-group">
            <label for="phone_number" class="care-form-label">Phone number <span class="care-optional">Optional</span></label>
            <input type="tel" id="phone_number" name="phone_number" class="care-control" placeholder="Your phone number" autocomplete="tel">
          </div>

          <div class="care-form-group full-width">
            <label for="inquiry_type" class="care-form-label">What can we help with? <span class="care-required">*</span></label>
            <select id="inquiry_type" name="inquiry_type" class="care-control" required>
              <?php foreach ( $types as $value => $label ) : ?>
                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $selected, $value ); ?>><?php echo esc_html( $label ); ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="care-form-group">
            <label for="program_interest" class="care-form-label">Program or service <span class="care-optional">Optional</span></label>
            <select id="program_interest" name="program_interest" class="care-control">
              <option value="">Choose a LakeCare program</option>
              <option value="CareFirst Academy">CareFirst Academy</option>
              <option value="CARE Advocacy">CARE Advocacy</option>
              <option value="Matters of the Heart">Matters of the Heart</option>
              <option value="CARE Next">CARE Next</option>
              <option value="CARE Faith Youth">CARE Faith Youth</option>
              <option value="CARE Community Youth">CARE Community Youth</option>
              <option value="CARE Media">CARE Media</option>
              <option value="Organizational partnership">Organizational partnership</option>
              <option value="Organizational partnership and licensing">Organizational partnership and licensing</option>
              <option value="Workshop or training">Workshop or training</option>
              <option value="Not sure yet">I’m not sure yet</option>
            </select>
          </div>
          <div class="care-form-group">
            <label for="workshop_topic" class="care-form-label">Workshop topic <span class="care-optional">Optional</span></label>
            <input type="text" id="workshop_topic" name="workshop_topic" class="care-control" placeholder="Requested workshop">
          </div>
          <div class="care-form-group">
            <label for="estimated_participants" class="care-form-label">Estimated participants <span class="care-optional">Optional</span></label>
            <input type="text" id="estimated_participants" name="estimated_participants" class="care-control" placeholder="Approximate number or range">
          </div>
          <div class="care-form-group">
            <label for="preferred_timeline" class="care-form-label">Preferred timeline <span class="care-optional">Optional</span></label>
            <input type="text" id="preferred_timeline" name="preferred_timeline" class="care-control" placeholder="When you hope to begin">
          </div>
          <div class="care-form-group full-width">
            <label for="partnership_goals" class="care-form-label">Partnership goals <span class="care-optional">Optional</span></label>
            <textarea id="partnership_goals" name="partnership_goals" class="care-control" placeholder="What would you like this partnership to accomplish?"></textarea>
          </div>

          <div class="care-form-group full-width">
            <label for="message" class="care-form-label">Your message <span class="care-required">*</span></label>
            <textarea id="message" name="message" class="care-control" placeholder="Tell us about your organization and what you’re looking for..." required></textarea>
          </div>
        </div>

        <div class="care-submit-wrap">
          <button type="submit" id="careSubmitBtn" class="care-submit">
            <span>Send inquiry</span>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
          <p class="care-form-footnote">Please make sure your email address is correct so we can get back to you. Submissions are emailed to LakeCare and may be saved in the site's WordPress database. See our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>.</p>
        </div>
        <div id="careFormStatus" class="care-form-status" role="status" aria-live="polite"></div>
      </form>
    </div>
  </div>
</div>
