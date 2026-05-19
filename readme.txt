=== WebEquipe PDF Search ===
Contributors: webequipe, bdsarwar
Tags: pdf, search, document search, full-text search, media search
Requires at least: 6.2
Tested up to: 6.9
Stable tag: 1.2.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Search inside your PDF documents. Index text-based PDFs and show their content in WordPress search.

== Description ==

**WebEquipe PDF Search** indexes your PDF files and makes their text searchable. When visitors search your site, they see results from both your posts/pages and the content inside your PDFs.

= Video =

Watch the setup and usage guide: [youtube https://www.youtube.com/watch?v=YKdGUjkK4bA]

= Supported PDFs =

* **Works with:** Standard, text-based PDFs (the kind you create or export from Word, Google Docs, etc.). File size default 50MB, configurable up to 500MB in settings.
* **Does not work with:** Scanned PDFs or image-only PDFs (no extractable text)—use OCR elsewhere first. Password-protected PDFs cannot be indexed.

= Keep Private PDFs Out of Search =

Need to hide or protect certain PDFs? Use **Exclude** so a PDF is never indexed and never appears in search—even when you run "Re-index All PDFs" or bulk index. Excluded PDFs stay in your Media Library; they just won’t be searchable. Use **Include** later to allow indexing again. You can exclude or include PDFs from the Media Library or from **Settings → PDF Search** (Manage PDFs).

= How to Use =

1. **Install and activate** the plugin.
2. Go to **Settings → PDF Search**.
3. Click **Re-index All PDFs** to index existing PDFs (new uploads are indexed automatically by default).
4. Use your site’s search or add the shortcode `[webequipe_pdf_search_form]` on a page—PDFs will appear in results.

Existing PDFs need to be indexed once; after that, new uploads can be indexed automatically (optional in settings). To hide specific PDFs from search, use **Exclude** on them (Media Library or Settings → PDF Search → Manage PDFs).

= Settings at a Glance =

All options are under **Settings → PDF Search**:

* **General** – Turn indexing on/off, include PDFs in WordPress search, maximum file size (50MB default), excerpt length.
* **Indexing options** – Batch size for re-indexing.
* **Search display options** – Show or hide PDF icon, file size, page count, last updated date, and thumbnail preview in search results.
* **Advanced** – Debug logging, memory/timeout for large PDFs, background processing, delete data on uninstall.

Full details and shortcode options: **Settings → PDF Search Help**.

= What You Can Do =

* **Full-text search** – Search inside PDF content, not just filenames.
* **Control each PDF** – Index, unindex, or **exclude** from the Media Library or the PDF list on the settings page.
* **Bulk actions** – Index, unindex, include, or exclude multiple PDFs at once.
* **Search display** – Show PDF icon, file size, page count, and excerpts (configurable in settings).
* **Shortcode** – Add a PDF search form with `[webequipe_pdf_search_form]` (see **Settings → PDF Search Help** for options).
* **Background processing** – Large PDFs are processed in the background to avoid timeouts.

== Installation ==

= From WordPress Admin =

1. Go to **Plugins → Add New**.
2. Search for "WebEquipe PDF Search", install, and activate.

= Manual Install =

1. Download the plugin zip.
2. Go to **Plugins → Add New → Upload Plugin**, upload the zip, then install and activate.

= After Activation =

1. Go to **Settings → PDF Search**.
2. Click **Re-index All PDFs** to index existing PDFs.
3. New uploads are indexed automatically by default. Use **Settings → PDF Search Help** for full documentation.

== Frequently Asked Questions ==

= What kind of PDFs are supported? =

Standard, text-based PDFs (e.g. exported from Word or Google Docs). Default max size 50MB (up to 500MB in settings). Scanned or image-only PDFs have no extractable text—use OCR first. Password-protected PDFs cannot be indexed.

= Why don't my PDFs appear in search? =

1. Ensure they are **indexed**: in **Media → Library**, check the "Search Indexed" column (green check = indexed).
2. If not indexed, use the "Index" action on the PDF or bulk "Index PDFs".
3. Ensure **Enable Search Integration** is on in **Settings → PDF Search** for normal site search. The shortcode works even when this is off.

= How do I hide or protect private PDFs from search? =

Use **Exclude** on the PDF (Media Library or **Settings → PDF Search**). Excluded PDFs are never indexed and never appear in search, even after "Re-index All PDFs". Use **Include** to allow indexing again, then **Index** to index them.

= What's the difference between Unindex, Exclude, and Include? =

* **Unindex** – Removes the PDF from search for now. You can index it again anytime (e.g. "Index" or "Re-index All PDFs").
* **Exclude** – Keeps the PDF out of indexing permanently until you clear it. "Re-index All PDFs" and bulk "Index PDFs" skip excluded PDFs. Use for private or sensitive files.
* **Include** – Clears the exclude flag so the PDF can be indexed again. You still need to run "Index" or "Index PDFs" after including.

= How do I index or re-index many PDFs at once? =

**Media Library:** Select the PDFs → Bulk Actions → "Index PDFs" (or "Unindex"/"Exclude"/"Include") → Apply.

**Settings page:** Go to **Settings → PDF Search** → Manage PDFs → Scan PDFs → select PDFs → choose bulk action → Apply.

= Does it work with scanned PDFs? =

No. The plugin extracts text from PDFs. Scanned PDFs are images; you need OCR elsewhere first, then use the resulting text-based PDF.

= What's the maximum PDF size? =

Default is 50MB. You can raise it (up to 500MB) in **Settings → PDF Search → Maximum File Size**.

= Will it slow down my site? =

No. Indexing runs in the background and search uses the index. Large PDFs are processed asynchronously.

= Password-protected PDFs? =

They cannot be indexed because the plugin cannot read their content without the password.

= Multisite? =

Yes. Each site has its own index.

== Troubleshooting ==

= PDFs not appearing in search =
Ensure PDFs are indexed (Media Library → "Search Indexed" column), "Enable Search Integration" is on in Settings → PDF Search, and the PDF is not excluded. See the FAQ for more.

= Indexing fails or times out =
Use Settings → PDF Search → Advanced: enable "Background Processing" for large PDFs. Ensure your server PHP memory_limit and max_execution_time are sufficient for very large files (see Help for details). Reduce "Batch Size" if re-indexing many PDFs at once.

= Other issues =
See the FAQ above and **Settings → PDF Search Help** for full documentation.

== Privacy ==

The plugin stores extracted PDF text and metadata in a custom database table and a compressed backup in WordPress post meta for PDF attachments. If debug logging is enabled, it stores recent log entries in a WordPress option. It does not collect or send visitor data. If your PDFs contain personal or sensitive information, that content is in the index; mention this in your privacy policy if required.

== Third-Party Libraries ==

* smalot/pdfparser (LGPL-3.0) – PDF text extraction
* symfony/polyfill-mbstring (MIT) – multibyte string support

== Screenshots ==

1. Dashboard – indexed PDF count, pages indexed, index coverage, recent activity log, system health, and quick-action buttons from one screen.
2. Manage PDFs – full PDF list with file size, status badges (Indexed, Excluded, Not Indexed, Error), indexed date, and per-row action buttons.
3. Index Activity – chronological log of every indexing run with document name, page count, status, and timestamp, plus total run stats at a glance.
4. Media Library – custom "Search Indexed" column with color-coded status badges and inline action buttons added directly to the WordPress Media Library.
5. Error/Warning Messages – contextual error modals explaining why a PDF failed (password-protected, image-based, etc.) with clear fix guidance.
6. Bulk Actions – select multiple PDFs and apply Index, Unindex, Include, or Exclude to all at once using the standard WordPress bulk-actions dropdown.
7. Search Result – front-end PDF result showing thumbnail preview, file size, page count, and highlighted keyword excerpts from inside the document content.
8. Shortcode – copy the [webequipe_pdf_search_form] shortcode with custom attributes and embed a PDF-only search form anywhere on your site.

== Changelog ==

= 1.2.0 =
* Per-page indexing: file metadata and page content stored in separate tables; large PDFs indexed in background page batches.
* Settings: Max Page Content Length (0 = unlimited per page), Pages Per Batch, Page Index Threshold.
* Search: FULLTEXT/LIKE on page content; one result per PDF with excerpt from the best-matching page.
* Legacy index kept until re-index; run Re-index All PDFs to migrate existing PDFs.
* Index Activity admin page with stats, filterable activity log (one row per indexing run), CSV export, and Re-Index All PDFs.
* Redesigned Dashboard with status banner, metrics, recent activity, shortcodes, and system health sidebar.
* Dismissible Pro launch banner on PDF Search admin pages (early access CTA; not shown after dismiss).

= 1.1.1 =
* Admin safety fix: when new Dashboard/Manage view files are missing in partial installs, plugin now falls back to Settings page instead of showing PHP include warnings.

= 1.1.0 =
* Admin UI: moved to top-level **PDF Search** menu with dedicated Dashboard, Settings, Manage PDFs, and Help pages.
* Branding/UX: consistent page headings and improved Settings page card layout.
* Logging: debug entries are stored via WordPress option/hooks only (no direct filesystem writes), improving compatibility on FTP/SSH filesystem hosts.

= 1.0.2 =
* Indexing and debug log: avoid WordPress filesystem/FTP on direct file reads (fewer crashes on bulk re-index with **Debug Logging** on).
* **Processing Timeout** now applies per PDF during indexing (typical 30s PHP limit workaround).
* Help: short note on **Processing Timeout** and host limits.

= 1.0.1 =
* Block theme and theme compatibility: PDF meta shows in block themes (e.g. Twenty Twenty-Four/Five) and themes without excerpt block; no duplicate preview or double meta (Astra/Elementor).
* Theme-agnostic CSS: only `webequipe-pdf-*` classes; improved preview/meta sizing and alignment.
* "Show Author" setting to show uploader name in result meta; Avada compatibility for PDF excerpts.
* Help page and PHPCS/compliance updates.

= 1.0.0 =
* Initial release
* Automatic PDF indexing on upload (optional)
* Full-text search in WordPress search and via shortcode
* Settings page: indexing, display options, shortcode, PDF list
* Media Library: index status and per-PDF actions (Index, Unindex, Exclude)
* Bulk actions: Index, Unindex, Include, Exclude
* Exclusion system to keep private or sensitive PDFs out of search
* Background processing for large PDFs
* Template tags and Help documentation
* WordPress Multisite support

== Upgrade Notice ==

= 1.2.0 =
Development release. Update when 1.2.0 is finalized.

= 1.1.1 =
Fixes include warnings on partial/older installs by adding safe admin page fallback behavior.

= 1.1.0 =
Admin navigation and branding refresh, plus logging compatibility improvements for FTP/SSH filesystem environments.

= 1.0.2 =
Indexing and timeout reliability fixes. Recommended update.

= 1.0.1 =
Theme compatibility, duplicate preview/meta fixes, Show Author option, Avada support.

= 1.0.0 =
First release. After activation, go to Settings → PDF Search and click "Re-index All PDFs" to index existing PDFs. Use Exclude on any PDF you want to keep out of search.

== Credits ==

Developed by [WebEquipe](https://webequipe.com). Uses [smalot/pdfparser](https://github.com/smalot/pdfparser) for PDF text extraction.

== Support ==

* Support: https://wordpress.org/support/plugin/webequipe-pdf-search
