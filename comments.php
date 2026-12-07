<?php
/**
 * Minimal styled comments template for blog posts.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) || post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			printf(
				/* translators: %d: comment count */
				esc_html( _n( '%d Comment', '%d Comments', get_comments_number(), 'denson-construction' ) ),
				absint( get_comments_number() )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	if ( comments_open() ) {
		comment_form(
			array(
				'class_submit' => 'btn btn--primary',
			)
		);
	}
	?>
</section>
