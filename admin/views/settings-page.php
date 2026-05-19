<?php
/**
 * Settings page view
 *
 * @package WebEquipe\PDFSearch
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<?php \WebEquipe\PDFSearch\Admin_Settings::render_pro_banner(); ?>

	<h1><?php esc_html_e( 'WebEquipe PDF Search - Settings', 'webequipe-pdf-search' ); ?></h1>

	<?php settings_errors(); ?>

	<div class="webequipe-pdf-search-admin">
		<div class="webequipe-pdf-settings-section">
			<h2><?php esc_html_e( 'Plugin Settings', 'webequipe-pdf-search' ); ?></h2>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'webequipe_pdf_search_settings' );
				do_settings_sections( 'webequipe-pdf-search-settings' );
				submit_button();
				?>
			</form>
		</div>
	</div>
</div>
