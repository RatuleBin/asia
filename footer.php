<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="lc-site-footer">
  <div class="lc-footer-inner">
    <div class="lc-footer-brand">
      <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="LakeCare home">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/lakecare-footer-logo.png')); ?>" width="381" height="546" alt="LakeCare" loading="lazy">
      </a>
      <p class="lc-footer-tagline">Rooted in healing, built for growth.</p>
    </div>
    <div class="lc-footer-column">
      <h2>Explore</h2>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnerships</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us</a></li>
      </ul>
    </div>
    <div class="lc-footer-column">
      <h2>Socials:</h2>
      <ul>
        <li><a href="https://www.linkedin.com/in/lakecareerconsulting-lcc-0474a91b4/" target="_blank" rel="noopener noreferrer">LinkedIn <span class="lc-external-arrow" aria-hidden="true">↗</span></a></li>
      </ul>
    </div>
    <div class="lc-footer-column lc-footer-contact">
      <h2>Contact</h2>
      <p><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us</a></p>
      <address>Los Angeles, California</address>
      <p><a href="tel:+17249132207">+1 (724) 913-2207</a></p>
      <p><a href="mailto:info@lakecare.com">info@lakecare.com</a></p>
    </div>
  </div>
  <div class="lc-footer-bottom">
    <p>Copyright &copy; 2026 LakeCare</p>
    <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
