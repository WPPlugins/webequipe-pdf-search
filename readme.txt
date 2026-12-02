=== WebEquipe PDF Search ===
Contributors: webequipe, bdsarwar
Tags: pdf, ocr, pdf search, multilingual, pdf scan
Requires at least: 6.2
Tested up to: 7.1
Stable tag: 2.2.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Search inside your PDF documents. Index text-based PDFs in WordPress search. Pro adds OCR, private search, and analytics.

== Description ==

**WebEquipe PDF Search** indexes your PDF files and makes their text fully searchable. When visitors search your site, they see instant results from both your posts/pages and the content hidden inside your PDFs. Search returns one clean result per PDF with a smart excerpt from the best-matching page.

The plugin interface is available in English, French, German, Dutch, and Swedish, loading automatically to match your WordPress language.

Looking for **Optical Character Recognition (OCR)** for scanned documents? While the free version indexes standard text-based PDFs, **WebEquipe PDF Search Pro** brings advanced Cloud OCR capabilities directly to WordPress, allowing you to index and search scanned image PDFs, historical archives, and photo-only documents seamlessly.

= Video =

Watch our feature overview to see standard indexing and Pro Cloud OCR capabilities in action: [youtube https://www.youtube.com/watch?v=u9PbOmtghsc]

= Supported PDFs & OCR Compatibility =

* **Standard Text PDFs:** Works flawlessly out of the box with digital PDFs exported from Word, Google Docs, InDesign, etc. File size default 50MB, configurable up to 500MB in **PDF Search → Settings**.
* **Mixed Layout PDFs:** If some pages contain extractable text and others are image-only, indexing succeeds with an admin warning; core search covers the native text pages.
* **Scanned or Image PDFs:** Image-only or scanned PDFs with no embedded text are marked **Error** in the free version. To make these searchable, **WebEquipe PDF Search Pro** uses automated **OCR** to extract and index the text for you.
* **Protected Files:** Password-protected PDFs cannot be indexed.

= Keep Private PDFs Out of Search =

Need to hide or protect certain PDFs? The free version lets you use **Exclude** so a PDF is never indexed and never appears in search—even when you run "Re-index All PDFs" or bulk index. Excluded PDFs stay in your Media Library; they just won't be searchable. Use **Include** later to allow indexing again. You can exclude or include PDFs from the Media Library or from **PDF Search → Manage PDFs**. 

**Looking for Restricted or Member-Only Search? (Pro Feature)**
If you want to keep documents indexed but restrict who can see them, **WebEquipe PDF Search Pro** includes a **Private PDF Search** feature. This allows you to index files and mark them as Private so that **only logged-in users** can find them in search results. Logged-out or public visitors will never see them, making it perfect for member directories, internal company handbooks, and premium resources.

= How to Use =

1. **Install and activate** the plugin.
2. Open **PDF Search** in the WordPress admin sidebar (Dashboard is the home screen).
3. Click **Re-index All PDFs** on the Dashboard or **PDF Search → Index Activity** to index existing PDFs (new uploads are indexed automatically when **Enable PDF Indexing** is on).
4. Use your site's search or add the shortcode `[webequipe_pdf_search_form]` on a page—PDFs will appear in results when **Enable Search Integration** is enabled.

Use **PDF Search → Manage PDFs** to scan the library, filter by status, and run bulk actions. Use **PDF Search → Index Activity** to review indexing runs, export a CSV log, or start another full re-index.

= Settings at a Glance =

All options are under **PDF Search → Settings**:

* **General** – Enable PDF indexing on upload, include PDFs in WordPress search, maximum file size (50MB default), search result excerpt length.
* **Indexing options** – Batch size (PDFs per re-index step), pages per batch (background page steps), page index threshold (when large PDFs switch to page-by-page indexing), max page content length (0 = unlimited; re-index after changing).
* **Search display options** – Show or hide PDF icon, file size, page count, last updated date, author, thumbnail preview, and summary/snippet text in search results.
* **Advanced** – Debug logging, memory limit, processing timeout, background processing, delete data on uninstall.

Full details and shortcode options: **PDF Search → Help**.

= What You Can Do =

* **Dashboard** – Indexed PDF count, pages indexed, coverage, search health, recent activity, quick links, and **Re-index All PDFs** (status banner uses live index data).
* **Manage PDFs** – Scan the library, filter by status (including Processing / Scheduled), cancel in-flight jobs, bulk actions, and accurate **Re-index All** progress with a do-not-refresh notice.
* **Full-text search** – Search inside PDF content by page; one result per PDF with the best-matching excerpt.
* **Control each PDF** – Index, unindex, exclude, or retry from the Media Library, **Manage PDFs**, or the attachment screen.
* **Bulk actions** – Index, unindex, include, or exclude multiple PDFs at once (Media Library or Manage PDFs).
* **Index Activity** – Filterable log of every indexing run, stats, and CSV export.
* **Search display** – Configure icons, meta, previews, and excerpts in settings.
* **Shortcode** – Add a PDF-only search form with `[webequipe_pdf_search_form]` (see **PDF Search → Help**).
* **Background processing** – Large PDFs above the page threshold are indexed page-by-page in the background to avoid timeouts.
* **Multilingual interface** – Admin and front-end text is translated into French, German, Dutch, and Swedish, loaded automatically based on your WordPress language setting.

= Pro Version — OCR, Private Search & Analytics =

The free plugin indexes standard text-based PDFs. **WebEquipe PDF Search Pro** is optional (sold separately) and extends the free plugin with three features document-heavy sites often need:

**OCR for Scanned PDFs (Starter, Pro & Agency)**
Scanned PDFs, archived documents, and image-based files are invisible to the free plugin. Pro uses Google Vision OCR to read and index them automatically on upload—no pre-processing, no extra tools. Government records, old meeting minutes, scanned handbooks: all searchable.

**Private PDF Search (Pro & Agency)**
Mark any PDF as Private. It remains fully indexed but disappears from search results for logged-out visitors. Perfect for member-only handbooks, restricted resources, and confidential documents—without removing them from your Media Library.

**Analytics Dashboard (Pro & Agency)**
See exactly what visitors search for and—more importantly—what they search for and don't find. Zero-result queries are your content gap list. Top queries, most-clicked PDFs, and click-through rates, all in one admin screen.

= Plans & Feature Comparison =

Choose the tier that fits your workflow. Every premium plan includes automatic background indexing, priority updates, and expert support:

* **Free Plan:** Full-text search for standard PDFs, auto-indexing, and shortcode integration. (Forever Free)
* **Starter Plan:** Adds Cloud OCR (up to 1,000 pages/month) and advanced search filtering.
* **Pro Plan:** Adds Private PDF Search, the full Search Analytics Dashboard, and higher OCR limits (3,000 pages/month).
* **Agency Plan:** Includes everything, White-Label mode, volume OCR processing (10,000 pages/month), and unlimited site licenses.

[View current pricing tiers and upgrade to Pro now ->](https://webequipe.com/pdf-search/#pricing)

== Installation ==

= From WordPress Admin =

1. Go to **Plugins → Add New**.
2. Search for "WebEquipe PDF Search", install, and activate.

= Manual Install =

1. Download the plugin zip.
2. Go to **Plugins → Add New → Upload Plugin**, upload the zip, then install and activate.

= After Activation =

1. Open **PDF Search → Settings** and review the options your site needs:
   * **Enable PDF Indexing** – on if new uploads should index automatically (recommended).
   * **Enable Search Integration** – on if PDFs should appear in your theme's normal site search.
   * **Maximum File Size** – raise only if you index PDFs larger than the default 50MB.
   * **Indexing options** – adjust batch size or page-batch settings if you have very large PDFs or timeouts (defaults work for most sites).
   * **Search display options** – choose what visitors see in PDF search results (icon, size, pages, author, preview, excerpt).
   Click **Save Changes** when finished.
2. Go to **PDF Search → Dashboard** and click **Re-index All PDFs** to index PDFs already in your Media Library.
3. Wait for indexing to finish (large libraries run in batches; check **PDF Search → Index Activity** for progress and any errors).
4. Test your site search or a page with `[webequipe_pdf_search_form]` to confirm PDFs appear.
5. Optional: use **PDF Search → Manage PDFs** to scan the library, exclude private files, or index individual PDFs; use **Media → Library** for the same actions on each file.
6. If you upgraded from 1.1.x or earlier, step 2 is required once so the per-page index replaces legacy data (an admin notice appears until you re-index).
7. See **PDF Search → Help** for full documentation and troubleshooting.

== Frequently Asked Questions ==

= What kind of PDFs are supported? =

Standard, text-based PDFs (e.g., exported from Word or Google Docs) are fully supported. Default max size is 50MB (up to 500MB in settings). Scanned or image-only PDFs with no extractable text are marked **Error** in the free plugin. To index these, use **WebEquipe PDF Search Pro** for built-in **Optical Character Recognition (OCR)**, or run OCR software externally before uploading. Password-protected PDFs cannot be indexed. Mixed PDFs (some text pages, some image-only) index with a warning; search uses the text pages only.

= Does it work with scanned PDFs using Optical Character Recognition (OCR)? =

Not in the free version. Scanned PDFs are read by search engines as flat images with no extractable text—the free plugin flags them as an **Error**. **WebEquipe PDF Search Pro** (Starter plan and above) integrates advanced Cloud **Optical Character Recognition (OCR)** to scan text from images automatically on upload. No pre-processing or external software needed. [See Pro plans →](https://webequipe.com/pdf-search/#pricing)

= Can I restrict certain PDFs to logged-in users only? =

Not in the free version. The free plugin's **Exclude** feature keeps PDFs out of search entirely, but cannot show them dynamically based on user status. **Private PDF Search** is available on Pro and Agency plans—mark any PDF as Private and it becomes invisible in search for logged-out visitors while remaining fully searchable for logged-in members. [See Pro plans →](https://webequipe.com/pdf-search/#pricing)

= Is there an analytics dashboard to see what visitors search for? =

Not in the free version. The **Analytics Dashboard**—showing top search queries, zero-result searches, and most-clicked PDFs—is available on Pro and Agency plans. Zero-result queries show you exactly what content visitors need but can't find. [See Pro plans →](https://webequipe.com/pdf-search/#pricing)

= Is there a Pro version available? =

Yes. **WebEquipe PDF Search Pro** adds native **Optical Character Recognition (OCR)** for scanned PDFs, Private PDF search filters for logged-in users, an integrated Analytics dashboard, advanced search weights, white-label mode (Agency), and more. [View plans and pricing →](https://webequipe.com/pdf-search/#pricing)

= Why don't my PDFs appear in search? =

1. Ensure they are **indexed**: in **Media → Library**, check the "Search Indexed" column (green check = indexed; Error or Not Indexed need action).
2. If not indexed, use **Index** on the PDF, bulk **Index PDFs**, or **Re-index All PDFs** from **PDF Search → Dashboard** or **Index Activity**.
3. Ensure **Enable Search Integration** is on in **PDF Search → Settings** for normal site search. The shortcode works even when this is off.
4. Confirm the PDF is not **Excluded**.

= How do I hide or protect private PDFs from search? =

Use **Exclude** on the PDF (Media Library or **PDF Search → Manage PDFs**). Excluded PDFs are never indexed and never appear in search, even after **Re-index All PDFs**. Use **Include**, then **Index**, to allow indexing again.

To keep a PDF indexed but hidden from logged-out visitors only (e.g., for member resources), use **Private PDF Search** available on Pro and Agency plans. [See Pro plans →](https://webequipe.com/pdf-search/#pricing)

= What's the difference between Unindex, Exclude, and Include? =

* **Unindex** – Removes the PDF from search for now. You can index it again anytime (e.g. **Index** or **Re-index All PDFs**).
* **Exclude** – Keeps the PDF out of indexing until you clear it. **Re-index All PDFs** and bulk **Index PDFs** skip excluded PDFs. Use for private or sensitive files.
* **Include** – Clears the exclude flag so the PDF can be indexed again. You still need to run **Index** or **Index PDFs** after including.

= How do I index or re-index many PDFs at once? =

**Media Library:** Select the PDFs → Bulk Actions → "Index PDFs" (or "Unindex"/"Exclude"/"Include") → Apply.

**Manage PDFs:** Go to **PDF Search → Manage PDFs** → **Scan PDFs** → select PDFs → choose bulk action → **Apply**. You can also filter by status (Indexed, Not Indexed, Excluded, Errors).

= What's the maximum PDF size? =

Default is 50MB. You can raise it (up to 500MB) in **PDF Search → Settings → Maximum File Size**.

= Will it slow down my site? =

No. Indexing runs seamlessly in the background (including page-by-page steps for large PDFs) and search queries read directly from the database index. Visitors are not waiting for PDF parsing during live searches.

= I upgraded from 1.1.x or earlier. Do I need to re-index? =

Yes. Run **Re-index All PDFs** once after upgrading to 1.2.x so each PDF is stored in the per-page tables and search uses the new index. Until then, a notice may appear on PDF Search admin screens if legacy index data remains.

= Password-protected PDFs? =

They cannot be indexed because the plugin cannot read their content without the password.

= Multisite? =

Yes. Each sub-site inside the network maintains its own separate index database.

= What languages is the plugin available in? =

The plugin interface and Help documentation are translated into English (default), French (fr_FR), German (de_DE), Dutch (nl_NL), and Swedish (sv_SE). Translations load automatically based on your site language (Settings -> General -> Site Language) or your per-user admin language.

== Troubleshooting ==

= PDFs not appearing in search =
Ensure PDFs are indexed (Media Library → "Search Indexed" column), **Enable Search Integration** is on, and the PDF is not excluded. Check **PDF Search → Manage PDFs** for **Error** status and use **Index Activity** to see why a run failed.

= Indexing fails or times out =
In **PDF Search → Settings**: enable **Background Processing**, review **Pages Per Batch** and **Page Index Threshold** for large files, and lower **Batch Size** if **Re-index All PDFs** stops early. Under **Advanced**, adjust **Processing Timeout** and ensure PHP `memory_limit` and `max_execution_time` are sufficient (see **Help**). Very large PDFs are processed in multiple page batches automatically when over the threshold.

= Scanned PDFs marked as Error =
The free plugin cannot extract text from image-based or scanned PDFs natively—this is normal behavior. To automatically index scanned layout files, upgrade to **WebEquipe PDF Search Pro** (Starter plan and above) to utilize cloud-based **Optical Character Recognition (OCR)**. [See Pro plans →](https://webequipe.com/pdf-search/#pricing)

= Legacy index after upgrade =
If you see a notice about migrating to per-page indexing, run **Re-index All PDFs** from the Dashboard or Index Activity page.

= Other issues =
See the FAQ above and **PDF Search → Help** for full documentation.

== Privacy ==

The plugin stores extracted PDF text and metadata in custom database tables (`webequipe_pdf_search_files`, `webequipe_pdf_search_pages`, and `webequipe_pdf_search_activity`, with a legacy `webequipe_pdf_search_index` table until you re-index). A compressed backup may also be stored in WordPress post meta for PDF attachments. If debug logging is enabled, recent log entries are stored in a WordPress option (not written directly to disk). The plugin does not collect or send visitor search data to external services. If your PDFs contain personal or sensitive information, that content is in the index—mention this in your privacy policy if required.

== Third-Party Libraries ==

* smalot/pdfparser (LGPL-3.0) – PDF text extraction
* symfony/polyfill-mbstring (MIT) – multibyte string support

== Screenshots ==

1. Dashboard – indexed PDF count, pages indexed, index coverage, recent activity log, system health, and quick-action buttons from one screen.
2. Manage PDFs – full PDF list with file size, status badges (Indexed, Excluded, Not Indexed, Error), indexed date, and per-row action buttons.
3. Index Activity – chronological log of every indexing run with document name, page count, status, and timestamp, plus total run stats at a glance.
4. Media Library – custom "Search Indexed" column with color-coded status badges and inline action buttons added directly to the WordPress Media Library.
5. Error/Warning Messages – contextual error modals explaining why a PDF failed (password-protected, image-based, etc.) with clear fix guidance using Pro OCR.
6. Bulk Actions – select multiple PDFs and apply Index, Unindex, Include, or Exclude to all at once using the standard WordPress bulk-actions dropdown.
7. Search Result – front-end PDF result showing thumbnail preview, file size, page count, and highlighted keyword excerpts from inside the document content.
8. Shortcode – copy the [webequipe_pdf_search_form] shortcode with custom attributes and embed a PDF-only search form anywhere on your site.

== Changelog ==

= 2.2.2 =
* Fix: PDF result page-count meta uses singular/plural labels (Page/Pages; Seite/Seiten, etc.) based on the PDF page count.
* Changed: Help documentation is now translated for French, German, Dutch, and Swedish (previously English-only).
* Changed: Filled remaining UI translations for exact phrase matching and Read More in all bundled locales.

= 2.2.1 =
* Fix: Mixed WordPress / Elementor search pagination — merge once then slice; honor e-page-*; skip PDF merge on scoped post_type queries (e.g. product).
* Added: **Search Result Display** tabbed settings with list-layout metadata toggles and live preview.
* Added: Pro upsell tabs for Card Grid, Compact List, and Table View (disabled with Pro badge).
* Changed: Display settings migrate from legacy flat toggles into list layout configuration on upgrade.
* Changed: Help documentation updated for Search Result Display settings.
* Changed: List-layout display options apply to the shortcode search results. Theme search results keep a fixed excerpt so the theme layout stays intact.

= 2.2.0 =
* Added: Divi 5 Blog module support — indexed PDFs now appear in the Blog module on search results templates that use "Posts For Current Page", with excerpts, highlighted matches and working pagination.

= 2.1.2 =
* Security: Updated the Freemius WordPress SDK to 2.13.5 to include a security patch.

= 2.1.1 =
* Added: Optional exact phrase matching for PDF searches, with whitespace normalization across mixed, PDF-only, and shortcode search modes.
* Changed: Exact phrase excerpts highlight the complete normalized phrase and select the earliest matching page.

= 2.1.0 =
* Added: Poppler (`pdftotext`) text extraction when available on the server for better word spacing on PDFs with position-embedded text. Automatically falls back to smalot/pdfparser when Poppler is unavailable or fails for a page.
* Note: Re-index PDFs uploaded before this update to apply improved spacing where Poppler is available.

= 2.0.5 =
* Fixed: PDF-only searches (`webequipe_pdf_search=1`) and regular searches now share a single results engine, so paged results no longer repeat rows or drop indexed PDFs.
* Fixed: The PDF index search applied limit/offset more than once when merging per-page and legacy results; paging is now applied exactly once.
* Fixed: PDF-only searches no longer render two pagination bars; the plugin's bar (which keeps the PDF-only flag in its links) is now the single source. Regular searches keep the theme's pagination.
* Fixed: Pagination page count is derived from the search query itself instead of a separate full-index re-query that could disagree with the rows shown.

= 2.0.4 =
* Fixed: Admin Media Library — indexed PDF titles no longer show raw HTML when searching in the Media Library. Frontend search title formatting is unchanged.

= 2.0.3 =
* Added: HashThemes Total search compatibility — default WordPress search now renders PDF meta and highlighted excerpts as HTML instead of escaped tags, while keeping Total’s header, sidebar, and pagination.

= 2.0.2 =
* Fixed: Coexistence with WebEquipe PDF Search Pro — Free no longer boots when Pro is already loaded (avoids shared-constant / missing-file fatals on activate).
* Fixed: Uninstall cleanup is guarded with `function_exists` so deleting Free while Pro is active does not redeclare the cleanup function.

= 2.0.1 =
* Added: Translations for French (fr_FR), German (de_DE), Dutch (nl_NL), and Swedish (sv_SE) covering admin settings, notices, errors, search forms, buttons, and status messages.
* Added: Bundled translations now load for self-hosted/Pro installs via `load_plugin_textdomain()` on `init` (WordPress 6.7+ safe); JavaScript strings localized through `wp_localize_script()`.
* Fixed: Indexing error messages (e.g. image-only PDF errors) now display in the active site/admin language on the Dashboard "Needs Attention" panel, Manage PDFs, and Index Activity, instead of the language frozen in the database at index time.
* Changed: New indexing failures store a canonical English source message so the text can be re-translated on display in any language.

= 2.0.0 =
* Added: **Features** admin page (Pro badge in menu) with Free/Starter/Pro/Agency comparison table and **How OCR works** explainer.
* Changed: Upgrade CTAs in wp-admin use Freemius pricing; Pro launch banner still links to webequipe.com for plan details.

= 1.2.3 =
* Version bump for 1.2.3 release.

= 1.2.2 =
* Fixed: Dashboard status banner no longer shows "No documents indexed yet" when PDFs are already indexed; counts and last index date use the per-page index tables.
* Fixed: **Clear Entire Index** now clears per-page files/pages data and related post meta, not only the legacy index table.
* Improved: **Manage PDFs** — summary metrics, **Scan PDFs**, last-scanned time, pagination, and clearer status (Indexed, Not Indexed, Processing, Scheduled, Stalled, Error, Excluded).
* Improved: **Re-index All PDFs** processes every non-excluded PDF (including when **Manual Only** indexing is selected); large files queue as **Scheduled** so smaller PDFs are not skipped; progress warns you to keep the page open until finished.
* Improved: **Index Activity** status for the current run matches **Manage PDFs**; **Refresh** added; stale log rows sync when indexing finishes elsewhere.
* Added: Cancel in-flight indexing from **Manage PDFs**; **Resume** for stalled jobs; contextual indexing error details (including when **Pro** OCR may help for scanned or secured PDFs—link to **PDF Search → Upgrade to Pro** in admin only).
* Added: **WebEquipe PDF Search Pro** — Native **Optical Character Recognition (OCR)** for scanned PDFs, Private PDF Search, and Analytics Dashboard. [See plans →](https://webequipe.com/pdf-search/#pricing)

= 1.2.1 =
* Readme and user-facing docs aligned with 1.2.x admin UI (PDF Search menu, Dashboard, Index Activity, per-page indexing, and current settings).
* Tested up to WordPress 7.0.

= 1.2.0 =
* Per-page indexing: file metadata and page content stored in separate tables; large PDFs indexed in background page batches.
* Settings: Max Page Content Length (0 = unlimited per page), Pages Per Batch, Page Index Threshold.
* Search: FULLTEXT/LIKE on page content; one result per PDF with excerpt from the best-matching page.
* Legacy index kept until re-index; run Re-index All PDFs to migrate existing PDFs.
* Index Activity admin page with stats, filterable activity log (one row per indexing run), CSV export, and Re-Index All PDFs.
* Redesigned Dashboard with status banner, metrics, recent activity, shortcodes, and system health sidebar.
* Dismissible Pro launch banner on PDF Search admin pages (early access CTA; not shown after dismiss).
* Image-only PDFs marked Error; mixed PDFs indexed with admin warning.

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

= 2.2.2 =
Page-count labels now switch between singular and plural, and Help documentation is translated for French, German, Dutch, and Swedish. Recommended update.

= 2.2.1 =
Fixes pagination on mixed WordPress / Elementor search results so pages no longer repeat or skip results. Recommended for all sites.
New Search Result Display settings with layout tabs and live preview. Existing display toggles are preserved on upgrade. Recommended update.

= 2.0.5 =
Fixes PDF search pagination: results no longer repeat across pages or go missing, and duplicate pagination bars are gone. Recommended for all sites using the PDF-only search form.

= 2.0.4 =
Fixes indexed PDF titles showing escaped HTML in the admin Media Library search. Recommended for all sites.

= 2.0.3 =
Total theme search results now show PDF meta and highlighted excerpts as HTML instead of escaped tags. Recommended if you use HashThemes Total.

= 2.0.2 =
Improves coexistence with WebEquipe PDF Search Pro (safe activate/uninstall when Pro is installed). Recommended if you use or previously used Pro.

= 2.0.1 =
Adds French, German, Dutch, and Swedish translations and fixes indexing error messages so they display in your site language. Recommended update.

= 2.0.0 =
Major release: Freemius in-dashboard upgrades and a new Pro Features comparison page. Recommended update.

= 1.2.3 =
Maintenance release. Recommended update.

= 1.2.2 =
Fixes Dashboard index counts and full clear-index behavior. Improves Manage PDFs, Re-index All reliability for large libraries, and Index Activity status. Optional Pro add-on for OCR and more. Recommended update; run **Re-index All PDFs** once after upgrading if you use per-page indexing from 1.2.0.

= 1.2.1 =
Documentation and readme updates for the 1.2.x admin experience. If you use 1.2.0 already, no code changes required; new installs and upgraders from 1.1.x should run **Re-index All PDFs** once.

= 1.2.0 =
Major release: per-page indexing, Index Activity, redesigned Dashboard. Run **Re-index All PDFs** after upgrading from 1.1.x or earlier.

= 1.1.1 =
Fixes include warnings on partial/older installs by adding safe admin page fallback behavior.

= 1.1.0 =
Admin navigation and branding refresh, plus logging compatibility improvements for FTP/SSH filesystem environments.

= 1.0.2 =
Indexing and timeout reliability fixes. Recommended update.

= 1.0.1 =
Theme compatibility, duplicate preview/meta fixes, Show Author option, Avada support.

= 1.0.0 =
First release. After activation, open **PDF Search** and click **Re-index All PDFs** to index existing PDFs. Use **Exclude** on any PDF you want to keep out of search.

== Credits ==

Developed by [WebEquipe](https://webequipe.com). Uses [smalot/pdfparser](https://github.com/smalot/pdfparser) for PDF text extraction.

== Support ==

* Support: https://wordpress.org/support/plugin/webequipe-pdf-search
* Pro plans and pricing: https://webequipe.com/pdf-search/
