<?php
/**
 * Database operations for PDF Search plugin
 *
 * @package WebEquipe\PDFSearch
 * @since 1.0.0
 */

namespace WebEquipe\PDFSearch;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database class for managing PDF search index table
 */
class Database {
	/**
	 * Last error message from upsert_pdf (when it returns false).
	 * Used so callers can show a message even when $wpdb->last_error is empty.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	private static $last_upsert_error = '';

	/**
	 * Get the last error message set by upsert_pdf.
	 *
	 * @since 1.0.0
	 * @return string
	 */
	public static function get_last_upsert_error() {
		return self::$last_upsert_error;
	}

	/**
	 * Check if a custom table exists.
	 *
	 * @since 1.0.0
	 * @param string $table_name Table name.
	 * @return bool
	 */
	private static function table_exists( $table_name ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom table existence check; no caching to avoid stale state.
		$exists = $wpdb->get_var(
			$wpdb->prepare(
				'SHOW TABLES LIKE %s',
				$table_name
			)
		);

		return ( $exists === $table_name );
	}

	/**
	 * Get the table name.
	 *
	 * @since 1.0.0
	 * @return string Table name with prefix
	 */
	public static function get_table_name() {
		global $wpdb;
		// Table name is built from trusted $wpdb->prefix and hardcoded suffix.
		// No esc_sql() needed - WordPress.org guidelines prohibit esc_sql() for SQL structure.
		return $wpdb->prefix . 'webequipe_pdf_search_index';
	}

	/**
	 * Create the custom database table.
	 *
	 * Uses dbDelta() for CREATE TABLE (WordPress upgrade API). Table name and
	 * charset come from get_table_name() and $wpdb->get_charset_collate() only (no user input).
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function create_table() {
		global $wpdb;

		$table_name      = self::get_table_name();
		$charset_collate = $wpdb->get_charset_collate();

		// Create table without FULLTEXT index. dbDelta() expects this format; values from WP APIs only.
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Trusted: get_table_name(), get_charset_collate().
		$sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			post_id bigint(20) NOT NULL,
			pdf_title varchar(500) NOT NULL DEFAULT '',
			pdf_content longtext NOT NULL,
			pdf_url varchar(1000) NOT NULL DEFAULT '',
			pdf_filename varchar(255) NOT NULL DEFAULT '',
			pdf_filesize bigint(20) NOT NULL DEFAULT 0,
			page_count int(11) NOT NULL DEFAULT 0,
			indexed_date datetime NOT NULL,
			last_modified datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY post_id (post_id),
			KEY indexed_date (indexed_date)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		// Verify table was created (prepare() used for safety).
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time table check during activation.
		$table_exists = $wpdb->get_var(
			$wpdb->prepare(
				'SHOW TABLES LIKE %s',
				$table_name
			)
		);

		if ( $table_exists !== $table_name ) {
			$error = 'Failed to create database table: ' . $table_name;
			if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
				webequipe_pdf_search_log( $error, 'ERROR' );
			}
			return;
		}

		// Add FULLTEXT index via prepare() for table name (WP 6.2+ %i). Failures ignored; LIKE search still works.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom table FULLTEXT index; one-time activation only.
		$wpdb->query(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange -- FULLTEXT index on custom table during activation.
				'ALTER TABLE %i ADD FULLTEXT KEY pdf_content_search (pdf_title, pdf_content)',
				$table_name
			)
		);
	}

	/**
	 * Set default plugin options
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function set_default_options() {
		$defaults = array(
			'enable_indexing'     => true,
			'enable_search'       => true,
			'max_file_size'       => 52428800, // 50MB in bytes
			'excerpt_length'      => 200,
			'show_pdf_icon'       => true,
			'show_file_size'      => true,
			'show_page_count'     => true,
			'show_date'           => false,
			'show_modified_date'  => false,
			'show_author'         => false,
			'show_preview'        => false,
			'show_summary'        => true,
			'enable_debug'        => false,
			'memory_limit'        => '256M',
			'processing_timeout'  => 60,
			'enable_background'   => true,
			'delete_on_uninstall' => false,
			'pdf_icon_type'       => 'svg',
			'css_class_prefix'    => 'webequipe-pdf',
			'batch_size'          => 10,
			'cron_schedule'       => 'hourly',
		);

		add_option( 'webequipe_pdf_search_settings', $defaults );
		add_option( 'webequipe_pdf_search_version', WEBEQUIPE_PDF_SEARCH_VERSION );
		add_option( 'webequipe_pdf_search_error_count', 0 );
	}

	/**
	 * Get plugin settings
	 *
	 * @since 1.0.0
	 * @return array Plugin settings
	 */
	public static function get_settings() {
		$defaults = array(
			'enable_indexing'     => true,
			'enable_search'       => true,
			'max_file_size'       => 52428800,
			'excerpt_length'      => 200,
			'show_pdf_icon'       => true,
			'show_file_size'      => true,
			'show_page_count'     => true,
			'show_date'           => false,
			'show_modified_date'  => false,
			'show_author'         => false,
			'show_preview'        => false,
			'show_summary'        => true,
			'enable_debug'        => false,
			'memory_limit'        => '256M',
			'processing_timeout'  => 60,
			'enable_background'   => true,
			'delete_on_uninstall' => false,
			'pdf_icon_type'       => 'svg',
			'css_class_prefix'    => 'webequipe-pdf',
			'batch_size'          => 10,
			'cron_schedule'       => 'hourly',
		);

		$settings = wp_parse_args( get_option( 'webequipe_pdf_search_settings', array() ), $defaults );

		// Migrate old 'emoji' icon type to 'svg' for better default display.
		if ( isset( $settings['pdf_icon_type'] ) && 'emoji' === $settings['pdf_icon_type'] ) {
			$settings['pdf_icon_type'] = 'svg';
			update_option( 'webequipe_pdf_search_settings', $settings );
		}

		// Normalize boolean-like settings to real booleans so checks like if ( $settings['show_pdf_icon'] ) work reliably.
		$boolean_fields = array(
			'enable_indexing',
			'enable_search',
			'show_pdf_icon',
			'show_file_size',
			'show_page_count',
			'show_date',
			'show_modified_date',
			'show_author',
			'show_preview',
			'show_summary',
			'enable_debug',
			'enable_background',
			'delete_on_uninstall',
		);

		foreach ( $boolean_fields as $field ) {
			if ( isset( $settings[ $field ] ) ) {
				$settings[ $field ] = (bool) $settings[ $field ];
			}
		}

		return $settings;
	}

