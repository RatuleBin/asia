<?php
/** Team profile page: Kewa Lake. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$team_upload_base = trailingslashit( wp_upload_dir()['baseurl'] );
$team_member = array(
	'name'      => 'Kewa Lake',
	'role'      => 'Founder | Community Program Developer',
	'image'     => $team_upload_base . '2026/05/Kewa.png',
	'biography' => array(
		'Kewa Lake is a Columbia, South Carolina native who proudly carries her Southern roots and extends that spirit of hospitality into every space she serves. She earned her Bachelor’s degree in Communications from Fayetteville State University and brings over 15 years of experience in consulting, facilitation, and professional development.',
		'Previously, Lake served as a Staffing Consultant with ActOne Group (AppleOne), where she functioned as a Career Advisor, HR Recruiter, Business Development Consultant, and Trainer. Her commitment to excellence and service led to consistent recognition for customer satisfaction and results. She was also a top Sales Associate with the National Basketball Association, working in Sales and Community Relations for the Los Angeles Clippers. Lake has spoken at universities including Loyola Marymount University and Cal State Long Beach, addressing topics such as the transition from college to the workforce, leadership development, and inclusion. She has also participated in numerous panels on diversity and inclusion, including advocacy for individuals with disabilities in the workplace. Lake has a strong commitment to serving underserved communities, including at risk youth (middle school and high school aged students), incarcerated and formerly incarcerated individuals, and college bound students. She has volunteered with organizations such as JVS West LA WorkSource, OneStop Inglewood, and the Inglewood Teen Center, where she facilitated interview workshops, résumé building, career advising, and workforce readiness training.',
		'Beyond her professional work, Lake has been deeply rooted in faith and ministry since 2015. Over the past three years, she has worked in inner healing and deliverance, supporting individuals through emotional, spiritual, and personal restoration. She was a part of the Sozo Inner Healing and Deliverance Ministry and has received training in prophetic ministry. She currently serves on the prophetic prayer team and is trained in physical healing through Pasadena International Prayer House and also a part of Prison Ministry at Palm Lane Church of Christ. Additionally, she has received training and certification in inner healing through Restored Freedom School of Ministry, led by President Nelson L. Schuman. Her ministry work is biblically grounded and focused on helping individuals experience wholeness, freedom, and sustainable transformation.',
	),
);
get_header();
require get_template_directory() . '/template-parts/team-member-profile.php';
get_footer();
