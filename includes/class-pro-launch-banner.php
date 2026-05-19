<?php
/**
 * Pro launch banner for plugin admin pages.
 *
 * @package WebEquipe\PDFSearch
 * @since 1.2.0
 */

namespace WebEquipe\PDFSearch;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a dismissible Pro upsell banner on plugin-owned admin screens only.
 */
class Pro_Launch_Banner {

	/**
	 * User meta key for permanent dismissal.
	 */
	const DISMISSED_META = 'webequipe_pro_banner_dismissed';

	/**
	 * Early access landing page URL.
	 */
	const LANDING_URL = 'https://webequipe.com/pdf-search-pro-early-access';

	/**
	 * Register AJAX handler for dismiss.
	 */
	public function __construct() {
		add_action( 'wp_ajax_webequipe_dismiss_pro_banner', array( $this, 'ajax_dismiss' ) );
	}

	/**
	 * Render the banner when allowed.
	 *
	 * @since 1.2.0
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( get_user_meta( get_current_user_id(), self::DISMISSED_META, true ) ) {
			return;
		}

		$features = array(
			__( 'OCR for scanned PDFs', 'webequipe-pdf-search' ),
			__( 'Private/member-only search', 'webequipe-pdf-search' ),
			__( 'Analytics dashboard', 'webequipe-pdf-search' ),
		);

		$landing_url = apply_filters( 'webequipe_pdf_search_pro_banner_url', self::LANDING_URL );

		$view = WEBEQUIPE_PDF_SEARCH_DIR . 'admin/views/pro-launch-banner.php';
		if ( file_exists( $view ) ) {
			include $view;
		}
	}

	/**
	 * AJAX handler — saves permanent dismissal to user meta.
	 *
	 * @since 1.2.0
	 * @return void
	 */
	public function ajax_dismiss() {
		check_ajax_referer( 'webequipe_dismiss_pro_banner', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		update_user_meta( get_current_user_id(), self::DISMISSED_META, '1' );
		wp_send_json_success();
	}
}
