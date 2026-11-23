/**
 * Settings page scripts for WebEquipe PDF Search
 *
 * @package WebEquipe\PDFSearch
 */

(function ($) {
	'use strict';

	var previewConfig = window.webequipePdfSettings || {};

	var previewLabels = previewConfig.previewLabels || {};

	var previewMock = {
		title: 'Annual Report 2024',
		meta: {
			show_file_size: '2.5 MB',
			show_page_count: '42',
			show_modified_date: 'Jan 15, 2026',
			show_author: 'Jane Smith'
		},
		summary: 'This document contains quarterly results and strategic planning notes for the upcoming fiscal year…',
		labels: {
			size: previewLabels.size || 'Size',
			page: previewLabels.page || 'Page',
			date: previewLabels.date || 'Date',
			author: previewLabels.author || 'Author'
		}
	};

	function getLayoutSettings() {
		var settings = {};
		$('.webequipe-pdf-layout-toggle[data-layout="list"]').each(function () {
			var $input = $(this);
			settings[$input.data('field')] = $input.is(':checked');
		});
		return settings;
	}

	function buildMetaItems(settings) {
		var items = [];
		if (settings.show_author) {
			items.push(previewMock.labels.author + ': ' + previewMock.meta.show_author);
		}
		if (settings.show_file_size) {
			items.push(previewMock.labels.size + ': ' + previewMock.meta.show_file_size);
		}
		if (settings.show_page_count) {
			items.push(previewMock.labels.page + ': ' + previewMock.meta.show_page_count);
		}
		if (settings.show_modified_date) {
			items.push(previewMock.labels.date + ': ' + previewMock.meta.show_modified_date);
		}
		return items;
	}

	function buildPreviewIcon(settings, inline) {
		if (!settings.show_pdf_icon) {
			return '';
		}

		var iconUrl = previewConfig.pdfIconUrl || '';
		var iconAlt = previewConfig.pdfIconAlt || 'PDF';
		var iconInner = iconUrl
			? '<img class="webequipe-pdf-icon-img" src="' + iconUrl + '" alt="' + iconAlt + '" />'
			: iconAlt;
		var className = 'webequipe-pdf-icon' + (inline ? ' webequipe-pdf-icon--inline' : '');

		return '<span class="' + className + '">' + iconInner + '</span>' + (inline ? ' ' : '');
	}

	function buildPreviewThumbnail(settings) {
		if (!settings.show_preview) {
			return '';
		}

		var previewUrl = previewConfig.previewImageUrl || '';
		var previewAlt = previewConfig.previewImageAlt || 'PDF preview';
		if (!previewUrl) {
			return '';
		}

		return '<div class="webequipe-pdf-preview-wrapper"><img class="webequipe-pdf-preview" src="' + previewUrl + '" alt="' + previewAlt + '" /></div>';
	}

	function renderPreviewList(settings) {
		var icon = buildPreviewIcon(settings, true);
		var meta = buildMetaItems(settings);
		var metaHtml = meta.length ? '<div class="webequipe-pdf-meta">' + meta.map(function (item) {
			return '<span class="webequipe-pdf-meta-item">' + item + '</span>';
		}).join(' <span class="webequipe-pdf-meta-sep">|</span> ') + '</div>' : '';
		var preview = buildPreviewThumbnail(settings);
		var summary = settings.show_summary ? '<div class="webequipe-pdf-excerpt">' + previewMock.summary + '</div>' : '';
		return '<div class="webequipe-pdf-results webequipe-pdf-results--layout-list"><ul class="webequipe-pdf-results-list"><li class="webequipe-pdf-result webequipe-pdf-result--list"><h3 class="webequipe-pdf-title"><span class="webequipe-pdf-title-line">' + icon + '<a href="#">' + previewMock.title + '</a></span></h3><div class="webequipe-pdf-search-result-content">' + metaHtml + preview + summary + '</div></li></ul></div>';
	}

	function renderLayoutPreview() {
		var $preview = $('#webequipe-pdf-result-layout-preview');
		if (!$preview.length) {
			return;
		}

		$preview.html(renderPreviewList(getLayoutSettings()));
	}

	function highlightProLayoutUpsell() {
		var $upsell = $('#webequipe-pdf-result-layout-pro-upsell');
		if (!$upsell.length) {
			return;
		}
		$upsell.addClass('is-highlighted');
		if ($upsell[0].scrollIntoView) {
			$upsell[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
		}
		window.setTimeout(function () {
			$upsell.removeClass('is-highlighted');
		}, 2200);
	}

	$(function () {
		var $form = $('#webequipe-pdf-settings-form');
		if (!$form.length) {
			return;
		}

		renderLayoutPreview();

		$(document).on('click', '.webequipe-pdf-layout-tab.is-pro-locked', function (event) {
			event.preventDefault();
			highlightProLayoutUpsell();
		});

		$(document).on('change', '.webequipe-pdf-layout-toggle', function () {
			renderLayoutPreview();
		});

		$form.on('submit', function () {
			$('#webequipe-pdf-default-layout').val('list');
		});
	});
})(jQuery);
