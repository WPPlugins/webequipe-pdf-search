/**
 * Admin JavaScript for WebEquipe PDF Search
 *
 * @package WebEquipe\PDFSearch
 * @since 1.0.0
 */

(function ($) {
	'use strict';

	var reindexing     = false;
	var currentOffset  = 0;
	var totalProcessed = 0;
	var totalFailed    = 0;

	// PDF List Management.
	var pdfListCurrentPage  = 1;
	var pdfListLimit        = 50;
	var pdfListTotal        = 0;
	var pdfListSearch       = '';
	var pdfListStatusFilter = 'all';

	// Error dialog state.
	var $errorDialog = null;

	/**
	 * Initialize admin functionality
	 */
	function init() {
		// Re-index all button.
		$( '#webequipe-pdf-reindex-all' ).on( 'click', handleReindexAll );

		// Clear index button.
		$( '#webequipe-pdf-clear-index' ).on( 'click', handleClearIndex );

		// Re-index single PDF (use event delegation for dynamic elements).
		$( document ).on( 'click', '.webequipe-pdf-reindex-single', handleReindexSingle );

		// Unindex single PDF.
		$( document ).on( 'click', '.webequipe-pdf-unindex-single', handleUnindexSingle );

		// Exclude single PDF.
		$( document ).on( 'click', '.webequipe-pdf-exclude-single', handleExcludeSingle );

		// Include single PDF (clear exclusion only).
		$( document ).on( 'click', '.webequipe-pdf-include-single', handleIncludeSingle );

		// Copy shortcode button.
		$( '.copy-shortcode' ).on( 'click', handleCopyShortcode );

		// Scan PDFs button.
		$( '#webequipe-pdf-scan' ).on( 'click', handleScanPDFs );

		// PDF list actions.
		$( '#refresh-pdf-list' ).on( 'click', handleRefreshPDFList );
		$( '#clear-pdf-list' ).on( 'click', handleClearPDFList );
		$( '#select-all-pdfs, #select-all-pdfs-header' ).on( 'change', handleSelectAll );
		$( '#apply-bulk-action' ).on( 'click', handleBulkAction );
		$( '#webequipe-pdf-search-input' ).on( 'input', debounce( handleSearchPDFs, 500 ) );
		$( '#webequipe-pdf-status-filter' ).on( 'change', handleStatusFilter );

		// Individual actions in PDF list.
		$( document ).on( 'click', '.pdf-action-index', handlePDFListAction );
		$( document ).on( 'click', '.pdf-action-unindex', handlePDFListAction );
		$( document ).on( 'click', '.pdf-action-include', handlePDFListAction );
		$( document ).on( 'click', '.pdf-action-exclude', handlePDFListAction );
		$( document ).on( 'click', '.pdf-action-retry', handlePDFListAction );

		// Error detail buttons (Media Library column + PDF list).
		$( document ).on( 'click', '.webequipe-pdf-error-details', handleErrorDetailsClick );
	}

	/**
	 * Handle re-index all action
	 */
	function handleReindexAll() {
		if (reindexing) {
			return;
		}

		if ( ! confirm( webequipePdfSearch.strings.confirmReindexAll )) {
			return;
		}

		reindexing     = true;
		currentOffset  = 0;
		totalProcessed = 0;
		totalFailed    = 0;

		$( '#webequipe-pdf-progress' ).show();
		$( '#webequipe-pdf-reindex-all' ).prop( 'disabled', true );

		processBatch();
	}

	/**
	 * Process a batch of PDFs
	 */
	function processBatch() {
		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_reindex_ajax',
					nonce: webequipePdfSearch.nonce,
					offset: currentOffset
				},
				success: function (response) {
					if (response.success) {
						var data        = response.data;
						totalProcessed += data.success;
						totalFailed    += data.failed;

						// Update progress.
						var progress = ((currentOffset + data.success + data.failed) / 100) * 100; // Estimate.
						updateProgress( progress, totalProcessed, totalFailed );

						// Check if there are more to process.
						if (data.success + data.failed > 0) {
							currentOffset += data.success + data.failed;
							setTimeout( processBatch, 500 ); // Small delay between batches.
						} else {
							completeReindexing();
						}
					} else {
						showError( response.data.message || webequipePdfSearch.strings.error );
						completeReindexing();
					}
				},
				error: function () {
					showError( webequipePdfSearch.strings.error );
					completeReindexing();
				}
			}
		);
	}

	/**
	 * Update progress bar
	 */
	function updateProgress(percentage, processed, failed) {
		percentage = Math.min( 100, Math.max( 0, percentage ) );
		$( '.progress-fill' ).css( 'width', percentage + '%' );
		$( '.progress-text' ).text(
			formatString(
				webequipePdfSearch.strings.progressTemplate,
				processed,
				failed,
				Math.round( percentage )
			)
		);
	}

	/**
	 * Complete re-indexing
	 */
	function completeReindexing() {
		reindexing = false;
		$( '#webequipe-pdf-reindex-all' ).prop( 'disabled', false );
		$( '.progress-text' ).text(
			formatString(
				webequipePdfSearch.strings.completedTemplate,
				totalProcessed,
				totalFailed
			)
		);

		// Reload page after 2 seconds to show updated stats.
		setTimeout(
			function () {
				location.reload();
			},
			2000
		);
	}

	/**
	 * Handle clear index action
	 */
	function handleClearIndex() {
		if ( ! confirm( webequipePdfSearch.strings.confirmClear )) {
			return;
		}

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_clear_index',
					nonce: webequipePdfSearch.nonce
				},
				success: function (response) {
					if (response.success) {
						alert( response.data.message );
						location.reload();
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
					}
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
				}
			}
		);
	}

	/**
	 * Handle re-index single PDF
	 */
	function handleReindexSingle() {
		var $button    = $( this );
		var postId     = $button.data( 'post-id' );
		var $container = $button.closest( '.webequipe-pdf-index-status' );
		var $spinner   = $button.siblings( '.spinner' );

		$button.prop( 'disabled', true );
		$spinner.addClass( 'is-active' );

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_reindex_single',
					nonce: webequipePdfSearch.nonce,
					post_id: postId
				},
				success: function (response) {
					if (response.success) {
						if ( $container.length ) {
							var now     = new Date();
							var dateStr = now.toLocaleDateString();
							$container.html(
								'<span class="status-badge status-indexed"><span class="dashicons dashicons-yes-alt"></span> ' + webequipePdfSearch.strings.indexed + '</span>' +
								'<br><small>' + dateStr + '</small>' +
								'<div class="webequipe-pdf-actions">' +
								'<button type="button" class="button button-small webequipe-pdf-unindex-single" data-post-id="' + postId + '">' + webequipePdfSearch.strings.unindex + '</button> ' +
								'<button type="button" class="button button-small webequipe-pdf-exclude-single" data-post-id="' + postId + '">' + webequipePdfSearch.strings.excludeAction + '</button>' +
								'<span class="spinner"></span>' +
								'</div>'
							);
						} else {
							location.reload();
						}
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
						$button.prop( 'disabled', false );
						$spinner.removeClass( 'is-active' );
					}
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
					$button.prop( 'disabled', false );
					$spinner.removeClass( 'is-active' );
				}
			}
		);
	}

	/**
	 * Handle unindex single PDF
	 */
	function handleUnindexSingle() {
		var $button    = $( this );
		var postId     = $button.data( 'post-id' );
		var $container = $button.closest( '.webequipe-pdf-index-status' );
		var $spinner   = $button.siblings( '.spinner' );

		if ( ! confirm( webequipePdfSearch.strings.confirmUnindex )) {
			return;
		}

		$button.prop( 'disabled', true );
		$spinner.addClass( 'is-active' );

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_unindex_single',
					nonce: webequipePdfSearch.nonce,
					post_id: postId
				},
				success: function (response) {
					if (response.success) {
						// Update UI - show "Not Indexed" badge with Index and Exclude buttons (same design as Settings page).
						$container.html(
							'<span class="status-badge status-not-indexed"><span class="dashicons dashicons-minus"></span> ' + webequipePdfSearch.strings.notIndexed + '</span>' +
							'<div class="webequipe-pdf-actions">' +
							'<button type="button" class="button button-small webequipe-pdf-reindex-single" data-post-id="' + postId + '">' + webequipePdfSearch.strings.index + '</button> ' +
							'<button type="button" class="button button-small webequipe-pdf-exclude-single" data-post-id="' + postId + '">' + webequipePdfSearch.strings.excludeAction + '</button>' +
							'<span class="spinner"></span>' +
							'</div>'
						);
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
						$button.prop( 'disabled', false );
						$spinner.removeClass( 'is-active' );
					}
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
					$button.prop( 'disabled', false );
					$spinner.removeClass( 'is-active' );
				}
			}
		);
	}

	/**
	 * Handle exclude single PDF
	 */
	function handleExcludeSingle() {
		var $button    = $( this );
		var postId     = $button.data( 'post-id' );
		var $container = $button.closest( '.webequipe-pdf-index-status' );
		var $spinner   = $button.siblings( '.spinner' );

		if ( ! confirm( webequipePdfSearch.strings.confirmExclude )) {
			return;
		}

		$button.prop( 'disabled', true );
		$spinner.addClass( 'is-active' );

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_exclude_single',
					nonce: webequipePdfSearch.nonce,
					post_id: postId
				},
				success: function (response) {
					if (response.success) {
						// Update UI - show "Excluded" badge with only Include button (same design as Settings page).
						$container.html(
							'<span class="status-badge status-excluded"><span class="dashicons dashicons-hidden"></span> ' + webequipePdfSearch.strings.excluded + '</span>' +
							'<div class="webequipe-pdf-actions">' +
							'<button type="button" class="button button-small webequipe-pdf-include-single" data-post-id="' + postId + '">' + webequipePdfSearch.strings.include + '</button>' +
							'<span class="spinner"></span>' +
							'</div>'
						);
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
						$button.prop( 'disabled', false );
						$spinner.removeClass( 'is-active' );
					}
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
					$button.prop( 'disabled', false );
					$spinner.removeClass( 'is-active' );
				}
			}
		);
	}

	/**
	 * Handle include single PDF (clear exclusion only; does not index)
	 */
	function handleIncludeSingle() {
		var $button    = $( this );
		var postId     = $button.data( 'post-id' );
		var $container = $button.closest( '.webequipe-pdf-index-status' );
		var $spinner   = $button.siblings( '.spinner' );

		$button.prop( 'disabled', true );
		$spinner.addClass( 'is-active' );

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_include_single',
					nonce: webequipePdfSearch.nonce,
					post_id: postId
				},
				success: function (response) {
					if (response.success) {
						// Update UI - show "Not Indexed" badge with Index and Exclude buttons (same design as Settings page).
						$container.html(
							'<span class="status-badge status-not-indexed"><span class="dashicons dashicons-minus"></span> ' + webequipePdfSearch.strings.notIndexed + '</span>' +
							'<div class="webequipe-pdf-actions">' +
							'<button type="button" class="button button-small webequipe-pdf-reindex-single" data-post-id="' + postId + '">' + webequipePdfSearch.strings.index + '</button> ' +
							'<button type="button" class="button button-small webequipe-pdf-exclude-single" data-post-id="' + postId + '">' + webequipePdfSearch.strings.excludeAction + '</button>' +
							'<span class="spinner"></span>' +
							'</div>'
						);
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
						$button.prop( 'disabled', false );
						$spinner.removeClass( 'is-active' );
					}
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
					$button.prop( 'disabled', false );
					$spinner.removeClass( 'is-active' );
				}
			}
		);
	}

	/**
	 * Show error message
	 */
	function showError(message) {
		$( '.progress-text' ).text( webequipePdfSearch.strings.errorPrefix + ' ' + message ).css( 'color', '#d63638' );
	}

	/**
	 * Handle error details click
	 */
	function handleErrorDetailsClick(e) {
		e.preventDefault();

		var $btn     = $( this );
		var rawError = $btn.data( 'error' ) || $btn.attr( 'title' ) || '';
		var message  = String( rawError );

		if ( ! message) {
			alert( webequipePdfSearch.strings.error );
			return;
		}

		var suggestion = buildErrorSuggestion( message );

		// Prefer a lightweight modal-style overlay within the admin screen.
		showErrorDialog( message, suggestion );
	}

	/**
	 * Build a human suggestion based on error text
	 */
	function buildErrorSuggestion(message) {
		var lower = String( message ).toLowerCase();

		// File size exceeded.
		if (lower.indexOf( 'file size exceeds maximum' ) !== -1) {
			return webequipePdfSearch.strings.suggestMaxFileSize;
		}

		// Secured / encrypted PDF.
		if (lower.indexOf( 'secured pdf' ) !== -1 || lower.indexOf( 'encrypted' ) !== -1) {
			return webequipePdfSearch.strings.suggestSecuredPdf;
		}

		// Parser library missing.
		if (lower.indexOf( 'pdf parser library not found' ) !== -1) {
			return webequipePdfSearch.strings.suggestParserMissing;
		}

		// File missing on server.
		if (lower.indexOf( 'pdf file not found' ) !== -1) {
			return webequipePdfSearch.strings.suggestFileMissing;
		}

		// Database / table issues.
		if (lower.indexOf( 'failed to save pdf data to database' ) !== -1 || lower.indexOf( 'database' ) !== -1) {
			return webequipePdfSearch.strings.suggestDatabase;
		}

		// Generic parsing error.
		if (lower.indexOf( 'pdf parsing error' ) !== -1) {
			return webequipePdfSearch.strings.suggestParsing;
		}

		// Fallback generic suggestion.
		return webequipePdfSearch.strings.suggestGeneric;
	}

	/**
	 * Render / show a simple dialog for error + suggestion
	 */
	function showErrorDialog(message, suggestion) {
		// If a dialog already exists, reuse it.
		if ( ! $errorDialog) {
			$errorDialog = $(
				'<div class="webequipe-pdf-error-dialog-wrapper">' +
					'<div class="webequipe-pdf-error-dialog" role="dialog" aria-modal="true">' +
						'<h2>' + escapeHtml( webequipePdfSearch.strings.errorDetailTitle ) + '</h2>' +
						'<div class="webequipe-pdf-error-dialog-body">' +
							'<p class="webequipe-pdf-error-raw"></p>' +
							'<p class="webequipe-pdf-error-suggestion"></p>' +
						'</div>' +
						'<div class="webequipe-pdf-error-dialog-footer">' +
							'<button type="button" class="button button-primary webequipe-pdf-error-dialog-close">' + escapeHtml( webequipePdfSearch.strings.close ) + '</button>' +
						'</div>' +
					'</div>' +
				'</div>'
			);

			$( document.body ).append( $errorDialog );

			$errorDialog.on(
				'click',
				'.webequipe-pdf-error-dialog-close',
				function () {
					$errorDialog.removeClass( 'is-visible' );
				}
			);

			// Close when clicking backdrop.
			$errorDialog.on(
				'click',
				function (evt) {
					if ($( evt.target ).is( '.webequipe-pdf-error-dialog-wrapper' )) {
						$errorDialog.removeClass( 'is-visible' );
					}
				}
			);
		}

		$errorDialog.find( '.webequipe-pdf-error-raw' ).text( message );
		$errorDialog.find( '.webequipe-pdf-error-suggestion' ).text( suggestion );
		$errorDialog.addClass( 'is-visible' );
	}

	/**
	 * Handle copy shortcode
	 */
	function handleCopyShortcode(e) {
		e.preventDefault();
		var shortcode = $( this ).data( 'shortcode' );
		var $button   = $( this );

		// Copy to clipboard.
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText( shortcode ).then(
				function () {
					var originalText = $button.html();
					$button.html( '<span class="dashicons dashicons-yes"></span> ' + webequipePdfSearch.strings.copied );
					setTimeout(
						function () {
							$button.html( originalText );
						},
						2000
					);
				}
			);
		} else {
			// Fallback for older browsers.
			var $temp = $( '<input>' );
			$( 'body' ).append( $temp );
			$temp.val( shortcode ).select();
			document.execCommand( 'copy' );
			$temp.remove();
			var originalText = $button.html();
			$button.html( '<span class="dashicons dashicons-yes"></span> ' + webequipePdfSearch.strings.copied );
			setTimeout(
				function () {
					$button.html( originalText );
				},
				2000
			);
		}
	}

	/**
	 * Handle scan PDFs
	 */
	function handleScanPDFs() {
		var $button    = $( '#webequipe-pdf-scan' );
		var $container = $( '#webequipe-pdf-list-container' );
		var $loading   = $( '.webequipe-pdf-list-loading' );
		var $table     = $( '#webequipe-pdf-list-table' );

		$button.prop( 'disabled', true );
		$container.show();
		$loading.show();
		$table.hide();
		$( '#webequipe-pdf-list-footer' ).hide();

		pdfListCurrentPage  = 1;
		pdfListSearch       = '';
		pdfListStatusFilter = 'all';
		$( '#webequipe-pdf-search-input' ).val( '' );
		$( '#webequipe-pdf-status-filter' ).val( 'all' );

		loadPDFList();
	}

	/**
	 * Load PDF list
	 */
	function loadPDFList() {
		var $loading = $( '.webequipe-pdf-list-loading' );
		var $table   = $( '#webequipe-pdf-list-table' );
		var $tbody   = $( '#pdf-list-tbody' );
		var $footer  = $( '#webequipe-pdf-list-footer' );

		$loading.show();
		$table.hide();
		$footer.hide();

		var offset = (pdfListCurrentPage - 1) * pdfListLimit;

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_scan_pdfs',
					nonce: webequipePdfSearch.nonce,
					offset: offset,
					limit: pdfListLimit,
					search: pdfListSearch,
					status_filter: pdfListStatusFilter
				},
				success: function (response) {
					if (response.success) {
						renderPDFList( response.data );
						$( '#webequipe-pdf-scan' ).prop( 'disabled', false );
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
						$( '#webequipe-pdf-scan' ).prop( 'disabled', false );
						$loading.hide();
					}
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
					$( '#webequipe-pdf-scan' ).prop( 'disabled', false );
					$loading.hide();
				}
			}
		);
	}

	/**
	 * Render PDF list
	 */
	function renderPDFList(data) {
		var $tbody   = $( '#pdf-list-tbody' );
		var $table   = $( '#webequipe-pdf-list-table' );
		var $loading = $( '.webequipe-pdf-list-loading' );
		var $footer  = $( '#webequipe-pdf-list-footer' );

		$tbody.empty();
		pdfListTotal = data.total;

		if (data.pdfs.length === 0) {
			$tbody.html( '<tr><td colspan="6" class="no-pdfs-message">' + webequipePdfSearch.strings.noPDFs + '</td></tr>' );
		} else {
			$.each(
				data.pdfs,
				function (index, pdf) {
					var statusIcon    = '';
					var statusText    = '';
					var statusClass   = '';
					var actionButtons = '';

					switch (pdf.status) {
						case 'indexed':
							statusIcon    = '<span class="dashicons dashicons-yes-alt status-icon-indexed"></span>';
							statusText    = webequipePdfSearch.strings.indexed;
							statusClass   = 'status-indexed';
							actionButtons = '<button class="button button-small pdf-action-unindex" data-pdf-id="' + pdf.id + '" data-action="unindex">' + webequipePdfSearch.strings.unindex + '</button> ' +
							'<button class="button button-small pdf-action-exclude" data-pdf-id="' + pdf.id + '" data-action="exclude">' + webequipePdfSearch.strings.excludeAction + '</button>';
							break;
						case 'not_indexed':
							statusIcon    = '<span class="dashicons dashicons-minus status-icon-not-indexed"></span>';
							statusText    = webequipePdfSearch.strings.notIndexed;
							statusClass   = 'status-not-indexed';
							actionButtons = '<button class="button button-small pdf-action-index" data-pdf-id="' + pdf.id + '" data-action="index">' + webequipePdfSearch.strings.index + '</button> ' +
							'<button class="button button-small pdf-action-exclude" data-pdf-id="' + pdf.id + '" data-action="exclude">' + webequipePdfSearch.strings.excludeAction + '</button>';
							break;
						case 'excluded':
							statusIcon    = '<span class="dashicons dashicons-hidden status-icon-excluded"></span>';
							statusText    = webequipePdfSearch.strings.excluded;
							statusClass   = 'status-excluded';
							actionButtons = '<button class="button button-small pdf-action-include" data-pdf-id="' + pdf.id + '" data-action="include">' + webequipePdfSearch.strings.include + '</button>';
							break;
						case 'error':
							statusIcon    = '<span class="dashicons dashicons-warning status-icon-error"></span>';
							statusText    = webequipePdfSearch.strings.errorLabel;
							statusClass   = 'status-error';
							actionButtons = '<button class="button button-small pdf-action-retry" data-pdf-id="' + pdf.id + '" data-action="index">' + webequipePdfSearch.strings.retry + '</button> ' +
							'<button class="button button-small pdf-action-exclude" data-pdf-id="' + pdf.id + '" data-action="exclude">' + webequipePdfSearch.strings.excludeAction + '</button>';
							break;
					}

					var indexedDate  = pdf.indexed_date ? new Date( pdf.indexed_date ).toLocaleDateString() : webequipePdfSearch.strings.emptyValue;
					var errorTooltip = pdf.error_message ? ' title="' + escapeAttr( pdf.error_message ) + '"' : '';
					var errorButton  = '';
					if (pdf.status === 'error' && pdf.error_message) {
						errorButton =
						'<button type="button" class="button-link webequipe-pdf-error-details" ' +
						'data-error="' + escapeAttr( pdf.error_message ) + '" ' +
						'aria-label="' + escapeAttr( webequipePdfSearch.strings.errorDetailAriaLabel ) + '">' +
						'<span class="dashicons dashicons-info-outline"></span>' +
						'</button>';
					}

					var row = '<tr data-pdf-id="' + escapeAttr( pdf.id ) + '" data-status="' + escapeAttr( pdf.status ) + '">' +
					'<th class="check-column"><input type="checkbox" class="pdf-checkbox" value="' + escapeAttr( pdf.id ) + '"></th>' +
					'<td><strong><a href="' + escapeAttr( pdf.edit_link ) + '">' + escapeHtml( pdf.title ) + '</a></strong><div class="row-actions"><span class="filename">' + escapeHtml( pdf.filename ) + '</span></div></td>' +
					'<td>' + escapeHtml( pdf.file_size_formatted ) + '</td>' +
					'<td><span class="status-badge ' + statusClass + '"' + errorTooltip + '>' + statusIcon + ' ' + statusText + '</span>' + errorButton + '</td>' +
					'<td>' + indexedDate + '</td>' +
					'<td><div class="pdf-row-actions">' + actionButtons + '<span class="spinner"></span></div></td>' +
					'</tr>';

					$tbody.append( row );
				}
			);
		}

		// Update stats.
		$( '#pdf-count-current' ).text( data.pdfs.length );
		$( '#pdf-count-total' ).text( data.total );
		$( '#stat-indexed-count' ).text( data.stats.indexed );
		$( '#stat-not-indexed-count' ).text( data.stats.not_indexed );
		$( '#stat-excluded-count' ).text( data.stats.excluded );
		$( '#stat-errors-count' ).text( data.stats.errors );

		// Render pagination.
		renderPagination( data.total, pdfListLimit, pdfListCurrentPage );

		$loading.hide();
		$table.show();
		$footer.show();
	}

	/**
	 * Render pagination
	 */
	function renderPagination(total, limit, currentPage) {
		var totalPages  = Math.ceil( total / limit );
		var $pagination = $( '#pdf-list-pagination' );
		$pagination.empty();

		if (totalPages <= 1) {
			return;
		}

		var pagination = '<div class="tablenav-pages">';

		// Previous button.
		if (currentPage > 1) {
			pagination += '<a class="button pdf-page-link" data-page="' + (currentPage - 1) + '">&laquo;</a>';
		} else {
			pagination += '<span class="button disabled">&laquo;</span>';
		}

		// Page numbers.
		var startPage = Math.max( 1, currentPage - 2 );
		var endPage   = Math.min( totalPages, currentPage + 2 );

		if (startPage > 1) {
			pagination += '<a class="button pdf-page-link" data-page="1">1</a>';
			if (startPage > 2) {
				pagination += '<span class="dots">...</span>';
			}
		}

		for (var i = startPage; i <= endPage; i++) {
			if (i === currentPage) {
				pagination += '<span class="button disabled current">' + i + '</span>';
			} else {
				pagination += '<a class="button pdf-page-link" data-page="' + i + '">' + i + '</a>';
			}
		}

		if (endPage < totalPages) {
			if (endPage < totalPages - 1) {
				pagination += '<span class="dots">...</span>';
			}
			pagination += '<a class="button pdf-page-link" data-page="' + totalPages + '">' + totalPages + '</a>';
		}

		// Next button.
		if (currentPage < totalPages) {
			pagination += '<a class="button pdf-page-link" data-page="' + (currentPage + 1) + '">&raquo;</a>';
		} else {
			pagination += '<span class="button disabled">&raquo;</span>';
		}

		pagination += '<span class="displaying-num">' +
			((currentPage - 1) * limit + 1) + '–' +
			Math.min( currentPage * limit, total ) +
			' of ' + total + '</span>';
		pagination += '</div>';

		$pagination.html( pagination );

		// Bind page links.
		$( '.pdf-page-link' ).on(
			'click',
			function () {
				pdfListCurrentPage = parseInt( $( this ).data( 'page' ) );
				loadPDFList();
			}
		);
	}

	/**
	 * Handle refresh PDF list
	 */
	function handleRefreshPDFList() {
		loadPDFList();
	}

	/**
	 * Handle clear PDF list
	 */
	function handleClearPDFList() {
		$( '#webequipe-pdf-list-container' ).hide();
		$( '#pdf-list-tbody' ).empty();
		pdfListCurrentPage  = 1;
		pdfListSearch       = '';
		pdfListStatusFilter = 'all';
		$( '#webequipe-pdf-search-input' ).val( '' );
		$( '#webequipe-pdf-status-filter' ).val( 'all' );
	}

	/**
	 * Handle select all
	 */
	function handleSelectAll() {
		var checked = $( this ).is( ':checked' );
		$( '.pdf-checkbox' ).prop( 'checked', checked );
		$( '#select-all-pdfs, #select-all-pdfs-header' ).prop( 'checked', checked );
	}

	/**
	 * Handle search PDFs
	 */
	function handleSearchPDFs() {
		pdfListSearch      = $( '#webequipe-pdf-search-input' ).val();
		pdfListCurrentPage = 1;
		loadPDFList();
	}

	/**
	 * Handle status filter
	 */
	function handleStatusFilter() {
		pdfListStatusFilter = $( this ).val();
		pdfListCurrentPage  = 1;
		loadPDFList();
	}

	/**
	 * Handle bulk action
	 */
	function handleBulkAction() {
		var action = $( '#bulk-action-select' ).val();
		if ( ! action) {
			alert( webequipePdfSearch.strings.selectAction );
			return;
		}

		var selected = $( '.pdf-checkbox:checked' ).map(
			function () {
				return $( this ).val();
			}
		).get();

		if (selected.length === 0) {
			alert( webequipePdfSearch.strings.selectPDFs );
			return;
		}

		if ( ! confirm( formatString( webequipePdfSearch.strings.confirmBulkAction, selected.length ) )) {
			return;
		}

		$( '#apply-bulk-action' ).prop( 'disabled', true );

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: 'webequipe_pdf_bulk_action',
					nonce: webequipePdfSearch.nonce,
					action_type: action,
					post_ids: selected
				},
				success: function (response) {
					if (response.success) {
						alert( response.data.message );
						loadPDFList();
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
					}
					$( '#apply-bulk-action' ).prop( 'disabled', false );
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
					$( '#apply-bulk-action' ).prop( 'disabled', false );
				}
			}
		);
	}

	/**
	 * Handle PDF list individual action
	 */
	function handlePDFListAction() {
		var $button  = $( this );
		var pdfId    = $button.data( 'pdf-id' );
		var action   = $button.data( 'action' );
		var $row     = $button.closest( 'tr' );
		var $spinner = $button.siblings( '.spinner' );

		$button.prop( 'disabled', true );
		$spinner.addClass( 'is-active' );

		// Use existing AJAX handlers.
		var ajaxAction = '';
		if (action === 'index') {
			ajaxAction = 'webequipe_pdf_reindex_single';
		} else if (action === 'unindex') {
			ajaxAction = 'webequipe_pdf_unindex_single';
		} else if (action === 'include') {
			ajaxAction = 'webequipe_pdf_include_single';
		} else if (action === 'exclude') {
			ajaxAction = 'webequipe_pdf_exclude_single';
		}

		if ( ! ajaxAction) {
			$button.prop( 'disabled', false );
			$spinner.removeClass( 'is-active' );
			return;
		}

		$.ajax(
			{
				url: webequipePdfSearch.ajaxUrl,
				type: 'POST',
				data: {
					action: ajaxAction,
					nonce: webequipePdfSearch.nonce,
					post_id: pdfId
				},
				success: function (response) {
					if (response.success) {
						// Refresh the list to show updated status.
						loadPDFList();
					} else {
						alert( response.data.message || webequipePdfSearch.strings.error );
						$button.prop( 'disabled', false );
						$spinner.removeClass( 'is-active' );
					}
				},
				error: function () {
					alert( webequipePdfSearch.strings.error );
					$button.prop( 'disabled', false );
					$spinner.removeClass( 'is-active' );
				}
			}
		);
	}

	/**
	 * Debounce function
	 */
	function debounce(func, wait) {
		var timeout;
		return function () {
			var context = this;
			var args    = arguments;
			clearTimeout( timeout );
			timeout = setTimeout(
				function () {
					func.apply( context, args );
				},
				wait
			);
		};
	}

	/**
	 * Format string with %d placeholders
	 */
	function formatString(template) {
		var args = Array.prototype.slice.call( arguments, 1 );
		var i    = 0;
		return String( template ).replace(
			/%(\d+)\$d/g,
			function (match, index) {
				var argIndex = parseInt( index, 10 ) - 1;
				return typeof args[argIndex] !== 'undefined' ? args[argIndex] : match;
			}
		).replace(
			/%d/g,
			function () {
				var value = typeof args[i] !== 'undefined' ? args[i] : '';
				i        += 1;
				return value;
			}
		);
	}

	/**
	 * Escape HTML
	 */
	function escapeHtml(text) {
		var map = {
			'&': '&amp;',
			'<': '&lt;',
			'>': '&gt;',
			'"': '&quot;',
			"'": '&#039;'
		};
		return String( text || '' ).replace(
			/[&<>"']/g,
			function (m) {
				return map[m]; }
		);
	}

	/**
	 * Escape attribute values
	 */
	function escapeAttr(text) {
		return escapeHtml( text );
	}

	// Initialize on document ready.
	$( document ).ready( init );

})( jQuery );
