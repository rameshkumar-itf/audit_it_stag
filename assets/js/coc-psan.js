/* New PSAN created with a COC (Log COC page, Existing plumbing conditions), 06-11-2026.
 * Same markup, wording and rules as the PSAN page editor (assets/js/psan-statement.js), so the page styles under
 * .psan-app apply unchanged. Differences: the owner, address and Installation photo gallery are the COC's own, the draft
 * is posted with the COC form (psan_new_draft) and the PSAN is issued when the COC is logged (Cocpsan_Model). */
(function () {
	/* Severity and risk type lists come from the page (cocFlowConfig.psanEditor.severities / riskTypes), which reads
	 * config riskseverity and risktype_classification, the lists the admin uses on PSAN Listing. Nothing is hard-coded. */
	function riskLists(cfg) {
		var lists = { severities: [], labels: {}, attention: {}, types: [], typeLabels: {} };
		$.each((cfg && cfg.severities) || [], function (i, s) { lists.severities.push(s.slug); lists.labels[s.slug] = s.name; lists.attention[s.slug] = s.attention; });
		$.each((cfg && cfg.riskTypes) || [], function (i, t) { lists.types.push(t.slug); lists.typeLabels[t.slug] = t.name; });
		return lists;
	}
	var MAX_PHOTOS = 3;
	var TRASH_SMALL = '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';
	var TRASH_LARGE = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';

	function esc(value) {
		return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}
	function plural(count, word) { return count + ' ' + word + (count === 1 ? '' : 's'); }
	function makeId(prefix) { return prefix + '-' + Date.now() + '-' + Math.random().toString(36).slice(2, 8); }

	/* opts: host (jQuery), draft, cfg (cocFlowConfig.psanEditor), types (installation types), api (cocFlowApi), onChange */
	function create(opts) {
		var cfg = opts.cfg, api = opts.api, $host = opts.host;
		var R = riskLists(cfg), SEVERITIES = R.severities, RISK_LABELS = R.labels, ATTENTION = R.attention, RISK_TYPES = R.types, TYPE_LABELS = R.typeLabels;
		function hasSeverity(o) { return SEVERITIES.indexOf(o.risk) >= 0; }
		function typeLabel(t) { return TYPE_LABELS[t] || ''; }
		var S = $.extend({ reviewDate: '', comments: '', overview: '', overviewRevision: '', overviewAcknowledgedRevision: '', overviewEdited: false, overviewAcknowledged: false, observations: [] }, opts.draft || {});
		S.observations = (S.observations || []).map(function (o) { o.images = (o.images || []).map(String); return o; });

		var $batch = $('#coc_psan_batch'), $delete = $('#coc_psan_delete'), $review = $('#coc_psan_review'), $info = $('#coc_psan_info'), picker = document.getElementById('coc_psan_picker');
		var findingsByType = {};

		/* ---------- Helpers shared with the PSAN page ---------- */
		function gallery() { return $.grep(api.galleryImages(), function (image) { return image.is_image; }); }
		function photoById(id) { return $.grep(gallery(), function (image) { return String(image.id) === String(id); })[0] || null; }
		function observationPhotos(o) { return (o.images || []).map(photoById).filter(Boolean); }
		function installationName(code) {
			var type = $.grep(opts.types, function (t) { return String(t.id) === String(code); })[0];
			return type ? type.name : '';
		}
		function categoryIcon(key) {
			return '<span class="observation-category-icon issue-category-' + key + '" aria-hidden="true"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + cfg.symbols[key] + '</svg></span>';
		}
		function filterButton(key, label) {
			return '<button type="button" class="issue-category issue-category-' + key + '" data-issue-filter="' + key + '" aria-pressed="' + (key === 'all') + '"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + cfg.symbols[key] + '</svg><span>' + label + '</span><b>0</b></button>';
		}
		function matchesFilter(o, filter) { return filter === 'all' || o.risk === filter || (o.riskTypes || []).indexOf(filter) >= 0; }
		function showModal(el) { if (!el.open) el.showModal(); }
		function closeModal(el) { if (el.open) el.close(); }
		function openDialog(title, html) {
			$info.find('[data-info-title]').text(title);
			$info.find('[data-info-content]').html(html);
			showModal($info[0]);
		}

		/* Overview bookkeeping: identical to the PSAN page */
		function fingerprint() { return JSON.stringify({ date: S.reviewDate, comments: S.comments, issues: S.observations }); }
		function ackKey() { return JSON.stringify([fingerprint(), S.overview || '']); }
		function overviewAcknowledged() { return !!(S.overview || '').trim() && S.overviewAcknowledged === true && S.overviewAcknowledgedRevision === ackKey(); }
		function overviewStale() { return !!S.overview && S.overviewRevision !== fingerprint(); }
		function clearStaleAcknowledgement() {
			if (overviewAcknowledged()) return;
			S.overviewAcknowledged = false;
			$host.find('#coc-psan-overview-ack').prop('checked', false);
		}
		function summaryText() {
			return S.observations.map(function (o, i) {
				return (i + 1) + '. ' + (RISK_LABELS[o.risk] || 'Severity not selected') + ': ' + (o.issueArea || o.title) + '\n' + o.description +
					(o.why ? '\nWhy this matters: ' + o.why : '') + (o.action ? '\nAction required: ' + o.action : '') +
					(o.comments ? '\nPlumber comments: ' + o.comments : '') + (o.reference ? '\nReference: ' + o.reference : '');
			}).join('\n\n');
		}
		function generateOverview() {
			S.overview = 'Assessment date: ' + (S.reviewDate || 'Not recorded') + '\n' + (S.comments ? S.comments + '\n\n' : '') + S.observations.length + ' observation(s).\n\n' + summaryText();
			S.overviewRevision = fingerprint();
			S.overviewEdited = false;
		}

		function changed() { if (opts.onChange) opts.onChange(); }

		/* ---------- Markup (prototype: psan-in-coc) ---------- */
		$host.html(
			'<section class="psan-coc-assessment">' +
				'<div class="psan-coc-intro"><strong>New PSAN · number assigned when the COC is logged</strong>' +
				'<p>Customer, address and the Installation photo gallery are shared with this COC. Record existing conditions separately from the work covered by the COC.</p>' +
				'<p>Logging this COC will issue this PSAN, add it to PSAN Documents and lock both documents.</p></div>' +
				'<section class="psan-coc-details"><h3>Assessment details</h3>' +
					'<label class="coc-field"><span>Date of Assessment *</span><input type="date" class="form-control" id="coc-psan-review-date"></label>' +
					'<div data-psan-comments><label class="coc-field"><span>Note/Comment<br>(Will not appear on the Assessment Report)</span><textarea class="form-control" id="coc-psan-comments" rows="3"></textarea></label></div>' +
				'</section>' +
				'<section class="psan-in-coc-editor psan-assessment-section psan-simple" data-filter="all">' +
					'<section class="simple-observed-block" aria-label="Observations">' +
						'<div class="simple-issue-heading"><div><h3>Observations</h3><p>Select a category to view and manage observations.</p></div><button type="button" class="ds-button" data-add-issue>Add Observations</button></div>' +
						'<div class="simple-issue-filters compact-issue-filters" aria-label="Filter observed issues" hidden>' +
							'<div class="compact-filter-row">' + filterButton('all', 'All') + SEVERITIES.map(function (r) { return filterButton(r, esc(RISK_LABELS[r])); }).join('') +
							'<button type="button" class="filter-info" data-filter-help="severity" aria-label="About risk severity" title="About risk severity">' + cfg.infoIcon + '</button></div>' +
							'<div class="compact-filter-row">' + RISK_TYPES.map(function (t) { return filterButton(t, esc(typeLabel(t))); }).join('') +
							'<button type="button" class="filter-info" data-filter-help="type" aria-label="About risk type" title="About risk type">' + cfg.infoIcon + '</button></div>' +
						'</div>' +
						'<div class="simple-issue-list"></div>' +
						'<section class="simple-overview psan-overview-section" aria-label="Assessment overview based on your observations" hidden>' +
							'<div class="simple-issue-heading"><div><h3 class="coc-flow-title">Assessment overview based on your observations</h3></div><button type="button" class="ds-button outline" data-generate-overview>Generate assessment overview</button></div>' +
							'<p class="assessment-overview-explanation">Add all your observations, then select Generate overview. Review and edit the generated text before acknowledging it.</p>' +
							'<div class="psan-overview-editor" hidden><p class="simple-overview-status" role="status"></p>' +
							'<label class="coc-field"><span>Assessment overview — editable</span><textarea class="form-control" id="coc-psan-overview" rows="6"></textarea></label></div>' +
							'<p class="psan-ai-review-notice" hidden><strong>Simulated AI-generated overview</strong><br>This overview is generated from the assessment details and observations recorded in this document. AI can make mistakes. Read it carefully, check that it accurately reflects your assessment, and edit where needed before logging.</p>' +
							'<label class="psan-declaration-choice psan-overview-acknowledgement" hidden><input type="checkbox" id="coc-psan-overview-ack"><span>I have read and checked this assessment overview, made any necessary corrections, and confirm that it accurately reflects my assessment and observations.</span></label>' +
						'</section>' +
					'</section>' +
				'</section>' +
				'<div class="psan-coc-review-actions"><button type="button" class="ds-button outline" data-review-new-psan>View PSAN</button><small>Draft only. The PSAN is issued when you log this COC.</small></div>' +
			'</section>'
		);
		var $assessment = $host.find('.psan-assessment-section');
		$host.find('#coc-psan-review-date').val(S.reviewDate);
		$host.find('#coc-psan-comments').val(S.comments);

		/* ---------- Observations ---------- */
		function observationCard(o, i, risk) {
			var photos = observationPhotos(o), title = o.assessmentItem || o.description || o.title || 'Observation', slots = '';
			for (var slot = 0; slot < MAX_PHOTOS; slot++) {
				var p = photos[slot];
				slots += p
					? '<div class="observation-photo-slot"><a href="' + esc(p.url) + '" target="_blank" rel="noopener" title="Edit photo" aria-label="Edit photo ' + esc(p.name) + '" data-edit-photo="' + i + ':' + slot + '"><img src="' + esc(p.url) + '" alt="' + esc(p.name) + '"><span class="psan-photo-edit-label">Edit</span></a><button type="button" class="photo-trash" data-detach-photo="' + i + ':' + slot + '" aria-label="Remove photo ' + (slot + 1) + ' from observation" title="Remove photo from observation">' + TRASH_SMALL + '</button></div>'
					: '<button type="button" class="finding-photo-add" data-finding-photos="' + i + '" aria-label="Add photo ' + (slot + 1) + '">+ Photo</button>';
			}
			var details = [['Why this matters', o.why], ['Recommended action', o.action]].filter(function (row) { return row[1] && String(row[1]).trim(); }).map(function (row) { return '<section><h5>' + row[0] + '</h5><p>' + esc(row[1]) + '</p></section>'; }).join('');
			return '<article class="observation-document-card"><button type="button" class="observation-remove observation-trash" data-remove-observation="' + i + '" aria-label="Remove observation" title="Remove observation">' + TRASH_LARGE + '</button>' +
				'<h3 class="observation-finding">' + esc(title) + '</h3><p class="finding-attention">' + esc(o.attention || ATTENTION[risk] || '') + '</p>' +
				'<div class="observation-card-top"><dl><div><dt>Risk type</dt><dd>' + ((o.riskTypes || []).map(function (t) { return '<span class="observation-risk-type">' + categoryIcon(t) + esc(typeLabel(t)) + '</span>'; }).join('') || 'Not recorded') + '</dd></div></dl>' +
				'<div class="observation-severity-select"><div class="severity-label"><label for="coc-psan-severity-' + i + '">Severity</label><button type="button" class="severity-info" aria-label="About changing severity" title="About changing severity">' + cfg.infoIcon + '</button></div>' +
				'<span class="observation-select-with-icon">' + categoryIcon(risk) + '<select id="coc-psan-severity-' + i + '" data-observation-severity="' + i + '">' + (SEVERITIES.indexOf(risk) < 0 ? '<option value="" selected disabled>Select severity</option>' : '') + SEVERITIES.map(function (r) { return '<option value="' + r + '"' + (r === risk ? ' selected' : '') + '>' + esc(RISK_LABELS[r] + (ATTENTION[r] ? ' – ' + ATTENTION[r] : '')) + '</option>'; }).join('') + '</select></span></div></div>' +
				(o.finding && o.finding !== o.assessmentItem ? '<p class="observation-selected-finding"><strong>Observation:</strong> ' + esc(o.finding) + '</p>' : '') +
				'<div class="observation-card-middle"><div class="observation-card-photos">' + slots + '<small class="observation-photo-caption">' + photos.length + '/' + MAX_PHOTOS + ' photos · Tap Edit to draw, crop or rotate</small></div><div class="observation-card-actions"></div></div>' +
				'<div class="observation-inline-details"><div class="observation-detail-columns">' + details + '</div><label class="observation-inline-notes"><span>Additional notes (optional) <small class="notes-document-hint">· Shown on the PSAN</small></span><textarea rows="2" maxlength="500" data-finding-notes="' + i + '" placeholder="Add details about this observation or its location">' + esc(o.comments || '') + '</textarea></label></div></article>';
		}
		function observationGroups(filter) {
			var html = SEVERITIES.map(function (risk) {
				var rows = S.observations.map(function (o, i) { return { o: o, i: i }; }).filter(function (row) { return row.o.risk === risk && matchesFilter(row.o, filter); });
				if (!rows.length) return '';
				return '<section class="observation-severity-group"><h4 class="observation-severity-title severity-' + risk + '">' + categoryIcon(risk) + esc(RISK_LABELS[risk]) + '</h4>' + rows.map(function (row) { return observationCard(row.o, row.i, risk); }).join('') + '</section>';
			}).join('');
			var unset = S.observations.map(function (o, i) { return { o: o, i: i }; }).filter(function (row) { return !hasSeverity(row.o) && matchesFilter(row.o, filter); });
			if (unset.length) html += '<section class="observation-severity-group"><h4 class="observation-severity-title">Severity not selected</h4>' + unset.map(function (row) { return observationCard(row.o, row.i, ''); }).join('') + '</section>';
			return html || '<p class="simple-empty">' + (S.observations.length ? 'No observations match this category.' : 'No observations yet. Add an observed issue to get started.') + '</p>';
		}
		function setFilter(filter) { $assessment.attr('data-filter', filter); render(); }
		function render() {
			var filter = $assessment.attr('data-filter') || 'all', has = S.observations.length > 0, overview = (S.overview || '').trim();
			$assessment.toggleClass('psan-no-observations', !has);
			clearStaleAcknowledgement();
			$assessment.find('.simple-issue-filters').prop('hidden', !has);
			$assessment.find('[data-issue-filter]').each(function () {
				var key = $(this).data('issueFilter');
				$(this).attr('aria-pressed', String(filter === key));
				$(this).find('b').text(S.observations.filter(function (o) { return matchesFilter(o, key); }).length);
			});
			var count = S.observations.filter(function (o) { return matchesFilter(o, filter); }).length;
			var description = filter === 'all' ? '' : (RISK_LABELS[filter] || typeLabel(filter)).toLowerCase();
			var feedback = has && filter !== 'all' ? '<div class="observation-list-feedback" role="status"><span>Showing ' + count + (description ? ' ' + esc(description) : '') + ' observation' + (count === 1 ? '' : 's') + '</span><button type="button" class="observation-show-all">Show all</button></div>' : '';
			$assessment.find('.simple-issue-list').html(has ? feedback + observationGroups(filter) : '');

			$assessment.find('.psan-overview-section').prop('hidden', !has);
			$assessment.find('[data-generate-overview]').prop('disabled', !has).text(S.overview ? 'Regenerate overview' : 'Generate assessment overview');
			$assessment.find('.psan-overview-editor').prop('hidden', !S.overview);
			var $overview = $host.find('#coc-psan-overview');
			if ($overview.val() !== (S.overview || '')) $overview.val(S.overview || '');
			$assessment.find('.psan-ai-review-notice, .psan-overview-acknowledgement').prop('hidden', !overview);
			$host.find('#coc-psan-overview-ack').prop('checked', overviewAcknowledged());
			refreshStaleUi();
		}
		function refreshStaleUi() {
			clearStaleAcknowledgement();
			var stale = overviewStale();
			$assessment.find('.simple-overview-status').text(stale ? 'Needs updating — assessment details changed.' : 'Generated from the latest assessment details.');
			$assessment.find('[data-generate-overview]').toggleClass('overview-needs-update', stale);
			$host.find('#coc-psan-overview-ack').prop('disabled', !(S.overview || '').trim() || stale);
		}
		function assessmentChanged() {
			S.overviewAcknowledged = false;
			render();
			changed();
		}
		function photoSlot(value) {
			var parts = String(value).split(':').map(Number), o = S.observations[parts[0]];
			return { observation: o, photo: observationPhotos(o)[parts[1]] };
		}

		$host.on('input change', '#coc-psan-review-date', function () { S.reviewDate = this.value; refreshStaleUi(); changed(); });
		$host.on('input', '#coc-psan-comments', function () { S.comments = this.value; refreshStaleUi(); changed(); });
		$host.on('click', '[data-add-issue]', openAddObservations);
		$host.on('click', '[data-review-new-psan]', openReview);
		$assessment.on('click', '[data-issue-filter]', function () { setFilter($(this).data('issueFilter')); });
		$assessment.on('click', '.observation-show-all', function () { setFilter('all'); });
		$assessment.on('click', '[data-filter-help]', function () {
			var severity = $(this).data('filterHelp') === 'severity';
			openDialog(severity ? 'Risk severity' : 'Risk type', '<p>' + (severity ? 'Severity indicates how serious and urgent an observation is. Select a category to filter the observations.' : 'Risk type indicates whether an observation affects safety, system performance, or both. Select a category to filter the observations.') + '</p>');
		});
		$assessment.on('click', '.severity-info', function () {
			openDialog('Your professional judgement', '<p>The severity shown is a suggested starting point. You may change it using your professional judgement to reflect the conditions and urgency you assessed on site. Check the selected level before logging the COC.</p>');
		});
		$assessment.on('change', '[data-observation-severity]', function () {
			var o = S.observations[Number($(this).data('observationSeverity'))];
			o.risk = this.value;
			o.attention = ATTENTION[this.value] || '';
			assessmentChanged();
		});
		/* No re-render here: rebuilding on blur would swallow the click that caused the blur */
		$assessment.on('input', '[data-finding-notes]', function () {
			S.observations[Number($(this).data('findingNotes'))].comments = this.value;
			S.overviewAcknowledged = false;
			refreshStaleUi();
			changed();
		});
		$assessment.on('click', '[data-edit-photo]', function (event) {
			event.preventDefault();
			var slot = photoSlot($(this).attr('data-edit-photo'));
			if (!slot.photo) return;
			api.editPhoto(slot.photo, function (copy) {
				slot.observation.images = slot.observation.images.map(function (id) { return id === String(slot.photo.id) ? String(copy.id) : id; });
				assessmentChanged();
			});
		});
		$assessment.on('click', '[data-detach-photo]', function () {
			var slot = photoSlot($(this).attr('data-detach-photo'));
			slot.observation.images = (slot.observation.images || []).filter(function (id) { return !slot.photo || id !== String(slot.photo.id); });
			assessmentChanged();
		});
		$assessment.on('click', '[data-finding-photos]', function () {
			var o = S.observations[Number($(this).data('findingPhotos'))];
			openPicker(o.images || [], function (ids) { o.images = ids; assessmentChanged(); });
		});
		var pendingDelete = null;
		$assessment.on('click', '[data-remove-observation]', function () {
			pendingDelete = Number($(this).data('removeObservation'));
			showModal($delete[0]);
			$delete.find('[data-cancel-delete]').trigger('focus');
		});
		$delete.on('click', '[data-cancel-delete]', function () { closeModal($delete[0]); });
		$delete.on('click', '[data-confirm-delete]', function () {
			if (pendingDelete !== null) S.observations.splice(pendingDelete, 1);
			pendingDelete = null;
			closeModal($delete[0]);
			assessmentChanged();
		});
		$host.on('input', '#coc-psan-overview', function () {
			S.overview = this.value;
			S.overviewEdited = true;
			refreshStaleUi();
			changed();
		});
		$host.on('change', '#coc-psan-overview-ack', function () {
			S.overviewAcknowledged = this.checked;
			S.overviewAcknowledgedRevision = this.checked ? ackKey() : '';
			changed();
		});
		$assessment.on('click', '[data-generate-overview]', function () {
			if (S.overviewEdited && !window.confirm('Replace your edited overview with a new generated summary?')) return;
			generateOverview();
			S.overviewAcknowledged = false;
			render();
			changed();
		});

		/* ---------- Photos for an observation: chosen from the COC's Installation photo gallery ---------- */
		var pick = { selected: [], onSelected: null };
		function openPicker(existing, onSelected) {
			pick = { selected: existing.slice(), onSelected: onSelected };
			showModal(picker);
			drawPicker();
		}
		function drawPicker() {
			if (!picker.open) return;
			$(picker).find('.job-picker-grid').html($.map(gallery(), function (image) {
				var on = pick.selected.indexOf(String(image.id)) >= 0;
				return '<button type="button" class="job-picker-photo' + (on ? ' is-selected' : '') + '" data-id="' + esc(image.id) + '" aria-pressed="' + on + '"><img src="' + esc(image.url) + '" alt="' + esc(image.name) + '"><span>' + esc(image.name) + '</span></button>';
			}).join('') || '<p>No photos yet. Add photos to the Installation photo gallery to get started.</p>');
			$(picker).find('.job-picker-count').text(pick.selected.length + ' selected');
		}
		$(picker).on('click', '.job-picker-photo', function () {
			var id = String($(this).data('id')), at = pick.selected.indexOf(id);
			if (at >= 0) pick.selected.splice(at, 1);
			else if (pick.selected.length >= MAX_PHOTOS) return api.toast('Up to ' + MAX_PHOTOS + ' photos per observation.');
			else pick.selected.push(id);
			drawPicker();
		});
		$(picker).on('click', '.job-picker-add', function () { $('#job_gallery_input').trigger('click'); });
		$(picker).on('click', '.job-picker-cancel', function () { closeModal(picker); });
		$(picker).on('click', '.job-picker-done', function () {
			var done = pick.onSelected, ids = pick.selected.slice();
			closeModal(picker);
			if (done) done(ids);
		});
		api.onGallery(function () {
			drawPicker();
			/* A photo deleted from the gallery drops out of the observations */
			var known = {};
			$.each(gallery(), function (i, image) { known[String(image.id)] = true; });
			var dropped = false;
			$.each(S.observations, function (i, o) {
				var keep = $.grep(o.images || [], function (id) { return known[id]; });
				if (keep.length !== (o.images || []).length) { o.images = keep; dropped = true; }
			});
			if (dropped) assessmentChanged(); else if ($host.is(':visible')) render();
		});

		/* ---------- Add Observations dialog: same as the PSAN page, choices from psan_listing ---------- */
		var $batchForm = $batch.find('form'), $batchSave = $batch.find('[data-batch-save]'), $batchLoading = $batch.find('[data-batch-loading]'), $batchSection = $batch.find('.psan-batch-findings'), $batchGroups = $batch.find('[data-batch-groups]'), $batchQuick = $batch.find('.psan-batch-quick'), $batchSearch = $batch.find('[data-batch-search]');
		var bt = { pending: new Map(), code: '', options: [], activeArea: 'all', selectedOnly: false };
		$batch.find('.simple-installation-grid').html($.map(opts.types, function (type) {
			return '<label><input type="radio" name="coc-batch-installation" value="' + esc(type.id) + '"><span>' + esc(type.name) + '</span></label>';
		}).join(''));
		if (!opts.types.length) $batchLoading.prop('hidden', false);

		function batchOptions(typeId) {
			if (findingsByType[typeId]) return Promise.resolve(findingsByType[typeId]);
			return new Promise(function (resolve, reject) {
				$.ajax({ url: cfg.observations, method: 'GET', data: { type: typeId }, dataType: 'json', global: false }).done(function (res) {
					if (!res.status) { reject(new Error(res.message || 'Observation choices could not load. Close and try again.')); return; }
					findingsByType[typeId] = res.items;
					resolve(res.items);
				}).fail(function (xhr) {
					reject(new Error((xhr.responseJSON && xhr.responseJSON.message) || 'Observation choices could not load. Close and try again.'));
				});
			});
		}
		function batchChosen() { return Array.from(bt.pending.values()).filter(function (entry) { return entry.selected; }); }
		function batchError(selected) {
			if (!bt.code) return 'Select an installation type.';
			if (!selected.length) return 'Select at least one observation.';
			var missing = selected.filter(function (entry) { return !entry.images.length; }).length;
			if (missing) return 'Add at least one supporting photo to ' + plural(missing, 'selected observation') + '.';
			return '';
		}
		function openAddObservations() {
			bt = { pending: new Map(), code: '', options: [], activeArea: 'all', selectedOnly: false };
			$batch.find('[name=coc-batch-installation]').prop('checked', false);
			$batchSection.prop('hidden', true);
			$batchGroups.empty(); $batchQuick.empty(); $batchSearch.val('');
			if (opts.types.length) $batchLoading.prop('hidden', true);
			refreshBatch();
			$batch.find('[data-batch-error]').text('Select an installation type to continue.');
			showModal($batch[0]);
		}
		function applyBatchFilter() {
			var term = $.trim($batchSearch.val()).toLowerCase(), anyGroup = false;
			$batchGroups.children().each(function () {
				var $group = $(this), visible = 0;
				$group.find('.psan-batch-row').each(function () {
					var entry = bt.pending.get(String($(this).data('findingId')));
					var hidden = !!((bt.selectedOnly && !entry.selected) || (bt.activeArea !== 'all' && bt.activeArea !== $group.attr('data-area')) || (term && String($(this).attr('data-search')).indexOf(term) < 0));
					$(this).prop('hidden', hidden);
					if (!hidden) visible++;
				});
				$group.prop('hidden', !visible);
				if (visible) anyGroup = true;
				$group.find('.psan-batch-item').each(function () { $(this).prop('hidden', !$(this).find('.psan-batch-row').filter(function () { return !this.hidden; }).length); });
			});
			$batch.find('[data-batch-no-results]').prop('hidden', anyGroup);
		}
		function refreshBatch() {
			var selected = batchChosen(), error = batchError(selected);
			$batchSave.prop('disabled', !!error).text('Add ' + plural(selected.length, 'observation'));
			$batch.find('[data-batch-count]').text(selected.length + ' selected');
			$batch.find('[data-batch-error]').text(error || 'Ready to add the selected observations.');
			$batchGroups.children().each(function () {
				var $checks = $(this).find('[data-finding-check]'), ticked = $checks.filter(':checked').length;
				$(this).find('[data-area-count]').text(ticked ? ticked + ' selected' : plural($checks.length, 'observation'));
			});
			$batchQuick.find('button').each(function () {
				var key = $(this).attr('data-area-filter');
				$(this).attr('aria-pressed', String(key === 'selected' ? bt.selectedOnly : !bt.selectedOnly && bt.activeArea === key));
				$(this).find('b').text(key === 'all' ? bt.options.length : key === 'selected' ? selected.length : bt.options.filter(function (o) { return o.area === key; }).length);
			});
			applyBatchFilter();
		}
		function renderEvidence($row, entry) {
			var $holder = $row.find('.psan-batch-evidence').empty().prop('hidden', !entry.selected);
			if (!entry.selected) return;
			var photos = entry.images.map(photoById).filter(Boolean), slots = '';
			for (var i = 0; i < MAX_PHOTOS; i++) {
				var photo = photos[i];
				slots += '<div class="finding-photo-slot">' + (photo
					? '<button type="button" class="finding-photo-add" data-batch-edit="' + i + '" aria-label="Edit photo ' + (i + 1) + '"><img src="' + esc(photo.url) + '" alt="' + esc(photo.name || 'Supporting photo') + '"><span class="psan-photo-edit-label">Edit</span></button><button type="button" class="photo-trash" data-batch-remove="' + i + '" aria-label="Remove photo ' + (i + 1) + '" title="Remove photo from observation">' + TRASH_SMALL + '</button>'
					: '<button type="button" class="finding-photo-add" data-batch-photos aria-label="Add photo ' + (i + 1) + '">+ Photo</button>') + '</div>';
			}
			$holder.html('<label class="psan-batch-notes">Additional notes (optional) · Shown on the PSAN<textarea rows="2" maxlength="500" data-batch-notes placeholder="Add details about this observation or its location">' + esc(entry.comments) + '</textarea></label>' +
				'<div class="psan-batch-photo-heading"><strong>Supporting photos · ' + photos.length + '/' + MAX_PHOTOS + '</strong></div><div class="psan-batch-photos">' + slots + '</div>');
		}
		function drawBatch(items) {
			bt.options = items.slice().sort(function (a, b) { return a.area.localeCompare(b.area); });
			bt.activeArea = 'all'; bt.selectedOnly = false; bt.pending = new Map();
			$batchSection.prop('hidden', false);
			$batchSearch.val('');
			var areas = Array.from(new Set(bt.options.map(function (item) { return item.area; })));
			$batchQuick.html([['all', 'All'], ['selected', 'Selected']].concat(areas.map(function (area) { return [area, area]; })).map(function (pair) {
				return '<button type="button" data-area-filter="' + esc(pair[0]) + '">' + esc(pair[1]) + ' <b></b></button>';
			}).join(''));
			$batchGroups.html(areas.map(function (area) {
				var matching = bt.options.filter(function (item) { return item.area === area; });
				return '<section class="psan-batch-area" data-area="' + esc(area) + '"><header><strong>' + esc(area) + '</strong><span data-area-count></span></header>' +
					Array.from(new Set(matching.map(function (item) { return item.statement; }))).map(function (statement) {
						return '<section class="psan-batch-item">' + matching.filter(function (item) { return item.statement === statement; }).map(function (item) {
							bt.pending.set(String(item.id), { selected: false, images: [], comments: '' });
							return '<div class="psan-batch-row" data-finding-id="' + esc(item.id) + '" data-search="' + esc((area + ' ' + statement + ' ' + item.finding).toLowerCase()) + '">' +
								'<label class="psan-batch-finding"><small class="psan-batch-area-label">' + esc(area) + '</small><span>' + esc(item.finding) + '</span><input type="checkbox" data-finding-check aria-label="' + esc(item.finding) + '"></label>' +
								'<div class="psan-batch-evidence" hidden></div></div>';
						}).join('') + '</section>';
					}).join('') + '</section>';
			}).join(''));
			refreshBatch();
		}
		var rowEntry = function (el) { var $row = $(el).closest('.psan-batch-row'); return { $row: $row, entry: bt.pending.get(String($row.data('findingId'))) }; };
		$batch.on('click', '[data-batch-cancel]', function () { closeModal($batch[0]); });
		$batch.on('change', '[name=coc-batch-installation]', function () {
			if (batchChosen().length && !window.confirm('Changing installation type will clear the selected observations, photos and notes in this unsaved batch. Continue?')) {
				$batch.find('[name=coc-batch-installation]').filter(function () { return this.value === bt.code; }).prop('checked', true);
				return;
			}
			var requested = this.value;
			bt.code = requested;
			bt.pending = new Map(); bt.options = [];
			$batchGroups.empty(); $batchQuick.empty();
			$batchSection.prop('hidden', true);
			$batchLoading.prop('hidden', false).text('Preparing observation choices.');
			batchOptions(requested).then(function (items) {
				if (!$batch[0].open || bt.code !== requested) return;
				if (!items.length) { $batchLoading.text('No observations have been set up for this installation type yet.'); return; }
				$batchLoading.prop('hidden', true);
				drawBatch(items);
			}).catch(function (error) {
				if ($batch[0].open && bt.code === requested) $batchLoading.text(error.message);
			});
			refreshBatch();
		});
		$batch.on('click', '[data-area-filter]', function () {
			var key = $(this).attr('data-area-filter');
			bt.activeArea = key === 'selected' ? 'all' : key;
			bt.selectedOnly = key === 'selected';
			refreshBatch();
		});
		$batchSearch.on('input', applyBatchFilter);
		$batch.on('change', '[data-finding-check]', function () {
			var row = rowEntry(this);
			row.entry.selected = this.checked;
			renderEvidence(row.$row, row.entry);
			refreshBatch();
		});
		$batch.on('input', '[data-batch-notes]', function () { rowEntry(this).entry.comments = this.value; });
		$batch.on('click', '[data-batch-photos]', function () {
			var row = rowEntry(this);
			openPicker(row.entry.images, function (ids) {
				if (!$batch[0].open) return;
				row.entry.images = ids;
				renderEvidence(row.$row, row.entry);
				refreshBatch();
			});
		});
		$batch.on('click', '[data-batch-edit]', function () {
			var row = rowEntry(this), index = Number($(this).attr('data-batch-edit')), photo = row.entry.images.map(photoById).filter(Boolean)[index];
			if (!photo) return;
			api.editPhoto(photo, function (copy) {
				if (!$batch[0].open) return;
				row.entry.images[row.entry.images.indexOf(String(photo.id))] = String(copy.id);
				renderEvidence(row.$row, row.entry);
				refreshBatch();
			});
		});
		$batch.on('click', '[data-batch-remove]', function () {
			var row = rowEntry(this), index = Number($(this).attr('data-batch-remove'));
			row.entry.images.splice(index, 1);
			renderEvidence(row.$row, row.entry);
			refreshBatch();
		});
		$batchForm.on('submit', function (event) {
			event.preventDefault();
			if (batchError(batchChosen())) { refreshBatch(); return; }
			var additions = bt.options.filter(function (item) { return bt.pending.get(String(item.id)).selected; }).map(function (item) {
				var entry = bt.pending.get(String(item.id)), text = item.statement || item.finding;
				return { id: makeId('obs'), codes: [bt.code], issueArea: item.area, title: text, description: text, risk: item.risk || '', riskTypes: (item.riskTypes || []).slice(), why: item.why || '', action: item.action || '', reference: item.reference || '', comments: $.trim(entry.comments), images: entry.images.slice(), listingId: item.listingId, assessmentItem: item.statement, finding: item.finding, attention: item.attention || '' };
			});
			S.observations = S.observations.concat(additions);
			closeModal($batch[0]);
			assessmentChanged();
			api.toast(plural(additions.length, 'observation') + ' added. Review severity and details before logging.');
		});

		/* ---------- View PSAN: the PSAN page's document, with the COC's owner and address ---------- */
		function cocValue(name) { return $.trim($('#form [name="' + name + '"]').val() || ''); }
		function cocArea(id) { var $option = $('#form #' + id + ' option:selected'); return $option.val() ? $.trim($option.text()) : ''; }
		function ownerData() {
			return { owner: cocValue('name'), mobile: cocValue('contact_no'), alternate: cocValue('alternate_no'), email: cocValue('email'), complex: cocValue('address'), house: cocValue('number'), street: cocValue('street'), suburb: cocArea('suburb'), city: cocArea('city'), province: cocArea('province') };
		}
		function documentMarkup() {
			var v = function (x) { return esc(x || 'Not recorded'); }, observations = S.observations, d = ownerData(), id = 'New PSAN';
			var address = [d.complex, [d.house, d.street].filter(Boolean).join(' '), d.suburb, d.city, d.province].filter(Boolean).join(', ');
			var section = function (title, body, cls) { return '<section class="psan-paper-section ' + (cls || '') + '"><h2>' + title + '</h2>' + body + '</section>'; };
			var rows = function (items) { return '<dl>' + items.map(function (r) { return '<div><dt>' + r[0] + '</dt><dd>' + v(r[1]) + '</dd></div>'; }).join('') + '</dl>'; };
			var header = '<header class="psan-paper-header"><img src="' + esc(cfg.logo) + '" alt="Plumbing Industry Registration Board"><div><h1>System Assessment Notice</h1><p>Understanding your plumbing assessment</p></div><div class="psan-paper-reference"><strong>' + v(id) + '</strong><span>Assessment: ' + v(S.reviewDate) + '</span><span>Issued: Not recorded</span><span>DRAFT · issued when the COC is logged</span></div></header>';
			var sheet = function (body) { return '<article class="psan-paper is-draft">' + header + '<div class="psan-paper-body">' + body + '</div><footer><span>' + v(id) + '</span><span class="psan-paper-page"></span></footer></article>'; };
			var intro = section('About this report', '<p>Your plumber has recorded the conditions observed, why they may matter, and suggested next steps to help you make an informed decision.</p><p><strong>This PSAN is not a Certificate of Compliance (CoC) and does not certify compliance.</strong> Existing conditions may fall outside the agreed work or insurance cover. Ask your plumber to explain the priorities and any proposed costs before agreeing to further work.</p>', 'psan-paper-purpose');
			var details = '<div class="psan-paper-two">' + section('Property & assessment', rows([['Owner / customer', d.owner], ['Installation address', address], ['Contact', [d.mobile, d.alternate].filter(Boolean).join(' / ')], ['Email', d.email], ['Assessment date', S.reviewDate]])) + section('Licensed plumber', rows([['Name', cfg.plumber], ['PIRB registration', cfg.registration]])) + '</div>';
			var counts = section('Assessment at a glance', '<div class="psan-paper-counts"><div><strong>' + observations.length + '</strong><span>Total observations</span></div>' + SEVERITIES.map(function (r) { return '<div class="severity-' + r + '">' + categoryIcon(r) + '<strong>' + observations.filter(function (o) { return o.risk === r; }).length + '</strong><span>' + esc(RISK_LABELS[r]) + '</span></div>'; }).join('') + '</div><p class="psan-paper-risk-counts">Risk type: ' + RISK_TYPES.map(function (t) { return esc(typeLabel(t)) + ' ' + observations.filter(function (o) { return (o.riskTypes || []).indexOf(t) >= 0; }).length; }).join(' · ') + ' <small>(An observation may affect both.)</small></p>');
			var overview = section('Assessment overview', '<p class="psan-paper-overview">' + v(S.overview || 'The assessment overview has not yet been generated.') + '</p>');
			var next = section('What happens next?', '<p>Ask your plumber which observations need attention first and request a quotation if you would like to proceed. You choose whether to proceed with quoted work. Follow-up and rectification can be recorded when this PSAN is linked to a COC. The original assessment stays unchanged. Once the relevant work is completed and found compliant, your plumber can issue a CoC for that work.</p>');
			var declaration = section('Licensed plumber’s declaration', '<p>I, <strong>' + v(cfg.plumber) + '</strong>, Licensed registration number <strong>' + v(cfg.registration) + '</strong>, confirm that I have inspected and assessed the plumbing system identified on this document to the best of my knowledge and ability.</p><p>I acknowledge this document is a PIRB System Assessment Notice (PSAN) and is not a Certificate of Compliance (CoC) and does not certify compliance.</p><p>I have completed this system assessment in accordance with my professional judgement and the applicable legislation, regulations, standards and local by-laws relevant to the plumbing system assessed.</p><small>Draft declaration · confirmed with the COC declaration when the COC is logged.</small>', 'psan-paper-declaration');
			var scope = section('Please keep in mind', '<p>This assessment covers visible, accessible plumbing at the time of assessment. Concealed or inaccessible components were not inspected. Conditions can change. This notice does not replace a warranty, guarantee or manufacturer’s instructions. For help checking a plumber’s registration or understanding this report, visit <strong>www.pirb.co.za</strong> or contact PIRB. Verification does not commit you to accepting a quotation.</p>', 'psan-paper-scope');
			var legend = section('Understanding the observations', '<div class="psan-paper-legend">' + SEVERITIES.map(function (r) { return '<div class="severity-' + r + '">' + categoryIcon(r) + '<strong>' + esc(RISK_LABELS[r]) + '</strong><span>' + esc(ATTENTION[r]) + '</span></div>'; }).join('') + '</div>');
			var cards = SEVERITIES.reduce(function (all, r) {
				return all.concat(observations.filter(function (o) { return o.risk === r; }).map(function (o) {
					var photos = observationPhotos(o);
					return '<section class="psan-paper-finding severity-' + r + '"><header>' + categoryIcon(r) + '<h2>' + esc(RISK_LABELS[r]) + ' · ' + v(o.issueArea || o.title) + '</h2></header><p class="psan-paper-meta"><strong>Installation:</strong> ' + v((o.codes || []).map(installationName).filter(Boolean).join(', ')) + ' &nbsp; <strong>Risk type:</strong> ' + v((o.riskTypes || []).map(typeLabel).filter(Boolean).join(' / ')) + '</p>' +
						[['Attention', o.attention || ATTENTION[o.risk]], ['What was observed', o.assessmentItem || o.description || o.title], ['Why this matters', o.why], ['Recommended next steps', o.action], ['Additional notes', o.comments], ['Technical reference', o.reference]].filter(function (row) { return row[1] || row[0] === 'What was observed'; }).map(function (row) { return '<div class="psan-paper-finding-row"><h3>' + row[0] + '</h3><p>' + v(row[1]) + '</p></div>'; }).join('') +
						(photos.length ? '<div class="psan-paper-photos">' + photos.map(function (p) { return '<figure><img src="' + esc(p.url) + '" alt="' + esc(p.name) + '"><figcaption>' + esc(p.name) + '</figcaption></figure>'; }).join('') + '</div>' : '<p class="psan-paper-no-photo">No supporting photos recorded.</p>') + '</section>';
				}));
			}, []);
			return sheet(intro + details + counts + overview + next + declaration + scope) + sheet('<h2 class="psan-paper-observations-title">Observed conditions &amp; recommended next steps</h2>' + legend + '<div class="psan-paper-findings">' + (cards.join('') || '<p>No observations recorded.</p>') + '</div>');
		}
		var reviewObserver = null;
		function openReview() {
			var $pages = $review.find('.psan-paper-pages'), token = {};
			openReview.token = token;
			$review.find('[data-review-title]').text('New PSAN');
			$review.find('[data-review-state]').text('Draft preview · issued when the COC is logged');
			$pages.css('zoom', '').html(documentMarkup());
			showModal($review[0]);
			Promise.all($pages.find('img').toArray().map(function (image) {
				return image.decode().catch(function () { $(image).replaceWith(document.createTextNode('Photo unavailable')); });
			})).then(function () {
				if (!$review[0].open || openReview.token !== token) return;
				/* Move whole findings onto continuation sheets; never shrink photos or clip text */
				var overflows = function ($page) { return $page.find('.psan-paper-body')[0].getBoundingClientRect().bottom > $page.find('footer')[0].getBoundingClientRect().top - 12; };
				var $first = $pages.children().first();
				var makePage = function () {
					var $page = $first.clone().removeClass('psan-paper-compact');
					$page.find('.psan-paper-body').html('<h2 class="psan-paper-observations-title">Observed conditions · continued</h2>');
					$pages.append($page);
					return $page;
				};
				if (overflows($first)) $first.addClass('psan-paper-compact');
				var $findings = $pages.find('.psan-paper-finding'), $page = $findings.first().closest('.psan-paper');
				$findings.detach().each(function () {
					$page.find('.psan-paper-body').append(this);
					if (overflows($page)) { $page = makePage(); $page.find('.psan-paper-body').append(this); }
				});
				var total = $pages.children().length;
				$pages.children().each(function (i) { $(this).find('.psan-paper-page').text('Page ' + (i + 1) + ' of ' + total); });
				var fit = function () { $pages.css('zoom', Math.min(1, ($pages.parent()[0].clientWidth - 8) / 794)); };
				fit();
				if (reviewObserver) reviewObserver.disconnect();
				reviewObserver = new ResizeObserver(fit);
				reviewObserver.observe($pages.parent()[0]);
			});
		}
		$review.on('click', '[data-close-psan]', function () { closeModal($review[0]); });

		/* ---------- What the COC page needs ---------- */
		function missing() {
			var items = [], add = function (selector, label) { items.push({ section: '.coc-psan-card', selector: selector, label: label }); };
			if (!S.reviewDate) add('#coc-psan-review-date', 'PSAN assessment date');
			if (!S.observations.length) { add('#coc-psan [data-add-issue]', 'PSAN observations'); return items; }
			if (S.observations.some(function (o) { return !hasSeverity(o); })) add('#coc-psan [data-observation-severity]', 'PSAN observation severity');
			if (S.observations.some(function (o) { return !observationPhotos(o).length; })) add('#coc-psan .finding-photo-add', 'PSAN observation photos');
			if (!S.overview || overviewStale()) add('#coc-psan [data-generate-overview]', 'PSAN overview');
			else if (!overviewAcknowledged()) add('#coc-psan-overview-ack', 'Acknowledge PSAN overview');
			return items;
		}
		function serialize() {
			var draft = $.extend({}, S, { overviewAcknowledged: overviewAcknowledged() });
			return JSON.stringify(draft);
		}

		render();
		return { render: render, missing: missing, serialize: serialize, count: function () { return S.observations.length; } };
	}

	window.CocPsanNew = { create: create, riskLists: riskLists };
})();

