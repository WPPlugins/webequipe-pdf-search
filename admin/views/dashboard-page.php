<?php
/**
 * Dashboard page view
 *
 * @package WebEquipe\PDFSearch
 * @since 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$webequipe_pdf_settings = \WebEquipe\PDFSearch\Database::get_settings();
$webequipe_pdf_stats    = \WebEquipe\PDFSearch\Database::get_statistics();
?>
<div class="wrap">
	<h1><?php esc_html_e( 'WebEquipe PDF Search - Dashboard', 'webequipe-pdf-search' ); ?></h1>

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
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=webequipe-pdf-search-help#shortcode-section' ) ); ?>">
					<?php esc_html_e( 'Learn more about shortcode options and styling', 'webequipe-pdf-search' ); ?> &rarr;
				</a>
			</p>
		</div>

		<div class="webequipe-pdf-search-actions">
			<h2><?php esc_html_e( 'Quick Actions', 'webequipe-pdf-search' ); ?></h2>
			<p>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=webequipe-pdf-search-settings' ) ); ?>" class="button button-primary">
					<?php esc_html_e( 'Settings', 'webequipe-pdf-search' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=webequipe-pdf-search-manage' ) ); ?>" class="button button-secondary">
					<?php esc_html_e( 'Manage PDFs', 'webequipe-pdf-search' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=webequipe-pdf-search-help' ) ); ?>" class="button button-secondary">
					<?php esc_html_e( 'Help & Documentation', 'webequipe-pdf-search' ); ?>
				</a>
			</p>
		</div>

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
	</div>
</div>
