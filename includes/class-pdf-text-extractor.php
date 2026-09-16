<?php
/**
 * PDF text extraction via Poppler pdftotext with smalot fallback.
 *
 * @package WebEquipe\PDFSearch
 * @since 2.1.0
 */

namespace WebEquipe\PDFSearch;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Smalot\PdfParser\Config;
use Smalot\PdfParser\Parser;

/**
 * Extracts plain text from PDF pages using the best available engine on the server.
 */
class PDF_Text_Extractor {

	const ENGINE_PDFTOTEXT = 'pdftotext';

	const ENGINE_SMALOT = 'smalot';

	const TRANSIENT_AVAILABLE = 'webequipe_pdf_search_pdftotext_available';

	const TRANSIENT_PATH = 'webequipe_pdf_search_pdftotext_path';

	/**
	 * Engine used for the most recent extract_page_text() call.
	 *
	 * @var string
	 */
	private static $last_engine = '';

	/**
	 * Primary engine recorded for the current indexing job.
	 *
	 * @var string
	 */
	private static $job_engine = '';

	/**
	 * Parsed smalot documents keyed by file path hash (per request).
	 *
	 * @var array<string, object>
	 */
	private static $smalot_documents = array();

	/**
	 * Reset per-job engine tracking.
	 *
	 * @since 2.1.0
	 * @return void
	 */
	public static function reset_job_engine() {
		self::$job_engine = '';
	}

	/**
	 * Engine used for the current indexing job.
	 *
	 * @since 2.1.0
	 * @return string pdftotext|smalot
	 */
	public static function get_job_engine() {
		if ( '' !== self::$job_engine ) {
			return self::$job_engine;
		}

		return self::get_active_engine();
	}

	/**
	 * Engine used for the most recent page extraction.
	 *
	 * @since 2.1.0
	 * @return string
	 */
	public static function get_last_engine_used() {
		return self::$last_engine;
	}

	/**
	 * Whether Poppler pdftotext is available on this server.
	 *
	 * @since 2.1.0
	 * @return bool
	 */
	public static function is_pdftotext_available() {
		$cached = get_transient( self::TRANSIENT_AVAILABLE );
		if ( false !== $cached && (int) $cached ) {
			$cached_path = get_transient( self::TRANSIENT_PATH );
			if ( is_string( $cached_path ) && self::is_valid_pdftotext_path( $cached_path ) ) {
				return true;
			}

			self::invalidate_pdftotext_cache();
		}

		$available = self::detect_pdftotext();
		set_transient( self::TRANSIENT_AVAILABLE, $available ? 1 : 0, DAY_IN_SECONDS );

		return $available;
	}

	/**
	 * Preferred extraction engine for this server.
	 *
	 * @since 2.1.0
	 * @return string pdftotext|smalot
	 */
	public static function get_active_engine() {
		return self::is_pdftotext_available() ? self::ENGINE_PDFTOTEXT : self::ENGINE_SMALOT;
	}

	/**
	 * Extract text for a single PDF page.
	 *
	 * @since 2.1.0
	 * @param string $file_path Absolute path to the PDF file.
	 * @param int    $page_num  1-based page number.
	 * @return string Extracted text (may be empty).
	 */
	public static function extract_page_text( $file_path, $page_num ) {
		$file_path = self::normalize_file_path( $file_path );
		$page_num  = absint( $page_num );

		if ( ! $file_path || $page_num < 1 ) {
			self::$last_engine = self::ENGINE_SMALOT;
			return '';
		}

		if ( self::is_pdftotext_available() ) {
			$text = self::extract_with_pdftotext( $file_path, $page_num );
			if ( '' !== $text ) {
				self::$last_engine = self::ENGINE_PDFTOTEXT;
				self::note_job_engine( self::ENGINE_PDFTOTEXT );
				return $text;
			}
		}

		$text              = self::extract_with_smalot( $file_path, $page_num );
		self::$last_engine = self::ENGINE_SMALOT;
		self::note_job_engine( self::ENGINE_SMALOT );

		return $text;
	}

