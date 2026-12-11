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
      <h2>Socials</h2>
      <ul>
        <li><a class="lc-social-link" href="https://www.linkedin.com/in/lakecareerconsulting-lcc-0474a91b4/" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3.5A1.75 1.75 0 1 1 5 7a1.75 1.75 0 0 1 0-3.5ZM3.6 9h2.8v11H3.6zM9 9h2.7v1.5h.04A3 3 0 0 1 14.5 8.8c2.9 0 3.5 1.9 3.5 4.3V20h-2.8v-6.1c0-1.45-.03-3.3-2-3.3-2 0-2.3 1.55-2.3 3.2V20H8.1V9Z"></path></svg>LinkedIn</a></li>
      </ul>
    </div>
    <div class="lc-footer-column lc-footer-contact">
      <h2>Contact Us</h2>
      <address>
        <span class="lc-contact-detail"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="2.5"></circle></svg><span>Los Angeles, California</span></span>
        <a class="lc-contact-detail" href="tel:+17249132207"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 19a19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 8.9a16 16 0 0 0 6 6l1.2-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.8 2.1Z"></path></svg><span>+1 (724) 913-2207</span></a>
        <a class="lc-contact-detail" href="mailto:info@lakecare.com"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg><span>info@lakecare.com</span></a>
      </address>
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
