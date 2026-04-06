<?php
/**
 * PDF Indexer class for extracting and storing PDF content
 *
 * @package WebEquipe\PDFSearch
 * @since 1.0.0
 */

namespace WebEquipe\PDFSearch;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Smalot\PdfParser\Parser;

/**
 * PDF Indexer class
 */
class PDF_Indexer {

	/**
	 * Initialize hooks
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		// Only initialize if Database class is available.
		if ( ! class_exists( 'WebEquipe\PDFSearch\Database' ) ) {
			return;
		}

		$settings = Database::get_settings();

		if ( isset( $settings['enable_indexing'] ) && $settings['enable_indexing'] ) {
			add_action( 'add_attachment', array( $this, 'index_on_upload' ) );
			add_action( 'edit_attachment', array( $this, 'index_on_update' ) );
			add_action( 'delete_attachment', array( $this, 'remove_on_delete' ) );
			add_action( 'webequipe_pdf_search_background_index', array( $this, 'background_index' ) );
		}
	}

	/**
	 * Index PDF when uploaded
	 *
	 * @since 1.0.0
	 * @param int $attachment_id Attachment post ID.
	 * @return void
	 */
	public function index_on_upload( $attachment_id ) {
		// Verify it's a PDF.
		if ( ! $this->is_pdf( $attachment_id ) ) {
			return;
		}

		// Check if PDF is excluded from indexing.
		if ( get_post_meta( $attachment_id, '_webequipe_pdf_search_excluded', true ) ) {
			return;
		}

		$settings = Database::get_settings();

		// Check file size.
		$file_path = get_attached_file( $attachment_id );
		if ( $file_path && file_exists( $file_path ) ) {
			$file_size = filesize( $file_path );
			if ( $file_size > $settings['max_file_size'] ) {
				Database::set_index_error( $attachment_id, __( 'File size exceeds maximum allowed size.', 'webequipe-pdf-search' ) );
				return;
			}

			// Use background processing for large files.
			if ( $settings['enable_background'] && $file_size > 10485760 ) { // 10MB
				wp_schedule_single_event( time(), 'webequipe_pdf_search_background_index', array( $attachment_id ) );
				update_post_meta( $attachment_id, '_webequipe_pdf_indexing_status', 'scheduled' );
				return;
			}
		}

		// Index immediately.
		$this->index_pdf( $attachment_id );
	}

	/**
	 * Re-index PDF when updated
	 *
	 * @since 1.0.0
	 * @param int $attachment_id Attachment post ID.
	 * @return void
	 */
	public function index_on_update( $attachment_id ) {
		if ( ! $this->is_pdf( $attachment_id ) ) {
			return;
		}

		// Check if PDF is excluded from indexing.
		if ( get_post_meta( $attachment_id, '_webequipe_pdf_search_excluded', true ) ) {
			return;
		}

		$this->index_pdf( $attachment_id );
	}

	/**
	 * Remove PDF from index when deleted
	 *
	 * @since 1.0.0
	 * @param int $attachment_id Attachment post ID.
	 * @return void
	 */
	public function remove_on_delete( $attachment_id ) {
		if ( ! $this->is_pdf( $attachment_id ) ) {
			return;
		}

		// Delete from custom database table.
		Database::delete_pdf( $attachment_id );

		// Clean up all post meta fields related to PDF indexing.
		Database::clear_index_error( $attachment_id );
		delete_post_meta( $attachment_id, '_webequipe_pdf_indexing_status' );
		delete_post_meta( $attachment_id, '_webequipe_pdf_extracted_text' );
		delete_post_meta( $attachment_id, '_webequipe_pdf_search_excluded' );
	}

	/**
	 * Background indexing handler
	 *
	 * @since 1.0.0
	 * @param int $attachment_id Attachment post ID.
	 * @return void
	 */
	public function background_index( $attachment_id ) {
		update_post_meta( $attachment_id, '_webequipe_pdf_indexing_status', 'processing' );
		$this->index_pdf( $attachment_id );
	}

	/**
	 * Check if attachment is a PDF
	 *
	 * @since 1.0.0
	 * @param int $attachment_id Attachment post ID.
	 * @return bool True if PDF, false otherwise
	 */
	public function is_pdf( $attachment_id ) {
		$mime_type = get_post_mime_type( $attachment_id );
		return 'application/pdf' === $mime_type;
	}

