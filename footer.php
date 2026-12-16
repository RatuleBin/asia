<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="lc-site-footer">
  <div class="lc-footer-inner">
    <div class="lc-footer-brand">
      <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="LakeCare home"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/lakecare-footer-logo.png')); ?>" width="381" height="546" alt="LakeCare" loading="lazy"></a>
      <p class="lc-footer-tagline">Rooted in healing, built for growth.</p>
    </div>
    <nav class="lc-footer-column" aria-label="About LakeCare"><h2>About LakeCare</h2><ul>
      <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a></li>
      <li><a href="<?php echo esc_url(home_url('/our-team/')); ?>">Our Team</a></li>
      <li><a href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnerships</a></li>
    </ul></nav>
    <nav class="lc-footer-column" aria-label="LakeCare divisions"><h2>Our Divisions</h2><ul>
      <li><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">CareFirst Academy</a></li>
      <li><a href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">CARE Advocacy</a></li>
      <li><a href="<?php echo esc_url(home_url('/care-next/')); ?>">CARE Next</a></li>
      <li><a href="<?php echo esc_url(home_url('/care-media/')); ?>">CARE Media</a></li>
    </ul></nav>
    <nav class="lc-footer-column" aria-label="Contact and policies"><h2>Connect</h2><ul>
      <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare</a></li>
      <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a></li>
    </ul></nav>
    <section class="lc-footer-contact" aria-labelledby="lc-footer-help-title">
      <h2 id="lc-footer-help-title">Looking for the right next step?</h2>
      <p>Tell us what you’re looking for and we’ll help direct your inquiry to the right LakeCare team.</p>
      <p class="lc-footer-action"><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact LakeCare <span aria-hidden="true">→</span></a></p>
      <p class="lc-footer-action lc-footer-action-secondary"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">Explore CareFirst Academy</a></p>
    </section>
  </div>
  <div class="lc-footer-bottom"><p>Copyright &copy; <?php echo esc_html(wp_date('Y')); ?> LakeCare</p></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
