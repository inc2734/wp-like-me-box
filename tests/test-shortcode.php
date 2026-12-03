<?php

class Shortcode_Test extends WP_UnitTestCase {

	public function set_up() {
		parent::set_up();
		new Inc2734\WP_Like_Me_Box\Bootstrap();
	}

	public function test_multiple_shortcodes_return_markup_in_place() {
		$content = 'Before [wp_like_me_box facebook_page_name="example"] Middle [wp_like_me_box facebook_page_name="second"] After';

		ob_start();
		try {
			$html   = do_shortcode( $content );
			$output = ob_get_contents();
		} finally {
			ob_end_clean();
		}

		$this->assertSame( '', $output );
		$this->assertSame( 2, substr_count( $html, 'class="wp-like-me-box"' ) );
		$this->assertMatchesRegularExpression( '/\ABefore.*class="wp-like-me-box".*Middle.*class="wp-like-me-box".*After\z/s', $html );
	}

	public function test_rest_post_rendering_does_not_print_html() {
		$post_id = self::factory()->post->create(
			array(
				'post_content' => 'Before [wp_like_me_box facebook_page_name="example"] After',
			)
		);
		$request = new WP_REST_Request( 'GET', '/wp/v2/posts/' . $post_id );
		$request->set_param( '_fields', 'content.rendered' );

		ob_start();
		try {
			$response = rest_do_request( $request );
			$output   = ob_get_contents();
		} finally {
			ob_end_clean();
		}

		$this->assertSame( '', $output );
		$this->assertSame( 200, $response->get_status() );
		$this->assertMatchesRegularExpression( '/Before.*class="wp-like-me-box".*After/s', $response->get_data()['content']['rendered'] );
	}
}
