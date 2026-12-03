<?php
/**
 * @package inc2734/wp-like-me-box
 * @author inc2734
 * @license GPL-2.0+
 */

namespace Inc2734\WP_Like_Me_Box;

class Bootstrap {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_shortcode( 'wp_like_me_box', array( $this, '_shortcode' ) );

		add_action( 'init', array( $this, '_init' ) );
		add_action( 'change_locale', array( $this, '_load_textdomain' ) );
		add_action( 'enqueue_block_assets', array( $this, '_enqueue_styles' ), 9 );
	}

	/**
	 * Load translations for the current request.
	 */
	public function _init() {
		$this->_load_textdomain( determine_locale() );
	}

	/**
	 * Load translations for the active locale.
	 *
	 * @param string $locale Locale to load.
	 */
	public function _load_textdomain( $locale ) {
		load_textdomain( 'inc2734-wp-like-me-box', __DIR__ . '/languages/' . $locale . '.mo', $locale );
	}

	/**
	 * Render shortcode.
	 *
	 * @param array|string $attributes Shortcode attributes.
	 * @return string Shortcode HTML.
	 */
	public function _shortcode( $attributes ) {
		$attributes = shortcode_atts(
			array(
				'facebook_page_name' => '',
			),
			$attributes
		);

		ob_start();
		try {
			$this->_render( 'like-me-box', $attributes );
			return ob_get_contents();
		} finally {
			ob_end_clean();
		}
	}

	/**
	 * Load view template.
	 *
	 * @param string $template_name Template name.
	 * @param array  $attributes    Attributes.
	 */
	protected function _render( $template_name, $attributes ) {
		$path = __DIR__ . '/app/view/' . $template_name . '.php';
		if ( ! file_exists( $path ) ) {
			return;
		}

		// @todo Using setter method
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
		extract( $attributes );
		include $path;
	}

	/**
	 * Enqueue styles.
	 */
	public function _enqueue_styles() {
		$path = __DIR__ . '/assets/css/wp-like-me-box.css';

		if ( ! is_file( $path ) ) {
			return;
		}

		/**
		 * Filters the public URL of the library stylesheet.
		 *
		 * @param string $src  Detected stylesheet URL, or an empty string if unresolved.
		 * @param string $path Absolute path of the stylesheet.
		 */
		$src = apply_filters( 'inc2734_wp_like_me_box_stylesheet_url', $this->_resolve_style_url( $path ), $path );
		if ( ! is_string( $src ) || '' === $src ) {
			return;
		}

		wp_enqueue_style(
			'wp-like-me-box',
			$src,
			array(),
			filemtime( $path )
		);
	}

	/**
	 * Map the installed stylesheet to a public WordPress URL.
	 *
	 * @param string $path Absolute path of the stylesheet.
	 * @return string Stylesheet URL, or an empty string if unresolved.
	 */
	protected function _resolve_style_url( $path ) {
		$path = realpath( $path );
		if ( false === $path ) {
			return '';
		}

		// Composer may symlink the package into the theme's vendor directory.
		$theme_asset = 'vendor/inc2734/wp-like-me-box/src/assets/css/wp-like-me-box.css';
		if ( realpath( get_theme_file_path( $theme_asset ) ) === $path ) {
			return get_theme_file_uri( $theme_asset );
		}

		$path  = wp_normalize_path( $path );
		$roots = array(
			array( get_stylesheet_directory(), get_stylesheet_directory_uri() ),
			array( get_template_directory(), get_template_directory_uri() ),
			array( WPMU_PLUGIN_DIR, WPMU_PLUGIN_URL ),
			array( WP_PLUGIN_DIR, plugins_url() ),
			array( WP_CONTENT_DIR, content_url() ),
			array( ABSPATH, site_url() ),
		);
		foreach ( $roots as list( $directory, $url ) ) {
			$directory = realpath( $directory );
			if ( false === $directory ) {
				continue;
			}

			$prefix = trailingslashit( wp_normalize_path( $directory ) );
			if ( 0 === strpos( $path, $prefix ) ) {
				return trailingslashit( $url ) . substr( $path, strlen( $prefix ) );
			}
		}

		return '';
	}
}
