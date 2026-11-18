<?php
/**
 * Divi 5 compatibility: PDFs in the Blog module on search results templates.
 *
 * Divi's Blog module with "Posts For Current Page" builds `new WP_Query( main query vars )` and
 * only assigns it to `$wp_the_query` after the query has run. While it runs, `is_main_query()`
 * is false, so the regular merge hooks skip it. Divi then applies `et_builder_blog_query` to the
 * finished query; this class merges the PDFs there, reusing the main-search merge logic.
 *
 * @package WebEquipe\PDFSearch
 * @since 2.1.3
 */

namespace WebEquipe\PDFSearch;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Merges indexed PDFs into Divi's Blog module search loop.
 */
class Divi_Integration {

	/**
	 * Maximum native posts re-fetched so PDFs and posts can be ranked and paginated together.
	 *
	 * @var int
	 */
	const NATIVE_FETCH_CAP = 500;

	/**
	 * Search merge engine.
	 *
	 * @var PDF_Search
	 */
	private $pdf_search;

	/**
	 * PDF posts merged into Blog module loops this request, keyed by post ID.
	 *
	 * @var array<int,\WP_Post>
	 */
	private $pdf_posts = array();

	/**
	 * Register the Divi filters. Harmless when Divi is not active (they never fire).
	 *
	 * @param PDF_Search $pdf_search Search merge engine.
	 */
	public function __construct( PDF_Search $pdf_search ) {
		$this->pdf_search = $pdf_search;
		add_filter( 'et_builder_blog_query', array( $this, 'merge_pdfs_into_blog_query' ), 10, 2 );
		add_filter( 'render_block', array( $this, 'fill_pdf_excerpts' ), 20, 2 );
	}

	/**
	 * Merge PDFs into the Blog module's current-page search query.
	 *
	 * @param \WP_Query $wp_query Blog module query (already executed).
	 * @param array     $attrs    Blog module attributes.
	 * @return \WP_Query Same query, with merged posts and pagination when it applies.
	 */
	public function merge_pdfs_into_blog_query( $wp_query, $attrs = array() ) {
		if ( ! ( $wp_query instanceof \WP_Query ) || is_admin() || ! is_array( $attrs ) ) {
			return $wp_query;
		}

		// Only "Posts For Current Page" on a search results page. Other modes use module-driven args.
		$use_current_loop = $attrs['post']['advanced']['useCurrentLoop']['desktop']['value'] ?? 'off';
		if ( 'on' !== $use_current_loop || ! $wp_query->is_search() ) {
			return $wp_query;
		}

		$vars = $wp_query->query_vars;

		// A manual Blog "offset" shifts pagination in a way the merge cannot reproduce. Leave it alone.
		if ( ! empty( $vars['offset'] ) ) {
			return $wp_query;
		}

		$display_ppp = (int) ( $vars['posts_per_page'] ?? 0 );
		if ( $display_ppp < 1 ) {
			$display_ppp = (int) get_option( 'posts_per_page' );
		}
		$page = max( 1, (int) ( $vars['paged'] ?? 1 ) );

		// Re-fetch the native set (page 1, capped) so PDFs and posts can be ranked and sliced together.
		// This query is not the main query, so the regular merge hooks leave it untouched.
		$vars['posts_per_page'] = self::NATIVE_FETCH_CAP;
		$vars['paged']          = 1;
		$vars['nopaging']       = false;
		$vars['no_found_rows']  = true;

		$full  = new \WP_Query( $vars );
		$posts = is_array( $full->posts ) ? $full->posts : array();

		$merged = $this->pdf_search->merge_for_builder_query( $wp_query, $posts, $display_ppp, $page );
		if ( null === $merged ) {
			return $wp_query;
		}

		foreach ( $merged as $merged_post ) {
			if ( ! empty( $merged_post->is_pdf_result ) ) {
				$this->pdf_posts[ (int) $merged_post->ID ] = $merged_post;
			}
		}

		// found_posts / max_num_pages were set by the merge; sync the loop state.
		$wp_query->posts        = $merged;
		$wp_query->post_count   = count( $merged );
		$wp_query->current_post = -1;
		$wp_query->post         = $merged[0] ?? null;

		return $wp_query;
	}

	/**
	 * Fill the empty excerpt of merged PDF cards in the Blog module's rendered HTML.
	 *
	 * Divi builds each excerpt from a fresh `get_post( $id )` copy (empty for attachments), so the
	 * excerpt the plugin prepared on the merged post object never reaches it. The module output is
	 * patched instead of the object cache, which keeps persistent caches clean. Honors the module's
	 * Show Excerpt / Show Content settings.
	 *
	 * @param string $block_content Rendered block HTML.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	public function fill_pdf_excerpts( $block_content, $block ) {
		if (
			empty( $this->pdf_posts )
			|| ! is_string( $block_content )
			|| 'divi/blog' !== ( $block['blockName'] ?? '' )
			|| false === strpos( $block_content, 'post-content-inner' )
		) {
			return $block_content;
		}

		$post_attrs      = $block['attrs']['post']['advanced'] ?? array();
		$show_excerpt    = $post_attrs['showExcerpt']['desktop']['value'] ?? 'on';
		$excerpt_content = $post_attrs['excerptContent']['desktop']['value'] ?? 'off';
		if ( 'off' === $show_excerpt && 'on' !== $excerpt_content ) {
			return $block_content;
		}

		$filled = preg_replace_callback(
			'~(<article\b[^>]*\bpost-(\d+)\b(?:(?!</article>).)*?<div class="post-content-inner">)(</div>)~s',
			function ( $m ) {
				$id = (int) $m[2];
				if ( ! isset( $this->pdf_posts[ $id ] ) ) {
					return $m[0];
				}
				$excerpt = $this->pdf_search->modify_pdf_excerpt( '', $this->pdf_posts[ $id ] );
				return $m[1] . ( is_string( $excerpt ) ? $excerpt : '' ) . $m[3];
			},
			$block_content
		);

		return is_string( $filled ) ? $filled : $block_content;
	}
}