/* Plumber Log COC page, 06-11-2026: "Link an existing PSAN?" and the Existing plumbing conditions section.
 * Linking, unlinking and the own-notice upload are saved straight away. Ticks, the overview and the reason are posted
 * with the COC form (Save draft / Log COC) and checked again on the server (Cocpsan_Model). */
$(function () {
	var config = window.cocFlowConfig;
	var api = window.cocFlowApi;
	if (!config || !config.psan || !api) return;

	var P = config.psan;
	var S = {
		linkChoice: $('input[name="psan_link_choice"]:checked').val() || '',
		candidate: '',
		linked: P.linked,
		linkMissing: !!P.linkMissing,
		rectified: {},
		overview: P.overview || '',
		overviewAck: !!P.overviewAck,
		overviewFor: P.overviewFor,
		overviewBasis: null,
		create: P.choice === 'none' ? 'no' : (P.choice === 'new' ? 'yes' : ''),
		reason: P.reason || '',
		notice: P.notice,
		busy: false
	};
	$.each(P.rectified || [], function (i, id) { S.rectified[id] = true; });

	var $start = $('#psan-link-start');
	var $card = $('#coc-psan');
	var $dyn = $card.find('.coc-psan-dynamic');
	var $newHost = $card.find('.coc-psan-new-host');
	var newEditor = null;
	var OWNER_FIELDS = ['name', 'contact_no', 'alternate_no', 'email', 'address', 'number', 'street'];
	var OWN_NOTICE = '3';
	var PENDING_TEXT = 'Rectified under this COC (effective when logged)';

	function esc(value) {
		return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}

	function post(action, data, extras) {
		return $.ajax($.extend({ url: config.endpoint + action, type: 'post', data: data, dataType: 'json' }, extras || {}));
	}

	function linked() { return !!S.linked; }
	function answered() { return linked() || S.linkMissing || S.linkChoice === 'no'; }
	function tickedIds() { return $.map(S.rectified, function (v, id) { return v ? id : null; }).sort(); }
	function sameIds(a, b) { return !!a && !!b && a.join(',') === b.join(','); }

	/* What the generated overview was based on: the ticks plus the COC work details */
	function basis() {
		return JSON.stringify([tickedIds(), $.trim($('#form [name="completion_date"]').val() || ''), $.trim($('#form [name="installation_detail"]').val() || '')]);
	}
	function overviewStale() {
		if (!S.overview) return false;
		if (!sameIds(S.overviewFor, tickedIds())) return true;
		return S.overviewBasis !== null && S.overviewBasis !== basis();
	}

	/* ---------- Owner details and address while linked ---------- */
	function lockOwner(detail) {
		var $owner = $('#coc-owner');
		$owner.find('.coc-psan-owner-note').remove();

		if (!detail) {
			$.each(OWNER_FIELDS, function (i, name) { $('#form [name="' + name + '"]').prop('readonly', false).removeClass('coc-psan-locked'); });
			$('#province, #city, #suburb').prop('disabled', false).removeClass('coc-psan-locked').trigger('change.select2');
			api.lockPin(false);
			return;
		}

		$.each(OWNER_FIELDS, function (i, name) {
			$('#form [name="' + name + '"]').val(detail.owner[name] || '').prop('readonly', true).addClass('coc-psan-locked');
		});

		var ids = detail.areaIds;
		var unmatched = $.grep(['province', 'city', 'suburb'], function (key) { return !ids[key]; });
		var disableMatched = function () {
			var cleared = false;
			$.each(['province', 'city', 'suburb'], function (i, key) {
				/* An area the PSAN names but the list does not have is cleared (with the ones below it) so the plumber chooses it */
				if (!ids[key] && !cleared) cleared = true;
				if (cleared && $('#' + key).val()) $('#' + key).val('');
				$('#' + key).prop('disabled', !!ids[key]).toggleClass('coc-psan-locked', !!ids[key]).trigger('change.select2');
			});
			api.refreshProgress();
		};
		if ($('#province').val() === ids.province && $('#city').val() === ids.city && $('#suburb').val() === ids.suburb) disableMatched();
		else api.selectAreas(ids, disableMatched);

		if (detail.pin) api.setPin(detail.pin);
		api.lockPin(true);

		var note = 'Owner details and address come from linked ' + detail.number + '. Unlink the PSAN to change them.';
		if (unmatched.length) {
			note += ' The PSAN’s ' + $.map(unmatched, function (key) { return key + ' “' + (detail.areaNames[key] || 'not recorded') + '”'; }).join(', ') + ' is not in the list, so select it above.';
		}
		$owner.find('.coc-flow-title').after('<p class="coc-psan-owner-note">' + esc(note) + '</p>');
	}

	/* ---------- "Link an existing PSAN?" ---------- */
	function optionById(id) {
		return $.grep(P.options, function (o) { return String(o.id) === String(id); })[0];
	}

	function renderStart() {
		var showSelect = S.linkChoice === 'yes';
		$('#psan_record_dropdown_wrapper').prop('hidden', !showSelect && !linked());
		$('#select_psan_record').prop('disabled', linked() || S.linkMissing);
		var $summary = $('#coc_psan_summary');
		var html = '';

		if (S.linkMissing) {
			html = '<strong>The linked PSAN is no longer available.</strong><p>Unlink it and choose again.</p><button type="button" class="ds-button outline coc-psan-unlink">Unlink PSAN</button>';
		} else if (linked()) {
			html = '<strong>' + esc(S.linked.number) + ' · Linked</strong><p>' + esc(S.linked.ownerName || 'Owner not recorded') + '</p><p>' + esc(S.linked.location || 'Property details not recorded on this notice.') + '</p>' +
				'<p class="psan-flow-note">Customer details have been carried into this COC. Check them below. The submitted PSAN stays unchanged.</p>' +
				'<div class="coc-psan-actions"><button type="button" class="ds-button outline coc-psan-unlink">Unlink PSAN</button></div>';
		} else if (showSelect && S.candidate) {
			var option = optionById(S.candidate);
			if (option) {
				html = '<strong>' + esc(option.number) + (option.date ? ' · Issued ' + esc(option.date) : '') + '</strong><p>' + esc(option.owner || 'Owner not recorded') + '</p><p>' + esc(option.location || 'Property details not recorded on this notice.') + '</p>' +
					'<p class="psan-flow-note">Linking replaces this COC’s customer and address fields with those recorded on the PSAN and adds its photos to the Installation photo gallery. Work details stay as entered.</p>' +
					'<button type="button" class="ds-button coc-psan-link"' + (S.busy ? ' disabled' : '') + '>' + (S.busy ? 'Linking…' : 'Link PSAN &amp; use these details') + '</button>';
			}
		}
		$summary.html(html).prop('hidden', html === '');

		$start.find('.coc-psan-hint').text(
			S.linkMissing ? 'Unlink the PSAN to continue.' :
			linked() ? 'Continue with the COC below. Record rectified observations under Existing plumbing conditions.' :
			S.linkChoice === 'yes' ? (P.options.length ? 'Select the PSAN, then link it to continue.' : 'You have no issued PSANs to link. Choose No to continue.') :
			S.linkChoice === 'no' ? 'Continue with the COC below. You can record existing conditions under Existing plumbing conditions.' :
			'Choose an option above to continue.'
		);

		$('.coc-flow-gated').prop('hidden', !answered());
	}

	$start.on('change', 'input[name="psan_link_choice"]', function () {
		var value = this.value;
		if (value === 'no' && (linked() || S.linkMissing)) {
			if (!window.confirm('Unlink ' + (S.linked ? S.linked.number : 'the PSAN') + '? The owner details, address and photos stay on this COC so you can change them.')) {
				$('input[name="psan_link_choice"][value="yes"]').prop('checked', true);
				return;
			}
			return unlink(function () { S.linkChoice = 'no'; render(); });
		}
		S.linkChoice = value;
		render();
	});

	$start.on('change', '#select_psan_record', function () {
		S.candidate = this.value;
		renderStart();
	});

	$start.on('click', '.coc-psan-link', function () {
		if (!S.candidate || S.busy) return;
		if (newEditor && newEditor.count() && !window.confirm('Linking this PSAN replaces the new PSAN you started under Existing plumbing conditions. Continue?')) return;
		S.busy = true;
		renderStart();
		post('psanLink', { coc_id: config.cocId, psan_id: S.candidate }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.linked = response.linked;
			S.linkMissing = false;
			S.linkChoice = 'yes';
			S.rectified = {};
			S.overview = '';
			S.overviewAck = false;
			S.overviewFor = null;
			S.create = '';
			S.reason = '';
			/* The server dropped any new PSAN draft when linking */
			newEditor = null;
			P.newDraft = null;
			$newHost.empty();
			lockOwner(S.linked);
			api.loadGallery();
			api.toast(S.linked.number + ' linked. Check the owner details and address.');
		}).fail(function () {
			api.toast('The PSAN could not be linked. Check your connection and try again.');
		}).always(function () {
			S.busy = false;
			render();
		});
	});

	function unlink(done) {
		post('psanUnlink', { coc_id: config.cocId }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.linked = null;
			S.linkMissing = false;
			S.candidate = '';
			S.rectified = {};
			S.overview = '';
			S.overviewAck = false;
			S.overviewFor = null;
			$('#select_psan_record').val('');
			lockOwner(null);
			api.toast('PSAN unlinked. The owner details, address and photos stay on this COC.');
			if (done) done();
		}).fail(function () {
			api.toast('The PSAN could not be unlinked. Check your connection and try again.');
		}).always(render);
	}

	$start.on('click', '.coc-psan-unlink', function () {
		if (!window.confirm('Unlink ' + (S.linked ? S.linked.number : 'the PSAN') + '? The owner details, address and photos stay on this COC so you can change them.')) return;
		unlink(function () { S.linkChoice = 'yes'; });
	});

	/* ---------- Existing plumbing conditions (prototype: psan-in-coc) ---------- */
	var editorCfg = config.psanEditor || { symbols: {}, infoIcon: '' };
	var linkedRisk = window.CocPsanNew.riskLists(editorCfg);

	function categoryIcon(key) {
		return '<span class="observation-category-icon issue-category-' + key + '" aria-hidden="true"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + (editorCfg.symbols[key] || '') + '</svg></span>';
	}

	/* Read-only card of a linked PSAN observation, with the rectification tick on the right */
	function linkedCard(o) {
		var ticked = !!S.rectified[o.id];
		var status = o.rectified ? 'Rectified' : (ticked ? 'Rectification pending COC log' : 'Pending Client Decision');
		var photos = $.map(o.photos, function (p) {
			return '<div class="observation-photo-slot"><a href="' + esc(p.url) + '" target="_blank" rel="noopener" aria-label="View supporting photo"><img src="' + esc(p.url) + '" alt="' + esc(p.name) + '" loading="lazy"></a></div>';
		}).join('');
		var details = [['Why this matters', o.why], ['Recommended action', o.action]].filter(function (row) { return row[1] && $.trim(row[1]); }).map(function (row) { return '<section><h5>' + row[0] + '</h5><p>' + esc(row[1]) + '</p></section>'; }).join('');
		return '<article class="observation-document-card">' +
			'<div class="linked-status-controls"><strong class="psan-resolution' + (o.rectified ? ' is-fixed' : (ticked ? ' is-pending' : '')) + '">' + esc(status) + '</strong>' +
			(o.rectified ? '' : '<label class="psan-rectify-check linked-rectify-toggle"><input type="checkbox" data-rectify="' + esc(o.id) + '"' + (ticked ? ' checked' : '') + '> Rectified under this COC</label>') + '</div>' +
			'<h3 class="observation-finding">' + esc(o.item || 'Observation') + '</h3>' +
			(o.finding && o.finding !== o.item ? '<p class="observation-selected-finding"><strong>Observation:</strong> ' + esc(o.finding) + '</p>' : '') +
			(photos ? '<div class="observation-card-middle"><div class="observation-card-photos">' + photos + '</div><div class="observation-card-actions"></div></div>' : '') +
			'<div class="observation-inline-details"><div class="observation-detail-columns">' + details + '</div>' +
			(o.comments ? '<label class="observation-inline-notes"><span>Additional notes</span><textarea rows="2" readonly>' + esc(o.comments) + '</textarea></label>' : '') + '</div>' +
			(o.rectified ? '<section class="linked-rectification"><div class="psan-rectification-history"><strong>Rectified under COC ' + esc(o.rectified.cocId) + (o.rectified.date ? ' on ' + esc(o.rectified.date) : '') + '</strong></div></section>' : '') +
			'</article>';
	}

	function linkedGroups(observations) {
		var html = $.map(linkedRisk.severities, function (risk) {
			var rows = $.grep(observations, function (o) { return o.risk === risk; });
			if (!rows.length) return '';
			return '<section class="observation-severity-group"><h4 class="observation-severity-title severity-' + risk + '">' + categoryIcon(risk) + esc(linkedRisk.labels[risk]) + '</h4>' + $.map(rows, linkedCard).join('') + '</section>';
		}).join('');
		var unset = $.grep(observations, function (o) { return linkedRisk.severities.indexOf(o.risk) < 0; });
		return html + (unset.length ? '<section class="observation-severity-group"><h4 class="observation-severity-title">Severity not recorded</h4>' + $.map(unset, linkedCard).join('') + '</section>' : '');
	}

	function linkedOverview() {
		if (!tickedIds().length) return '';
		var stale = overviewStale();
		return '<section class="simple-overview linked-assessment-overview">' +
			'<div class="simple-issue-heading"><h3>Assessment overview based on your observations</h3><button type="button" class="ds-button' + (S.overview && !stale ? ' outline' : '') + ' coc-psan-generate">' + (S.overview ? 'Regenerate overview' : 'Generate assessment overview') + '</button></div>' +
			'<p>This overview reflects the original assessment and the observations marked rectified under this COC. Generate it after selecting all rectifications, then review and edit it.</p>' +
			(S.overview ?
				'<p class="simple-overview-status coc-psan-overview-status" role="status">' + (stale ? 'Needs updating — rectification or COC details changed.' : 'Generated from the latest rectification and COC details.') + '</p>' +
				'<label class="coc-field"><span>Assessment overview — editable</span><textarea class="form-control" rows="6" id="coc_psan_overview">' + esc(S.overview) + '</textarea></label>' +
				'<label class="psan-declaration-choice psan-overview-acknowledgement"><input type="checkbox" id="coc_psan_overview_ack"' + (S.overviewAck ? ' checked' : '') + (stale ? ' disabled' : '') + '><span>I have read and checked this updated assessment overview, made any necessary corrections, and confirm that it accurately reflects my assessment and the rectification recorded under this COC.</span></label>'
				: '') +
			'</section>';
	}

	/* "Do you need to create a PSAN?" sits at the top right of the card, as in the prototype */
	function createQuestion() {
		var option = function (value, label) { return '<label><input type="radio" name="coc_psan_create" value="' + value + '"' + (S.create === value ? ' checked' : '') + '><span>' + label + '</span></label>'; };
		return '<div class="psan-question coc-psan-create-question"><h3>Do you need to create a PSAN?</h3><div class="segmented">' + option('yes', 'Yes') + option('no', 'No') + '</div></div>';
	}

	function reasonPanel() {
		var reasons = $.map(P.reasons, function (label, key) { return '<option value="' + esc(key) + '"' + (S.reason === key ? ' selected' : '') + '>' + esc(label) + '</option>'; }).join('');
		return '<div class="psan-panel coc-psan-no-panel">' +
			'<label class="psan-field coc-field"><span>Reason</span><select class="form-control" id="coc_psan_reason"><option value="">Select a reason</option>' + reasons + '</select></label>' +
			(S.reason === OWN_NOTICE ?
				'<div class="psan-own-document">' +
					(S.notice ?
						'<p class="coc-psan-notice-file"><a href="' + esc(S.notice.url) + '" target="_blank" rel="noopener">' + esc(S.notice.name) + '</a> <button type="button" class="text-button coc-psan-notice-remove">Remove document</button></p>' :
						'<button type="button" class="psan-upload coc-psan-notice-add"><span><strong>Drag and Drop Assessment Notice here</strong><small>Or click to upload · PDF, JPG or PNG · up to 20 MB</small></span></button>') +
					'<input type="file" id="coc_psan_notice_file" accept="application/pdf,image/jpeg,image/png" hidden>' +
				'</div>' : '') +
			'</div>';
	}

	function ensureEditor() {
		if (newEditor || !window.CocPsanNew) return newEditor;
		newEditor = window.CocPsanNew.create({
			host: $newHost,
			draft: P.newDraft,
			cfg: editorCfg,
			types: P.installationTypes || [],
			api: api,
			onChange: function () { renderInputs(); syncDeclaration(); api.refreshProgress(); }
		});
		return newEditor;
	}

	function creating() { return !linked() && !S.linkMissing && S.linkChoice === 'no' && S.create === 'yes'; }

	function renderSection() {
		var html;
		$card.toggleClass('coc-psan-has-question', !linked() && !S.linkMissing && S.linkChoice === 'no');

		if (S.linkMissing) {
			html = '<p class="coc-psan-note">The linked PSAN is no longer available. Unlink it under “Link an existing PSAN?” and choose again.</p>';
		} else if (linked()) {
			var d = S.linked;
			var open = $.grep(d.observations, function (o) { return !o.rectified; }).length;
			html = '<section class="psan-linked-conditions">' +
				'<div class="psan-coc-intro"><strong>Linked PSAN · ' + esc(d.number) + '</strong>' +
				'<p>The original assessment and photos are locked. Record rectification separately below; it takes effect when this COC is logged.</p>' +
				'<a class="ds-button outline" data-view-linked-psan href="' + esc(d.viewUrl) + '" target="_blank" rel="noopener">View PSAN</a></div>' +
				(d.overview ? '<section class="simple-overview card"><h3>Assessment overview</h3><p class="linked-overview-copy">' + esc(d.overview) + '</p></section>' : '') +
				'<section class="simple-observed-block"><div class="simple-issue-heading"><div><h3>Observations</h3><p>' + (d.observations.length ? (open ? 'Tick observations rectified by the work covered in this COC.' : 'All observations on this PSAN are already rectified.') : 'This PSAN has no observations.') + '</p></div></div>' +
				'<div class="simple-issue-list">' + linkedGroups(d.observations) + '</div>' + linkedOverview() + '</section>' +
				'</section>';
		} else if (S.linkChoice === 'no') {
			html = createQuestion() + (S.create === 'no' ? reasonPanel() : '');
		} else {
			html = '<p class="psan-flow-help">Choose whether to link an existing PSAN at the start of this COC. If there isn’t one, you can create a new notice here.</p>';
		}

		$dyn.html(html);
		if (creating()) ensureEditor();
		$newHost.prop('hidden', !creating());
		if (creating() && newEditor) newEditor.render();
		renderInputs();
		syncDeclaration();
	}

	/* The posted fields, rebuilt from the state */
	function renderInputs() {
		var inputs = [];
		var add = function (name, value) { inputs.push('<input type="hidden" name="' + name + '" value="' + esc(value) + '">'); };

		if (linked()) {
			$.each(tickedIds(), function (i, id) { add('psan_rectified[]', id); });
			add('psan_overview', S.overview);
			add('psan_overview_for', (S.overviewFor || []).join(','));
			add('psan_overview_ack', S.overviewAck && !overviewStale() ? '1' : '0');
		} else if (S.linkChoice === 'no') {
			add('psan_choice', S.create === 'no' ? 'none' : (S.create === 'yes' ? 'new' : ''));
			add('psan_reason', S.create === 'no' ? S.reason : '');
			if (S.create === 'yes' && newEditor) add('psan_new_draft', newEditor.serialize());
		}
		$('#coc_psan_inputs').html(inputs.join(''));
	}

	/* A new PSAN or the plumber's own notice goes with the COC, so the declaration covers it too */
	function syncDeclaration() {
		var $list = $('.coc-declaration-statements');
		var accompanies = !linked() && S.linkChoice === 'no' && (S.create === 'yes' || (S.create === 'no' && S.reason === OWN_NOTICE));
		$list.find('.coc-psan-declaration').remove();
		if (accompanies) {
			$list.append('<li class="coc-psan-declaration">Where a PSAN or assessment notice accompanies this COC, I also confirm that it accurately records my assessment and observations, and that I completed the assessment in accordance with my professional judgement and applicable requirements.</li>');
		}
	}

	$card.on('change', '[data-rectify]', function () {
		S.rectified[$(this).data('rectify')] = this.checked;
		S.overviewAck = false;
		renderSection();
		api.refreshProgress();
	});

	$card.on('click', '.coc-psan-generate', function () {
		var d = S.linked;
		var ids = tickedIds();
		var selected = {};
		$.each(ids, function (i, id) { selected[id] = true; });
		var work = $.trim($('#form [name="installation_detail"]').val() || '');

		S.overview = 'Assessment follow-up — ' + d.number + '\nWork completion date: ' + ($.trim($('#form [name="completion_date"]').val() || '') || 'Not recorded') + '\n\n' +
			$.map(d.observations, function (o, i) {
				var status = selected[o.id] ? PENDING_TEXT : (o.rectified ? 'Previously rectified under COC ' + o.rectified.cocId : 'Remains outstanding');
				return (i + 1) + '. ' + (o.item || o.area || 'Observation') + '\nStatus: ' + status;
			}).join('\n\n') +
			'\n\nWork covered by this COC: ' + (work || 'Not recorded');
		S.overviewFor = ids;
		S.overviewBasis = basis();
		S.overviewAck = false;
		renderSection();
		api.refreshProgress();
		$('#coc_psan_overview').trigger('focus');
	});

	$card.on('input', '#coc_psan_overview', function () {
		S.overview = this.value;
		S.overviewAck = false;
		$('#coc_psan_overview_ack').prop('checked', false);
		renderInputs();
	});

	$card.on('change', '#coc_psan_overview_ack', function () {
		S.overviewAck = this.checked;
		renderInputs();
	});

	$card.on('change', 'input[name="coc_psan_create"]', function () {
		S.create = this.value;
		renderSection();
		api.refreshProgress();
	});

	$card.on('change', '#coc_psan_reason', function () {
		S.reason = this.value;
		renderSection();
		api.refreshProgress();
	});

	function uploadNotice(file) {
		if (!file) return;
		if (['application/pdf', 'image/jpeg', 'image/png'].indexOf(file.type) === -1 || file.size > 20 * 1024 * 1024) return api.toast('Upload a PDF, JPG or PNG file up to 20 MB.');

		var data = new FormData();
		data.append('coc_id', config.cocId);
		data.append('notice', file);
		api.toast('Uploading ' + file.name + '…');
		post('psanNotice', data, { processData: false, contentType: false }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.notice = response.notice;
			renderSection();
			api.refreshProgress();
			api.toast('Assessment notice uploaded.');
		}).fail(function () {
			api.toast('The notice could not be uploaded. Check your connection and try again.');
		});
	}

	$card.on('click', '.coc-psan-notice-add', function () { $('#coc_psan_notice_file').trigger('click'); });
	$card.on('change', '#coc_psan_notice_file', function () {
		var file = this.files[0];
		this.value = '';
		uploadNotice(file);
	});
	$card.on('dragover', '.coc-psan-notice-add', function (e) { e.preventDefault(); $(this).addClass('is-dragging'); });
	$card.on('dragleave', '.coc-psan-notice-add', function () { $(this).removeClass('is-dragging'); });
	$card.on('drop', '.coc-psan-notice-add', function (e) {
		e.preventDefault();
		$(this).removeClass('is-dragging');
		var files = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files;
		if (files && files.length) uploadNotice(files[0]);
	});

	$card.on('click', '.coc-psan-notice-remove', function () {
		post('psanNoticeRemove', { coc_id: config.cocId }).done(function (response) {
			if (!response.status) return api.toast(response.message);
			S.notice = null;
			renderSection();
			api.refreshProgress();
		}).fail(function () {
			api.toast('The notice could not be removed. Try again.');
		});
	});

	/* A change to the work details can make the generated rectification overview out of date */
	$('#form').on('input change', '[name="completion_date"], [name="installation_detail"]', function () {
		if (!linked() || !S.overview) return;
		var wasStale = $card.find('.coc-psan-overview-status').text().indexOf('Needs updating') === 0;
		if (overviewStale() !== wasStale) {
			if (overviewStale()) S.overviewAck = false;
			renderSection();
		}
	});

	/* The log confirmation says what will happen to the PSAN */
	$('#otpmodal').on('show.bs.modal', function () {
		var $list = $(this).find('.noticebox ul');
		$list.find('.coc-psan-log-notice').remove();
		var count = linked() ? tickedIds().length : 0;
		if (count) {
			$list.append('<li class="coc-psan-log-notice">Logging will record ' + count + ' observation' + (count === 1 ? '' : 's') + ' on ' + esc(S.linked.number) + ' as rectified under this COC. The original PSAN assessment stays unchanged.</li>');
		} else if (creating()) {
			$list.append('<li class="coc-psan-log-notice">Logging will also issue the new PSAN, add it to PSAN Documents and lock both documents. Original observations cannot be edited afterwards.</li>');
		}
	});

	/* ---------- Progress ---------- */
	function missing(part) {
		var items = [];
		var add = function (section, selector, label) { items.push({ section: section, selector: selector, label: label }); };

		if (part === 'start') {
			if (S.linkMissing) add('#psan-link-start', '.coc-psan-unlink', 'Linked PSAN');
			else if (!answered()) add('#psan-link-start', S.linkChoice === 'yes' ? (S.candidate ? '.coc-psan-link' : '#select_psan_record') : 'input[name="psan_link_choice"]:first', 'PSAN question');
			return items;
		}

		if (!answered() || S.linkMissing) return items;

		if (linked()) {
			if (tickedIds().length) {
				if (!S.overview) add('.coc-psan-card', '.coc-psan-generate', 'PSAN overview');
				else if (overviewStale()) add('.coc-psan-card', '.coc-psan-generate', 'Regenerate PSAN overview');
				else if (!S.overviewAck) add('.coc-psan-card', '#coc_psan_overview_ack', 'Acknowledge PSAN overview');
			}
		} else if (S.create === 'yes') {
			if (newEditor) items = items.concat(newEditor.missing());
		} else if (S.create !== 'no') {
			add('.coc-psan-card', 'input[name="coc_psan_create"]:first', 'Do you need to create a PSAN?');
		} else if (!S.reason) {
			add('.coc-psan-card', '#coc_psan_reason', 'Reason for no PSAN');
		} else if (S.reason === OWN_NOTICE && !S.notice) {
			add('.coc-psan-card', '.coc-psan-notice-add', 'Assessment notice');
		}
		return items;
	}

	window.CocPsan = { missing: missing };

	function render() {
		renderStart();
		renderSection();
		api.refreshProgress();
	}

	if (S.linked) S.candidate = String(S.linked.id);
	if (linked()) lockOwner(S.linked);

	/* Opened from an issued PSAN's "Link to an available COC" (?psan=<id>): start with "Yes" and that PSAN selected.
	   The plumber still clicks "Link PSAN & use these details", because linking replaces the owner and address straight away. */
	var wanted = (window.location.search.match(/[?&]psan=(\d+)/) || [])[1];
	if (wanted) {
		if (!S.linked && !S.linkMissing) {
			if (optionById(wanted)) {
				S.linkChoice = 'yes';
				S.candidate = wanted;
				$('input[name="psan_link_choice"][value="yes"]').prop('checked', true);
				$('#select_psan_record').val(wanted);
			} else {
				api.toast('That PSAN can no longer be linked to a COC.');
			}
		}
		/* Drop ?psan= so a reload or a later unlink does not select it again */
		if (window.history && history.replaceState) history.replaceState(null, '', window.location.pathname + window.location.search.replace(/([?&])psan=\d+&?/, '$1').replace(/[?&]$/, '') + window.location.hash);
	}

	render();
});
