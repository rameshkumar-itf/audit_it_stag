/* Plumber log COC page: PSAN question, completion progress, installation photo gallery and photo editor. */
$(function () {
	var config = window.cocFlowConfig;
	if (!config) return;

	var $form = $('#form');

	function esc(value) {
		return $('<div>').text(value === null || value === undefined ? '' : value).html().replace(/"/g, '&quot;');
	}

	var toastTimer;
	function toast(message) {
		var $toast = $('#coc_flow_toast').text(message).prop('hidden', false);
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { $toast.prop('hidden', true); }, 4000);
	}

	/* ---- PSAN ---- the "Link an existing PSAN?" step and the Existing plumbing conditions section live in coc-psan.js ---- */
	function psanMissing(part) {
		return window.CocPsan ? window.CocPsan.missing(part) : [];
	}

	/* ---- Completion progress ---- */
	function hasValue(selector) {
		return $.trim($(selector).val() || '') !== '';
	}

	function hasPaperCoc() {
		if (config.cocType != '2') return true;
		if (hasValue('#cocimage')) return true;
		var zone = (window.Dropzone && $('#file_dropzone').length) ? Dropzone.forElement('#file_dropzone') : null;
		return !!(zone && zone.files.length);
	}

	/* Each entry is a missing-field check for one section, in page order */
	function missingFields() {
		var items = [];
		var add = function (section, selector, label) { items.push({ section: section, selector: selector, label: label }); };

		$.each(psanMissing('start'), function (i, item) { add(item.section, item.selector, item.label); });

		if (!hasValue('[name="completion_date"]')) add('.coc-certificate-card', '[name="completion_date"]', 'Completion date');
		if (!hasValue('#insurance_agencies')) add('.coc-certificate-card', '#insurance_agencies', 'Insurance');
		if ($('#insurance_agencies').val() === 'other' && !hasValue('[name="other_ins_agencies"]')) add('.coc-certificate-card', '[name="other_ins_agencies"]', 'Other insurance');

		if (!hasValue('[name="name"]')) add('.coc-owner-address', '[name="name"]', 'Owner name');
		if (($('#contact_no').val() || '').replace(/\D/g, '') === '') add('.coc-owner-address', '#contact_no', 'Mobile contact');
		if (!hasValue('[name="number"]')) add('.coc-owner-address', '[name="number"]', 'House number');
		if (!hasValue('[name="street"]')) add('.coc-owner-address', '[name="street"]', 'Street name');
		if (!hasValue('#province')) add('.coc-owner-address', '#province', 'Province');
		if (!hasValue('#city')) add('.coc-owner-address', '#city', 'City');
		if (!hasValue('#suburb')) add('.coc-owner-address', '#suburb', 'Suburb');

		if (!$('.installationtypebox:checked').length) add('.coc-work-card', '.installationtypebox:first', 'Installation type');
		if (!hasValue('[name="installation_detail"]')) add('.coc-work-card', '[name="installation_detail"]', 'Installation details');
		if (!hasPaperCoc()) add('.coc-work-card', '#browsebtn1', 'Signed paper COC');

		if ($('#ncnotice').length) {
			if (!hasValue('#ncnotice')) add('.coc-nc-card', '#ncnotice', 'Non-compliance notice');
			if ($('#ncnotice').val() === '1' && !hasValue('[name="ncreason"]')) add('.coc-nc-card', '[name="ncreason"]', 'Non-compliance reason');
		}

		$.each(psanMissing('section'), function (i, item) { add(item.section, item.selector, item.label); });

		if (!$('input[name="agreement"]:checked').length) add('.coc-declaration', 'input[name="agreement"]:first', 'Declaration');

		return items;
	}

	function refreshProgress() {
		if (!$form.length || !config.editable) return;
		var missing = missingFields();
		var noticeBlocked = $('#ncnotice').val() === '3';

		$('.coc-section-status').each(function () {
			var $card = $(this).closest('.coc-flow-section');
			var pending = $.grep(missing, function (item) { return $card.is(item.section); }).length > 0;
			$(this).text(pending ? 'Incomplete' : 'Complete').toggleClass('is-incomplete', pending);
		});

		$('#coc_log_requirements').text(
			noticeBlocked ? 'You are required by law to notify the owner of all non-compliances before logging.' :
			missing.length ? 'Complete the required fields and declaration (' + missing.length + ' remaining).' :
			'All required details are complete. Ready to log.'
		);
		$('.logcocbtn').prop('disabled', missing.length > 0 || noticeBlocked);
		$('.coc-next-missing').prop('hidden', !missing.length);

		var $highlight = $('.coc-missing-highlight');
		if ($highlight.length && !$.grep(missing, function (item) { return $highlight.is(item.selector) || $highlight.find(item.selector).length; }).length) {
			$highlight.removeClass('coc-missing-highlight');
		}
	}

	$('.coc-next-missing').on('click', function () {
		var item = missingFields()[0];
		if (!item) return;

		var $target = $(item.selector).first();
		var $select2 = $target.next('.select2-container');
		var $focus = $select2.length ? $select2.find('.select2-selection') : $target;
		var $region = $target.closest('label, .coc-field, #checkboxes, .declaration, .coc-paper-upload, #psan-link-start, .coc-psan-question, .coc-psan-observation, .coc-psan-overview');

		$('.coc-missing-highlight').removeClass('coc-missing-highlight');
		($region.length ? $region : $target).addClass('coc-missing-highlight');
		$focus[0].scrollIntoView({ block: 'center' });
		$focus.trigger('focus');
	});

	/* ---- Declaration ---- the plumber's name and number appear only once it is confirmed ---- */
	$('#agreement').on('change', function () {
		var checked = this.checked;
		$('#declaration_name, #declaration_registration').each(function () {
			$(this).text(checked ? $(this).data('value') : '________');
		});
		$('#agreement_clear').prop('disabled', checked);
	});

	$form.on('input change', refreshProgress);
	$(document).ajaxComplete(refreshProgress);
	refreshProgress();

	/* ---- Installation photo gallery ---- */
	var $gallery = $('#job-photos');
	if (!$gallery.length) return;

	var images = [];
	var galleryListeners = [];
	var attached = config.attached.slice();
	var selected = {};
	var expanded = false;

	function post(action, data, extras) {
		return $.ajax($.extend({ url: config.endpoint + action, type: 'post', data: data, dataType: 'json' }, extras || {}));
	}

	function byFile(fileName) {
		return $.grep(images, function (image) { return image.file_name === fileName; })[0];
	}

	function byId(id) {
		return $.grep(images, function (image) { return String(image.id) === String(id); })[0];
	}

	function thumb(image) {
		return image.is_image ? image.url : config.pdfIcon;
	}

	function renderGallery() {
		$gallery.find('.job-photo-count').text(images.length);
		$gallery.find('.job-photo-library').prop('hidden', !expanded);
		$gallery.find('.job-photo-toggle').attr('aria-expanded', String(expanded)).find('.job-photo-toggle-text').text(expanded ? 'Hide gallery' : 'View gallery');

		$gallery.find('.job-photo-grid').html($.map(images, function (image) {
			var isSelected = !!selected[image.id];
			var isAttached = attached.indexOf(image.file_name) !== -1;
			return '<article class="job-photo-tile' + (isSelected ? ' is-selected' : '') + '" data-photo-id="' + esc(image.id) + '">' +
				'<button type="button" class="job-photo-open" aria-pressed="' + isSelected + '" aria-label="Select photo ' + esc(image.name) + '" title="Tap to select photo"><img src="' + esc(thumb(image)) + '" alt="' + esc(image.name) + '"></button>' +
				'<input type="text" class="gallery-photo-name" maxlength="120" value="' + esc(image.name) + '" aria-label="Photo name" title="Rename photo">' +
				(image.is_image ? '<button type="button" class="ds-button outline gallery-photo-edit" aria-label="Edit gallery photo ' + esc(image.name) + '">Edit</button>' : '') +
				(isAttached ? '<div class="job-photo-tags"><span>Attached to COC</span></div>' : '') +
				'</article>';
		}).join(''));

		$gallery.find('.installation-photo-drop').toggleClass('has-photos', images.length > 0);
		$.each(galleryListeners, function (i, listener) { listener(images); });

		var count = $.map(selected, function () { return 1; }).length;
		$gallery.find('.job-photo-selected-count').text(count ? count + ' selected' : 'No photos selected');
		$gallery.find('.job-photo-attach, .job-photo-delete').prop('disabled', !count);

		renderAttached();
	}

	function renderAttached() {
		$('#coc_attached_inputs').html($.map(attached, function (fileName) {
			return '<input type="hidden" name="file2[]" class="file2" value="' + esc(fileName) + '">';
		}).join(''));

		$('#coc_attached_photos').html($.map(attached, function (fileName) {
			var image = byFile(fileName);
			if (!image) return '';
			return '<div class="job-coc-photo" data-file="' + esc(fileName) + '">' +
				'<img src="' + esc(thumb(image)) + '" alt="' + esc(image.name) + '">' +
				'<button type="button" class="job-coc-remove" aria-label="Remove ' + esc(image.name) + ' from COC" title="Remove from COC">&times;</button>' +
				(image.is_image ? '<button type="button" class="job-coc-edit" aria-label="Edit ' + esc(image.name) + '">Edit</button>' : '') +
				'</div>';
		}).join(''));

		$('.coc-attached-count').text(attached.length + ' of ' + config.maxAttached + ' photos');
	}

	function setAttached(next) {
		if (next.length > config.maxAttached) {
			toast('Attach up to ' + config.maxAttached + ' photos to a COC.');
			return false;
		}
		attached = next;
		return true;
	}

	function loadGallery() {
		post('galleryList', { coc_id: config.cocId }).done(function (response) {
			if (!response.status) return toast(response.message);
			images = response.images;
			renderGallery();
		}).fail(function () {
			toast('The photo gallery could not be loaded. Refresh the page and try again.');
		});
	}

	/* Phone camera photos are often 3-8 MB, more than many servers accept in one upload (PHP upload_max_filesize).
	   Photos over 1.5 MB are scaled to at most 2400 px on the long side and saved as JPEG before upload;
	   smaller photos, and any photo the browser cannot redraw, are sent as they are. done(blob, name) */
	var PHOTO_SHRINK_FROM = 1.5 * 1024 * 1024;
	var PHOTO_MAX_EDGE = 2400;

	function shrinkPhoto(file, done) {
		var canvas = document.createElement('canvas');
		if (file.size <= PHOTO_SHRINK_FROM || !window.URL || !canvas.toBlob) return done(file, file.name);

		var url = URL.createObjectURL(file);
		var image = new Image();
		image.onload = function () {
			var scale = Math.min(1, PHOTO_MAX_EDGE / Math.max(image.naturalWidth, image.naturalHeight));
			canvas.width = Math.max(1, Math.round(image.naturalWidth * scale));
			canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));
			var ctx = canvas.getContext('2d');
			ctx.fillStyle = '#fff'; // PNG transparency becomes white in the JPEG
			ctx.fillRect(0, 0, canvas.width, canvas.height);
			ctx.drawImage(image, 0, 0, canvas.width, canvas.height);
			URL.revokeObjectURL(url);
			canvas.toBlob(function (blob) {
				if (!blob || blob.size >= file.size) return done(file, file.name);
				done(blob, (file.name || 'photo').replace(/\.[^.]*$/, '') + '.jpg');
			}, 'image/jpeg', 0.85);
		};
		image.onerror = function () {
			URL.revokeObjectURL(url);
			done(file, file.name);
		};
		image.src = url;
	}

	function uploadFiles(files) {
		var list = Array.prototype.slice.call(files);
		var added = 0;
		var failed = '';

		function done() {
			if (added) {
				expanded = true;
				toast(added + ' photo' + (added === 1 ? '' : 's') + ' added to the Installation photo gallery. Select where to use them.');
			}
			if (failed) toast(failed);
			renderGallery();
			renderPicker();
		}

		(function next() {
			var file = list.shift();
			if (!file) return done();

			/* Some Android cameras give no type; the server checks the real file type */
			if (file.type !== '' && ['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
				failed = 'Use JPG, PNG or WebP photos under 10 MB.';
				return next();
			}

			toast('Uploading ' + (file.name || 'photo') + '...');
			shrinkPhoto(file, function (photo, name) {
				if (photo.size > 10 * 1024 * 1024) {
					failed = 'Use JPG, PNG or WebP photos under 10 MB.';
					return next();
				}

				var data = new FormData();
				data.append('coc_id', config.cocId);
				data.append('photo', photo, name);

				post('galleryUpload', data, { processData: false, contentType: false }).done(function (response) {
					if (response.status) {
						images.push(response.image);
						added++;
					} else {
						failed = response.message;
					}
				}).fail(function () {
					failed = 'A photo could not be uploaded. Check your connection and try again.';
				}).always(next);
			});
		})();
	}

	$gallery.on('click', '.job-photo-camera', function () { $('#job_camera_input').trigger('click'); });
	$gallery.on('click', '.job-photo-add', function () { $('#job_gallery_input').trigger('click'); });

	$('#job_camera_input, #job_gallery_input').on('change', function () {
		uploadFiles(this.files);
		this.value = '';
	});

	$gallery.on('click', '.job-photo-toggle', function () {
		expanded = !expanded;
		renderGallery();
	});

	$gallery.on('click', '.job-photo-open', function () {
		var id = $(this).closest('.job-photo-tile').data('photo-id');
		if (selected[id]) delete selected[id]; else selected[id] = true;
		renderGallery();
	});

	$gallery.on('change', '.gallery-photo-name', function () {
		var $input = $(this);
		var image = byId($input.closest('.job-photo-tile').data('photo-id'));
		var value = $.trim($input.val());

		if (value === '') return $input.val(image.name);

		post('galleryRename', { id: image.id, name: value }).done(function (response) {
			if (!response.status) {
				$input.val(image.name);
				return toast(response.message);
			}
			image.name = response.name;
			renderGallery();
		}).fail(function () {
			$input.val(image.name);
			toast('The photo could not be renamed.');
		});
	});

	$gallery.on('keydown', '.gallery-photo-name', function (e) {
		if (e.key === 'Enter') { e.preventDefault(); this.blur(); }
	});

	$gallery.on('click', '.job-photo-attach', function () {
		var next = attached.slice();
		$.each(selected, function (id) {
			var image = byId(id);
			if (image && next.indexOf(image.file_name) === -1) next.push(image.file_name);
		});
		if (!setAttached(next)) return;
		selected = {};
		renderGallery();
		refreshProgress();
		toast('Selected photos attached to the COC. Save or log the COC to keep this.');
	});

	$gallery.on('click', '.job-photo-delete', function () {
		var ids = $.map(selected, function (value, id) { return id; });
		var inUse = $.grep(ids, function (id) { return attached.indexOf(byId(id).file_name) !== -1; });

		if (inUse.length) return toast('Remove these photos from the COC before deleting them.');
		if (!window.confirm('Delete ' + ids.length + ' photo' + (ids.length === 1 ? '' : 's') + ' from this gallery?')) return;

		post('galleryDelete', { ids: ids }).done(function (response) {
			if (!response.status) return toast(response.message);
			images = $.grep(images, function (image) { return ids.indexOf(String(image.id)) === -1; });
			selected = {};
			renderGallery();
		}).fail(function () {
			toast('The photos could not be deleted.');
		});
	});

	/* Drag and drop onto the whole gallery card */
	var dragDepth = 0;
	function isFileDrag(e) {
		var types = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.types;
		return types && Array.prototype.indexOf.call(types, 'Files') !== -1;
	}
	$gallery.on('dragenter', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		dragDepth++;
		$gallery.addClass('is-photo-drop-active');
	}).on('dragover', function (e) {
		if (isFileDrag(e)) e.preventDefault();
	}).on('dragleave', function (e) {
		if (!isFileDrag(e)) return;
		dragDepth = Math.max(0, dragDepth - 1);
		if (!dragDepth) $gallery.removeClass('is-photo-drop-active');
	}).on('drop', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		dragDepth = 0;
		$gallery.removeClass('is-photo-drop-active');
		uploadFiles(e.originalEvent.dataTransfer.files);
	});

	/* ---- Attached photos in the plumbing work section ---- */
	$('#coc_attached_photos').on('click', '.job-coc-remove', function () {
		var fileName = $(this).closest('.job-coc-photo').data('file');
		attached = $.grep(attached, function (name) { return name !== fileName; });
		renderGallery();
	});

	$('#coc_attached_photos').on('click', '.job-coc-edit', function () {
		var fileName = $(this).closest('.job-coc-photo').data('file');
		openEditor(byFile(fileName), fileName);
	});

	/* ---- Choose from gallery ---- */
	var picker = document.getElementById('coc_photo_picker');
	var picked = {};

	function renderPicker() {
		if (!picker.open) return;
		$(picker).find('.job-picker-grid').html($.map(images, function (image) {
			var isPicked = !!picked[image.file_name];
			return '<button type="button" class="job-picker-photo' + (isPicked ? ' is-selected' : '') + '" data-file="' + esc(image.file_name) + '" aria-pressed="' + isPicked + '">' +
				'<img src="' + esc(thumb(image)) + '" alt="' + esc(image.name) + '"><span>' + esc(image.name) + '</span></button>';
		}).join(''));
		/* With no photos the drop area's guidance (Take photo / Add from gallery / drag and drop) is what shows, as on the PSAN page */
		$(picker).find('.installation-photo-drop').toggleClass('has-photos', images.length > 0);
		var count = $.map(picked, function () { return 1; }).length;
		$(picker).find('.job-picker-count').text(count + ' selected');
	}

	$('.coc-choose-photos').on('click', function () {
		picked = {};
		$.each(attached, function (i, name) { picked[name] = true; });
		picker.showModal();
		renderPicker();
	});

	$(picker).on('click', '.job-picker-photo', function () {
		var fileName = $(this).data('file');
		if (picked[fileName]) {
			delete picked[fileName];
		} else if ($.map(picked, function () { return 1; }).length >= config.maxAttached) {
			return toast('Attach up to ' + config.maxAttached + ' photos to a COC.');
		} else {
			picked[fileName] = true;
		}
		renderPicker();
	});

	/* Take photo / Add from gallery / drop area inside the picker (same as the PSAN page): new photos go to the gallery
	   and show in the picker to be selected */
	$(picker).on('click', '.job-picker-add', function () { $('#coc_picker_input').trigger('click'); });
	$(picker).on('click', '.job-picker-camera', function () { $('#coc_picker_camera').trigger('click'); });
	$('#coc_picker_input, #coc_picker_camera').on('change', function () {
		uploadFiles(this.files);
		this.value = '';
	});
	$(picker).on('dragenter dragover', '.installation-photo-drop', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		e.stopPropagation();
		e.originalEvent.dataTransfer.dropEffect = 'copy';
		$(this).addClass('is-photo-drop-active');
	}).on('dragleave', '.installation-photo-drop', function (e) {
		e.stopPropagation();
		$(this).removeClass('is-photo-drop-active');
	}).on('drop', '.installation-photo-drop', function (e) {
		if (!isFileDrag(e)) return;
		e.preventDefault();
		e.stopPropagation();
		$(this).removeClass('is-photo-drop-active');
		uploadFiles(e.originalEvent.dataTransfer.files);
	});
	$(picker).on('click', '.job-picker-cancel', function () { picker.close(); });
	$(picker).on('click', '.job-picker-done', function () {
		/* Keep the attached order, then add newly picked photos in gallery order */
		var next = $.grep(attached, function (name) { return picked[name]; });
		$.each(images, function (i, image) {
			if (picked[image.file_name] && next.indexOf(image.file_name) === -1) next.push(image.file_name);
		});
		attached = next;
		picker.close();
		renderGallery();
	});

	/* ---- Photo editor: edits are saved as a new copy, the original stays in the gallery ---- */
	var editor = document.getElementById('coc_photo_editor');
	var canvas = document.getElementById('coc_editor_canvas');
	var ctx = canvas.getContext('2d');
	var $crop = $('#coc_editor_crop');
	var edit = null;

	function snapshot() {
		edit.history = edit.history.slice(0, edit.index + 1);
		edit.history.push(canvas.toDataURL('image/jpeg', 0.92));
		if (edit.history.length > 15) edit.history.shift();
		edit.index = edit.history.length - 1;
		edit.changed = true;
		syncEditor();
	}

	function restore(index) {
		var image = new Image();
		image.onload = function () {
			canvas.width = image.naturalWidth;
			canvas.height = image.naturalHeight;
			ctx.drawImage(image, 0, 0);
			edit.index = index;
			syncEditor();
		};
		image.src = edit.history[index];
	}

	function syncEditor() {
		$(editor).find('[data-tool]').each(function () {
			$(this).attr('aria-pressed', String($(this).data('tool') === edit.tool));
		});
		$(editor).find('.editor-undo').prop('disabled', edit.index <= 0);
		$(editor).find('.editor-redo').prop('disabled', edit.index >= edit.history.length - 1);
		$(editor).find('.editor-apply-crop').prop('hidden', !edit.cropRect);
		$(editor).find('.editor-save').prop('disabled', !edit.changed);
		$(editor).find('.editor-status').text(edit.changed ? 'Unsaved changes' : 'Original photo · no changes yet');
		$crop.prop('hidden', !edit.cropRect);
		if (edit.cropRect) {
			var scale = canvas.getBoundingClientRect().width / canvas.width;
			$crop.css({ left: edit.cropRect.x * scale, top: edit.cropRect.y * scale, width: edit.cropRect.w * scale, height: edit.cropRect.h * scale });
		}
	}

	function openEditor(image, replaceFile, onSaved) {
		var source = new Image();
		source.onload = function () {
			var longest = Math.max(source.naturalWidth, source.naturalHeight);
			var ratio = longest > 2000 ? 2000 / longest : 1;
			canvas.width = Math.round(source.naturalWidth * ratio);
			canvas.height = Math.round(source.naturalHeight * ratio);
			ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
			edit = { image: image, replaceFile: replaceFile || '', onSaved: onSaved || null, tool: 'draw', history: [], index: -1, changed: false, cropRect: null };
			$(editor).find('.job-dialog-header p').text(image.isPaper ? 'The edited copy replaces this paper COC when you save or log the COC.' : 'Save an edited copy. The original and attached photos stay unchanged.');
			$(editor).find('.editor-save').text(image.isPaper ? 'Use edited copy' : 'Save as new photo');
			edit.history.push(canvas.toDataURL('image/jpeg', 0.92));
			edit.index = 0;
			editor.showModal();
			syncEditor();
		};
		source.onerror = function () {
			toast('This photo could not be opened.');
		};
		source.src = image.url;
	}

	$gallery.on('click', '.gallery-photo-edit', function () {
		openEditor(byId($(this).closest('.job-photo-tile').data('photo-id')));
	});

	function canvasPoint(e) {
		var rect = canvas.getBoundingClientRect();
		return {
			x: Math.max(0, Math.min(canvas.width, (e.clientX - rect.left) * canvas.width / rect.width)),
			y: Math.max(0, Math.min(canvas.height, (e.clientY - rect.top) * canvas.height / rect.height))
		};
	}

	var pointerStart = null;

	canvas.addEventListener('pointerdown', function (e) {
		if (!edit) return;
		e.preventDefault();
		canvas.setPointerCapture(e.pointerId);
		pointerStart = canvasPoint(e);
		if (edit.tool === 'draw') {
			ctx.strokeStyle = $('#coc_editor_colour').val();
			ctx.lineWidth = Number($('#coc_editor_size').val()) * (canvas.width / canvas.getBoundingClientRect().width);
			ctx.lineCap = 'round';
			ctx.lineJoin = 'round';
			ctx.beginPath();
			ctx.moveTo(pointerStart.x, pointerStart.y);
		} else {
			edit.cropRect = null;
			syncEditor();
		}
	});

	canvas.addEventListener('pointermove', function (e) {
		if (!pointerStart) return;
		var point = canvasPoint(e);
		if (edit.tool === 'draw') {
			ctx.lineTo(point.x, point.y);
			ctx.stroke();
		} else {
			edit.cropRect = {
				x: Math.min(pointerStart.x, point.x),
				y: Math.min(pointerStart.y, point.y),
				w: Math.abs(point.x - pointerStart.x),
				h: Math.abs(point.y - pointerStart.y)
			};
			syncEditor();
		}
	});

	function endPointer() {
		if (!pointerStart) return;
		pointerStart = null;
		if (edit.tool === 'draw') {
			snapshot();
		} else if (edit.cropRect && (edit.cropRect.w < 10 || edit.cropRect.h < 10)) {
			edit.cropRect = null;
			syncEditor();
		}
	}
	canvas.addEventListener('pointerup', endPointer);
	canvas.addEventListener('pointercancel', endPointer);

	$(editor).on('click', '[data-tool]', function () {
		edit.tool = $(this).data('tool');
		edit.cropRect = null;
		syncEditor();
	});

	$(editor).on('click', '.editor-apply-crop', function () {
		var rect = edit.cropRect;
		var copy = document.createElement('canvas');
		copy.width = Math.round(rect.w);
		copy.height = Math.round(rect.h);
		copy.getContext('2d').drawImage(canvas, rect.x, rect.y, rect.w, rect.h, 0, 0, copy.width, copy.height);
		canvas.width = copy.width;
		canvas.height = copy.height;
		ctx.drawImage(copy, 0, 0);
		edit.cropRect = null;
		edit.tool = 'draw';
		snapshot();
	});

	$(editor).on('click', '.editor-rotate', function () {
		var copy = document.createElement('canvas');
		copy.width = canvas.height;
		copy.height = canvas.width;
		var copyCtx = copy.getContext('2d');
		copyCtx.translate(copy.width, 0);
		copyCtx.rotate(Math.PI / 2);
		copyCtx.drawImage(canvas, 0, 0);
		canvas.width = copy.width;
		canvas.height = copy.height;
		ctx.drawImage(copy, 0, 0);
		edit.cropRect = null;
		snapshot();
	});

	$(editor).on('click', '.editor-undo', function () {
		if (edit.index > 0) { edit.cropRect = null; restore(edit.index - 1); }
	});
	$(editor).on('click', '.editor-redo', function () {
		if (edit.index < edit.history.length - 1) { edit.cropRect = null; restore(edit.index + 1); }
	});
	$(editor).on('click', '.editor-cancel', function () { editor.close(); });

	$(editor).on('click', '.editor-save', function () {
		var $save = $(this).prop('disabled', true);

		canvas.toBlob(function (blob) {
			if (edit.image.isPaper) {
				var baseName = edit.image.name.replace(/\.[^.]+$/, '').replace(/-edited$/, '');
				paperZone.addFile(new File([blob], baseName + '-edited.jpg', { type: 'image/jpeg' }));
				editor.close();
				return toast('Edited paper COC ready. Save or log the COC to keep it.');
			}

			var data = new FormData();
			data.append('id', edit.image.id);
			data.append('photo', blob, 'edited.jpg');

			post('galleryCopy', data, { processData: false, contentType: false }).done(function (response) {
				if (!response.status) {
					$save.prop('disabled', false);
					return toast(response.message);
				}
				images.push(response.image);
				if (edit.replaceFile) {
					attached = $.map(attached, function (name) { return name === edit.replaceFile ? response.image.file_name : name; });
				}
				if (edit.onSaved) edit.onSaved(response.image);
				expanded = true;
				editor.close();
				renderGallery();
				toast('Edited copy added to the Installation photo gallery.');
			}).fail(function () {
				$save.prop('disabled', false);
				toast('The edited photo could not be saved.');
			});
		}, 'image/jpeg', 0.9);
	});

	/* ---- Signed paper COC ---- the file still uploads through Dropzone when the form is saved ---- */
	var $paperSlot = $('#paper-document');
	var paperZone = ($paperSlot.length && window.Dropzone) ? Dropzone.forElement('#file_dropzone') : null;

	function currentPaper() {
		var queued = paperZone.files[paperZone.files.length - 1];
		if (queued) {
			if (!queued.localUrl) queued.localUrl = URL.createObjectURL(queued);
			return { name: queued.name, url: queued.localUrl, isImage: /^image\/(jpeg|jpg|png)$/.test(queued.type), isPaper: true };
		}
		var saved = $.trim($('#cocimage').val()).split(',').pop();
		if (!saved) return null;
		return { name: saved, url: config.filePath + saved, isImage: /\.(jpe?g|png|gif|webp)$/i.test(saved), isPaper: true };
	}

	function renderPaper() {
		var paper = currentPaper();
		$('#browsebtn1').prop('hidden', !!paper);
		$('#coc_paper_tile').prop('hidden', !paper).html(paper ?
			'<img src="' + esc(paper.isImage ? paper.url : config.pdfIcon) + '" alt="' + esc(paper.name) + '">' +
			'<button type="button" class="job-coc-remove coc-paper-remove" aria-label="Remove paper COC" title="Remove paper COC">&times;</button>' +
			'<button type="button" class="job-coc-edit coc-paper-open" aria-label="' + (paper.isImage ? 'Edit ' : 'View ') + esc(paper.name) + '">' + (paper.isImage ? 'Edit' : 'View') + '</button>' : '');
		$('#coc_paper_help').text(!paper ? '0/1 attachment · Add the signed paper COC' : (paper.isImage ? '1/1 photo · Tap Edit to draw, crop or rotate' : '1/1 attachment · Tap View to open'));
		$paperSlot.closest('.coc-paper-upload').find('.error-message').text('');
		refreshProgress();
	}

	if (paperZone) {
		paperZone.on('addedfile', renderPaper);
		paperZone.on('removedfile', renderPaper);
		renderPaper();

		$paperSlot.on('click', '.coc-paper-remove', function () {
			$('#cocimage').val('');
			paperZone.removeAllFiles(true);
			renderPaper();
		});

		$paperSlot.on('click', '.coc-paper-open', function () {
			var paper = currentPaper();
			if (paper.isImage) openEditor(paper); else window.open(paper.url, '_blank', 'noopener');
		});
	}

	/* ---- Find installation address ---- the pin posts with the form, so it saves with the COC ---- */
	var pinDialog = document.getElementById('coc_site_pin_dialog');
	var $pinCard = $('#coc_site_pin');
	var leaflet = null;
	var pinMap = null;
	var pinMarker = null;
	var pinChosen = null;
	var pinRequest = null;
	var pinTimer = null;
	var pinAlternatives = {};

	function validPin(pin) {
		return !!pin && isFinite(pin.lat) && isFinite(pin.lng) && pin.lat !== null && pin.lng !== null && Math.abs(pin.lat) <= 90 && Math.abs(pin.lng) <= 180;
	}

	/* The map is limited to South Africa (the area dropdowns only hold South African places).
	   The box also covers Lesotho and Eswatini; the address lookup's country code rules those out. */
	var saBounds = [[-35.0, 16.3], [-22.0, 33.0]];
	var saOutside = 'This location is outside South Africa. Choose a point in South Africa.';

	function inSouthAfrica(pin) {
		return validPin(pin) && pin.lat >= saBounds[0][0] && pin.lat <= saBounds[1][0] && pin.lng >= saBounds[0][1] && pin.lng <= saBounds[1][1];
	}

	function savedPin() {
		var pin = { lat: parseFloat($('#coc_latitude').val()), lng: parseFloat($('#coc_longitude').val()) };
		return validPin(pin) ? pin : null;
	}

	function storePin(pin) {
		$('#coc_latitude').val(pin ? pin.lat.toFixed(7) : '');
		$('#coc_longitude').val(pin ? pin.lng.toFixed(7) : '');
	}

	function renderPinCard(pin, message) {
		var bounds = pin ? [pin.lng - 0.003, pin.lat - 0.002, pin.lng + 0.003, pin.lat + 0.002].join(',') : '';
		$pinCard.find('.site-pin-info').text(message || (pin ? 'Location pinned · ' + pin.lat.toFixed(6) + ', ' + pin.lng.toFixed(6) : 'Enter the address above manually, or use a pin to find and fill it in.'));
		$pinCard.find('.site-pin-open').text(pin ? 'Adjust pin' : 'Find address using pin');
		$pinCard.find('.site-pin-remove').prop('hidden', !pin);
		$pinCard.find('.site-pin-directions').prop('hidden', !pin).attr('href', pin ? 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(pin.lat + ',' + pin.lng) : null);
		$pinCard.find('.site-pin-frame').prop('hidden', !pin).attr('src', pin ? 'https://www.openstreetmap.org/export/embed.html?bbox=' + encodeURIComponent(bounds) + '&layer=mapnik&marker=' + encodeURIComponent(pin.lat + ',' + pin.lng) : null);
	}

	function loadLeaflet() {
		if (window.L) return Promise.resolve(window.L);
		if (!leaflet) {
			leaflet = new Promise(function (resolve, reject) {
				var css = document.createElement('link');
				css.rel = 'stylesheet';
				css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
				document.head.appendChild(css);
				var script = document.createElement('script');
				script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
				script.onload = function () { resolve(window.L); };
				script.onerror = function () {
					leaflet = null;
					reject(new Error('Map unavailable. Check your connection and try again.'));
				};
				document.head.appendChild(script);
			});
		}
		return leaflet;
	}

	function pinStatus(message) {
		$(pinDialog).find('.site-pin-status').text(message);
	}

	/* House and street are text; province, city and suburb are ids from the area tables (the same values as the form's dropdowns) */
	function suggestedAddress() {
		var address = {};
		$(pinDialog).find('[data-address]').each(function () { address[$(this).data('address')] = $.trim($(this).val()); });
		$(pinDialog).find('[data-area]').each(function () { address[$(this).data('area')] = $(this).val() || ''; });
		return address;
	}

	function syncPinConfirm() {
		var address = suggestedAddress();
		$(pinDialog).find('.site-pin-confirm').prop('disabled', !validPin(pinChosen) || $(pinDialog).find('.site-address-fields').prop('hidden') || !address.street || !address.province || !address.city || !address.suburb);
	}

	var pinNames = {};
	var pinAreaVersion = 0;
	var areaPlaceholders = { province: 'Select Province', city: 'Select your City', suburb: 'Select your Suburb' };

	function pinArea(kind) {
		return $(pinDialog).find('[data-area="' + kind + '"]');
	}

	/* Fills one popup dropdown and picks the map's name when it is in the list; otherwise says so under the dropdown */
	function fillPinArea(kind, items) {
		var $select = pinArea(kind).empty().append(new Option(areaPlaceholders[kind], ''));
		$.each(items, function (i, item) { $select.append(new Option(item.name, item.id)); });
		var match = items.length ? findPlace($select, pinNames[kind] || []) : '';
		$select.val(match);
		var mapName = $.grep(pinNames[kind] || [], function (name) { return !!name; })[0];
		$select.closest('label').find('.site-pin-area-hint').text(mapName && !match ? 'Map: "' + mapName + '" is not in the list. Select from the list.' : '');
		return match;
	}

	/* Loads the cities of the chosen province (or suburbs of the chosen city) into the popup, then the level below */
	function loadPinArea(kind) {
		var version = ++pinAreaVersion;
		var data = { provinceid: pinArea('province').val() };
		if (kind === 'suburb') data.cityid = pinArea('city').val();

		fillPinArea(kind, []);
		if (kind === 'city') fillPinArea('suburb', []);
		syncPinConfirm();
		if (!data.provinceid || (kind === 'suburb' && !data.cityid)) return;

		$.ajax({
			url: baseurl() + 'ajax/index/' + (kind === 'city' ? 'ajaxcity' : 'ajaxsuburb'),
			type: 'post',
			data: data,
			dataType: 'json',
			global: false
		}).done(function (response) {
			if (!pinDialog.open || version !== pinAreaVersion) return;
			var match = fillPinArea(kind, response && response.status == '1' ? response.result : []);
			if (kind === 'city' && match) loadPinArea('suburb'); else syncPinConfirm();
		});
	}

	function showSuggestion(address, alternatives) {
		alternatives = alternatives || {};
		$(pinDialog).find('[data-address]').each(function () { $(this).val(address[$(this).data('address')] || ''); });
		pinNames = {
			province: [address.province],
			city: [address.city].concat(alternatives.city || []),
			suburb: [address.suburb].concat(alternatives.suburb || [])
		};
		fillPinArea('province', $.map($('#province option').toArray(), function (option) {
			return option.value !== '' ? { id: option.value, name: $.trim($(option).text()) } : null;
		}));
		loadPinArea('city');
		$(pinDialog).find('.site-address-fields').prop('hidden', false);
		$(pinDialog).find('.site-address-help').text('Check these details. Select the province, city and suburb from the lists before accepting.');
		syncPinConfirm();
	}

	function clearSuggestion(message) {
		$(pinDialog).find('.site-address-fields').prop('hidden', true);
		$(pinDialog).find('.site-address-help').text(message);
		syncPinConfirm();
	}

	function cancelPinLookup() {
		clearTimeout(pinTimer);
		if (pinRequest) pinRequest.abort();
		pinRequest = null;
	}

	function lookupPin(pin) {
		pinRequest = $.ajax({
			url: 'https://nominatim.openstreetmap.org/reverse',
			data: { format: 'json', addressdetails: 1, zoom: 18, lat: pin.lat, lon: pin.lng, 'accept-language': 'en' },
			dataType: 'json',
			global: false
		}).done(function (response) {
			var a = response && response.address;
			if (!a) return lookupFailed();
			/* Inside the map box but not South Africa (Lesotho, Eswatini, a neighbouring border strip) */
			if (a.country_code && a.country_code !== 'za') {
				pinAlternatives = {};
				clearSuggestion(saOutside);
				return pinStatus(saOutside);
			}
			pinAlternatives = {
				city: [a.city_district, a.town, a.city, a.village, a.municipality, a.county],
				suburb: [a.suburb, a.quarter, a.neighbourhood, a.city_district, a.residential]
			};
			showSuggestion({
				house: a.house_number || '',
				street: a.road || a.pedestrian || a.residential || '',
				suburb: a.suburb || a.quarter || a.neighbourhood || '',
				city: a.city || a.town || a.village || a.municipality || '',
				province: (a.state || a.province || '').replace(/ Province$/i, '')
			}, pinAlternatives);
			pinStatus('Address found. Review and correct the suggested details, then use this address.');
		}).fail(function (xhr, status) {
			if (status !== 'abort') lookupFailed();
		});
	}

	function lookupFailed() {
		pinAlternatives = {};
		showSuggestion({});
		pinStatus('Could not find a full address for this pin. Enter the details below, or cancel and enter them in the main form.');
	}

	function choosePin(lat, lng, address) {
		var pin = { lat: lat, lng: lng };
		if (!validPin(pin)) return;
		if (!inSouthAfrica(pin)) {
			/* Keep the previous pin: the marker and coordinates go back to it */
			var back = inSouthAfrica(pinChosen) ? pinChosen : null;
			if (pinMarker && back) pinMarker.setLatLng([back.lat, back.lng]);
			$('#coc_pin_lat').val(back ? back.lat.toFixed(6) : '');
			$('#coc_pin_lng').val(back ? back.lng.toFixed(6) : '');
			return pinStatus(saOutside);
		}
		pinChosen = pin;
		$('#coc_pin_lat').val(lat.toFixed(6));
		$('#coc_pin_lng').val(lng.toFixed(6));
		cancelPinLookup();
		if (pinMap) {
			if (!pinMarker) {
				pinMarker = L.marker([lat, lng], { draggable: true }).addTo(pinMap);
				pinMarker.on('dragend', function () {
					var point = pinMarker.getLatLng();
					choosePin(point.lat, point.lng);
				});
			} else {
				pinMarker.setLatLng([lat, lng]);
			}
		}
		if (address) {
			showSuggestion(address);
			pinStatus('Review the suggested address before accepting.');
			return;
		}
		clearSuggestion('Finding the address for this pin…');
		pinStatus('Finding address…');
		/* The public address service allows one request a second */
		pinTimer = setTimeout(function () { lookupPin(pin); }, 1100);
	}

	/* Finds a dropdown option by name. Address services and our lists often name a place differently */
	function cleanPlace(name) {
		return String(name || '').toLowerCase()
			.replace(/\b(city of|metropolitan municipality|local municipality|district municipality|municipality|metropolitan|metro|province)\b/g, ' ')
			.replace(/[^a-z0-9]+/g, ' ')
			.trim();
	}

	function findPlace(selector, names) {
		var options = $.map($(selector).find('option').toArray(), function (option) {
			return option.value !== '' ? { value: option.value, name: cleanPlace($(option).text()) } : null;
		});
		var wanted = $.grep($.map(names, cleanPlace), function (name) { return name !== ''; });
		var match = '';

		$.each(wanted, function (i, name) {
			var exact = $.grep(options, function (option) { return option.name === name; });
			if (exact.length) { match = exact[0].value; return false; }
		});
		if (match) return match;

		$.each(wanted, function (i, name) {
			var partial = $.grep(options, function (option) {
				return name.length >= 4 && option.name.length >= 4 && (option.name.indexOf(name) !== -1 || name.indexOf(option.name) !== -1);
			});
			if (partial.length === 1) { match = partial[0].value; return false; }
		});
		return match;
	}

	function afterPlacesLoad(callback) {
		if ($.active === 0) callback(); else $(document).one('ajaxStop', callback);
	}

	function selectPlace(selector, value) {
		$(selector).val(value).trigger('change');
	}

	function reportFilled(missing) {
		var message = missing.length ?
			'Address filled. Select the ' + missing.join(' and ') + ' from the list above. Save or log the COC to keep the pin.' :
			'Address filled. Check the details and add any complex or unit number. Save or log the COC to keep the pin.';
		renderPinCard(savedPin(), message);
		toast(message);
		refreshProgress();
	}

	if (pinDialog) {
		renderPinCard(savedPin());

		$pinCard.on('click', '.site-pin-remove', function () {
			storePin(null);
			renderPinCard(null);
			toast('Pin removed. Save or log the COC to keep this change.');
		});

		$pinCard.on('click', '.site-pin-open', function () {
			pinChosen = savedPin();
			pinAlternatives = {};
			$('#coc_pin_lat, #coc_pin_lng').val('');
			clearSuggestion('Select a location to find its address.');
			pinStatus('Loading map…');
			pinDialog.showModal();

			loadLeaflet().then(function () {
				if (!pinDialog.open) return;
				var start = inSouthAfrica(pinChosen);
				pinMap = L.map($(pinDialog).find('.site-pin-map')[0], {
					maxBounds: L.latLngBounds(saBounds).pad(0.05),
					maxBoundsViscosity: 1.0,
					minZoom: 5
				}).setView(start ? [pinChosen.lat, pinChosen.lng] : [-28.5, 24.7], start ? 18 : 5);
				L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
					maxZoom: 19,
					bounds: L.latLngBounds(saBounds).pad(0.05),
					attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
				}).addTo(pinMap);
				pinMap.on('click', function (e) { choosePin(e.latlng.lat, e.latlng.lng); });
				if (pinChosen) choosePin(pinChosen.lat, pinChosen.lng); else pinStatus('Use your current location or tap the map.');
				pinMap.invalidateSize();
			}).catch(function (error) {
				if (pinDialog.open) pinStatus(error.message + ' You can still use current location or enter coordinates.');
			});
		});

		$(pinDialog).on('input', '[data-address]', syncPinConfirm);

		$(pinDialog).on('change', '[data-area]', function () {
			var kind = $(this).data('area');
			$(this).closest('label').find('.site-pin-area-hint').text('');
			if (kind === 'province') loadPinArea('city');
			else if (kind === 'city') loadPinArea('suburb');
			else syncPinConfirm();
		});

		$(pinDialog).on('input', '#coc_pin_lat, #coc_pin_lng', function () {
			var lat = document.getElementById('coc_pin_lat');
			var lng = document.getElementById('coc_pin_lng');
			var typed = { lat: Number(lat.value), lng: Number(lng.value) };
			/* Checked here, not in choosePin, so a half-typed number is not reset while typing */
			if (lat.value !== '' && lng.value !== '' && lat.validity.valid && lng.validity.valid && inSouthAfrica(typed)) {
				choosePin(typed.lat, typed.lng);
				if (pinMap) pinMap.setView([pinChosen.lat, pinChosen.lng], 18);
			} else {
				var outside = lat.value !== '' && lng.value !== '' && validPin(typed);
				pinChosen = null;
				cancelPinLookup();
				clearSuggestion(outside ? saOutside : 'Select a location to find its address.');
				if (outside) pinStatus(saOutside);
			}
		});

		$(pinDialog).on('click', '.site-pin-gps', function () {
			if (!navigator.geolocation) return pinStatus('Location is unavailable. Choose a point on the map.');
			pinStatus('Finding your current location…');
			navigator.geolocation.getCurrentPosition(function (position) {
				if (!pinDialog.open) return;
				if (!inSouthAfrica({ lat: position.coords.latitude, lng: position.coords.longitude })) {
					return pinStatus('Your current location is outside South Africa. Choose a point in South Africa on the map.');
				}
				choosePin(position.coords.latitude, position.coords.longitude);
				if (pinMap) pinMap.setView([pinChosen.lat, pinChosen.lng], 18);
			}, function () {
				if (pinDialog.open) pinStatus('Could not get your location. Allow location access or choose a point on the map instead.');
			}, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
		});

		$(pinDialog).on('click', '.site-pin-cancel', function () { pinDialog.close(); });

		$(pinDialog).on('click', '.site-pin-confirm', function () {
			var address = suggestedAddress();
			storePin(pinChosen);
			pinDialog.close();
			/* The popup dropdowns hold area ids, so the form gets the exact rows the plumber chose */
			if (address.house) $('[name="number"]').val(address.house).trigger('change');
			if (address.street) $('[name="street"]').val(address.street).trigger('change');
			selectAreas({ province: address.province, city: address.city, suburb: address.suburb }, function () { reportFilled([]); });
		});

		pinDialog.addEventListener('close', function () {
			cancelPinLookup();
			if (pinMap) pinMap.remove();
			pinMap = null;
			pinMarker = null;
			$pinCard.find('.site-pin-open').trigger('focus');
		});
	}

	/* Province, then city, then suburb: each list loads after the one above it is chosen */
	function selectAreas(ids, done) {
		if (!ids.province) return done && done();
		selectPlace('#province', ids.province);
		afterPlacesLoad(function () {
			if (ids.city) selectPlace('#city', ids.city);
			afterPlacesLoad(function () {
				if (ids.suburb) selectPlace('#suburb', ids.suburb);
				if (done) done();
			});
		});
	}

	/* Used by coc-psan.js */
	window.cocFlowApi = {
		toast: toast,
		refreshProgress: refreshProgress,
		loadGallery: loadGallery,
		selectAreas: selectAreas,
		setPin: function (pin) { storePin(pin); renderPinCard(pin); },
		galleryImages: function () { return images; },
		onGallery: function (listener) { galleryListeners.push(listener); },
		editPhoto: function (image, onSaved) { openEditor(image, '', onSaved); },
		lockPin: function (locked) { $pinCard.find('.site-pin-actions button').prop('hidden', locked); if (!locked) renderPinCard(savedPin()); }
	};

	loadGallery();
	renderGallery();
});
