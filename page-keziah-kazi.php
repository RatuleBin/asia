<?php
/** Team profile page: Keziah Kazi. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$team_upload_base = trailingslashit( wp_upload_dir()['baseurl'] );
$team_member = array(
	'name'      => 'Keziah Kazi',
	'role'      => 'Executive Assistant / Lead Content Writer',
	'image'     => $team_upload_base . '2026/04/Kezi.png',
	'biography' => array(
		'Keziah Kazi is a freelance executive assistant, operations manager, and content writer with over 6 years of experience supporting communication, content, scheduling, and operational systems. She supports business owners, executives, and teams across various industries, helping them stay organized and focused on growth and decision making.',
		'Drawn to mission driven work, Keziah is passionate about supporting individuals and organizations that are committed to purpose. Through her role, she sees herself as helping others operate effectively so they can fully walk in their calling. She is based in Nairobi, Kenya.',
	),
);
get_header();
require get_template_directory() . '/template-parts/team-member-profile.php';
get_footer();
