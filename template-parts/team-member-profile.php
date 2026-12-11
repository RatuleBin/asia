<?php
/** Shared layout for LakeCare team member profile pages. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $team_member ) || ! is_array( $team_member ) ) {
	return;
}
?>
<main id="main-content" class="lakecare-page lc-team-profile-page">
	<section class="lc-team-profile-hero" aria-labelledby="lc-team-profile-title">
		<div class="lc-team-profile-wrap">
			<nav class="lc-team-breadcrumbs" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/our-team/' ) ); ?>">Our Team</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( $team_member['name'] ); ?></span>
			</nav>
			<span class="lc-team-eyebrow">The people behind LakeCare</span>
			<h1 id="lc-team-profile-title"><?php echo esc_html( $team_member['name'] ); ?></h1>
			<p class="lc-team-profile-role"><?php echo esc_html( $team_member['role'] ); ?></p>
		</div>
	</section>

	<section class="lc-team-profile-section" aria-label="About <?php echo esc_attr( $team_member['name'] ); ?>">
		<div class="lc-team-profile-wrap lc-team-profile-grid">
			<figure class="lc-team-profile-portrait">
				<img src="<?php echo esc_url( $team_member['image'] ); ?>" alt="Portrait of <?php echo esc_attr( $team_member['name'] ); ?>" loading="lazy" decoding="async">
				<figcaption><?php echo esc_html( $team_member['name'] ); ?></figcaption>
			</figure>
			<div class="lc-team-profile-copy">
				<span class="lc-team-kicker">Our people</span>
				<h2>Care, experience, and purpose.</h2>
				<?php foreach ( $team_member['biography'] as $paragraph ) : ?>
					<p><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
				<a class="lc-team-profile-back" href="<?php echo esc_url( home_url( '/our-team/' ) ); ?>"><span aria-hidden="true">←</span> Back to Our Team</a>
			</div>
		</div>
	</section>

	<section class="lc-team-cta">
		<div class="lc-team-profile-wrap lc-team-cta-inner">
			<div><span class="lc-team-kicker">Work with LakeCare</span><h2>Let’s make room for growth.</h2><p>Connect with us about a program, partnership, or workshop.</p></div>
			<a class="lc-team-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact LakeCare <span aria-hidden="true">→</span></a>
		</div>
	</section>
</main>
