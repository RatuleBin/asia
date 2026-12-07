<?php
/**
 * Brand introduction and clear routes into Denson's three business pillars.
 * @package Denson_Construction
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="pathways section" aria-labelledby="pathwaysTitle">
	<div class="container">
		<div class="pathways__heading reveal">
			<p class="eyebrow"><?php esc_html_e( 'Rooted in Detroit. Built around you.', 'denson-construction' ); ?></p>
			<h2 id="pathwaysTitle"><?php esc_html_e( 'One builder.', 'denson-construction' ); ?> <span><?php esc_html_e( 'More possibility.', 'denson-construction' ); ?></span></h2>
			<p><?php esc_html_e( 'A home to transform. A portfolio to grow. The knowledge to take your next step. Start where you are.', 'denson-construction' ); ?></p>
		</div>
		<div class="pathways__grid">
			<a class="pathway reveal" href="<?php echo esc_url( dcs_anchor_url( 'services' ) ); ?>">
				<span class="pathway__top"><span class="eyebrow"><?php esc_html_e( '01 / Construction', 'denson-construction' ); ?></span><span class="arrow-circle" aria-hidden="true">&#8599;</span></span>
				<h3><?php esc_html_e( 'Build it.', 'denson-construction' ); ?></h3>
				<p><?php esc_html_e( 'Renovations, new construction and energy upgrades. One accountable partner, from scope to walkthrough.', 'denson-construction' ); ?></p>
				<span class="pathway__link"><?php esc_html_e( 'Find your service', 'denson-construction' ); ?> <span aria-hidden="true">&rarr;</span></span>
			</a>
			<a class="pathway pathway--ink reveal" href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>" data-project-type="Investor project" style="--reveal-delay:70ms">
				<span class="pathway__top"><span class="eyebrow"><?php esc_html_e( '02 / Investment projects', 'denson-construction' ); ?></span><span class="arrow-circle" aria-hidden="true">&#8599;</span></span>
				<h3><?php esc_html_e( 'Invest in it.', 'denson-construction' ); ?></h3>
				<p><?php esc_html_e( 'A local builder for your Detroit property. Rehab scopes, construction management and updates wherever you are.', 'denson-construction' ); ?></p>
				<span class="pathway__link"><?php esc_html_e( 'Discuss your property', 'denson-construction' ); ?> <span aria-hidden="true">&rarr;</span></span>
			</a>
			<a class="pathway pathway--pink reveal" href="<?php echo esc_url( dcs_anchor_url( 'invest-learn' ) ); ?>" style="--reveal-delay:140ms">
				<span class="pathway__top"><span class="eyebrow"><?php esc_html_e( '03 / Education & mentorship', 'denson-construction' ); ?></span><span class="arrow-circle" aria-hidden="true">&#8599;</span></span>
				<h3><?php esc_html_e( "Learn how it's done.", 'denson-construction' ); ?></h3>
				<p><?php esc_html_e( 'Learn from the Lady Contractor. Explore investor mentorship, Detroit Cashflow Blueprint and practical guides.', 'denson-construction' ); ?></p>
				<span class="pathway__link"><?php esc_html_e( 'Explore ways to learn', 'denson-construction' ); ?> <span aria-hidden="true">&rarr;</span></span>
			</a>
		</div>
		<div class="recognition" aria-label="<?php esc_attr_e( 'Featured in and recognized by', 'denson-construction' ); ?>">
			<span><?php esc_html_e( 'A Detroit story. A wider conversation.', 'denson-construction' ); ?></span>
			<a href="<?php echo esc_url( dcs_anchor_url( 'media' ) ); ?>" aria-label="<?php esc_attr_e( 'Explore press coverage and recognition', 'denson-construction' ); ?>">
				<img src="<?php echo esc_url( dcs_asset_url( 'assets/img/press-crains.png' ) ); ?>" alt="Crain’s Detroit Business" width="180" height="24" loading="lazy">
				<span>WDET <small>101.9 FM</small></span><span>NEIdeas <small>2018 winner</small></span>
			</a>
		</div>
	</div>
</section>
