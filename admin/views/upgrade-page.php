<?php
/**
 * Upgrade to Pro admin page
 *
 * @package WebEquipe\PDFSearch
 * @since 1.2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$webequipe_pdf_pricing_url = \WebEquipe\PDFSearch\Pro_Launch_Banner::get_pricing_url();

$webequipe_pdf_pro_features = array(
	array(
		'icon'        => 'dashicons-visibility',
		'title'       => __( 'OCR for Scanned PDFs', 'webequipe-pdf-search' ),
		'description' => __( 'Google Vision reads scanned and image-based PDFs on upload. No pre-processing or extra tools.', 'webequipe-pdf-search' ),
		'plans'       => __( 'Starter, Pro & Agency', 'webequipe-pdf-search' ),
	),
	array(
		'icon'        => 'dashicons-lock',
		'title'       => __( 'Private PDF Search', 'webequipe-pdf-search' ),
		'description' => __( 'Keep PDFs indexed but hidden from logged-out visitors. Ideal for member-only resources.', 'webequipe-pdf-search' ),
		'plans'       => __( 'Pro & Agency', 'webequipe-pdf-search' ),
	),
	array(
		'icon'        => 'dashicons-chart-bar',
		'title'       => __( 'Analytics Dashboard', 'webequipe-pdf-search' ),
		'description' => __( 'Top queries, zero-result searches, and most-clicked PDFs so you know what content to add.', 'webequipe-pdf-search' ),
		'plans'       => __( 'Pro & Agency', 'webequipe-pdf-search' ),
	),
);

$webequipe_pdf_plan_tiers = array(
	array(
		'name'           => __( 'Free', 'webequipe-pdf-search' ),
		'tagline'        => __( 'Text-based PDF search', 'webequipe-pdf-search' ),
		'price_monthly'  => '$0',
		'billing'        => __( 'Free forever', 'webequipe-pdf-search' ),
		'highlights'     => array(
			array(
				'label'   => __( '1 site', 'webequipe-pdf-search' ),
				'primary' => true,
			),
			array(
				'label'   => __( 'Community support', 'webequipe-pdf-search' ),
				'primary' => false,
			),
		),
		'featured'       => false,
		'ribbon'         => '',
	),
	array(
		'name'           => __( 'Starter', 'webequipe-pdf-search' ),
		'tagline'        => __( '1,000 OCR Pages · Single Site', 'webequipe-pdf-search' ),
		'price_monthly'  => '$7',
		'billing'        => __( 'Billed $89/yr – save 18%', 'webequipe-pdf-search' ),
		'highlights'     => array(
			array(
				'label'   => __( '1,000 OCR pages/mo', 'webequipe-pdf-search' ),
				'primary' => true,
			),
			array(
				'label'   => __( '1 site', 'webequipe-pdf-search' ),
				'primary' => true,
			),
			array(
				'label'   => __( 'Advanced search', 'webequipe-pdf-search' ),
				'primary' => false,
			),
		),
		'featured'       => false,
		'ribbon'         => '',
	),
	array(
		'name'           => __( 'Pro', 'webequipe-pdf-search' ),
		'tagline'        => __( '3,000 OCR Pages · Private Search', 'webequipe-pdf-search' ),
		'price_monthly'  => '$14',
		'billing'        => __( 'Billed $169/yr – save 26%', 'webequipe-pdf-search' ),
		'highlights'     => array(
			array(
				'label'   => __( '3,000 OCR pages/mo', 'webequipe-pdf-search' ),
				'primary' => true,
			),
			array(
				'label'   => __( '5 sites', 'webequipe-pdf-search' ),
				'primary' => true,
			),
			array(
				'label'   => __( 'Private PDF Search', 'webequipe-pdf-search' ),
				'primary' => false,
				'accent'  => true,
			),
			array(
				'label'   => __( 'Analytics dashboard', 'webequipe-pdf-search' ),
				'primary' => false,
			),
		),
		'featured'       => true,
		'ribbon'         => __( 'Most popular', 'webequipe-pdf-search' ),
	),
	array(
		'name'           => __( 'Agency', 'webequipe-pdf-search' ),
		'tagline'        => __( '10,000 OCR Pages · Unlimited Sites', 'webequipe-pdf-search' ),
		'price_monthly'  => '$44',
		'billing'        => __( 'Billed $529/yr – save 25%', 'webequipe-pdf-search' ),
		'highlights'     => array(
			array(
				'label'   => __( '10,000 OCR pages/mo', 'webequipe-pdf-search' ),
				'primary' => true,
			),
			array(
				'label'   => __( 'Unlimited sites', 'webequipe-pdf-search' ),
				'primary' => true,
			),
			array(
				'label'   => __( 'Private PDF Search', 'webequipe-pdf-search' ),
				'primary' => false,
				'accent'  => true,
			),
			array(
				'label'   => __( 'White-label mode', 'webequipe-pdf-search' ),
				'primary' => false,
			),
		),
		'featured'       => false,
		'ribbon'         => '',
	),
);
?>
<div class="wrap webequipe-pdf-upgrade-wrap">
	<div class="webequipe-pdf-upgrade-hero">
		<div class="webequipe-pdf-upgrade-hero-content">
			<span class="webequipe-pdf-upgrade-hero-badge"><?php esc_html_e( 'Pro', 'webequipe-pdf-search' ); ?></span>
			<h1><?php esc_html_e( 'Upgrade to PDF Search Pro', 'webequipe-pdf-search' ); ?></h1>
			<p class="webequipe-pdf-upgrade-hero-lead">
				<?php esc_html_e( 'Search inside every PDF—including scanned documents. Add private member search and analytics without leaving WordPress.', 'webequipe-pdf-search' ); ?>
			</p>
			<div class="webequipe-pdf-upgrade-hero-actions">
				<a href="<?php echo esc_url( $webequipe_pdf_pricing_url ); ?>" class="webequipe-pdf-upgrade-cta-primary" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'View plans & pricing', 'webequipe-pdf-search' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=webequipe-pdf-search' ) ); ?>" class="webequipe-pdf-upgrade-cta-secondary">
					<?php esc_html_e( 'Back to Dashboard', 'webequipe-pdf-search' ); ?>
				</a>
			</div>
		</div>
	</div>

	<section class="webequipe-pdf-upgrade-section">
		<h2 class="webequipe-pdf-upgrade-section-title"><?php esc_html_e( 'What you get with Pro', 'webequipe-pdf-search' ); ?></h2>
		<div class="webequipe-pdf-upgrade-features">
			<?php foreach ( $webequipe_pdf_pro_features as $webequipe_pdf_pro_feature ) : ?>
				<div class="webequipe-pdf-upgrade-feature-card">
					<span class="dashicons <?php echo esc_attr( $webequipe_pdf_pro_feature['icon'] ); ?> webequipe-pdf-upgrade-feature-icon" aria-hidden="true"></span>
					<h3><?php echo esc_html( $webequipe_pdf_pro_feature['title'] ); ?></h3>
					<p><?php echo esc_html( $webequipe_pdf_pro_feature['description'] ); ?></p>
					<span class="webequipe-pdf-upgrade-feature-plan"><?php echo esc_html( $webequipe_pdf_pro_feature['plans'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="webequipe-pdf-upgrade-section webequipe-pdf-upgrade-compare">
		<h2 class="webequipe-pdf-upgrade-section-title"><?php esc_html_e( 'Free vs Pro', 'webequipe-pdf-search' ); ?></h2>
		<div class="webequipe-pdf-upgrade-compare-grid">
			<div class="webequipe-pdf-upgrade-compare-col webequipe-pdf-upgrade-compare-col--free">
				<h3><?php esc_html_e( 'Free (this plugin)', 'webequipe-pdf-search' ); ?></h3>
				<ul>
					<li><?php esc_html_e( 'Text-based PDF indexing', 'webequipe-pdf-search' ); ?></li>
					<li><?php esc_html_e( 'WordPress search integration', 'webequipe-pdf-search' ); ?></li>
					<li><?php esc_html_e( 'Exclude PDFs from search', 'webequipe-pdf-search' ); ?></li>
					<li class="webequipe-pdf-upgrade-compare-muted"><?php esc_html_e( 'Scanned PDFs marked Error', 'webequipe-pdf-search' ); ?></li>
				</ul>
			</div>
			<div class="webequipe-pdf-upgrade-compare-col webequipe-pdf-upgrade-compare-col--pro">
				<h3><?php esc_html_e( 'PDF Search Pro', 'webequipe-pdf-search' ); ?></h3>
				<ul>
					<li><?php esc_html_e( 'Everything in Free', 'webequipe-pdf-search' ); ?></li>
					<li><?php esc_html_e( 'OCR for scanned PDFs', 'webequipe-pdf-search' ); ?></li>
					<li><?php esc_html_e( 'Private search for logged-in users', 'webequipe-pdf-search' ); ?></li>
					<li><?php esc_html_e( 'Search analytics & content gaps', 'webequipe-pdf-search' ); ?></li>
				</ul>
			</div>
		</div>
	</section>

	<section class="webequipe-pdf-upgrade-section">
		<h2 class="webequipe-pdf-upgrade-section-title"><?php esc_html_e( 'Choose your plan', 'webequipe-pdf-search' ); ?></h2>
		<div class="webequipe-pdf-upgrade-pricing">
			<?php foreach ( $webequipe_pdf_plan_tiers as $webequipe_pdf_plan ) : ?>
				<div class="webequipe-pdf-upgrade-pricing-card<?php echo ! empty( $webequipe_pdf_plan['featured'] ) ? ' webequipe-pdf-upgrade-pricing-card--featured' : ''; ?>">
					<?php if ( ! empty( $webequipe_pdf_plan['ribbon'] ) ) : ?>
						<span class="webequipe-pdf-upgrade-pricing-ribbon"><?php echo esc_html( $webequipe_pdf_plan['ribbon'] ); ?></span>
					<?php endif; ?>
					<h3 class="webequipe-pdf-upgrade-plan-name"><?php echo esc_html( $webequipe_pdf_plan['name'] ); ?></h3>
					<?php if ( ! empty( $webequipe_pdf_plan['tagline'] ) ) : ?>
						<p class="webequipe-pdf-upgrade-plan-tagline"><?php echo esc_html( $webequipe_pdf_plan['tagline'] ); ?></p>
					<?php endif; ?>
					<p class="webequipe-pdf-upgrade-plan-price">
						<span class="webequipe-pdf-upgrade-plan-price-amount"><?php echo esc_html( $webequipe_pdf_plan['price_monthly'] ); ?></span>
						<span class="webequipe-pdf-upgrade-plan-price-suffix"><?php esc_html_e( '/mo', 'webequipe-pdf-search' ); ?></span>
					</p>
					<?php if ( ! empty( $webequipe_pdf_plan['billing'] ) ) : ?>
						<p class="webequipe-pdf-upgrade-plan-billing"><?php echo esc_html( $webequipe_pdf_plan['billing'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $webequipe_pdf_plan['highlights'] ) ) : ?>
						<div class="webequipe-pdf-upgrade-plan-highlights">
							<?php foreach ( $webequipe_pdf_plan['highlights'] as $webequipe_pdf_plan_highlight ) : ?>
								<?php
								$webequipe_pdf_chip_class = 'webequipe-pdf-upgrade-plan-chip';
								if ( ! empty( $webequipe_pdf_plan_highlight['primary'] ) ) {
									$webequipe_pdf_chip_class .= ' webequipe-pdf-upgrade-plan-chip--primary';
								}
								if ( ! empty( $webequipe_pdf_plan_highlight['accent'] ) ) {
									$webequipe_pdf_chip_class .= ' webequipe-pdf-upgrade-plan-chip--accent';
								}
								?>
								<span class="<?php echo esc_attr( $webequipe_pdf_chip_class ); ?>">
									<?php echo esc_html( $webequipe_pdf_plan_highlight['label'] ); ?>
								</span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="webequipe-pdf-upgrade-pricing-link">
			<a href="<?php echo esc_url( $webequipe_pdf_pricing_url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'See full feature comparison on webequipe.com →', 'webequipe-pdf-search' ); ?>
			</a>
		</p>
	</section>

	<section class="webequipe-pdf-upgrade-section webequipe-pdf-upgrade-steps">
		<h2 class="webequipe-pdf-upgrade-section-title"><?php esc_html_e( 'How to upgrade', 'webequipe-pdf-search' ); ?></h2>
		<ol class="webequipe-pdf-upgrade-steps-list">
			<li>
				<strong><?php esc_html_e( 'Purchase Pro', 'webequipe-pdf-search' ); ?></strong>
				<span><?php esc_html_e( 'Choose a plan and complete checkout on webequipe.com.', 'webequipe-pdf-search' ); ?></span>
			</li>
			<li>
				<strong><?php esc_html_e( 'Install the Pro plugin', 'webequipe-pdf-search' ); ?></strong>
				<span><?php esc_html_e( 'Download the zip from your account and upload it under Plugins → Add New.', 'webequipe-pdf-search' ); ?></span>
			</li>
			<li>
				<strong><?php esc_html_e( 'Activate & license', 'webequipe-pdf-search' ); ?></strong>
				<span><?php esc_html_e( 'Activate Pro and enter your license key. You can deactivate this free plugin afterward.', 'webequipe-pdf-search' ); ?></span>
			</li>
		</ol>
		<div class="webequipe-pdf-upgrade-footer-cta">
			<a href="<?php echo esc_url( $webequipe_pdf_pricing_url ); ?>" class="webequipe-pdf-upgrade-cta-primary" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Get PDF Search Pro', 'webequipe-pdf-search' ); ?>
			</a>
			<p class="webequipe-pdf-upgrade-footer-note">
				<?php esc_html_e( 'Your existing PDF index is kept when you switch to Pro—no need to re-index unless you change OCR or indexing settings.', 'webequipe-pdf-search' ); ?>
			</p>
		</div>
	</section>
</div>
