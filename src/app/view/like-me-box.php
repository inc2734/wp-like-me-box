<?php
/**
 * @package inc2734/wp-like-me-box
 * @author inc2734
 * @license GPL-2.0+
 */

$facebook_page_name = apply_filters( 'inc2734_wp_like_me_box_facebook_page_name', $facebook_page_name );
$facebook_page_name = is_string( $facebook_page_name ) ? ltrim( trim( $facebook_page_name ), '/' ) : '';
if ( '' === $facebook_page_name ) {
	return;
}

$facebook_page_url = 'https://www.facebook.com/' . $facebook_page_name;

$thumbnail_id = get_post_thumbnail_id();
$thumbnail    = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'large' ) : '';
$thumbnail    = apply_filters( 'inc2734_wp_like_me_box_thumbnail', $thumbnail );
$thumbnail    = is_string( $thumbnail ) ? esc_url_raw( $thumbnail ) : '';
// Preserve URL entities as literal URL characters when the browser parses the style attribute.
$thumbnail_style = 'background-image: url("' . str_replace( '&', '&amp;', $thumbnail ) . '");';
?>
<div class="wp-like-me-box">
	<div
		class="wp-like-me-box__figure"
		<?php if ( '' !== $thumbnail ) : ?>
			style="<?php echo esc_attr( $thumbnail_style ); ?>"
		<?php endif; ?>
	></div>
	<div class="wp-like-me-box__body">
		<h3 class="wp-like-me-box__title">
			<?php esc_html_e( 'If you like this article,', 'inc2734-wp-like-me-box' ); ?>
		</h3>

		<div class="wp-like-me-box__like">
			<a class="wp-like-me-box__link" href="<?php echo esc_url( $facebook_page_url ); ?>">
				<?php esc_html_e( 'Visit our Facebook Page', 'inc2734-wp-like-me-box' ); ?>
			</a>
		</div>

		<div class="wp-like-me-box__lead">
			<?php esc_html_e( 'Get the latest updates on Facebook.', 'inc2734-wp-like-me-box' ); ?>
		</div>
	</div>
</div>
