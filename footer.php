<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="lc-site-footer">
  <div class="lc-footer-inner">
    <div class="lc-footer-brand">
      <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="LakeCare home"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/lakecare-footer-logo.png')); ?>" width="381" height="546" alt="LakeCare" loading="lazy"></a>
      <p class="lc-footer-tagline">Rooted in healing, built for growth.</p>
    </div>
    <div class="lc-footer-column"><h2>Explore LakeCare</h2><ul>
      <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a></li>
      <li><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">CareFirst Academy</a></li>
      <li><a href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">CARE Advocacy</a></li>
      <li><a href="<?php echo esc_url(home_url('/care-next/')); ?>">CARE Next</a></li>
      <li><a href="<?php echo esc_url(home_url('/care-media/')); ?>">CARE Media</a></li>
      <li><a href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnerships</a></li>
    </ul></div>
    <div class="lc-footer-column"><h2>Contact</h2><ul><li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Send an inquiry</a></li><li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a></li></ul></div>
  </div>
  <div class="lc-footer-bottom"><p>Copyright &copy; <?php echo esc_html(wp_date('Y')); ?> LakeCare</p></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
