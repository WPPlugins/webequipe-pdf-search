<?php
/**
 * Pro launch banner partial
 *
 * @package WebEquipe\PDFSearch
 * @since 1.2.0
 *
 * @var array  $features    Feature labels for chips.
 * @var string $landing_url CTA URL.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="webequipe-pro-banner" class="webequipe-pdf-pro-banner">
	<button
		type="button"
		id="webequipe-pro-banner-dismiss"
		class="webequipe-pdf-pro-banner-dismiss"
		title="<?php esc_attr_e( 'Dismiss', 'webequipe-pdf-search' ); ?>"
		aria-label="<?php esc_attr_e( 'Dismiss Pro launch banner', 'webequipe-pdf-search' ); ?>"
	>
		<span aria-hidden="true">&times;</span>
	</button>

	<div class="webequipe-pdf-pro-banner-inner">
		<div class="webequipe-pdf-pro-banner-main">
			<p class="webequipe-pdf-pro-banner-title">
				<?php esc_html_e( '🚀 PDF Search Pro — Coming Soon', 'webequipe-pdf-search' ); ?>
			</p>
			<p class="webequipe-pdf-pro-banner-subtitle">
				<?php esc_html_e( 'Unlock OCR, private file search, and analytics for document-heavy sites', 'webequipe-pdf-search' ); ?>
			</p>
			<div class="webequipe-pdf-pro-banner-chips">
				<?php foreach ( $features as $webequipe_pdf_pro_feature ) : ?>
					<span class="webequipe-pdf-pro-banner-chip">
						<span class="webequipe-pdf-pro-banner-chip-check" aria-hidden="true">✓</span>
						<?php echo esc_html( $webequipe_pdf_pro_feature ); ?>
					</span>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="webequipe-pdf-pro-banner-aside">
			<a
				href="<?php echo esc_url( $landing_url ); ?>"
				class="webequipe-pdf-pro-banner-cta"
				target="_blank"
				rel="noopener noreferrer"
			>
				<?php esc_html_e( 'Join early access — 30% off at launch', 'webequipe-pdf-search' ); ?>
			</a>
			<p class="webequipe-pdf-pro-banner-trust">
				<?php esc_html_e( 'No spam. One email when Pro launches.', 'webequipe-pdf-search' ); ?>
			</p>
		</div>
	</div>
</div>
