<?php
/** Team profile page: Nason Buchanan. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$team_upload_base = trailingslashit( wp_upload_dir()['baseurl'] );
$team_member = array(
	'name'      => 'Nason Buchanan',
	'role'      => 'Youth Empowerment Leader',
	'image'     => $team_upload_base . '2026/04/Nason-Buchanan.png',
	'biography' => array(
		'Nason has received community awards from the NAACP Youth Council and the Los Angeles Unsung Heroes in recognition for his dedication to empowering communities. With 10 years of experience working in the Los Angeles Mayor’s Office and co-leading the My Brother’s Keeper national initiative, Buchanan has developed alliances on both local and national levels.',
		'Committed to helping others, Nason Buchanan strives to inspire and strengthen communities by working with and developing youth, mentoring young men, and promoting proactive peacekeeping efforts in South Los Angeles neighborhoods. For nearly 10 years, Buchanan has worked with the Los Angeles Mayor’s Office. Throughout the past 15 years, he has been involved in various nonprofit organizations throughout Los Angeles in a variety of different capacities. Through this work he provides community relations services, mentorship, gang prevention, juvenile delinquency prevention, reentry services, and youth and family development services to the Los Angeles communities while promoting resilience and empowering families. Nason is the founder of DMTL nonprofit organization, whose initials stand for his beloved family members that he lost to a violent crime. He is also on the Board of Directors for Brother II Brother mentoring organization and a member of Kappa Alpha Psi Fraternity Incorporated.',
	),
);
get_header();
require get_template_directory() . '/template-parts/team-member-profile.php';
get_footer();
