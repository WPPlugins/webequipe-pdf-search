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

$webequipe_pdf_settings = \WebEquipe\PDFSearch\Database::get_settings();
$webequipe_pdf_stats    = \WebEquipe\PDFSearch\Database::get_statistics();
?>
<div class="wrap">
	<h1>
		<?php echo esc_html( get_admin_page_title() ); ?>
		<a href="<?php echo esc_url( admin_url( 'options-general.php?page=webequipe-pdf-search-help' ) ); ?>" class="page-title-action">
			<?php esc_html_e( 'Help & Documentation', 'webequipe-pdf-search' ); ?>
		</a>
	</h1>

	<?php settings_errors(); ?>

	<div class="webequipe-pdf-search-admin">
		<div class="webequipe-pdf-search-stats">
			<h2><?php esc_html_e( 'Indexing Statistics', 'webequipe-pdf-search' ); ?></h2>
			<div class="stats-grid">
				<div class="stat-box">
					<span class="stat-label"><?php esc_html_e( 'Total PDFs Indexed', 'webequipe-pdf-search' ); ?></span>
					<span class="stat-value"><?php echo esc_html( $webequipe_pdf_stats['total_indexed'] ); ?></span>
				</div>
				<div class="stat-box">
					<span class="stat-label"><?php esc_html_e( 'Total PDFs in Library', 'webequipe-pdf-search' ); ?></span>
					<span class="stat-value"><?php echo esc_html( $webequipe_pdf_stats['total_in_library'] ); ?></span>
				</div>
				<div class="stat-box">
					<span class="stat-label"><?php esc_html_e( 'Percentage Indexed', 'webequipe-pdf-search' ); ?></span>
					<span class="stat-value"><?php echo esc_html( $webequipe_pdf_stats['percentage'] ); ?>%</span>
				</div>
				<?php if ( $webequipe_pdf_stats['last_index_date'] ) : ?>
					<div class="stat-box">
						<span class="stat-label"><?php esc_html_e( 'Last Index Date', 'webequipe-pdf-search' ); ?></span>
						<span class="stat-value"><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $webequipe_pdf_stats['last_index_date'] ) ) ); ?></span>
					</div>
				<?php endif; ?>
				<?php if ( $webequipe_pdf_stats['failed_count'] > 0 ) : ?>
					<div class="stat-box stat-error">
						<span class="stat-label"><?php esc_html_e( 'Failed Indexing', 'webequipe-pdf-search' ); ?></span>
						<span class="stat-value"><?php echo esc_html( $webequipe_pdf_stats['failed_count'] ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="webequipe-pdf-shortcode-section">
			<h2><?php esc_html_e( 'Use Shortcode on Your Pages', 'webequipe-pdf-search' ); ?></h2>
			<p><?php esc_html_e( 'Add a PDF search form anywhere on your website using this shortcode:', 'webequipe-pdf-search' ); ?></p>
			<div class="shortcode-display">
				<code id="webequipe-pdf-shortcode">[webequipe_pdf_search_form]</code>
				<button type="button" class="button button-small copy-shortcode" data-shortcode="[webequipe_pdf_search_form]">
					<span class="dashicons dashicons-admin-page"></span> <?php esc_html_e( 'Copy', 'webequipe-pdf-search' ); ?>
				</button>
			</div>
			<p>
				<a href="<?php echo esc_url( admin_url( 'options-general.php?page=webequipe-pdf-search-help#shortcode-section' ) ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Learn more about shortcode options and styling →', 'webequipe-pdf-search' ); ?>
				</a>
			</p>
		</div>

		<form action="options.php" method="post">
			<?php
			settings_fields( 'webequipe_pdf_search_settings' );
			do_settings_sections( 'webequipe-pdf-search' );
			submit_button();
			?>
		</form>

		<div class="webequipe-pdf-search-actions">
			<h2><?php esc_html_e( 'Bulk Actions', 'webequipe-pdf-search' ); ?></h2>
			<p>
				<button type="button" id="webequipe-pdf-reindex-all" class="button button-secondary">
					<?php esc_html_e( 'Re-index All PDFs', 'webequipe-pdf-search' ); ?>
				</button>
				<button type="button" id="webequipe-pdf-clear-index" class="button button-secondary">
					<?php esc_html_e( 'Clear Entire Index', 'webequipe-pdf-search' ); ?>
				</button>
			</p>
			<div id="webequipe-pdf-progress">
				<div class="progress-bar">
					<div class="progress-fill"></div>
				</div>
				<p class="progress-text"></p>
			</div>
		</div>

		<div class="webequipe-pdf-manage-section">
			<h2><?php esc_html_e( 'Manage PDFs', 'webequipe-pdf-search' ); ?></h2>
			<p><?php esc_html_e( 'Scan your media library to see all PDFs and manage their indexing status.', 'webequipe-pdf-search' ); ?></p>
			<p>
				<button type="button" id="webequipe-pdf-scan" class="button button-primary">
					<span class="dashicons dashicons-search"></span> <?php esc_html_e( 'Scan PDFs', 'webequipe-pdf-search' ); ?>
				</button>
			</p>

			<div id="webequipe-pdf-list-container">
				<div class="webequipe-pdf-list-controls">
					<div class="webequipe-pdf-list-filters">
						<input type="search" id="webequipe-pdf-search-input" class="webequipe-pdf-search-input" placeholder="<?php esc_attr_e( 'Search PDFs by name...', 'webequipe-pdf-search' ); ?>">
						<select id="webequipe-pdf-status-filter" class="webequipe-pdf-status-filter">
							<option value="all"><?php esc_html_e( 'All Statuses', 'webequipe-pdf-search' ); ?></option>
							<option value="indexed"><?php esc_html_e( 'Indexed', 'webequipe-pdf-search' ); ?></option>
							<option value="not_indexed"><?php esc_html_e( 'Not Indexed', 'webequipe-pdf-search' ); ?></option>
							<option value="excluded"><?php esc_html_e( 'Excluded', 'webequipe-pdf-search' ); ?></option>
							<option value="error"><?php esc_html_e( 'Errors', 'webequipe-pdf-search' ); ?></option>
						</select>
					</div>
					<div class="webequipe-pdf-list-actions">
						<label>
							<input type="checkbox" id="select-all-pdfs"> <?php esc_html_e( 'Select All', 'webequipe-pdf-search' ); ?>
						</label>
						<select id="bulk-action-select" class="bulk-action-select">
							<option value=""><?php esc_html_e( 'Bulk Actions', 'webequipe-pdf-search' ); ?></option>
							<option value="index"><?php esc_html_e( 'Index Selected PDFs', 'webequipe-pdf-search' ); ?></option>
							<option value="unindex"><?php esc_html_e( 'Unindex Selected PDFs', 'webequipe-pdf-search' ); ?></option>
							<option value="include"><?php esc_html_e( 'Include Selected PDFs', 'webequipe-pdf-search' ); ?></option>
							<option value="exclude"><?php esc_html_e( 'Exclude Selected PDFs', 'webequipe-pdf-search' ); ?></option>
						</select>
						<button type="button" id="apply-bulk-action" class="button"><?php esc_html_e( 'Apply', 'webequipe-pdf-search' ); ?></button>
						<button type="button" id="refresh-pdf-list" class="button button-secondary">
							<span class="dashicons dashicons-update"></span> <?php esc_html_e( 'Refresh', 'webequipe-pdf-search' ); ?>
						</button>
						<button type="button" id="clear-pdf-list" class="button button-secondary">
							<?php esc_html_e( 'Clear List', 'webequipe-pdf-search' ); ?>
						</button>
					</div>
				</div>

				<div class="webequipe-pdf-list-loading">
					<span class="spinner is-active"></span> <?php esc_html_e( 'Loading PDFs...', 'webequipe-pdf-search' ); ?>
				</div>

				<table class="wp-list-table widefat fixed striped" id="webequipe-pdf-list-table">
					<thead>
						<tr>
							<th class="check-column"><input type="checkbox" id="select-all-pdfs-header"></th>
							<th><?php esc_html_e( 'PDF Name', 'webequipe-pdf-search' ); ?></th>
							<th><?php esc_html_e( 'File Size', 'webequipe-pdf-search' ); ?></th>
							<th><?php esc_html_e( 'Status', 'webequipe-pdf-search' ); ?></th>
							<th><?php esc_html_e( 'Indexed Date', 'webequipe-pdf-search' ); ?></th>
							<th><?php esc_html_e( 'Actions', 'webequipe-pdf-search' ); ?></th>
						</tr>
					</thead>
					<tbody id="pdf-list-tbody">
						<!-- PDF rows will be inserted here via JS -->
					</tbody>
				</table>

				<div class="webequipe-pdf-list-footer" id="webequipe-pdf-list-footer">
					<div class="pdf-list-summary">
						<?php esc_html_e( 'Showing', 'webequipe-pdf-search' ); ?> <span id="pdf-count-current">0</span> <?php esc_html_e( 'of', 'webequipe-pdf-search' ); ?> <span id="pdf-count-total">0</span> <?php esc_html_e( 'PDFs', 'webequipe-pdf-search' ); ?>
					</div>
					<div class="pdf-list-stats">
						<span class="stat-indexed"><strong id="stat-indexed-count">0</strong> <?php esc_html_e( 'Indexed', 'webequipe-pdf-search' ); ?></span> | 
						<span class="stat-not-indexed"><strong id="stat-not-indexed-count">0</strong> <?php esc_html_e( 'Not Indexed', 'webequipe-pdf-search' ); ?></span> | 
						<span class="stat-excluded"><strong id="stat-excluded-count">0</strong> <?php esc_html_e( 'Excluded', 'webequipe-pdf-search' ); ?></span> | 
						<span class="stat-errors"><strong id="stat-errors-count">0</strong> <?php esc_html_e( 'Errors', 'webequipe-pdf-search' ); ?></span>
					</div>
					<div class="pdf-list-pagination" id="pdf-list-pagination">
						<!-- Pagination will be inserted here via JS -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>