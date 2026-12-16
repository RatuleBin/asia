<?php
/** Helpful not-found page for visitors who follow an outdated or mistyped link. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content" class="lakecare-page lc-not-found">
	<section class="lc-not-found-card" aria-labelledby="lc-not-found-title">
		<p class="lc-not-found-code" aria-hidden="true">404</p>
		<span class="lc-not-found-eyebrow">Page not found</span>
		<h1 id="lc-not-found-title">We couldn’t find that page.</h1>
		<p class="lc-not-found-intro">The link may be outdated, or the address may have been entered incorrectly. Search the site or use one of these helpful links to continue.</p>
		<form class="lc-not-found-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label for="lc-not-found-query">Search LakeCare</label>
			<div class="lc-not-found-search-row">
				<input id="lc-not-found-query" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="What are you looking for?">
				<button class="lc-not-found-submit" type="submit">Search</button>
			</div>
		</form>
		<nav class="lc-not-found-links" aria-label="Helpful pages">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to the homepage</a>
			<a href="<?php echo esc_url( home_url( '/carefirst-academy/' ) ); ?>">CareFirst Academy</a>
			<a href="<?php echo esc_url( home_url( '/care-next/' ) ); ?>">CARE Next</a>
			<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact LakeCare</a>
		</nav>
	</section>
</main>
<?php get_footer(); ?>
