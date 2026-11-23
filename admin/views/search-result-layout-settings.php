<?php
/**
 * Search result layout settings UI (free: list layout only).
 *
 * @package WebEquipe\PDFSearch
 * @var array $webequipe_pdf_layout_config
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$webequipe_pdf_config        = isset( $webequipe_pdf_layout_config ) ? $webequipe_pdf_layout_config : webequipe_pdf_search_get_search_result_layout_config();
$webequipe_pdf_layouts       = array(
	'list'    => array(
		'label'  => __( 'List', 'webequipe-pdf-search' ),
		'is_pro' => false,
	),
	'card'    => array(
		'label'  => __( 'Card Grid', 'webequipe-pdf-search' ),
		'is_pro' => true,
	),
	'compact' => array(
		'label'  => __( 'Compact List', 'webequipe-pdf-search' ),
		'is_pro' => true,
	),
	'table'   => array(
		'label'  => __( 'Table View', 'webequipe-pdf-search' ),
		'is_pro' => true,
	),
);
$webequipe_pdf_fields        = array(
	'show_pdf_icon'      => array( __( 'PDF Icon', 'webequipe-pdf-search' ), __( 'Display a PDF icon beside each result.', 'webequipe-pdf-search' ) ),
	'show_file_size'     => array( __( 'File Size', 'webequipe-pdf-search' ), __( 'Show the PDF file size in result metadata.', 'webequipe-pdf-search' ) ),
	'show_page_count'    => array( __( 'Number of Pages', 'webequipe-pdf-search' ), __( 'Show total page count for indexed PDFs.', 'webequipe-pdf-search' ) ),
	'show_modified_date' => array( __( 'Last Updated Date', 'webequipe-pdf-search' ), __( 'Display the last updated date in search result metadata.', 'webequipe-pdf-search' ) ),
	'show_author'        => array( __( 'Author', 'webequipe-pdf-search' ), __( 'Display uploader or author name in result metadata.', 'webequipe-pdf-search' ) ),
	'show_preview'       => array( __( 'PDF Preview Thumbnail', 'webequipe-pdf-search' ), __( 'Show a small PDF thumbnail preview in search results.', 'webequipe-pdf-search' ) ),
	'show_summary'       => array( __( 'Summary Text', 'webequipe-pdf-search' ), __( 'Display summary or snippet text below each result.', 'webequipe-pdf-search' ) ),
);
$webequipe_pdf_list_settings = isset( $webequipe_pdf_config['layouts']['list'] ) ? $webequipe_pdf_config['layouts']['list'] : webequipe_pdf_search_get_default_layout_display_settings();
$webequipe_pdf_upgrade_url   = \WebEquipe\PDFSearch\Pro_Launch_Banner::get_admin_pricing_url();
?>
<div class="webequipe-pdf-result-layout-settings" id="webequipe-pdf-result-layout-settings">
	<input type="hidden" name="webequipe_pdf_search_settings[search_result_layout][default_layout]" id="webequipe-pdf-default-layout" value="list">

	<div class="webequipe-pdf-result-layout-default">
		<strong><?php esc_html_e( 'Default Result Layout', 'webequipe-pdf-search' ); ?></strong>
		<p class="description"><?php esc_html_e( 'List layout is used for all PDF search results.', 'webequipe-pdf-search' ); ?></p>
	</div>

	<div class="wps-tabs webequipe-pdf-layout-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Search result layouts', 'webequipe-pdf-search' ); ?>">
		<?php foreach ( $webequipe_pdf_layouts as $webequipe_pdf_slug => $webequipe_pdf_layout ) : ?>
			<?php
			$webequipe_pdf_is_active = ( 'list' === $webequipe_pdf_slug );
			$webequipe_pdf_tab_class = 'wps-tabs__tab webequipe-pdf-layout-tab';
			if ( $webequipe_pdf_is_active ) {
				$webequipe_pdf_tab_class .= ' is-active';
			}
			if ( ! empty( $webequipe_pdf_layout['is_pro'] ) ) {
				$webequipe_pdf_tab_class .= ' is-pro-locked';
			}
			?>
			<button
				type="button"
				class="<?php echo esc_attr( $webequipe_pdf_tab_class ); ?>"
				role="tab"
				aria-selected="<?php echo $webequipe_pdf_is_active ? 'true' : 'false'; ?>"
				<?php if ( ! empty( $webequipe_pdf_layout['is_pro'] ) ) : ?>
					aria-disabled="true"
					aria-describedby="webequipe-pdf-result-layout-pro-upsell"
				<?php else : ?>
					aria-controls="webequipe-pdf-layout-panel-<?php echo esc_attr( $webequipe_pdf_slug ); ?>"
				<?php endif; ?>
				id="webequipe-pdf-layout-tab-<?php echo esc_attr( $webequipe_pdf_slug ); ?>"
				data-layout="<?php echo esc_attr( $webequipe_pdf_slug ); ?>"
			>
				<?php echo esc_html( $webequipe_pdf_layout['label'] ); ?>
			</button>
		<?php endforeach; ?>
	</div>

	<div class="webequipe-pdf-result-layout-pro-upsell" id="webequipe-pdf-result-layout-pro-upsell">
		<div class="webequipe-pdf-result-layout-pro-upsell__head">
			<strong><?php esc_html_e( 'Additional layouts', 'webequipe-pdf-search' ); ?></strong>
			<span class="webequipe-pdf-indexing-method-badge webequipe-pdf-indexing-method-badge--pro"><?php esc_html_e( 'Available on Pro', 'webequipe-pdf-search' ); ?></span>
		</div>
		<p class="webequipe-pdf-result-layout-pro-upsell__text">
			<?php esc_html_e( 'Card Grid, Compact List, and Table View are available in Pro.', 'webequipe-pdf-search' ); ?>
			<a class="webequipe-pdf-indexing-method-pro-link" href="<?php echo esc_url( $webequipe_pdf_upgrade_url ); ?>">
				<?php esc_html_e( 'Upgrade to Pro →', 'webequipe-pdf-search' ); ?>
			</a>
		</p>
	</div>

	<div class="webequipe-pdf-layout-panel is-active" id="webequipe-pdf-layout-panel-list" role="tabpanel" aria-labelledby="webequipe-pdf-layout-tab-list" data-layout="list">
		<div class="webequipe-pdf-layout-panel__toggles">
			<?php foreach ( $webequipe_pdf_fields as $webequipe_pdf_field => $webequipe_pdf_labels ) : ?>
				<?php
				$webequipe_pdf_value = ! empty( $webequipe_pdf_list_settings[ $webequipe_pdf_field ] );
				$webequipe_pdf_id    = 'webequipe-pdf-toggle-list-' . sanitize_key( $webequipe_pdf_field );
				?>
				<div class="webequipe-pdf-settings-toggle-row">
					<div class="webequipe-pdf-settings-toggle-row__text">
						<strong><?php echo esc_html( $webequipe_pdf_labels[0] ); ?></strong>
						<p class="description"><?php echo esc_html( $webequipe_pdf_labels[1] ); ?></p>
					</div>
					<label class="webequipe-pdf-toggle" for="<?php echo esc_attr( $webequipe_pdf_id ); ?>">
						<input type="checkbox" class="webequipe-pdf-toggle-input webequipe-pdf-layout-toggle" id="<?php echo esc_attr( $webequipe_pdf_id ); ?>" name="webequipe_pdf_search_settings[search_result_layout][layouts][list][<?php echo esc_attr( $webequipe_pdf_field ); ?>]" value="1" data-layout="list" data-field="<?php echo esc_attr( $webequipe_pdf_field ); ?>" <?php checked( $webequipe_pdf_value, true ); ?>>
						<span class="webequipe-pdf-toggle-track" aria-hidden="true"></span>
					</label>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="webequipe-pdf-result-layout-preview-wrap">
		<h3 class="webequipe-pdf-result-layout-preview__title"><?php esc_html_e( 'Live Preview', 'webequipe-pdf-search' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Preview updates as you change layout options. Save Changes to persist settings.', 'webequipe-pdf-search' ); ?></p>
		<div class="webequipe-pdf-result-layout-preview" id="webequipe-pdf-result-layout-preview" aria-live="polite"></div>
	</div>
</div>