	/**
	 * Record the first engine used during an indexing job.
	 *
	 * @since 2.1.0
	 * @param string $engine Engine identifier.
	 * @return void
	 */
	private static function note_job_engine( $engine ) {
		if ( '' === self::$job_engine ) {
			self::$job_engine = $engine;
		}
	}

	/**
	 * Normalize and validate a PDF file path.
	 *
	 * @since 2.1.0
	 * @param string $file_path Raw file path.
	 * @return string Empty string when invalid.
	 */
	private static function normalize_file_path( $file_path ) {
		$file_path = (string) $file_path;
		if ( '' === $file_path || ! is_file( $file_path ) || ! is_readable( $file_path ) ) {
			return '';
		}

		$real_path = realpath( $file_path );
		if ( false === $real_path ) {
			return '';
		}

		return $real_path;
	}

	/**
	 * Detect whether pdftotext is installed and executable.
	 *
	 * @since 2.1.0
	 * @return bool
	 */
	private static function detect_pdftotext() {
		if ( ! self::is_proc_open_allowed() ) {
			return false;
		}

		$cached_path = get_transient( self::TRANSIENT_PATH );
		if ( is_string( $cached_path ) && self::is_valid_pdftotext_path( $cached_path ) && self::verify_pdftotext_binary( $cached_path ) ) {
			return true;
		}

		foreach ( self::get_pdftotext_candidates() as $candidate ) {
			if ( ! self::is_valid_pdftotext_path( $candidate ) ) {
				continue;
			}

			if ( self::verify_pdftotext_binary( $candidate ) ) {
				set_transient( self::TRANSIENT_PATH, $candidate, DAY_IN_SECONDS );
				set_transient( self::TRANSIENT_AVAILABLE, 1, DAY_IN_SECONDS );
				return true;
			}
		}

		self::invalidate_pdftotext_cache();

		return false;
	}

	/**
	 * Candidate pdftotext binary paths (absolute only).
	 *
	 * @since 2.1.0
	 * @return string[]
	 */
	private static function get_pdftotext_candidates() {
		$candidates = array(
			'/usr/bin/pdftotext',
			'/usr/local/bin/pdftotext',
			'/bin/pdftotext',
		);

		$path_env = getenv( 'PATH' );
		if ( is_string( $path_env ) && '' !== $path_env ) {
			foreach ( explode( PATH_SEPARATOR, $path_env ) as $directory ) {
				$directory = trim( $directory );
				if ( '' === $directory ) {
					continue;
				}

				$candidates[] = rtrim( $directory, '/' ) . '/pdftotext';
			}
		}

		$resolved = array();
		foreach ( $candidates as $candidate ) {
			$candidate = self::resolve_binary_path( $candidate );
			if ( '' !== $candidate ) {
				$resolved[ $candidate ] = $candidate;
			}
		}

		return array_values( $resolved );
	}

	/**
	 * Resolve a binary path to an absolute, executable location.
	 *
	 * @since 2.1.0
	 * @param string $binary Binary path candidate.
	 * @return string Empty string when not executable.
	 */
	private static function resolve_binary_path( $binary ) {
		$binary = (string) $binary;
		if ( '' === $binary ) {
			return '';
		}

		if ( ! is_file( $binary ) || ! is_executable( $binary ) ) {
			return '';
		}

		$real_path = realpath( $binary );

		return ( false !== $real_path ) ? $real_path : '';
	}

	/**
	 * Whether a cached pdftotext path is usable.
	 *
	 * @since 2.1.0
	 * @param string $binary Binary path.
	 * @return bool
	 */
	private static function is_valid_pdftotext_path( $binary ) {
		return '' !== self::resolve_binary_path( $binary );
	}

