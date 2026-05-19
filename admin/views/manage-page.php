<?php
/**
 * Manage PDFs page view
 *
 * @package WebEquipe\PDFSearch
 * @since 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<?php \WebEquipe\PDFSearch\Admin_Settings::render_pro_banner(); ?>

	<h1><?php esc_html_e( 'WebEquipe PDF Search - Manage PDFs', 'webequipe-pdf-search' ); ?></h1>

	<div class="webequipe-pdf-search-admin">
		<div class="webequipe-pdf-manage-section">
			<p>
				<?php esc_html_e( 'Scan your media library to see all PDFs and manage their indexing status.', 'webequipe-pdf-search' ); ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=webequipe-pdf-search-activity' ) ); ?>">
					<?php esc_html_e( 'View Index Activity', 'webequipe-pdf-search' ); ?> &rarr;
				</a>
			</p>
			<p>
				<button type="button" id="webequipe-pdf-scan" class="button button-primary">
					<span class="dashicons dashicons-search" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Scan PDFs', 'webequipe-pdf-search' ); ?></span>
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
							<span class="dashicons dashicons-update" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Refresh', 'webequipe-pdf-search' ); ?></span>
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
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
