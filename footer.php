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
        <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a></li>
        <li><a href="<?php echo esc_url(home_url('/about-lakecare/')); ?>">About LakeCare</a></li>
        <li><a href="<?php echo esc_url(home_url('/our-team/')); ?>">Our Team</a></li>
        <li><a href="<?php echo esc_url(home_url('/partnership/')); ?>">Partnerships</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us</a></li>
      </ul>
    </div>
    <div class="lc-footer-column">
      <h2>Socials</h2>
      <ul>
        <li><a class="lc-social-link" href="https://www.linkedin.com/in/lakecareerconsulting-lcc-0474a91b4/" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.35V9h3.414v1.561h.049c.476-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.123 2.062 2.062 0 0 1 0 4.123zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg><span>LinkedIn</span></a></li>
      </ul>
    </div>
    <div class="lc-footer-column lc-footer-contact">
      <h2>Contact Us</h2>
      <address>
        <span class="lc-contact-detail"><span class="lc-contact-label">Location</span><span>Los Angeles, California</span></span>
        <a class="lc-contact-detail" href="tel:+17249132207"><span class="lc-contact-label">Phone</span><span>+1 (724) 913-2207</span></a>
        <a class="lc-contact-detail" href="mailto:info@lakecare.com"><span class="lc-contact-label">Email</span><span>info@lakecare.com</span></a>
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