	/**
	 * Clear cached pdftotext availability.
	 *
	 * @since 2.1.0
	 * @return void
	 */
	private static function invalidate_pdftotext_cache() {
		delete_transient( self::TRANSIENT_AVAILABLE );
		delete_transient( self::TRANSIENT_PATH );
	}

	/**
	 * Whether proc_open can be used on this host.
	 *
	 * @since 2.1.0
	 * @return bool
	 */
	private static function is_proc_open_allowed() {
		if ( ! function_exists( 'proc_open' ) ) {
			return false;
		}

		$disabled = ini_get( 'disable_functions' );
		if ( ! is_string( $disabled ) || '' === $disabled ) {
			return true;
		}

		$disabled = array_map( 'trim', explode( ',', strtolower( $disabled ) ) );

		return ! in_array( 'proc_open', $disabled, true );
	}

	/**
	 * Verify a pdftotext binary responds to -v.
	 *
	 * @since 2.1.0
	 * @param string $binary Binary name or path.
	 * @return bool
	 */
	private static function verify_pdftotext_binary( $binary ) {
		$binary = self::resolve_binary_path( $binary );
		if ( '' === $binary ) {
			return false;
		}

		$descriptors = array(
			0 => array( 'pipe', 'r' ),
			1 => array( 'pipe', 'w' ),
			2 => array( 'pipe', 'w' ),
		);

		$result = self::run_proc_open(
			array( $binary, '-v' ),
			$descriptors
		);

		if ( empty( $result['process'] ) || empty( $result['pipes'] ) ) {
			return false;
		}

		$pipes = $result['pipes'];

		self::close_proc_pipes( $pipes );
		$stderr    = stream_get_contents( $pipes[2] );
		$stdout    = stream_get_contents( $pipes[1] );
		$exit_code = self::close_proc_process( $result['process'], $pipes );

		if ( 0 !== $exit_code ) {
			return false;
		}

		$combined = $stdout . $stderr;

		return false !== stripos( $combined, 'pdftotext' );
	}

	/**
	 * Run proc_open while suppressing PHP warnings from posix_spawn failures.
	 *
	 * @since 2.1.0
	 * @param array $command     Command array.
	 * @param array $descriptors Descriptor spec.
	 * @return array{process: resource|false, pipes: array<int, resource>|null}
	 */
	private static function run_proc_open( $command, $descriptors ) {
		$process = null;
		$pipes   = null;

		// phpcs:ignore Generic.PHP.ForbiddenFunctions.Found, WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.PHP.DiscouragedPHPFunctions.system_calls_proc_open -- Optional Poppler extraction with smalot fallback.
		$process = @proc_open( $command, $descriptors, $pipes );

		if ( ! is_resource( $process ) ) {
			return array(
				'process' => false,
				'pipes'   => null,
			);
		}

		return array(
			'process' => $process,
			'pipes'   => $pipes,
		);
	}

