<?php
/**
 * PDF Search integration class
 *
 * @package WebEquipe\PDFSearch
 * @since 1.0.0
 */

namespace WebEquipe\PDFSearch;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PDF Search class for integrating PDFs into WordPress search
 */
class PDF_Search {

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

		add_action( 'pre_get_posts', array( $this, 'modify_search_query' ), 10 );
		add_filter( 'posts_results', array( $this, 'merge_pdf_results' ), 10, 2 );
		add_filter( 'the_posts', array( $this, 'mark_pdf_results' ), 10, 2 );
		add_filter( 'the_title', array( $this, 'modify_pdf_title' ), 10, 2 );
		add_filter( 'get_the_excerpt', array( $this, 'modify_pdf_excerpt' ), 10, 2 );
		add_filter( 'wp_trim_excerpt', array( $this, 'modify_pdf_trim_excerpt' ), 10, 2 );
		add_filter( 'the_content', array( $this, 'modify_pdf_content' ), 10 );
		add_filter( 'post_link', array( $this, 'modify_pdf_permalink' ), 10, 2 );
		add_filter( 'attachment_link', array( $this, 'modify_pdf_permalink' ), 10, 2 );
	}

	/**
	 * Check if this search query should include PDF results.
	 *
	 * When "Include PDFs in WordPress search results" is checked (enable_search), indexed PDFs
	 * are merged into the main site search (?s=) so they appear in global search results.
	 *
	 * @since 1.0.0
	 * @param \WP_Query $query WordPress query object.
	 * @return bool True when PDF search should run
	 */
	private function should_handle_query( $query ) {
		if ( ! $query->is_main_query() || ! $query->is_search() || is_admin() ) {
			return false;
		}

		$settings = Database::get_settings();
		// "Include PDFs in WordPress search results" setting: when checked, show PDFs in global search.
		if ( ! empty( $settings['enable_search'] ) ) {
			return true;
		}

		// Allow PDF-only searches from shortcode even if global search is disabled.
		if ( $query->get( 'webequipe_pdf_search' ) ) {
			return true;
		}

		$post_type = $query->get( 'post_type' );
		$mime_type = $query->get( 'post_mime_type' );

		$post_type_match = ( 'attachment' === $post_type ) || ( is_array( $post_type ) && in_array( 'attachment', $post_type, true ) );
		$mime_type_match = ( 'application/pdf' === $mime_type ) || ( is_array( $mime_type ) && in_array( 'application/pdf', $mime_type, true ) );

		return $post_type_match && $mime_type_match;
	}

	/**
	 * Modify search query to prepare for PDF results
	 *
	 * @since 1.0.0
	 * @param \WP_Query $query WordPress query object.
	 * @return void
	 */
	public function modify_search_query( $query ) {
		if ( ! $this->should_handle_query( $query ) ) {
			return;
		}

		// Respect posts_per_page passed via shortcode/query string.
		$posts_per_page = filter_input( INPUT_GET, 'posts_per_page', FILTER_SANITIZE_NUMBER_INT );
		if ( null !== $posts_per_page && '' !== $posts_per_page ) {
			$posts_per_page = absint( $posts_per_page );
			if ( $posts_per_page > 0 ) {
				$query->set( 'posts_per_page', $posts_per_page );
			}
		}

		// Fire action before search.
		do_action( 'webequipe_pdf_search_before_search', $query );
	}

	/**
	 * Merge PDF results with regular search results
	 *
	 * @since 1.0.0
	 * @param array     $posts Array of post objects.
	 * @param \WP_Query $query WordPress query object.
	 * @return array Modified posts array
	 */
	public function merge_pdf_results( $posts, $query ) {
		if ( ! $this->should_handle_query( $query ) ) {
			return $posts;
		}

		$search_term = get_search_query();
		if ( empty( $search_term ) || strlen( $search_term ) < 2 ) {
			return $posts;
		}

		// Get PDF results.
		$pdf_results = $this->search_pdfs( $search_term, $query );

		if ( empty( $pdf_results ) ) {
			return $posts;
		}

		// Merge results.
		$merged = array_merge( $posts, $pdf_results );

		// Remove duplicates.
		$seen   = array();
		$unique = array();
		foreach ( $merged as $post ) {
			$key = $post->ID;
			if ( ! isset( $seen[ $key ] ) ) {
				$seen[ $key ] = true;
				$unique[]     = $post;
			}
		}

		// Sort by relevance score if available.
		usort(
			$unique,
			function ( $a, $b ) {
				$score_a = isset( $a->relevance_score ) ? $a->relevance_score : 0;
				$score_b = isset( $b->relevance_score ) ? $b->relevance_score : 0;
				return $score_b <=> $score_a;
			}
		);

		$total_results = count( $unique );

		// Apply pagination.
		$posts_per_page = absint( $query->get( 'posts_per_page' ) );
		if ( $posts_per_page > 0 ) {
			$paged  = absint( $query->get( 'paged' ) );
			$paged  = $paged > 0 ? $paged : 1;
			$offset = ( $paged - 1 ) * $posts_per_page;
			$unique = array_slice( $unique, $offset, $posts_per_page );
			// Ensure WordPress pagination works with merged results.
			$query->found_posts   = $total_results;
			$query->max_num_pages = (int) ceil( $total_results / $posts_per_page );
		} else {
			$query->found_posts   = $total_results;
			$query->max_num_pages = 1;
		}

		// Fire action after search.
		do_action( 'webequipe_pdf_search_after_search', $unique, $query );

		return $unique;
	}

	/**
	 * Mark PDF results with special properties
	 *
	 * @since 1.0.0
	 * @param array     $posts Array of post objects.
	 * @param \WP_Query $query WordPress query object.
	 * @return array Modified posts array
	 */
	public function mark_pdf_results( $posts, $query ) {
		if ( ! $this->should_handle_query( $query ) ) {
			return $posts;
		}

		foreach ( $posts as $post ) {
			// If already marked as PDF result, ensure PDF data is available.
			if ( isset( $post->is_pdf_result ) && $post->is_pdf_result ) {
				// Add PDF data to post object if not already set.
				if ( ! isset( $post->pdf_data ) ) {
					$indexed_data = Database::get_indexed_pdf( $post->ID );
					if ( $indexed_data ) {
						$post->pdf_data = $indexed_data;
					}
				}
			} elseif ( 'attachment' === $post->post_type ) {
				// Check if it's a PDF attachment and mark it.
				$mime_type = get_post_mime_type( $post->ID );
				if ( $mime_type && 'application/pdf' === $mime_type ) {
					$indexed_data = Database::get_indexed_pdf( $post->ID );
					if ( $indexed_data ) {
						$post->is_pdf_result = true;
						$post->pdf_data      = $indexed_data;
					}
				}
			}
		}

		return $posts;
	}

	/**
	 * Search PDFs in the index
	 *
	 * @since 1.0.0
	 * @param string    $search_term Search query.
	 * @param \WP_Query $query WordPress query object (unused but required by filter signature).
	 * @return array Array of post objects
	 */
	private function search_pdfs( $search_term, $query ) {
		// Parameter is required by filter signature but unused here.
		$query = null;
		unset( $query );
		global $wpdb;

		$table_name = Database::get_table_name();

		// Sanitize search term.
		$search_term = wp_strip_all_tags( $search_term );
		$search_term = trim( $search_term );

		if ( strlen( $search_term ) < 2 ) {
			return array();
		}

		// Query PDF index using LIKE search for better compatibility.
		$like        = '%' . $wpdb->esc_like( $search_term ) . '%';
		$posts_table = $wpdb->posts;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom index table; no caching to ensure fresh search results.
		$results = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT p.*,
				(CASE
					WHEN p.pdf_title LIKE %s THEN 100
					WHEN p.pdf_content LIKE %s THEN 50
					ELSE 10
				END) as relevance_score
				FROM %i p
				WHERE (p.pdf_title LIKE %s OR p.pdf_content LIKE %s)
				AND EXISTS (SELECT 1 FROM %i WHERE ID = p.post_id AND post_status = %s)
				ORDER BY relevance_score DESC',
				$like,
				$like,
				$table_name,
				$like,
				$like,
				$posts_table,
				'inherit'
			),
			OBJECT
		);

		if ( empty( $results ) ) {
			return array();
		}

		// Convert to post objects.
		$posts = array();
		foreach ( $results as $result ) {
			$post = get_post( $result->post_id );

			if ( ! $post ) {
				continue;
			}

			// Ensure post has proper permalink.
			$post->post_type   = 'attachment';
			$post->post_status = 'inherit';

			// Set permalink to PDF URL.
			if ( ! empty( $result->pdf_url ) ) {
				$post->guid = $result->pdf_url;
			}

			// Add PDF-specific properties.
			$post->is_pdf_result   = true;
			$title_bonus           = isset( $result->title_bonus ) ? (float) $result->title_bonus : 0;
			$post->relevance_score = (float) $result->relevance_score + $title_bonus;
			$post->pdf_data        = $result;

			// Generate excerpt with highlighted search terms.
			$settings           = Database::get_settings();
			$excerpt_length     = $settings['excerpt_length'];
			$excerpt            = $this->generate_excerpt( $result->pdf_content, $search_term, $excerpt_length );
			$post->post_excerpt = $excerpt;

			$posts[] = $post;
		}

		return $posts;
	}

	/**
	 * Generate excerpt with highlighted search terms
	 *
	 * @since 1.0.0
	 * @param string $content PDF content.
	 * @param string $search_term Search query.
	 * @param int    $length Excerpt length.
	 * @return string Excerpt with highlighted terms
	 */
	private function generate_excerpt( $content, $search_term, $length = 200 ) {
		// Find first occurrence of search term.
		$search_words   = explode( ' ', $search_term );
		$found_position = false;

		foreach ( $search_words as $word ) {
			$pos = stripos( $content, $word );
			if ( false !== $pos ) {
				$found_position = $pos;
				break;
			}
		}

		if ( false === $found_position ) {
			$found_position = 0;
		}

		// Extract excerpt around found position.
		$start   = max( 0, $found_position - ( $length / 2 ) );
		$excerpt = substr( $content, $start, $length );

		if ( $start > 0 ) {
			$excerpt = '...' . $excerpt;
		}

		if ( strlen( $content ) > $start + $length ) {
			$excerpt .= '...';
		}

		// Highlight search terms.
		foreach ( $search_words as $word ) {
			$excerpt = preg_replace(
				'/' . preg_quote( $word, '/' ) . '/i',
				'<mark>' . esc_html( $word ) . '</mark>',
				$excerpt
			);
		}

		return $excerpt;
	}

	/**
	 * Modify PDF title in search results
	 *
	 * @since 1.0.0
	 * @param string $title Post title.
	 * @param int    $post_id Post ID (unused but required by filter signature).
	 * @return string Modified title
	 */
	public function modify_pdf_title( $title, $post_id = null ) {
		if ( ! is_search() ) {
			return $title;
		}

		global $post;
		$current_post = $post;

		// If post_id is provided, get that post instead.
		if ( $post_id ) {
			$current_post = get_post( $post_id );
			if ( ! $current_post ) {
				return $title;
			}
		}

		// If no post available, return early.
		if ( ! $current_post ) {
			return $title;
		}

		// Check if this is a PDF result.
		$is_pdf_result = false;
		if ( isset( $current_post->is_pdf_result ) && $current_post->is_pdf_result ) {
			$is_pdf_result = true;
		} elseif ( 'attachment' === $current_post->post_type ) {
			// Fallback: Check if it's a PDF attachment and indexed.
			$mime_type = get_post_mime_type( $current_post->ID );
			if ( $mime_type && 'application/pdf' === $mime_type ) {
				$indexed = Database::get_indexed_pdf( $current_post->ID );
				if ( $indexed ) {
					$is_pdf_result               = true;
					$current_post->is_pdf_result = true;
					$current_post->pdf_data      = $indexed;
				}
			}
		}

		if ( ! $is_pdf_result ) {
			return $title;
		}

		$settings = Database::get_settings();

		// If PDF icon is enabled, prepend icon before the title so it appears
		// consistently across themes (classic and block-based).
		$escaped_title = esc_html( $title );
		$title         = $escaped_title;
		if ( ! empty( $settings['show_pdf_icon'] ) && true === $settings['show_pdf_icon'] ) {
			$icon = \WebEquipe\PDFSearch\webequipe_pdf_search_get_icon();
			if ( ! empty( $icon ) ) {
				$title = '<span class="webequipe-pdf-icon">' . $icon . '</span> ' . $escaped_title;
			}
		}

		$allowed = array(
			'span' => array(
				'class' => true,
			),
			'img'  => array(
				'class' => true,
				'src'   => true,
				'alt'   => true,
			),
		);

		return wp_kses( $title, $allowed );
	}

	/**
	 * Modify PDF excerpt in search results
	 *
	 * @since 1.0.0
	 * @param string   $excerpt Post excerpt.
	 * @param \WP_Post $post Post object.
	 * @return string Modified excerpt
	 */
	public function modify_pdf_excerpt( $excerpt, $post = null ) {
		if ( ! is_search() ) {
			return $excerpt;
		}

		// Use parameter if provided, otherwise use global.
		$current_post = $post;
		if ( ! $current_post ) {
			global $post;
			$current_post = $post;
		}

		// If no post available, return early.
		if ( ! $current_post ) {
			return $excerpt;
		}

		// Check if this is a PDF result.
		$is_pdf_result = false;
		$pdf_data      = null;

		if ( isset( $current_post->is_pdf_result ) && $current_post->is_pdf_result ) {
			$is_pdf_result = true;
			$pdf_data      = isset( $current_post->pdf_data ) ? $current_post->pdf_data : null;
		} elseif ( 'attachment' === $current_post->post_type ) {
			// Fallback: Check if it's a PDF attachment.
			$mime_type = get_post_mime_type( $current_post->ID );
			if ( $mime_type && 'application/pdf' === $mime_type ) {
				$indexed = Database::get_indexed_pdf( $current_post->ID );
				if ( $indexed ) {
					$is_pdf_result               = true;
					$current_post->is_pdf_result = true;
					$current_post->pdf_data      = $indexed;
					$pdf_data                    = $indexed;
				}
			}
		}

		if ( ! $is_pdf_result ) {
			return $excerpt;
		}

		$settings = Database::get_settings();
		$output   = '';

		// Build meta line: icon, size, pages, last updated date.
		$meta_items = array();
		$icon_html  = '';

		if ( ! empty( $settings['show_pdf_icon'] ) && true === $settings['show_pdf_icon'] ) {
			$icon = \WebEquipe\PDFSearch\webequipe_pdf_search_get_icon();
			if ( ! empty( $icon ) ) {
				$icon_html = '<span class="webequipe-pdf-icon">' . $icon . '</span>';
			}
		}

		if ( ! empty( $settings['show_file_size'] ) && $settings['show_file_size'] && $pdf_data ) {
			$file_size = size_format( $pdf_data->pdf_filesize );
			if ( $file_size ) {
				$meta_items[] = '<span class="webequipe-pdf-meta-item">' . esc_html__( 'Size', 'webequipe-pdf-search' ) . ': ' . esc_html( $file_size ) . '</span>';
			}
		}

		if ( ! empty( $settings['show_page_count'] ) && $settings['show_page_count'] && $pdf_data && isset( $pdf_data->page_count ) ) {
			$page_count = (int) $pdf_data->page_count;
			if ( $page_count > 0 ) {
				$meta_items[] = '<span class="webequipe-pdf-meta-item">' . esc_html__( 'Page', 'webequipe-pdf-search' ) . ': ' . esc_html( $page_count ) . '</span>';
			}
		}

		if ( ! empty( $settings['show_modified_date'] ) && $settings['show_modified_date'] ) {
			$date_value = get_the_modified_date( '', $current_post->ID );
			if ( $date_value ) {
				$meta_items[] = '<span class="webequipe-pdf-meta-item">' . esc_html__( 'Date', 'webequipe-pdf-search' ) . ': ' . esc_html( $date_value ) . '</span>';
			}
		}

		if ( ! empty( $meta_items ) || $icon_html ) {
			$meta_line = implode( ' <span class="webequipe-pdf-meta-sep">|</span> ', $meta_items );
			$output   .= '<div class="webequipe-pdf-meta">' . $icon_html . $meta_line . '</div>';
		}

		// Optional preview thumbnail (after meta).
		if ( ! empty( $settings['show_preview'] ) && true === $settings['show_preview'] ) {
			$thumbnail = wp_get_attachment_image( $current_post->ID, 'large', false, array( 'class' => 'webequipe-pdf-preview' ) );
			if ( $thumbnail ) {
				$output .= '<div class="webequipe-pdf-preview-wrapper">' . $thumbnail . '</div>';
			}
		}

		// Add excerpt text if available.
		$excerpt_text = '';
		if ( ! empty( $current_post->post_excerpt ) ) {
			$excerpt_text = $current_post->post_excerpt;
		} elseif ( $pdf_data && ! empty( $pdf_data->pdf_content ) ) {
			$excerpt_text = $this->generate_excerpt( $pdf_data->pdf_content, get_search_query(), (int) $settings['excerpt_length'] );
		}
		if ( ! empty( $excerpt_text ) ) {
			$output .= '<div class="webequipe-pdf-excerpt">' . $excerpt_text . '</div>';
		}

		$allowed = array(
			'div'  => array(
				'class' => true,
			),
			'span' => array(
				'class' => true,
			),
			'mark' => array(),
			'img'  => array(
				'class' => true,
				'src'   => true,
				'alt'   => true,
			),
		);

		return wp_kses( $output, $allowed );
	}

	/**
	 * Modify trimmed excerpt output for PDF results.
	 *
	 * @since 1.0.0
	 * @param string $text The trimmed excerpt.
	 * @param string $raw_excerpt The raw excerpt text.
	 * @return string Modified excerpt
	 */
	public function modify_pdf_trim_excerpt( $text, $raw_excerpt ) {
		unset( $raw_excerpt );
		return $this->modify_pdf_excerpt( $text, null );
	}

	/**
	 * Modify PDF content in search results.
	 *
	 * @since 1.0.0
	 * @param string $content Post content.
	 * @return string Modified content
	 */
	public function modify_pdf_content( $content ) {
		if ( ! is_search() ) {
			return $content;
		}

		global $post;
		if ( ! $post ) {
			return $content;
		}

		return $this->modify_pdf_excerpt( '', $post );
	}

	/**
	 * Modify PDF permalink to point to PDF file
	 *
	 * @since 1.0.0
	 * @param string   $permalink Post permalink.
	 * @param \WP_Post $post Post object.
	 * @return string Modified permalink
	 */
	public function modify_pdf_permalink( $permalink, $post ) {
		if ( ! is_search() || ! isset( $post->is_pdf_result ) || ! $post->is_pdf_result ) {
			return $permalink;
		}

		if ( isset( $post->pdf_data ) && ! empty( $post->pdf_data->pdf_url ) ) {
			return $post->pdf_data->pdf_url;
		}

		// Fallback to attachment URL.
		return wp_get_attachment_url( $post->ID );
	}
}