	/**
	 * Update plugin settings
	 *
	 * @since 1.0.0
	 * @param array $settings Settings to update.
	 * @return bool True on success, false on failure
	 */
	public static function update_settings( $settings ) {
		return update_option( 'webequipe_pdf_search_settings', $settings );
	}

	/**
	 * Get indexed PDF data by post ID
	 *
	 * @since 1.0.0
	 * @param int $post_id Attachment post ID.
	 * @return object|null PDF data object or null if not found
	 */
	public static function get_indexed_pdf( $post_id ) {
		global $wpdb;

		$post_id = absint( $post_id );
		if ( empty( $post_id ) ) {
			return null;
		}

		$table_name = self::get_table_name();

		// Check if table exists before querying.
		if ( ! self::table_exists( $table_name ) ) {
			// Table doesn't exist, return null.
			return null;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom index table; no caching to ensure fresh data.
		$result = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT * FROM %i WHERE post_id = %d',
				$table_name,
				$post_id
			),
			OBJECT
		);

		// Log database errors if any.
		if ( ! empty( $wpdb->last_error ) && function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
			webequipe_pdf_search_log( 'Database error in get_indexed_pdf: ' . $wpdb->last_error . ' | Post ID: ' . $post_id, 'ERROR' );
		}

		return $result;
	}

	/**
	 * Insert or update PDF index entry
	 *
	 * @since 1.0.0
	 * @param array $data PDF data to store.
	 * @return bool True on success, false on failure
	 */
	public static function upsert_pdf( $data ) {
		global $wpdb;

		$table_name = self::get_table_name();

		// Create table if it does not exist (e.g. activation was skipped or failed).
		if ( ! self::table_exists( $table_name ) ) {
			self::create_table();
			if ( ! self::table_exists( $table_name ) ) {
				self::$last_upsert_error = 'Database table does not exist: ' . $table_name . '. Please deactivate and reactivate the plugin.';
				if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
					webequipe_pdf_search_log( self::$last_upsert_error, 'ERROR' );
				}
				return false;
			}
		}

		$defaults = array(
			'post_id'       => 0,
			'pdf_title'     => '',
			'pdf_content'   => '',
			'pdf_url'       => '',
			'pdf_filename'  => '',
			'pdf_filesize'  => 0,
			'page_count'    => 0,
			'indexed_date'  => current_time( 'mysql' ),
			'last_modified' => current_time( 'mysql' ),
		);

		$data = wp_parse_args( $data, $defaults );

		// Validate post_id.
		if ( empty( $data['post_id'] ) || $data['post_id'] <= 0 ) {
			self::$last_upsert_error = 'Invalid post_id.';
			if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
				webequipe_pdf_search_log( 'Invalid post_id: ' . $data['post_id'], 'ERROR' );
			}
			return false;
		}

		// Sanitize data.
		$data['post_id']   = absint( $data['post_id'] );
		$data['pdf_title'] = sanitize_text_field( $data['pdf_title'] );

		// Sanitize PDF content - ensure it's valid UTF-8 and safe for database.
		$data['pdf_content'] = wp_strip_all_tags( $data['pdf_content'] );

		// Remove null bytes and other problematic characters first.
		$data['pdf_content'] = str_replace( "\0", '', $data['pdf_content'] );

		// Ensure valid UTF-8 encoding.
		if ( function_exists( 'mb_convert_encoding' ) ) {
			// Remove invalid UTF-8 sequences.
			$data['pdf_content'] = mb_convert_encoding( $data['pdf_content'], 'UTF-8', 'UTF-8' );
		}

		// Remove 4-byte UTF-8 characters (emojis, etc.) that might cause issues with utf8mb3.
		$data['pdf_content'] = preg_replace( '/[\x{10000}-\x{10FFFF}]/u', '', $data['pdf_content'] );

		$data['pdf_url']      = esc_url_raw( $data['pdf_url'] );
		$data['pdf_filename'] = sanitize_file_name( $data['pdf_filename'] );
		$data['pdf_filesize'] = absint( $data['pdf_filesize'] );
		$data['page_count']   = absint( $data['page_count'] );

		// Limit field lengths to match database schema.
		if ( strlen( $data['pdf_title'] ) > 500 ) {
			$data['pdf_title'] = substr( $data['pdf_title'], 0, 500 );
		}
		if ( strlen( $data['pdf_url'] ) > 1000 ) {
			$data['pdf_url'] = substr( $data['pdf_url'], 0, 1000 );
		}
		if ( strlen( $data['pdf_filename'] ) > 255 ) {
			$data['pdf_filename'] = substr( $data['pdf_filename'], 0, 255 );
		}

		// Clean content: remove multiple spaces, line breaks, control characters.
		$data['pdf_content'] = preg_replace( '/\s+/', ' ', $data['pdf_content'] );
		$data['pdf_content'] = preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $data['pdf_content'] );
		$data['pdf_content'] = trim( $data['pdf_content'] );

		// Final UTF-8 validation and cleaning.
		if ( function_exists( 'mb_check_encoding' ) && ! mb_check_encoding( $data['pdf_content'], 'UTF-8' ) ) {
			// Force conversion to UTF-8, removing invalid sequences.
			$data['pdf_content'] = mb_convert_encoding( $data['pdf_content'], 'UTF-8', 'UTF-8' );
		}

		// Use iconv to remove invalid UTF-8 characters (more reliable approach).
		if ( function_exists( 'iconv' ) ) {
			$data['pdf_content'] = iconv( 'UTF-8', 'UTF-8//IGNORE//TRANSLIT', $data['pdf_content'] );
		}

		// Final validation: ensure the string is valid UTF-8 for MySQL.
		// MySQL utf8mb4 can handle 4-byte characters, but if using utf8mb3, we need to remove them.
		// Check if we're using utf8mb4 by checking the charset_collate.
		global $wpdb;
		$charset = $wpdb->get_charset_collate();

		// If not using utf8mb4, remove 4-byte UTF-8 characters.
		if ( strpos( $charset, 'utf8mb4' ) === false ) {
			$data['pdf_content'] = preg_replace( '/[\x{10000}-\x{10FFFF}]/u', '', $data['pdf_content'] );
		}

		// If content became empty after cleaning, set to single space to avoid NOT NULL constraint violation.
		if ( empty( trim( $data['pdf_content'] ) ) ) {
			if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
				webequipe_pdf_search_log( 'PDF content became empty after sanitization for post_id: ' . $data['post_id'], 'WARNING' );
			}
			$data['pdf_content'] = ' '; // Set to single space to avoid NOT NULL constraint violation.
		}

		// Limit content size to 50,000 characters AFTER all cleaning.
		if ( strlen( $data['pdf_content'] ) > 50000 ) {
			$data['pdf_content'] = mb_substr( $data['pdf_content'], 0, 50000, 'UTF-8' );
		}

		// Check if entry exists.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom index table; no caching to ensure correct upsert.
		$existing = $wpdb->get_var(
			$wpdb->prepare(
				'SELECT id FROM %i WHERE post_id = %d',
				$table_name,
				$data['post_id']
			)
		);
		$existing = (int) $existing;

		// Clear any previous database errors.
		$wpdb->last_error = '';
		$wpdb->last_query = '';

		if ( $existing ) {
			// Update existing entry.
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom index table update; no caching to ensure fresh index.
			$result = $wpdb->update(
				$table_name,
				array(
					'pdf_title'     => $data['pdf_title'],
					'pdf_content'   => $data['pdf_content'],
					'pdf_url'       => $data['pdf_url'],
					'pdf_filename'  => $data['pdf_filename'],
					'pdf_filesize'  => $data['pdf_filesize'],
					'page_count'    => $data['page_count'],
					'last_modified' => $data['last_modified'],
				),
				array( 'post_id' => $data['post_id'] ),
				array( '%s', '%s', '%s', '%s', '%d', '%d', '%s' ),
				array( '%d' )
			);

			// Update returns number of rows affected (0 if no change, false on error).
			if ( false === $result ) {
				self::$last_upsert_error = ! empty( $wpdb->last_error ) ? $wpdb->last_error : 'Update operation failed';
				if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
					webequipe_pdf_search_log( 'Database update failed for post_id ' . $data['post_id'] . ': ' . self::$last_upsert_error . ' | Query: ' . $wpdb->last_query, 'ERROR' );
				}
				return false;
			}
		} else {
			// Insert new entry - ensure only valid columns are included.
			$insert_data = array(
				'post_id'       => $data['post_id'],
				'pdf_title'     => $data['pdf_title'],
				'pdf_content'   => $data['pdf_content'],
				'pdf_url'       => $data['pdf_url'],
				'pdf_filename'  => $data['pdf_filename'],
				'pdf_filesize'  => $data['pdf_filesize'],
				'page_count'    => $data['page_count'],
				'indexed_date'  => $data['indexed_date'],
				'last_modified' => $data['last_modified'],
			);

			// Validate data before insert.
			if ( empty( $insert_data['indexed_date'] ) || empty( $insert_data['last_modified'] ) ) {
				self::$last_upsert_error = 'Invalid date values for index entry.';
				if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
					webequipe_pdf_search_log( 'Invalid date values for post_id: ' . $data['post_id'], 'ERROR' );
				}
				return false;
			}

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom index table insert required.
			$result = $wpdb->insert(
				$table_name,
				$insert_data,
				array( '%d', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s' )
			);

			if ( false === $result ) {
				self::$last_upsert_error = ! empty( $wpdb->last_error ) ? $wpdb->last_error : 'Insert operation failed';

				if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
					$debug_info = 'Post ID: ' . $data['post_id'] .
						' | Title length: ' . strlen( $data['pdf_title'] ) .
						' | URL length: ' . strlen( $data['pdf_url'] ) .
						' | Filename length: ' . strlen( $data['pdf_filename'] ) .
						' | Content length: ' . strlen( $data['pdf_content'] ) .
						' | Query: ' . $wpdb->last_query;
					webequipe_pdf_search_log( 'Database insert failed: ' . self::$last_upsert_error . ' | ' . $debug_info, 'ERROR' );
				}
				return false;
			}
		}

		// Success - clear last error.
		self::$last_upsert_error = '';
		return true;
	}

	/**
	 * Delete PDF from index
	 *
	 * @since 1.0.0
	 * @param int $post_id Attachment post ID.
	 * @return bool True on success, false on failure
	 */
	public static function delete_pdf( $post_id ) {
		global $wpdb;

		$table_name = self::get_table_name();
		$post_id    = absint( $post_id );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom index table delete; no caching to ensure index consistency.
		$result = $wpdb->delete(
			$table_name,
			array( 'post_id' => $post_id ),
			array( '%d' )
		);

		if ( false !== $result ) {
			return true;
		}

		return false;
	}

	/**
	 * Get indexing statistics
	 *
	 * @since 1.0.0
	 * @return array Statistics array
	 */
	public static function get_statistics() {
		global $wpdb;

		$table_name = self::get_table_name();

		$stats = array(
			'total_indexed'    => 0,
			'total_in_library' => 0,
			'percentage'       => 0,
			'last_index_date'  => null,
			'failed_count'     => 0,
		);

		// Get total indexed.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom index table; no caching to ensure accurate stats.
		$stats['total_indexed'] = (int) $wpdb->get_var(
			$wpdb->prepare(
				'SELECT COUNT(*) FROM %i',
				$table_name
			)
		);

		// Get total PDFs in media library.
		$stats['total_in_library'] = 0;
		$counts                    = wp_count_attachments( 'application/pdf' );
		if ( $counts ) {
			foreach ( (array) $counts as $count ) {
				$stats['total_in_library'] += (int) $count;
			}
		}

		// Calculate percentage.
		if ( $stats['total_in_library'] > 0 ) {
			$stats['percentage'] = round( ( $stats['total_indexed'] / $stats['total_in_library'] ) * 100, 1 );
		}

		// Get last index date.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom index table; no caching to ensure accurate stats.
		$stats['last_index_date'] = $wpdb->get_var(
			$wpdb->prepare(
				'SELECT MAX(indexed_date) FROM %i',
				$table_name
			)
		);

		// Get failed count from stored counter to avoid slow meta queries.
		$stats['failed_count'] = self::get_error_count();

		return $stats;
	}

	/**
	 * Set index error for a PDF and maintain the error counter.
	 *
	 * @since 1.0.0
	 * @param int    $post_id Attachment post ID.
	 * @param string $message Error message.
	 * @return void
	 */
	public static function set_index_error( $post_id, $message ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return;
		}

		$had_error = (bool) get_post_meta( $post_id, '_webequipe_pdf_index_error', true );
		$message   = sanitize_text_field( $message );
		update_post_meta( $post_id, '_webequipe_pdf_index_error', $message );

		if ( ! $had_error ) {
			self::adjust_error_count( 1 );
		}
	}

	/**
	 * Clear index error for a PDF and maintain the error counter.
	 *
	 * @since 1.0.0
	 * @param int $post_id Attachment post ID.
	 * @return void
	 */
	public static function clear_index_error( $post_id ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return;
		}

		$had_error = (bool) get_post_meta( $post_id, '_webequipe_pdf_index_error', true );
		delete_post_meta( $post_id, '_webequipe_pdf_index_error' );

		if ( $had_error ) {
			self::adjust_error_count( -1 );
		}
	}

	/**
	 * Get the current error count.
	 *
	 * @since 1.0.0
	 * @return int
	 */
	public static function get_error_count() {
		return (int) get_option( 'webequipe_pdf_search_error_count', 0 );
	}

	/**
	 * Adjust the stored error count.
	 *
	 * @since 1.0.0
	 * @param int $delta Amount to adjust by.
	 * @return void
	 */
	private static function adjust_error_count( $delta ) {
		$count = (int) get_option( 'webequipe_pdf_search_error_count', 0 );
		$count = max( 0, $count + (int) $delta );
		update_option( 'webequipe_pdf_search_error_count', $count );
	}
}