	/**
	 * Close stdin on proc_open pipe handles.
	 *
	 * @since 2.1.0
	 * @param array<int, resource> $pipes Pipe handles from proc_open().
	 * @return void
	 */
	private static function close_proc_pipes( array $pipes ) {
		if ( ! isset( $pipes[0] ) || ! is_resource( $pipes[0] ) ) {
			return;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- proc_open pipe handle, not a filesystem path.
		fclose( $pipes[0] );
	}

	/**
	 * Read remaining proc_open output and close the process.
	 *
	 * @since 2.1.0
	 * @param resource             $process Process handle.
	 * @param array<int, resource> $pipes   Pipe handles from proc_open().
	 * @return int Exit code.
	 */
	private static function close_proc_process( $process, array $pipes ) {
		if ( isset( $pipes[1] ) && is_resource( $pipes[1] ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- proc_open pipe handle, not a filesystem path.
			fclose( $pipes[1] );
		}

		if ( isset( $pipes[2] ) && is_resource( $pipes[2] ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- proc_open pipe handle, not a filesystem path.
			fclose( $pipes[2] );
		}

		// phpcs:ignore Generic.PHP.ForbiddenFunctions.Found -- Closes optional Poppler pdftotext subprocess.
		return proc_close( $process );
	}

	/**
	 * Resolve the cached pdftotext binary path.
	 *
	 * @since 2.1.0
	 * @return string
	 */
	private static function get_pdftotext_binary() {
		$cached_path = get_transient( self::TRANSIENT_PATH );
		if ( is_string( $cached_path ) ) {
			$cached_path = self::resolve_binary_path( $cached_path );
			if ( '' !== $cached_path ) {
				return $cached_path;
			}
		}

		if ( self::detect_pdftotext() ) {
			$cached_path = get_transient( self::TRANSIENT_PATH );
			if ( is_string( $cached_path ) ) {
				return self::resolve_binary_path( $cached_path );
			}
		}

		return '';
	}

	/**
	 * Extract one page with Poppler pdftotext.
	 *
	 * @since 2.1.0
	 * @param string $file_path Absolute PDF path.
	 * @param int    $page_num  1-based page number.
	 * @return string
	 */
	private static function extract_with_pdftotext( $file_path, $page_num ) {
		$binary = self::get_pdftotext_binary();
		if ( '' === $binary ) {
			return '';
		}

		$descriptors = array(
			0 => array( 'pipe', 'r' ),
			1 => array( 'pipe', 'w' ),
			2 => array( 'pipe', 'w' ),
		);

		$command = array(
			$binary,
			'-f',
			(string) $page_num,
			'-l',
			(string) $page_num,
			'-enc',
			'UTF-8',
			$file_path,
			'-',
		);

		$result = self::run_proc_open( $command, $descriptors );
		if ( empty( $result['process'] ) || empty( $result['pipes'] ) ) {
			self::invalidate_pdftotext_cache();
			return '';
		}

		$pipes = $result['pipes'];

		self::close_proc_pipes( $pipes );
		$stdout    = stream_get_contents( $pipes[1] );
		$stderr    = stream_get_contents( $pipes[2] );
		$exit_code = self::close_proc_process( $result['process'], $pipes );

		if ( 0 !== $exit_code ) {
			if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
				webequipe_pdf_search_log(
					sprintf(
						'pdftotext failed for page %1$d (exit %2$d): %3$s',
						$page_num,
						$exit_code,
						trim( (string) $stderr )
					),
					'DEBUG'
				);
			}
			return '';
		}

		return is_string( $stdout ) ? $stdout : '';
	}

	/**
	 * Extract one page with smalot/pdfparser.
	 *
	 * @since 2.1.0
	 * @param string $file_path Absolute PDF path.
	 * @param int    $page_num  1-based page number.
	 * @return string
	 */
	private static function extract_with_smalot( $file_path, $page_num ) {
		if ( ! class_exists( 'Smalot\PdfParser\Parser' ) ) {
			return '';
		}

		$cache_key = md5( $file_path );

		if ( ! isset( self::$smalot_documents[ $cache_key ] ) ) {
			try {
				$config = new Config();
				$config->setHorizontalOffset( ' ' );
				$parser                               = new Parser( array(), $config );
				self::$smalot_documents[ $cache_key ] = $parser->parseFile( $file_path );
			} catch ( \Exception $e ) {
				if ( function_exists( __NAMESPACE__ . '\webequipe_pdf_search_log' ) ) {
					webequipe_pdf_search_log(
						sprintf(
							'smalot parse failed for %1$s: %2$s',
							basename( $file_path ),
							$e->getMessage()
						),
						'DEBUG'
					);
				}
				return '';
			}
		}

		$pages      = self::$smalot_documents[ $cache_key ]->getPages();
		$page_index = $page_num - 1;

		if ( ! isset( $pages[ $page_index ] ) ) {
			return '';
		}

		return $pages[ $page_index ]->getText();
	}
}