	/**
	 * Index a PDF file
	 *
	 * @since 1.0.0
	 * @param int $attachment_id Attachment post ID.
	 * @return bool True on success, false on failure
	 */
	public function index_pdf( $attachment_id ) {
		// Verify it's a PDF.
		if ( ! $this->is_pdf( $attachment_id ) ) {
			return false;
		}

		// Check if PDF parser class is available.
		if ( ! class_exists( 'Smalot\PdfParser\Parser' ) ) {
			$error = __( 'PDF parser library not found. Please reinstall the plugin to restore required files.', 'webequipe-pdf-search' );
			$error = sanitize_text_field( $error );
			Database::set_index_error( $attachment_id, $error );
			webequipe_pdf_search_log( "Failed to index PDF #{$attachment_id}: {$error}", 'ERROR' );
			do_action( 'webequipe_pdf_search_index_failed', $attachment_id, $error );
			return false;
		}

		$settings = Database::get_settings();
		$per_pdf  = isset( $settings['processing_timeout'] ) ? (int) $settings['processing_timeout'] : 60;
		$per_pdf  = max( 10, min( 300, $per_pdf ) );
		// Reset timer per PDF so batch AJAX gets full allowance each item (PHP default often 30s).
		webequipe_pdf_search_set_indexing_time_limit( $per_pdf + 30 );

		// Fire action before indexing.
		do_action( 'webequipe_pdf_search_before_index', $attachment_id );

		$file_path = get_attached_file( $attachment_id );

		if ( ! $file_path || ! file_exists( $file_path ) ) {
			$error = __( 'PDF file not found on server.', 'webequipe-pdf-search' );
			$error = sanitize_text_field( $error );
			Database::set_index_error( $attachment_id, $error );
			webequipe_pdf_search_log( "Failed to index PDF #{$attachment_id}: {$error}", 'ERROR' );
			do_action( 'webequipe_pdf_search_index_failed', $attachment_id, $error );
			return false;
		}

		// Read first bytes directly — WP_Filesystem may use FTP and fatals in admin-ajax when unconnected.
		$raw    = file_get_contents( $file_path, false, null, 0, 4 );
		$header = ( false !== $raw && strlen( $raw ) >= 4 ) ? substr( $raw, 0, 4 ) : false;

		if ( false === $header || '%PDF' !== $header ) {
			$error = __( 'Invalid PDF file format or file is not readable.', 'webequipe-pdf-search' );
			$error = sanitize_text_field( $error );
			Database::set_index_error( $attachment_id, $error );
			webequipe_pdf_search_log( "Failed to index PDF #{$attachment_id}: {$error}", 'ERROR' );
			do_action( 'webequipe_pdf_search_index_failed', $attachment_id, $error );
			return false;
		}

		try {
			// Parse PDF.
			$parser = new Parser();
			$pdf    = $parser->parseFile( $file_path );

			// Extract text.
			$text = $pdf->getText();

			// Get PDF details.
			$details    = $pdf->getDetails();
			$title      = isset( $details['Title'] ) ? $details['Title'] : get_the_title( $attachment_id );
			$pages      = $pdf->getPages();
			$page_count = count( $pages );

			// Clean and sanitize text.
			$text = apply_filters( 'webequipe_pdf_search_extracted_content', $text, $attachment_id );

			// Get file info.
			$file_url = wp_get_attachment_url( $attachment_id );
			$filename = basename( $file_path );
			$filesize = filesize( $file_path );

			// Store in database.
			$data = array(
				'post_id'      => $attachment_id,
				'pdf_title'    => $title,
				'pdf_content'  => $text,
				'pdf_url'      => $file_url,
				'pdf_filename' => $filename,
				'pdf_filesize' => $filesize,
				'page_count'   => $page_count,
			);

			$success = Database::upsert_pdf( $data );

			if ( $success ) {
				// Store backup in post meta (compressed).
				update_post_meta( $attachment_id, '_webequipe_pdf_extracted_text', gzcompress( $text, 6 ) );

				// Clear error status.
				Database::clear_index_error( $attachment_id );
				update_post_meta( $attachment_id, '_webequipe_pdf_indexing_status', 'completed' );

				// Fire action after successful indexing.
				do_action( 'webequipe_pdf_search_after_index', $attachment_id, true );

				webequipe_pdf_search_log( "Successfully indexed PDF #{$attachment_id}: {$filename}", 'INFO' );
				return true;
			} else {
				$db_error = Database::get_last_upsert_error();
				if ( empty( $db_error ) ) {
					global $wpdb;
					$db_error = ! empty( $wpdb->last_error ) ? $wpdb->last_error : __( 'Unknown database error', 'webequipe-pdf-search' );
				}

				$error = sprintf(
					/* translators: %s: database error message */
					__( 'Failed to save PDF data to database. Error: %s', 'webequipe-pdf-search' ),
					$db_error
				);
				$error = sanitize_text_field( $error );
				Database::set_index_error( $attachment_id, $error );
				webequipe_pdf_search_log( "Failed to index PDF #{$attachment_id}: {$error}", 'ERROR' );
				do_action( 'webequipe_pdf_search_index_failed', $attachment_id, $error );
				return false;
			}
		} catch ( \Exception $e ) {
			$error = sprintf(
				/* translators: %s: exception message */
				__( 'PDF parsing error: %s', 'webequipe-pdf-search' ),
				$e->getMessage()
			);
			$error = sanitize_text_field( $error );
			Database::set_index_error( $attachment_id, $error );
			webequipe_pdf_search_log( "Failed to index PDF #{$attachment_id}: {$error}", 'ERROR' );
			do_action( 'webequipe_pdf_search_index_failed', $attachment_id, $error );
			return false;
		}
	}

	/**
	 * Re-index all PDFs
	 *
	 * @since 1.0.0
	 * @param int $offset Offset for batch processing.
	 * @param int $limit Number of PDFs to process.
	 * @return array Results array with success count and errors
	 */
	public function reindex_all( $offset = 0, $limit = 10 ) {
		$results = array(
			'success' => 0,
			'failed'  => 0,
			'errors'  => array(),
		);

		$attachments = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_mime_type' => 'application/pdf',
				'post_status'    => 'inherit',
				'fields'         => 'ids',
				'posts_per_page' => $limit,
				'offset'         => $offset,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		foreach ( $attachments as $attachment_id ) {
			// Skip excluded PDFs.
			if ( get_post_meta( $attachment_id, '_webequipe_pdf_search_excluded', true ) ) {
				continue;
			}

			$success = $this->index_pdf( $attachment_id );
			if ( $success ) {
				++$results['success'];
			} else {
				++$results['failed'];
				$error = get_post_meta( $attachment_id, '_webequipe_pdf_index_error', true );
				if ( $error ) {
					$results['errors'][ $attachment_id ] = $error;
				}
			}
		}

		return $results;
	}
}
