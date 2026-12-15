/* PSAN statement page (plumbers/plumber/psanstatement/psanstatement.php). jQuery. Reads window.psanFlowConfig. */
$(function () {
  'use strict';

  var cfg = window.psanFlowConfig;
  if (!cfg) return;

  var $app = $('#psanApp'), $form = $('#form'), $gallery = $('#job-photos'), $assessment = $app.find('.psan-assessment-section');
  var $confirmed = $('#psan-declaration-confirmed'), $actions = $app.find('.psan-flow-actions'), $issue = $('#issue-standalone-psan'), $next = $app.find('.coc-next-missing');
  var $dialog = $('#dialog'), $picker = $('#psan_photo_picker'), $editor = $('#psan_photo_editor'), $batch = $('#psan_batch_dialog'), $delete = $('#psan_delete_dialog'), $pin = $('#psan_pin_dialog'), $review = $('#psan_review_dialog');

  var ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
  var MAX_PHOTO_BYTES = 10 * 1024 * 1024;
  var MAX_OBSERVATION_PHOTOS = 3;
  var SEVERITIES = ['critical', 'high', 'medium', 'low'];
  var RISK_LABELS = { low: 'Low Risk', medium: 'Medium Risk', high: 'High Risk', critical: 'Critical Issue' };
  var ATTENTION = { critical: 'Urgent attention required', high: 'Prompt attention recommended', medium: 'Attention recommended', low: 'For your information' };
  var TRASH_SMALL = '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';
  var TRASH_LARGE = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>';
  var LOCK_WARNING = 'Issuing this PSAN permanently locks the original assessment, observations and photos. They cannot be edited afterwards. Client decisions and rectification may be recorded separately when this PSAN is linked to an open COC; the original PSAN remains unchanged.';

  /* State ------------------------------------------------------------------ */
  var S = $.extend(true, {}, cfg.initial);
  var selectedPhotos = new Set();
  var findingsByType = {};

  function esc(value) {
    return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function plural(count, word) { return count + ' ' + word + (count === 1 ? '' : 's'); }
  function makeId(prefix) { return prefix + '-' + Date.now() + '-' + Math.random().toString(36).slice(2, 8); }
  function photoById(id) { return S.images.find(function (p) { return p.id === id; }) || null; }
  function photoUrl(photo) {
    if (!photo.url) photo.url = photo.blob ? URL.createObjectURL(photo.blob) : photo.src;
    return photo.url;
  }
  function installationName(code) {
    var type = cfg.installationTypes.filter(function (t) { return String(t.id) === String(code); })[0];
    return type ? type.name : '';
  }
  function observationPhotos(observation) { return (observation.images || []).map(photoById).filter(Boolean); }
  function photoUsage(photo) {
    var labels = [];
    S.observations.forEach(function (o, i) { if ((o.images || []).indexOf(photo.id) >= 0) labels.push('Observation ' + (i + 1)); });
    return labels;
  }
  function categoryIcon(key) {
    return '<span class="observation-category-icon issue-category-' + key + '" aria-hidden="true"><svg viewBox="0 0 32 32" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + cfg.symbols[key] + '</svg></span>';
  }
  function matchesFilter(o, filter) { return filter === 'all' || o.risk === filter || (o.riskTypes || []).indexOf(filter) >= 0; }

  /* Overview bookkeeping ---------------------------------------------------- */
  function fingerprint() { return JSON.stringify({ date: S.reviewDate, comments: S.comments, issues: S.observations }); }
  function ackKey() { return JSON.stringify([fingerprint(), S.overview || '']); }
  function overviewAcknowledged() { return !!(S.overview || '').trim() && S.overviewAcknowledged === true && S.overviewAcknowledgedRevision === ackKey(); }
  function overviewStale() { return !!S.overview && S.overviewRevision !== fingerprint(); }
  function clearStaleAcknowledgement() {
    if (overviewAcknowledged()) return;
    S.overviewAcknowledged = false;
    $('#psan-overview-acknowledged').prop('checked', false);
  }
  function summaryText() {
    return S.observations.map(function (o, i) {
      return (i + 1) + '. ' + RISK_LABELS[o.risk] + ': ' + (o.issueArea || o.title) + '\n' + o.description +
        (o.why ? '\nWhy this matters: ' + o.why : '') + (o.action ? '\nAction required: ' + o.action : '') +
        (o.comments ? '\nPlumber comments: ' + o.comments : '') + (o.reference ? '\nReference: ' + o.reference : '');
    }).join('\n\n');
  }
  function generateOverview() {
    S.overview = 'Assessment date: ' + (S.reviewDate || 'Not recorded') + '\n' + (S.comments ? S.comments + '\n\n' : '') + S.observations.length + ' observation(s).\n\n' + summaryText();
    S.overviewRevision = fingerprint();
    S.overviewEdited = false;
  }

  /* Server persistence: draft JSON + photo uploads --------------------------- */
  /* Always resolves with the JSON answer; a failed call resolves with status 0 and a message */
  function request(url, options) {
    return new Promise(function (resolve) {
      $.ajax($.extend({ url: url, method: 'POST', dataType: 'json', global: false }, options)).done(resolve).fail(function (xhr) {
        resolve(xhr.responseJSON || { status: 0, message: xhr.status ? 'Unexpected response from the server.' : 'Check your connection and try again.' });
      });
    });
  }
  function serialize() {
    var copy = $.extend({}, S);
    delete copy.issued;
    delete copy.issuedAt;
    copy.images = S.images.filter(function (p) { return p.file; }).map(function (p) { return { id: p.id, name: p.name, file: p.file, libraryId: p.libraryId, originalId: p.originalId, addedAt: p.addedAt }; });
    return copy;
  }
  function uploadPending() {
    return S.images.filter(function (p) { return p.blob && !p.file; }).reduce(function (chain, photo) {
      return chain.then(function () {
        var body = new FormData();
        body.append('photo', photo.blob, photo.name || 'photo.png');
        return request(cfg.urls.upload, { data: body, processData: false, contentType: false }).then(function (res) {
          if (!res.status) throw new Error(res.message || 'Photo upload failed');
          photo.file = res.file;
          photo.libraryId = res.id;
          photo.src = res.src;
          delete photo.blob;
        });
      });
    }, Promise.resolve());
  }
  var saveTimer = null, saveVersion = 0, saveChain = Promise.resolve();
  function setSaveStatus(text) { $app.find('.psan-autosave-status').text(text); }
  function persist() {
    if (S.issued) return Promise.resolve(true);
    var revision = ++saveVersion;
    setSaveStatus('Saving.');
    return uploadPending().then(function () {
      return request(cfg.urls.save, { contentType: 'application/json', data: JSON.stringify(serialize()) });
    }).then(function (res) {
      if (!res.status) throw new Error(res.message || 'The PSAN could not be saved.');
      if (revision === saveVersion) setSaveStatus('Saved');
      return true;
    }).catch(function (error) {
      if (revision === saveVersion) setSaveStatus('Could not save - ' + (error.message || 'check your connection'));
      return false;
    });
  }
  /* Saves run one after another so an older save can never overwrite a newer one */
  function saveNow() { saveChain = saveChain.then(persist, persist); return saveChain; }
  function scheduleSave() { clearTimeout(saveTimer); saveTimer = setTimeout(saveNow, 600); }

  /* Feedback ---------------------------------------------------------------- */
  var toastTimer = null;
  function toast(message) {
    var node = document.getElementById('toast');
    $(node).text(message).addClass('visible');
    /* Popover puts the toast above open modal dialogs. */
    if (node.showPopover) { try { if (node.matches(':popover-open')) node.hidePopover(); node.showPopover(); } catch (error) { /* shown without top layer */ } }
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      $(node).removeClass('visible');
      if (node.hidePopover) { try { node.hidePopover(); } catch (error) { /* already hidden */ } }
    }, 3500);
  }
  function showModal($target) { if (!$target[0].open) $target[0].showModal(); }
  function closeModal($target) { if ($target[0].open) $target[0].close(); }
  function openDialog(title, html) {
    $('#dialog-title').text(title);
    $('#dialog-content').html(html);
    showModal($dialog);
  }

  /* Gallery: add, select, rename, delete ------------------------------------ */
  function importPhotos(files) {
    var list = Array.prototype.slice.call(files), count = 0;
    return list.reduce(function (chain, file) {
      return chain.then(function () {
        if (ALLOWED_TYPES.indexOf(file.type) < 0 || file.size > MAX_PHOTO_BYTES) { toast('Use JPG, PNG or WebP photos under 10 MB.'); return null; }
        var url = URL.createObjectURL(file), image = new Image();
        image.src = url;
        return image.decode().then(function () {
          S.images.push({ id: makeId('photo'), name: file.name, blob: file, url: url, addedAt: new Date().toISOString() });
          count++;
        }).catch(function () { URL.revokeObjectURL(url); toast('This image could not be opened. Choose another photo.'); });
      });
    }, Promise.resolve()).then(function () {
      if (!count) return 0;
      S.galleryExpanded = true;
      renderGallery();
      changed();
      toast(plural(count, 'photo') + ' added to the Installation photo gallery. Select where to use them.');
      return count;
    });
  }
  function inDialog(event) { return $(event.target).closest('dialog').length > 0; }
  function fileDragged(event) { return Array.prototype.indexOf.call((event.originalEvent.dataTransfer && event.originalEvent.dataTransfer.types) || [], 'Files') >= 0; }

  function renderGallery() {
    var expanded = !!S.galleryExpanded;
    selectedPhotos.forEach(function (id) { if (!photoById(id)) selectedPhotos.delete(id); });
    $gallery.find('.job-photo-count').text(S.images.length);
    $gallery.find('.job-photo-toggle').attr('aria-expanded', String(expanded));
    $gallery.find('.job-photo-toggle-text').text(expanded ? 'Hide gallery' : 'View gallery');
    $gallery.find('.job-photo-library').prop('hidden', !expanded);
    $gallery.find('.job-photo-library .installation-photo-drop').toggleClass('has-photos', S.images.length > 0);
    $gallery.find('.job-photo-grid').html(S.images.map(function (photo, i) {
      var picked = selectedPhotos.has(photo.id);
      return '<article class="job-photo-tile' + (picked ? ' is-selected' : '') + '" data-photo-id="' + esc(photo.id) + '">' +
        '<button type="button" class="job-photo-open" aria-label="Select photo ' + esc(photo.name) + '" aria-pressed="' + picked + '" title="Tap to select photo"><img src="' + esc(photoUrl(photo)) + '" alt="' + esc(photo.name) + '"></button>' +
        '<input type="text" class="gallery-photo-name" maxlength="120" aria-label="Photo name ' + (i + 1) + '" title="Rename photo" value="' + esc(photo.name) + '">' +
        '<button type="button" class="ds-button outline gallery-photo-edit" aria-label="Edit gallery photo ' + esc(photo.name) + '">Edit</button>' +
        '<div class="job-photo-tags">' + photoUsage(photo).map(function (label) { return '<span>' + esc(label) + '</span>'; }).join('') + '</div></article>';
    }).join(''));
    syncGallerySelection();
    if (S.issued) lockForm();
  }
  function syncGallerySelection() {
    var n = selectedPhotos.size;
    $gallery.find('.job-photo-selected-count').text(n ? n + ' selected' : 'No photos selected');
    $gallery.find('.job-photo-delete').prop('disabled', !n);
  }
  function deletePhotos(photos) {
    var stored = photos.filter(function (p) { return p.libraryId; }).map(function (p) { return p.libraryId; });
    /* Photos in the image library are deleted on the server first; photos not uploaded yet only exist in the browser */
    return (stored.length ? request(cfg.urls.removephoto, { data: { ids: stored } }) : Promise.resolve({ status: 1, removed: [] })).then(function (res) {
      var removed = (res.removed || []).map(Number);
      var gone = photos.filter(function (p) { return res.status ? true : removed.indexOf(Number(p.libraryId)) >= 0; });
      gone.forEach(function (photo) {
        if (photo.url && photo.url.indexOf('blob:') === 0) URL.revokeObjectURL(photo.url);
        selectedPhotos.delete(photo.id);
      });
      S.images = S.images.filter(function (p) { return gone.indexOf(p) < 0; });
      renderGallery();
      changed();
      if (!res.status) toast(res.message || 'The photos could not be deleted.');
      else toast(plural(gone.length, 'photo') + ' deleted.');
      return res;
    });
  }
  function confirmDeletePhotos(photos) {
    openDialog('Delete ' + plural(photos.length, 'job photo') + '?', '<p>These photos are not attached to any document. They will be removed from this job library.</p><div class="job-dialog-actions"><button type="button" class="ds-button outline" data-cancel-photos>Keep photos</button><button type="button" class="ds-button" data-confirm-photos>Delete photos</button></div>');
    $dialog.find('[data-cancel-photos]').on('click', function () { closeModal($dialog); });
    $dialog.find('[data-confirm-photos]').on('click', function () {
      var $button = $(this).prop('disabled', true);
      deletePhotos(photos).then(function (res) {
        if (res.status) closeModal($dialog); else $button.prop('disabled', false);
      });
    });
  }
  function bindGallery() {
    var $input = $('#job_gallery_input'), $camera = $('#job_camera_input');
    $gallery.on('click', '.job-photo-add', function () { $input.trigger('click'); });
    $gallery.on('click', '.job-photo-camera', function () { $camera.trigger('click'); });
    $input.add($camera).on('change', function () { var files = Array.prototype.slice.call(this.files); this.value = ''; importPhotos(files); });
    $gallery.on('click', '.job-photo-toggle', function () { S.galleryExpanded = !S.galleryExpanded; renderGallery(); scheduleSave(); });
    $gallery.on('click', '.job-photo-open', function () {
      var $tile = $(this).closest('.job-photo-tile'), id = $tile.data('photoId');
      if (selectedPhotos.has(id)) selectedPhotos.delete(id); else selectedPhotos.add(id);
      $tile.toggleClass('is-selected', selectedPhotos.has(id));
      $(this).attr('aria-pressed', String(selectedPhotos.has(id)));
      syncGallerySelection();
    });
    $gallery.on('keydown', '.gallery-photo-name', function (event) {
      var photo = photoById($(this).closest('.job-photo-tile').data('photoId'));
      if (event.key === 'Enter') { event.preventDefault(); this.blur(); }
      if (event.key === 'Escape') { this.value = photo.name; this.blur(); }
    });
    $gallery.on('change', '.gallery-photo-name', function () {
      var $tile = $(this).closest('.job-photo-tile'), photo = photoById($tile.data('photoId')), value = $.trim(this.value);
      if (!value) { this.value = photo.name; return; }
      photo.name = value;
      this.value = value;
      $tile.find('img').attr('alt', value);
      $tile.find('.job-photo-open').attr('aria-label', 'Select photo ' + value);
      changed();
    });
    $gallery.on('click', '.job-photo-library .gallery-photo-edit', function () { openPhotoEditor(photoById($(this).closest('.job-photo-tile').data('photoId'))); });
    $gallery.on('click', '.job-photo-delete', function () {
      var photos = Array.from(selectedPhotos).map(photoById).filter(Boolean);
      var used = photos.filter(function (p) { return photoUsage(p).length; });
      if (used.length) {
        var where = Array.from(new Set(used.reduce(function (all, p) { return all.concat(photoUsage(p)); }, []))).join(', ');
        toast('Remove the photo from ' + where + ' before deleting it.');
        return;
      }
      confirmDeletePhotos(photos);
    });

    var dragDepth = 0;
    $gallery.on('dragenter', function (event) { if (inDialog(event) || !fileDragged(event) || S.issued) return; event.preventDefault(); dragDepth++; $gallery.addClass('is-photo-drop-active'); });
    $gallery.on('dragover', function (event) { if (inDialog(event) || !fileDragged(event) || S.issued) return; event.preventDefault(); event.originalEvent.dataTransfer.dropEffect = 'copy'; });
    $gallery.on('dragleave', function (event) { if (inDialog(event) || !fileDragged(event)) return; dragDepth = Math.max(0, dragDepth - 1); if (!dragDepth) $gallery.removeClass('is-photo-drop-active'); });
    $gallery.on('drop', function (event) {
      if (inDialog(event) || !fileDragged(event)) return;
      event.preventDefault(); event.stopPropagation();
      dragDepth = 0; $gallery.removeClass('is-photo-drop-active');
      if (!S.issued && event.originalEvent.dataTransfer.files.length) importPhotos(event.originalEvent.dataTransfer.files);
    });
    /* A photo dropped just outside the gallery must not navigate away from the draft. */
    $(window).on('dragover drop', function (event) { if (fileDragged(event)) event.preventDefault(); });
  }

  /* Attachment picker -------------------------------------------------------- */
  var pick = { selected: new Set(), onSelected: null };
  function openPhotoPicker(existing, onSelected) {
    pick = { selected: new Set(existing), onSelected: onSelected };
    drawPicker();
    showModal($picker);
  }
  function drawPicker() {
    $picker.find('.installation-photo-drop').toggleClass('has-photos', S.images.length > 0);
    $picker.find('.job-picker-grid').html(S.images.map(function (p) {
      var picked = pick.selected.has(p.id);
      return '<div class="job-picker-photo' + (picked ? ' is-selected' : '') + '" data-photo-id="' + esc(p.id) + '">' +
        '<button type="button" class="picker-photo-open" aria-label="Select photo ' + esc(p.name) + '" aria-pressed="' + picked + '" title="Tap to select photo"><img src="' + esc(photoUrl(p)) + '" alt="' + esc(p.name) + '"></button><span>' + esc(p.name) + '</span>' +
        '<button type="button" class="ds-button outline gallery-photo-edit" aria-label="Edit gallery photo ' + esc(p.name) + '">Edit</button></div>';
    }).join(''));
    syncPicker();
  }
  function syncPicker() {
    $picker.find('.job-picker-count').text(pick.selected.size + ' selected');
    $picker.find('.job-picker-done').prop('disabled', !pick.selected.size);
  }
  function bindPicker() {
    var $input = $('#psan_picker_input'), $camera = $('#psan_picker_camera'), $box = $picker.find('.installation-photo-drop');
    $picker.on('click', '.job-picker-cancel', function () { closeModal($picker); });
    $picker.on('click', '.job-picker-add', function () { $input.trigger('click'); });
    $picker.on('click', '.job-picker-camera', function () { $camera.trigger('click'); });
    $input.add($camera).on('change', function () { var files = Array.prototype.slice.call(this.files); this.value = ''; importPhotos(files).then(drawPicker); });
    $picker.on('click', '.picker-photo-open', function () {
      var $tile = $(this).closest('.job-picker-photo'), id = $tile.data('photoId');
      if (!pick.selected.has(id) && pick.selected.size >= MAX_OBSERVATION_PHOTOS) { toast('Choose up to ' + MAX_OBSERVATION_PHOTOS + ' photos.'); return; }
      if (pick.selected.has(id)) pick.selected.delete(id); else pick.selected.add(id);
      $tile.toggleClass('is-selected', pick.selected.has(id));
      $(this).attr('aria-pressed', String(pick.selected.has(id)));
      syncPicker();
    });
    $picker.on('click', '.gallery-photo-edit', function () {
      var photo = photoById($(this).closest('.job-picker-photo').data('photoId'));
      openPhotoEditor(photo, function (copy) {
        if (!$picker[0].open) return;
        pick.selected.delete(photo.id);
        if (pick.selected.size < MAX_OBSERVATION_PHOTOS) pick.selected.add(copy.id);
        drawPicker();
      });
    });
    $box.on('dragover', function (event) { if (!fileDragged(event)) return; event.preventDefault(); event.originalEvent.dataTransfer.dropEffect = 'copy'; $box.addClass('is-photo-drop-active'); });
    $box.on('dragleave', function () { $box.removeClass('is-photo-drop-active'); });
    $box.on('drop', function (event) { event.preventDefault(); event.stopPropagation(); $box.removeClass('is-photo-drop-active'); importPhotos(event.originalEvent.dataTransfer.files).then(drawPicker); });
    $picker.on('click', '.job-picker-done', function () {
      if (!pick.selected.size) return;
      pick.onSelected(S.images.filter(function (p) { return pick.selected.has(p.id); }).map(function (p) { return p.id; }));
      closeModal($picker);
    });
  }

  /* Photo editor: draw, crop, rotate, save as a new copy --------------------- */
  var canvas = document.getElementById('psan_editor_canvas'), ctx = canvas.getContext('2d');
  var $overlay = $('#psan_editor_crop'), $applyCrop = $editor.find('.editor-apply-crop'), $saveEdit = $editor.find('.editor-save'), $editStatus = $editor.find('.editor-status');
  var edit = { photo: null, onSaved: null, tool: 'draw', drawing: false, start: null, crop: null, history: [], cursor: -1, token: 0 };

  function openPhotoEditor(photo, onSaved) {
    var token = edit.token + 1;
    edit = { photo: photo, onSaved: onSaved, tool: 'draw', drawing: false, start: null, crop: null, history: [], cursor: -1, token: token };
    setEditorTool('draw');
    clearCrop();
    canvas.width = 0; canvas.height = 0;
    $saveEdit.prop('disabled', true);
    $editor.find('.editor-undo, .editor-redo').prop('disabled', true);
    $editStatus.text('Loading photo…');
    showModal($editor);

    var image = new Image();
    image.src = photoUrl(photo);
    image.decode().then(function () {
      if (!$editor[0].open || token !== edit.token) return;
      var scale = Math.min(1, 2000 / Math.max(image.naturalWidth, image.naturalHeight));
      canvas.width = Math.round(image.naturalWidth * scale);
      canvas.height = Math.round(image.naturalHeight * scale);
      ctx.drawImage(image, 0, 0, canvas.width, canvas.height);
      try { rememberEdit(); } catch (error) { $editStatus.text('This photo cannot be edited.'); }
    }).catch(function () { $editStatus.text('Unable to open photo.'); });
  }
  function setEditorTool(tool) {
    edit.tool = tool;
    $editor.find('[data-tool]').each(function () { $(this).attr('aria-pressed', String($(this).data('tool') === tool)); });
  }
  function clearCrop() { edit.crop = null; $overlay.prop('hidden', true); $applyCrop.prop('hidden', true); }
  function syncEditor() {
    $editor.find('.editor-undo').prop('disabled', edit.cursor <= 0);
    $editor.find('.editor-redo').prop('disabled', edit.cursor >= edit.history.length - 1);
    $saveEdit.prop('disabled', edit.cursor === 0);
    $editStatus.text(edit.cursor === 0 ? 'Original photo · no changes yet' : 'Edited copy · not saved yet');
  }
  function rememberEdit() {
    edit.history = edit.history.slice(0, edit.cursor + 1);
    edit.history.push(canvas.toDataURL('image/png'));
    if (edit.history.length > 20) edit.history.splice(1, 1);
    edit.cursor = edit.history.length - 1;
    syncEditor();
  }
  function restoreEdit(next) {
    var image = new Image();
    image.src = edit.history[next];
    image.decode().then(function () {
      canvas.width = image.width; canvas.height = image.height;
      ctx.drawImage(image, 0, 0);
      edit.cursor = next; clearCrop(); syncEditor();
    });
  }
  function editorPoint(event) {
    var rect = canvas.getBoundingClientRect();
    return { x: Math.max(0, Math.min(canvas.width, (event.clientX - rect.left) * canvas.width / rect.width)), y: Math.max(0, Math.min(canvas.height, (event.clientY - rect.top) * canvas.height / rect.height)) };
  }
  function finishStroke() {
    if (!edit.drawing) return;
    edit.drawing = false;
    if (edit.tool === 'draw') rememberEdit(); else $applyCrop.prop('hidden', !(edit.crop && edit.crop.w > 10 && edit.crop.h > 10));
  }
  function replaceCanvas(width, height, paint) {
    var temp = document.createElement('canvas');
    temp.width = width; temp.height = height;
    paint(temp.getContext('2d'), temp);
    canvas.width = width; canvas.height = height;
    ctx.drawImage(temp, 0, 0);
    clearCrop(); rememberEdit();
  }
  function bindEditor() {
    $editor.on('click', '.editor-cancel', function () { closeModal($editor); });
    $editor.on('click', '.editor-undo', function () { restoreEdit(edit.cursor - 1); });
    $editor.on('click', '.editor-redo', function () { restoreEdit(edit.cursor + 1); });
    $editor.on('click', '[data-tool]', function () { clearCrop(); setEditorTool($(this).data('tool')); });
    $(canvas).on('pointerdown', function (e) {
      var event = e.originalEvent;
      if (event.button !== 0 || !edit.history.length) return;
      event.preventDefault();
      canvas.setPointerCapture(event.pointerId);
      edit.drawing = true;
      edit.start = editorPoint(event);
      if (edit.tool === 'draw') {
        ctx.strokeStyle = $('#psan_editor_colour').val();
        ctx.fillStyle = ctx.strokeStyle;
        ctx.lineWidth = Number($('#psan_editor_size').val()) * canvas.width / canvas.getBoundingClientRect().width;
        ctx.lineCap = 'round'; ctx.lineJoin = 'round';
        ctx.beginPath(); ctx.arc(edit.start.x, edit.start.y, ctx.lineWidth / 2, 0, Math.PI * 2); ctx.fill();
        ctx.beginPath(); ctx.moveTo(edit.start.x, edit.start.y);
      } else clearCrop();
    }).on('pointermove', function (e) {
      if (!edit.drawing) return;
      var p = editorPoint(e.originalEvent), start = edit.start;
      if (edit.tool === 'draw') { ctx.lineTo(p.x, p.y); ctx.stroke(); return; }
      edit.crop = { x: Math.min(start.x, p.x), y: Math.min(start.y, p.y), w: Math.abs(p.x - start.x), h: Math.abs(p.y - start.y) };
      $overlay.prop('hidden', false).css({ left: edit.crop.x / canvas.width * 100 + '%', top: edit.crop.y / canvas.height * 100 + '%', width: edit.crop.w / canvas.width * 100 + '%', height: edit.crop.h / canvas.height * 100 + '%' });
    }).on('pointerup pointercancel', finishStroke);
    $applyCrop.on('click', function () {
      var crop = edit.crop;
      if (!crop) return;
      replaceCanvas(Math.round(crop.w), Math.round(crop.h), function (c, temp) { c.drawImage(canvas, crop.x, crop.y, crop.w, crop.h, 0, 0, temp.width, temp.height); });
    });
    $editor.on('click', '.editor-rotate', function () {
      replaceCanvas(canvas.height, canvas.width, function (c, temp) { c.translate(temp.width, 0); c.rotate(Math.PI / 2); c.drawImage(canvas, 0, 0); });
    });
    $saveEdit.on('click', function () {
      $saveEdit.prop('disabled', true);
      var photo = edit.photo, onSaved = edit.onSaved;
      canvas.toBlob(function (blob) {
        if (!blob) { $editStatus.text('Could not save photo. Try again.'); syncEditor(); return; }
        var copy = { id: makeId('photo'), name: photo.name.replace(/\.[^.]+$/, '') + '-edited.png', blob: blob, originalId: photo.id, addedAt: new Date().toISOString() };
        S.images.push(copy);
        closeModal($editor);
        if (onSaved) onSaved(copy);
        renderGallery();
        changed();
        toast(onSaved ? 'Edited copy selected for this observation.' : 'Edited copy added. Select it to attach to a document.');
      }, 'image/png');
    });
  }

  /* Observations and overview ------------------------------------------------ */
  function observationCard(o, i, risk) {
    var photos = observationPhotos(o), title = o.assessmentItem || o.description || o.title || 'Observation', slots = '';
    for (var slot = 0; slot < MAX_OBSERVATION_PHOTOS; slot++) {
      var p = photos[slot];
      slots += p
        ? '<div class="observation-photo-slot"><a href="' + esc(photoUrl(p)) + '" target="_blank" rel="noopener" title="Edit photo" aria-label="Edit photo ' + esc(p.name) + '" data-edit-photo="' + i + ':' + slot + '"><img src="' + esc(photoUrl(p)) + '" alt="' + esc(p.name) + '"><span class="psan-photo-edit-label">Edit</span></a><button type="button" class="photo-trash" data-detach-photo="' + i + ':' + slot + '" aria-label="Remove photo ' + (slot + 1) + ' from observation" title="Remove photo from observation">' + TRASH_SMALL + '</button></div>'
        : '<button type="button" class="finding-photo-add" data-finding-photos="' + i + '" aria-label="Add photo ' + (slot + 1) + '">+ Photo</button>';
    }
    var details = [['Why this matters', o.why], ['Recommended action', o.action]].filter(function (row) { return row[1] && row[1].trim(); }).map(function (row) { return '<section><h5>' + row[0] + '</h5><p>' + esc(row[1]) + '</p></section>'; }).join('');
    var history = (S.issued && S.rectifications && S.rectifications[o.id]) ? S.rectifications[o.id] : [];
    var followUp = history.length ? '<section class="linked-rectification">' + history.map(function (h) { return '<div class="psan-rectification-history"><strong>Rectified under COC ' + esc(h.cocId) + (h.date ? ' on ' + esc(h.date) : '') + '</strong></div>'; }).join('') + '</section>' : '';
    return '<article class="observation-document-card"><button type="button" class="observation-remove observation-trash" data-remove-observation="' + i + '" aria-label="Remove observation" title="Remove observation">' + TRASH_LARGE + '</button>' +
      '<h3 class="observation-finding">' + esc(title) + '</h3><p class="finding-attention">' + esc(o.attention || ATTENTION[risk] || '') + '</p>' +
      '<div class="observation-card-top"><dl><div><dt>Risk type</dt><dd>' + ((o.riskTypes || []).map(function (t) { return '<span class="observation-risk-type">' + categoryIcon(t) + (t === 'safety' ? 'Safety' : 'System performance') + '</span>'; }).join('') || 'Not recorded') + '</dd></div></dl>' +
      '<div class="observation-severity-select"><div class="severity-label"><label for="observation-severity-' + i + '">Severity</label><button type="button" class="severity-info" aria-label="About changing severity" title="About changing severity">' + cfg.infoIcon + '</button></div>' +
      '<span class="observation-select-with-icon">' + categoryIcon(risk) + '<select id="observation-severity-' + i + '" data-observation-severity="' + i + '">' + SEVERITIES.map(function (r) { return '<option value="' + r + '"' + (r === risk ? ' selected' : '') + '>' + r.charAt(0).toUpperCase() + r.slice(1) + ' – ' + ATTENTION[r] + '</option>'; }).join('') + '</select></span></div></div>' +
      (o.finding && o.finding !== o.assessmentItem ? '<p class="observation-selected-finding"><strong>Observation:</strong> ' + esc(o.finding) + '</p>' : '') +
      '<div class="observation-card-middle"><div class="observation-card-photos">' + slots + '<small class="observation-photo-caption">' + photos.length + '/' + MAX_OBSERVATION_PHOTOS + ' photos · Tap Edit to draw, crop or rotate</small></div><div class="observation-card-actions"></div></div>' +
      '<div class="observation-inline-details"><div class="observation-detail-columns">' + details + '</div><label class="observation-inline-notes"><span>Additional notes (optional) <small class="notes-document-hint">· Shown on the PSAN</small></span><textarea rows="2" maxlength="500" data-finding-notes="' + i + '" placeholder="Add details about this observation or its location">' + esc(o.comments || '') + '</textarea></label></div>' + followUp + '</article>';
  }
  function observationGroups(filter) {
    var html = SEVERITIES.map(function (risk) {
      var rows = S.observations.map(function (o, i) { return { o: o, i: i }; }).filter(function (row) { return row.o.risk === risk && matchesFilter(row.o, filter); });
      if (!rows.length) return '';
      return '<section class="observation-severity-group"><h4 class="observation-severity-title severity-' + risk + '">' + categoryIcon(risk) + esc(RISK_LABELS[risk]) + '</h4>' + rows.map(function (row) { return observationCard(row.o, row.i, risk); }).join('') + '</section>';
    }).join('');
    return html || '<p class="simple-empty">' + (S.observations.length ? 'No observations match this category.' : 'No observations yet. Add an observed issue to get started.') + '</p>';
  }
  function setFilter(filter) { $assessment.attr('data-filter', filter); renderAssessment(); refreshReadiness(); }
  function renderAssessment() {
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
    var description = filter === 'all' ? '' : RISK_LABELS[filter] ? RISK_LABELS[filter].toLowerCase() : filter === 'safety' ? 'safety' : 'system performance';
    var feedback = has && filter !== 'all' ? '<div class="observation-list-feedback" role="status"><span>Showing ' + count + (description ? ' ' + esc(description) : '') + ' observation' + (count === 1 ? '' : 's') + '</span><button type="button" class="observation-show-all">Show all</button></div>' : '';
    $assessment.find('.simple-issue-list').html(has ? feedback + observationGroups(filter) : '');
    /* Issued PSAN: overviews written when COCs recorded rectification against it */
    $assessment.find('.psan-followup-overviews').remove();
    if (S.issued && (S.rectificationOverviews || []).length) {
      $assessment.find('.psan-overview-section').after('<section class="simple-overview psan-followup-overviews"><h3 class="coc-flow-title">Updates recorded under COCs</h3>' + S.rectificationOverviews.map(function (r) { return '<div class="psan-followup-overview"><strong>COC ' + esc(r.cocId) + (r.date ? ' · ' + esc(r.date) : '') + '</strong><p>' + esc(r.text) + '</p></div>'; }).join('') + '</section>');
    }

    $assessment.find('.psan-overview-section').prop('hidden', !has);
    $assessment.find('[data-generate-overview]').prop('disabled', !has).text(S.overview ? 'Regenerate overview' : 'Generate assessment overview');
    $assessment.find('.psan-overview-editor').prop('hidden', !S.overview);
    var $overview = $('#psan-overview');
    if ($overview.val() !== (S.overview || '')) $overview.val(S.overview || '');
    $assessment.find('.psan-ai-review-notice, .psan-overview-acknowledgement').prop('hidden', !overview);
    $('#psan-overview-acknowledged').prop('checked', overviewAcknowledged());
    refreshStaleUi();
    if (S.issued) lockForm();
  }
  function refreshStaleUi() {
    clearStaleAcknowledgement();
    var stale = overviewStale();
    $assessment.find('.simple-overview-status').text(stale ? 'Needs updating — assessment details changed.' : 'Generated from the latest assessment details.');
    $assessment.find('[data-generate-overview]').toggleClass('overview-needs-update', stale);
    $('#psan-overview-acknowledged').prop('disabled', !(S.overview || '').trim() || stale);
  }
  function assessmentChanged() {
    S.overviewAcknowledged = false;
    renderAll();
    changed();
  }
  function photoSlot(value) {
    var parts = String(value).split(':').map(Number), o = S.observations[parts[0]];
    return { observation: o, photo: observationPhotos(o)[parts[1]] };
  }
  var pendingDelete = null;
  function bindAssessment() {
    $app.on('click', '[data-add-issue]', openAddObservations);
    $assessment.on('click', '[data-issue-filter]', function () { setFilter($(this).data('issueFilter')); });
    $assessment.on('click', '.observation-show-all', function () { setFilter('all'); });
    $assessment.on('click', '[data-filter-help]', function () {
      var severity = $(this).data('filterHelp') === 'severity';
      openDialog(severity ? 'Risk severity' : 'Risk type', '<p>' + (severity ? 'Severity indicates how serious and urgent an observation is. Select a category to filter the observations.' : 'Risk type indicates whether an observation affects safety, system performance, or both. Select a category to filter the observations.') + '</p>');
    });
    $assessment.on('click', '.severity-info', function () {
      openDialog('Your professional judgement', '<p>The severity shown is a suggested starting point. You may change it using your professional judgement to reflect the conditions and urgency you assessed on site. Check the selected level before issuing the PSAN.</p>');
    });
    $assessment.on('change', '[data-observation-severity]', function () {
      var o = S.observations[Number($(this).data('observationSeverity'))];
      o.risk = this.value;
      o.attention = ATTENTION[this.value];
      assessmentChanged();
    });
    /* No re-render here: rebuilding on blur would swallow the click that caused the blur. */
    $assessment.on('input', '[data-finding-notes]', function () {
      S.observations[Number($(this).data('findingNotes'))].comments = this.value;
      S.overviewAcknowledged = false;
      refreshStaleUi();
      changed();
    });
    $assessment.on('click', '[data-edit-photo]', function (event) {
      event.preventDefault();
      if (S.issued) return;
      var slot = photoSlot($(this).attr('data-edit-photo'));
      if (!slot.photo) return;
      openPhotoEditor(slot.photo, function (copy) {
        slot.observation.images = slot.observation.images.map(function (id) { return id === slot.photo.id ? copy.id : id; });
        assessmentChanged();
      });
    });
    $assessment.on('click', '[data-detach-photo]', function () {
      var slot = photoSlot($(this).attr('data-detach-photo'));
      slot.observation.images = (slot.observation.images || []).filter(function (id) { return !slot.photo || id !== slot.photo.id; });
      assessmentChanged();
    });
    $assessment.on('click', '[data-finding-photos]', function () {
      var o = S.observations[Number($(this).data('findingPhotos'))];
      openPhotoPicker(o.images || [], function (ids) { o.images = ids; assessmentChanged(); });
    });
    $assessment.on('click', '[data-remove-observation]', function () {
      pendingDelete = Number($(this).data('removeObservation'));
      showModal($delete);
      $delete.find('[data-cancel-delete]').trigger('focus');
    });
    $delete.on('click', '[data-cancel-delete]', function () { closeModal($delete); });
    $delete.on('click', '[data-confirm-delete]', function () {
      if (pendingDelete !== null) S.observations.splice(pendingDelete, 1);
      pendingDelete = null;
      closeModal($delete);
      assessmentChanged();
    });
    $('#psan-overview').on('input', function () {
      S.overview = this.value;
      S.overviewEdited = true;
      refreshStaleUi();
      changed();
    });
    $('#psan-overview-acknowledged').on('change', function () {
      S.overviewAcknowledged = this.checked;
      S.overviewAcknowledgedRevision = this.checked ? ackKey() : '';
      changed();
    });
    $assessment.on('click', '[data-generate-overview]', function () {
      if (S.overviewEdited && !window.confirm('Replace your edited overview with a new generated summary?')) return;
      generateOverview();
      S.overviewAcknowledged = false;
      renderAssessment();
      changed();
    });
  }

  /* Add Observations dialog: choices for one installation type come from psan_listing (cached per type) */
  var $batchForm = $batch.find('form'), $batchSave = $batch.find('[data-batch-save]'), $batchLoading = $batch.find('[data-batch-loading]'), $batchSection = $batch.find('.psan-batch-findings'), $batchGroups = $batch.find('[data-batch-groups]'), $batchQuick = $batch.find('.psan-batch-quick'), $batchSearch = $batch.find('[data-batch-search]');
  var bt = { pending: new Map(), code: '', options: [], activeArea: 'all', selectedOnly: false };

  function batchOptions(typeId) {
    if (findingsByType[typeId]) return Promise.resolve(findingsByType[typeId]);
    return new Promise(function (resolve, reject) {
      $.ajax({ url: cfg.urls.observations, method: 'GET', data: { type: typeId }, dataType: 'json', global: false }).done(function (res) {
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
    $batch.find('[name=batch-installation]').prop('checked', false);
    $batchSection.prop('hidden', true);
    $batchGroups.empty(); $batchQuick.empty(); $batchSearch.val('');
    if (cfg.installationTypes.length) $batchLoading.prop('hidden', true);
    refreshBatch();
    $batch.find('[data-batch-error]').text('Select an installation type to continue.');
    showModal($batch);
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
    for (var i = 0; i < MAX_OBSERVATION_PHOTOS; i++) {
      var photo = photos[i];
      slots += '<div class="finding-photo-slot">' + (photo
        ? '<button type="button" class="finding-photo-add" data-batch-edit="' + i + '" aria-label="Edit photo ' + (i + 1) + '"><img src="' + esc(photoUrl(photo)) + '" alt="' + esc(photo.name || 'Supporting photo') + '"><span class="psan-photo-edit-label">Edit</span></button><button type="button" class="photo-trash" data-batch-remove="' + i + '" aria-label="Remove photo ' + (i + 1) + '" title="Remove photo from observation">' + TRASH_SMALL + '</button>'
        : '<button type="button" class="finding-photo-add" data-batch-photos aria-label="Add photo ' + (i + 1) + '">+ Photo</button>') + '</div>';
    }
    $holder.html('<label class="psan-batch-notes">Additional notes (optional) · Shown on the PSAN<textarea rows="2" maxlength="500" data-batch-notes placeholder="Add details about this observation or its location">' + esc(entry.comments) + '</textarea></label>' +
      '<div class="psan-batch-photo-heading"><strong>Supporting photos · ' + photos.length + '/' + MAX_OBSERVATION_PHOTOS + '</strong></div><div class="psan-batch-photos">' + slots + '</div>');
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
  function bindBatch() {
    var rowEntry = function (el) { var $row = $(el).closest('.psan-batch-row'); return { $row: $row, entry: bt.pending.get(String($row.data('findingId'))) }; };

    $batch.on('click', '[data-batch-cancel]', function () { closeModal($batch); });
    $batch.on('change', '[name=batch-installation]', function () {
      if (batchChosen().length && !window.confirm('Changing installation type will clear the selected observations, photos and notes in this unsaved batch. Continue?')) {
        $batch.find('[name=batch-installation]').filter(function () { return this.value === bt.code; }).prop('checked', true);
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
      openPhotoPicker(row.entry.images, function (ids) {
        if (!$batch[0].open) return;
        row.entry.images = ids;
        renderEvidence(row.$row, row.entry);
        refreshBatch();
      });
    });
    $batch.on('click', '[data-batch-edit]', function () {
      var row = rowEntry(this), index = Number($(this).attr('data-batch-edit')), photo = row.entry.images.map(photoById).filter(Boolean)[index];
      if (!photo) return;
      openPhotoEditor(photo, function (copy) {
        if (!$batch[0].open) return;
        row.entry.images[row.entry.images.indexOf(photo.id)] = copy.id;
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
        return { id: makeId('obs'), codes: [bt.code], issueArea: item.area, title: text, description: text, risk: item.risk || 'medium', riskTypes: (item.riskTypes || []).slice(), why: item.why || '', action: item.action || '', reference: item.reference || '', comments: $.trim(entry.comments), images: entry.images.slice(), listingId: item.listingId, assessmentItem: item.statement, finding: item.finding, attention: item.attention || '' };
      });
      S.observations = S.observations.concat(additions);
      closeModal($batch);
      assessmentChanged();
      toast(plural(additions.length, 'observation') + ' added. Review severity and details before issuing.');
    });
  }

  /* Find address using pin --------------------------------------------------- */
  var leafletPromise = null;
  function loadLeaflet() {
    if (window.L) return Promise.resolve(window.L);
    if (!leafletPromise) leafletPromise = new Promise(function (resolve, reject) {
      $('<link>', { rel: 'stylesheet', href: 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css' }).appendTo('head');
      var script = document.createElement('script');
      script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
      script.onload = function () { resolve(window.L); };
      script.onerror = function () { leafletPromise = null; reject(new Error('Map unavailable. Check your connection and try again.')); };
      document.head.appendChild(script);
    });
    return leafletPromise;
  }
  function validPin(p) { return !!p && Number.isFinite(p.lat) && Number.isFinite(p.lng) && Math.abs(p.lat) <= 90 && Math.abs(p.lng) <= 180; }
  function setField(name, value) {
    var $input = $form.find('[name="' + name + '"]');
    if (!$input.length) return;
    if ($input.is('select') && value && !$input.find('option').filter(function () { return this.value === value; }).length) $input.append(new Option(value, value));
    $input.val(value || '');
  }
  function renderPin() {
    var $box = $app.find('.site-pin'), pin = S.pin, has = validPin(pin), locked = !!S.issued;
    $box.find('.site-pin-info').text(has ? 'Location saved · ' + pin.lat.toFixed(6) + ', ' + pin.lng.toFixed(6) : 'Enter the address above manually, or use a pin to find and fill it in.');
    $box.find('.site-pin-edit').text(has ? 'Adjust pin' : 'Find address using pin').prop('hidden', locked);
    $box.find('.site-pin-remove').prop('hidden', !has || locked);
    $box.find('.site-pin-directions').prop('hidden', !has).attr('href', has ? 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(pin.lat + ',' + pin.lng) : '#');
    var $saved = $box.find('.site-pin-saved').empty();
    if (has) {
      var bounds = [pin.lng - 0.003, pin.lat - 0.002, pin.lng + 0.003, pin.lat + 0.002].join(',');
      $('<iframe>', { 'class': 'site-pin-frame', title: 'Saved installation location', loading: 'lazy', referrerpolicy: 'no-referrer', src: 'https://www.openstreetmap.org/export/embed.html?bbox=' + encodeURIComponent(bounds) + '&layer=mapnik&marker=' + encodeURIComponent(pin.lat + ',' + pin.lng) }).appendTo($saved);
    }
  }

  var mapState = null;
  function openPinPicker() {
    var state = { chosen: validPin(S.pin) ? { lat: S.pin.lat, lng: S.pin.lng, address: S.pin.address } : null, suggested: null, map: null, marker: null, xhr: null, timer: null, version: 0 };
    mapState = state;
    var $status = $pin.find('[data-status]').text('Loading map…'), $confirm = $pin.find('[data-confirm]').prop('disabled', true);
    $pin.find('[data-lat], [data-lng]').val('');
    $pin.find('[data-address-fields]').empty();
    $pin.find('[data-address-help]').text('Select a location to find its address.');
    /* A fresh map element each time: Leaflet cannot reuse one it has been removed from */
    var $map = $('<div class="site-pin-map" aria-label="Choose installation location"></div>');
    $pin.find('.site-pin-map-holder').empty().append($map);
    showModal($pin);

    loadLeaflet().then(function (L) {
      if (!$pin[0].open || mapState !== state) return;
      state.map = L.map($map[0]).setView(state.chosen ? [state.chosen.lat, state.chosen.lng] : [-28.5, 24.7], state.chosen ? 18 : 5);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' }).addTo(state.map);
      state.map.on('click', function (e) { pinChoose(e.latlng.lat, e.latlng.lng); });
      if (state.chosen) pinChoose(state.chosen.lat, state.chosen.lng, state.chosen.address); else $status.text('Use your current location or tap the map.');
      state.map.invalidateSize();
    }).catch(function (error) {
      if ($pin[0].open) $status.text(error.message + ' You can still use current location or enter coordinates.');
    });
    return $confirm;
  }
  function pinValid() { var s = mapState.suggested; return !!(s && s.street && s.city && s.province); }
  function pinPreview(address) {
    mapState.suggested = address;
    var $holder = $pin.find('[data-address-fields]').empty();
    [['house', 'House number'], ['street', 'Street'], ['suburb', 'Suburb'], ['city', 'City'], ['province', 'Province']].forEach(function (pair) {
      $('<label>').text(pair[1]).append($('<input>', { 'aria-label': 'Suggested ' + pair[1].toLowerCase(), 'data-address-field': pair[0] }).val(address[pair[0]] || '')).appendTo($holder);
    });
    $pin.find('[data-address-help]').text('Check these details. Add any missing information before accepting.');
    $pin.find('[data-confirm]').prop('disabled', !pinValid());
  }
  function pinNormalize(a) {
    return { house: a.house_number || '', street: a.road || a.pedestrian || a.residential || '', suburb: a.suburb || a.quarter || a.neighbourhood || '', city: a.city || a.town || a.village || a.municipality || '', province: (a.state || a.province || '').replace(/ Province$/i, '') };
  }
  function pinReverse(point, version) {
    var state = mapState;
    if (state.xhr) state.xhr.abort();
    state.xhr = $.ajax({ url: 'https://nominatim.openstreetmap.org/reverse', data: { format: 'json', addressdetails: 1, zoom: 18, lat: point.lat, lon: point.lng }, dataType: 'json', global: false }).done(function (result) {
      if (!$pin[0].open || mapState !== state || version !== state.version) return;
      if (!result.address) { pinLookupFailed(state, version); return; }
      pinPreview(pinNormalize(result.address));
      $pin.find('[data-status]').text('Address found. Review and correct the suggested details, then use this address.');
    }).fail(function (xhr, textStatus) {
      if (textStatus !== 'abort') pinLookupFailed(state, version);
    });
  }
  function pinLookupFailed(state, version) {
    if (!$pin[0].open || mapState !== state || version !== state.version) return;
    pinPreview({ house: '', street: '', suburb: '', city: '', province: '' });
    $pin.find('[data-status]').text('Could not find a full address for this pin. Enter the details below, or cancel and enter them in the main form.');
  }
  function pinChoose(lat, lng, address) {
    var state = mapState, next = { lat: lat, lng: lng };
    if (!validPin(next)) return;
    state.chosen = next;
    $pin.find('[data-lat]').val(lat.toFixed(6));
    $pin.find('[data-lng]').val(lng.toFixed(6));
    $pin.find('[data-confirm]').prop('disabled', true);
    state.suggested = null;
    clearTimeout(state.timer);
    if (state.xhr) state.xhr.abort();
    var version = ++state.version;
    if (state.map) {
      if (!state.marker) {
        state.marker = window.L.marker([lat, lng], { draggable: true }).addTo(state.map);
        state.marker.on('dragend', function () { var p = state.marker.getLatLng(); pinChoose(p.lat, p.lng); });
      } else state.marker.setLatLng([lat, lng]);
    }
    if (address) { pinPreview(address); $pin.find('[data-status]').text('Review the suggested address before accepting.'); return; }
    $pin.find('[data-address-fields]').empty();
    $pin.find('[data-address-help]').text('Finding the address for this pin…');
    $pin.find('[data-status]').text('Finding address…');
    /* Nominatim allows one request per second */
    state.timer = setTimeout(function () { pinReverse(next, version); }, 1100);
  }
  function bindPin() {
    $app.on('click', '.site-pin-edit', openPinPicker);
    $app.on('click', '.site-pin-remove', function () { delete S.pin; renderPin(); scheduleSave(); });
    $pin.on('click', '[data-close]', function () { closeModal($pin); });
    $pin.on('close', function () {
      var state = mapState;
      if (!state) return;
      ++state.version;
      clearTimeout(state.timer);
      if (state.xhr) state.xhr.abort();
      if (state.map) state.map.remove();
      mapState = null;
      $app.find('.site-pin-edit').trigger('focus');
    });
    $pin.on('input', '[data-address-field]', function () {
      mapState.suggested[$(this).attr('data-address-field')] = $.trim(this.value);
      $pin.find('[data-confirm]').prop('disabled', !pinValid());
    });
    $pin.on('input', '[data-lat], [data-lng]', function () {
      var lat = $pin.find('[data-lat]')[0], lng = $pin.find('[data-lng]')[0], state = mapState;
      if (lat.value !== '' && lng.value !== '' && lat.validity.valid && lng.validity.valid) { pinChoose(Number(lat.value), Number(lng.value)); return; }
      state.chosen = null; state.suggested = null; ++state.version;
      clearTimeout(state.timer);
      if (state.xhr) state.xhr.abort();
      $pin.find('[data-confirm]').prop('disabled', true);
    });
    $pin.on('click', '[data-confirm]', function () {
      var state = mapState;
      if (!validPin(state.chosen) || !pinValid() || this.disabled) return;
      S.pin = { lat: state.chosen.lat, lng: state.chosen.lng, address: $.extend({}, state.suggested) };
      ['house', 'street', 'province', 'city', 'suburb'].forEach(function (name) { S.data[name] = state.suggested[name] || ''; setField(name, S.data[name]); });
      closeModal($pin);
      renderPin();
      changed();
    });
    $pin.on('click', '[data-gps]', function () {
      var state = mapState, $status = $pin.find('[data-status]');
      if (!navigator.geolocation) { $status.text('Location is unavailable. Choose a point on the map.'); return; }
      $status.text('Finding your current location…');
      navigator.geolocation.getCurrentPosition(function (p) {
        if (!$pin[0].open || mapState !== state) return;
        pinChoose(p.coords.latitude, p.coords.longitude);
        if (state.map) state.map.setView([state.chosen.lat, state.chosen.lng], 18);
        $status.text('Current location found (accuracy about ' + Math.round(p.coords.accuracy) + ' m). Finding its address…');
      }, function () {
        if ($pin[0].open) $status.text('Could not get your location. Allow location access or choose a point on the map instead.');
      }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
    });
  }

  /* Review document ---------------------------------------------------------- */
  function addressText() {
    var d = S.data;
    return [d.complex, [d.house, d.street].filter(Boolean).join(' '), d.suburb, d.city, d.province].filter(Boolean).join(', ');
  }
  function documentMarkup() {
    var v = function (x) { return esc(x || 'Not recorded'); }, observations = S.observations, draft = !S.issued, d = S.data;
    var section = function (title, body, cls) { return '<section class="psan-paper-section ' + (cls || '') + '"><h2>' + title + '</h2>' + body + '</section>'; };
    var rows = function (items) { return '<dl>' + items.map(function (r) { return '<div><dt>' + r[0] + '</dt><dd>' + v(r[1]) + '</dd></div>'; }).join('') + '</dl>'; };
    var header = '<header class="psan-paper-header"><img src="' + esc(cfg.logo) + '" alt="Plumbing Industry Registration Board"><div><h1>System Assessment Notice</h1><p>Understanding your plumbing assessment</p></div><div class="psan-paper-reference"><strong>' + v(cfg.id) + '</strong><span>Assessment: ' + v(S.reviewDate) + '</span><span>Issued: ' + v(S.issuedAt ? new Date(S.issuedAt).toLocaleDateString('en-ZA') : '') + '</span><span>' + (draft ? 'DRAFT · not issued' : 'Issued · original assessment') + '</span></div></header>';
    var sheet = function (body) { return '<article class="psan-paper ' + (draft ? 'is-draft' : '') + '">' + header + '<div class="psan-paper-body">' + body + '</div><footer><span>' + v(cfg.id) + '</span><span class="psan-paper-page"></span></footer></article>'; };
    var intro = section('About this report', '<p>Your plumber has recorded the conditions observed, why they may matter, and suggested next steps to help you make an informed decision.</p><p><strong>This PSAN is not a Certificate of Compliance (CoC) and does not certify compliance.</strong> Existing conditions may fall outside the agreed work or insurance cover. Ask your plumber to explain the priorities and any proposed costs before agreeing to further work.</p>', 'psan-paper-purpose');
    var details = '<div class="psan-paper-two">' + section('Property & assessment', rows([['Owner / customer', d.owner], ['Installation address', addressText()], ['Contact', [d.mobile, d.alternate].filter(Boolean).join(' / ')], ['Email', d.email], ['Assessment date', S.reviewDate]])) + section('Licensed plumber', rows([['Name', cfg.plumber], ['PIRB registration', cfg.registration]])) + '</div>';
    var counts = section('Assessment at a glance', '<div class="psan-paper-counts"><div><strong>' + observations.length + '</strong><span>Total observations</span></div>' + SEVERITIES.map(function (r) { return '<div class="severity-' + r + '">' + categoryIcon(r) + '<strong>' + observations.filter(function (o) { return o.risk === r; }).length + '</strong><span>' + esc(RISK_LABELS[r]) + '</span></div>'; }).join('') + '</div><p class="psan-paper-risk-counts">Risk type: Safety ' + observations.filter(function (o) { return (o.riskTypes || []).indexOf('safety') >= 0; }).length + ' · System performance ' + observations.filter(function (o) { return (o.riskTypes || []).indexOf('system') >= 0; }).length + ' <small>(An observation may affect both.)</small></p>');
    var overview = section('Assessment overview', '<p class="psan-paper-overview">' + v(S.overview || 'The assessment overview has not yet been generated.') + '</p>');
    var next = section('What happens next?', '<p>Ask your plumber which observations need attention first and request a quotation if you would like to proceed. You choose whether to proceed with quoted work. Follow-up and rectification can be recorded when this PSAN is linked to a COC. The original assessment stays unchanged. Once the relevant work is completed and found compliant, your plumber can issue a CoC for that work.</p>');
    var declaration = section('Licensed plumber’s declaration', '<p>I, <strong>' + v(cfg.plumber) + '</strong>, Licensed registration number <strong>' + v(cfg.registration) + '</strong>, confirm that I have inspected and assessed the plumbing system identified on this document to the best of my knowledge and ability.</p><p>I acknowledge this document is a PIRB System Assessment Notice (PSAN) and is not a Certificate of Compliance (CoC) and does not certify compliance.</p><p>I have completed this system assessment in accordance with my professional judgement and the applicable legislation, regulations, standards and local by-laws relevant to the plumbing system assessed.</p><small>' + (draft ? 'Draft declaration · confirmation required before issue.' : 'Declaration confirmed on issue.') + '</small>', 'psan-paper-declaration');
    var scope = section('Please keep in mind', '<p>This assessment covers visible, accessible plumbing at the time of assessment. Concealed or inaccessible components were not inspected. Conditions can change. This notice does not replace a warranty, guarantee or manufacturer’s instructions. For help checking a plumber’s registration or understanding this report, visit <strong>www.pirb.co.za</strong> or contact PIRB. Verification does not commit you to accepting a quotation.</p>', 'psan-paper-scope');
    var legend = section('Understanding the observations', '<div class="psan-paper-legend">' + [['critical', 'Immediate attention: a serious condition that may pose an immediate risk.'], ['high', 'Prompt attention: arrange assessment and action as soon as reasonably possible.'], ['medium', 'Plan attention: address to help prevent deterioration or future problems.'], ['low', 'Routine attention: consider during planned maintenance.']].map(function (r) { return '<div class="severity-' + r[0] + '">' + categoryIcon(r[0]) + '<strong>' + esc(RISK_LABELS[r[0]]) + '</strong><span>' + r[1] + '</span></div>'; }).join('') + '</div>');
    var cards = SEVERITIES.reduce(function (all, r) {
      return all.concat(observations.filter(function (o) { return o.risk === r; }).map(function (o) {
        var photos = observationPhotos(o);
        return '<section class="psan-paper-finding severity-' + r + '"><header>' + categoryIcon(r) + '<h2>' + esc(RISK_LABELS[r]) + ' · ' + v(o.issueArea || o.title) + '</h2></header><p class="psan-paper-meta"><strong>Installation:</strong> ' + v((o.codes || []).map(installationName).filter(Boolean).join(', ')) + ' &nbsp; <strong>Risk type:</strong> ' + v((o.riskTypes || []).map(function (t) { return t === 'safety' ? 'Safety' : 'System performance'; }).join(' / ')) + '</p>' +
          [['Attention', o.attention || ATTENTION[o.risk]], ['What was observed', o.assessmentItem || o.description || o.title], ['Why this matters', o.why], ['Recommended next steps', o.action], ['Additional notes', o.comments], ['Technical reference', o.reference]].filter(function (row) { return row[1] || row[0] === 'What was observed'; }).map(function (row) { return '<div class="psan-paper-finding-row"><h3>' + row[0] + '</h3><p>' + v(row[1]) + '</p></div>'; }).join('') +
          (photos.length ? '<div class="psan-paper-photos">' + photos.map(function (p) { return '<figure><img src="' + esc(photoUrl(p)) + '" alt="' + esc(p.name) + '"><figcaption>' + esc(p.name) + '</figcaption></figure>'; }).join('') + '</div>' : '<p class="psan-paper-no-photo">No supporting photos recorded.</p>') + '</section>';
      }));
    }, []);
    return sheet(intro + details + counts + overview + next + declaration + scope) + sheet('<h2 class="psan-paper-observations-title">Observed conditions &amp; recommended next steps</h2>' + legend + '<div class="psan-paper-findings">' + (cards.join('') || '<p>No observations recorded.</p>') + '</div>');
  }
  var reviewObserver = null;
  function openReview() {
    var $pages = $review.find('.psan-paper-pages'), token = {};
    openReview.token = token;
    $review.find('[data-review-state]').text(S.issued ? 'Issued assessment · locked' : 'Draft preview · not issued');
    $pages.css('zoom', '').html(documentMarkup());
    showModal($review);
    Promise.all($pages.find('img').toArray().map(function (image) {
      return image.decode().catch(function () { $(image).replaceWith(document.createTextNode('Photo unavailable')); });
    })).then(function () {
      if (!$review[0].open || openReview.token !== token) return;
      /* Move whole findings onto continuation sheets; never shrink photos or clip text. */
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

  /* Issue: one-time code by SMS, the same shared endpoints the COC log uses --- */
  function openIssueVerification() {
    var masked = cfg.mobileMasked || '', busy = false;
    function choose() {
      openDialog('Verify and issue PSAN', '<div class="issue-lock-warning"><strong>This document will be locked</strong><p>' + LOCK_WARNING + '</p></div>' +
        (masked ? '<p>We will send a one-time code by SMS to your registered mobile number <strong>' + esc(masked) + '</strong>.</p>' : '<p role="alert">No registered mobile number was found on your profile. Update your profile, then try again.</p>') +
        '<p role="alert" data-otp-error></p><button type="button" class="ds-button" data-otp-send' + (masked ? '' : ' disabled') + '>Send code</button>');
      $dialog.find('[data-otp-send]').on('click', function () { sendCode(false); });
    }
    function sendCode(resend) {
      if (busy) return;
      busy = true;
      $dialog.find('[data-otp-error]').text('');
      /* The PSAN is saved first, so what is issued is exactly what is on screen */
      clearTimeout(saveTimer);
      saveNow().then(function (saved) {
        if (!saved) throw new Error('The PSAN could not be saved, so it cannot be issued yet. Try again.');
        return new Promise(function (resolve, reject) {
          $.ajax({ url: cfg.urls.otp, method: 'POST', dataType: 'text', global: false }).done(resolve).fail(function () { reject(new Error('The code could not be sent. Try again.')); });
        });
      }).then(function (sample) {
        busy = false;
        enter($.trim(sample), resend);
      }).catch(function (error) {
        busy = false;
        $dialog.find('[data-otp-error]').text(error.message || 'The code could not be sent. Try again.');
      });
    }
    function enter(sample, resend) {
      openDialog('Verify and issue PSAN', '<p>Enter the code to issue this PSAN and lock the document.</p><p role="status">' + (resend ? 'A new code was sent' : 'A code was sent') + ' by SMS to ' + esc(masked) + '.</p>' +
        (/^\d+$/.test(sample) ? '<p class="issue-otp-demo">Test mode - code: <strong>' + esc(sample) + '</strong></p>' : '') +
        '<label class="issue-otp-code">One-time code<input type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="5" pattern="[0-9]{5}" data-otp-code></label><p role="alert" data-otp-error></p>' +
        '<div class="issue-otp-actions"><button type="button" class="ds-button outline" data-otp-resend>Resend code</button><button type="button" class="ds-button" data-otp-verify disabled>Verify &amp; issue PSAN</button></div>');
      var $code = $dialog.find('[data-otp-code]'), $verify = $dialog.find('[data-otp-verify]'), $error = $dialog.find('[data-otp-error]');
      var codeOk = function () { return /^\d{5}$/.test($code.val()); };
      $code.on('input', function () { $verify.prop('disabled', !codeOk()); $error.text(''); });
      $dialog.find('[data-otp-resend]').on('click', function () { sendCode(true); });
      $verify.on('click', function () {
        if (busy) return;
        busy = true;
        $verify.prop('disabled', true);
        request(cfg.urls.issue, { data: { code: $code.val() } }).then(function (res) {
          busy = false;
          if (!res.status) { $error.text(res.message || 'The PSAN could not be issued.'); $verify.prop('disabled', !codeOk()); return; }
          S.issued = true;
          S.issuedAt = res.issued_at;
          closeModal($dialog);
          renderAll();
          toast(cfg.id + ' issued. It is now read-only.');
          window.scrollTo(0, 0);
        });
      });
      $code.trigger('focus');
    }
    choose();
  }

  /* Read-only state after issue ------------------------------------------------ */
  function lockForm() {
    $app.addClass('psan-locked');
    $app.find('.coc-state').text('Issued · locked');
    $('#psanStatus').text('Issued · locked');
    $form.find('input, select, textarea').prop('disabled', true);
    $gallery.find('.job-photo-library input, #job_gallery_input, #job_camera_input').prop('disabled', true);
    $gallery.find('.job-photo-heading .job-photo-capture .ds-button').not('.job-photo-toggle').prop('hidden', true);
    $gallery.find('.job-photo-open, .gallery-photo-edit, .job-photo-delete').prop('disabled', true);
    $assessment.find('[data-add-issue], [data-generate-overview], [data-remove-observation], [data-detach-photo], [data-finding-photos]').prop('hidden', true);
    $actions.find('[data-add-issue], #issue-standalone-psan').prop('hidden', true);
  }

  /* Completion tracking --------------------------------------------------------- */
  function fieldsOf() { return $form.find('input, select, textarea').toArray(); }
  function isMissing(input) {
    return input.willValidate && (!input.validity.valid || (input.required && ['checkbox', 'radio'].indexOf(input.type) < 0 && !input.value.trim()));
  }
  function missingSteps() {
    var items = [], add = function (target) { if (target && items.indexOf(target) < 0) items.push(target); };
    fieldsOf().forEach(function (input) { if (input.id !== 'psan-overview-acknowledged' && isMissing(input)) add(input); });
    if (!S.observations.length) add($actions.find('[data-add-issue]')[0]);
    else if (!S.overview || S.overviewRevision !== fingerprint()) add($assessment.find('[data-generate-overview]')[0]);
    else if (!overviewAcknowledged()) add(document.getElementById('psan-overview-acknowledged'));
    if (!$confirmed.prop('checked')) add($confirmed[0]);
    return items.sort(function (a, b) { return a === b ? 0 : (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1); });
  }
  function refreshReadiness() {
    if (S.issued) {
      $actions.find('.coc-log-requirements').text('This PSAN has been issued and is read-only.');
      $next.prop('hidden', true);
      $issue.prop('disabled', true);
      return;
    }
    var missing = fieldsOf().filter(isMissing).length, requirements = [];
    clearStaleAcknowledgement();
    if (missing) requirements.push('Complete the required fields (' + missing + ' remaining).');
    if (!S.observations.length) requirements.push('Add at least one assessment observation.');
    if (S.observations.length) {
      if (!S.overview) requirements.push('Generate the assessment overview.');
      else if (S.overviewRevision !== fingerprint()) requirements.push('Update the assessment overview.');
      if (!overviewAcknowledged()) requirements.push('Read and acknowledge the assessment overview.');
    }
    if (!$confirmed.prop('checked')) requirements.push('Review the PSAN and confirm the declaration.');
    $issue.prop('disabled', requirements.length > 0);
    $actions.find('.coc-log-requirements').text(requirements.length ? requirements.join(' ') : 'Ready to issue. The PSAN will become read-only once issued.');
    var items = missingSteps();
    $next.prop('hidden', !requirements.length || !items.length);
    var $highlight = $form.find('.coc-missing-highlight');
    if ($highlight.length && !items.some(function (item) { return $highlight[0].contains(item); })) $highlight.removeClass('coc-missing-highlight');
    $form.find('.psan-document-details, .coc-owner-address, .simple-observed-block, .psan-overview-section, .psan-declaration-section').each(function () {
      var section = this, $section = $(section), isObserved = $section.is('.simple-observed-block');
      var $status = (isObserved ? $section.find('> .simple-issue-heading h3') : $section.find('.coc-flow-title').first()).find('.coc-section-status');
      if (!$status.length) return;
      var pending = items.some(function (item) { return section.contains(item) && !(isObserved && $(item).closest('.psan-overview-section').length); });
      $status.text(pending ? 'Incomplete' : 'Complete').toggleClass('is-incomplete', pending);
    });
  }
  function changed() { refreshReadiness(); scheduleSave(); }
  function renderAll() {
    renderGallery();
    renderAssessment();
    renderPin();
    refreshReadiness();
  }

  /* Province > City > Suburb, from the same area tables as the COC form --------- */
  var areaCache = {};
  function selectedAreaId($select) { return $select.find('option:selected').attr('data-id') || ''; }
  function fillOptions($select, placeholder, items, keep) {
    var wanted = keep === undefined ? $select.val() : keep;
    $select.empty().append(new Option(placeholder, ''));
    items.forEach(function (item) { $select.append($(new Option(item.name, item.name)).attr('data-id', item.id)); });
    if (wanted && !items.some(function (item) { return item.name === wanted; })) $select.append(new Option(wanted, wanted));
    $select.val(wanted || '');
  }
  function loadAreas(kind, parentId) {
    var key = kind + ':' + parentId;
    if (areaCache[key]) return Promise.resolve(areaCache[key]);
    var data = { status: ['1'] };
    data[kind === 'city' ? 'provinceid' : 'cityid'] = parentId;
    return request(cfg.urls[kind], { data: data }).then(function (res) {
      var items = (res.result || []).map(function (row) { return { id: row.id, name: row.name }; });
      if (items.length) areaCache[key] = items;
      return items;
    });
  }
  function refreshAreas() {
    var $province = $form.find('[name=province]'), $city = $form.find('[name=city]'), $suburb = $form.find('[name=suburb]'), provinceId = selectedAreaId($province);
    return (provinceId ? loadAreas('city', provinceId) : Promise.resolve(null)).then(function (cities) {
      if (cities && cities.length) fillOptions($city, 'Select City', cities);
      var cityId = selectedAreaId($city);
      return cityId ? loadAreas('suburb', cityId) : null;
    }).then(function (suburbs) {
      if (suburbs && suburbs.length) fillOptions($suburb, 'Select Suburb', suburbs);
      refreshReadiness();
    });
  }

  /* Page-level bindings ---------------------------------------------------------- */
  function bindPage() {
    $form.on('submit', function (event) { event.preventDefault(); });
    $form.on('input change', '[data-psan-customer]', function () { S.data[this.name] = this.value; changed(); });
    $form.on('change', '[name=province]', function () {
      S.data.city = ''; S.data.suburb = '';
      fillOptions($form.find('[name=city]'), 'Select City', [], '');
      fillOptions($form.find('[name=suburb]'), 'Select Suburb', [], '');
      refreshAreas();
      changed();
    });
    $form.on('change', '[name=city]', function () {
      S.data.suburb = '';
      fillOptions($form.find('[name=suburb]'), 'Select Suburb', [], '');
      refreshAreas();
      changed();
    });
    $('#psan-review-date').on('input', function () { S.reviewDate = this.value; refreshStaleUi(); changed(); });
    $('#psan-general-comments').on('input', function () { S.comments = this.value; refreshStaleUi(); changed(); });
    $confirmed.on('change', function () { S.declarationConfirmed = this.checked; changed(); });
    $app.on('click', '.psan-footer-review', openReview);
    $review.on('click', '[data-close-psan]', function () { closeModal($review); });
    $next.on('click', function () {
      var target = missingSteps()[0];
      if (!target) return;
      $form.find('.coc-missing-highlight').removeClass('coc-missing-highlight');
      var $region = $(target).closest('label');
      ($region.length ? $region : $(target)).addClass('coc-missing-highlight');
      target.scrollIntoView({ block: 'center', behavior: 'auto' });
      target.focus({ preventScroll: true });
      if ($(target).is('input, select, textarea') && !target.validity.valid) target.reportValidity();
    });
    $issue.on('click', function () {
      if (this.disabled) return;
      if (!$form[0].reportValidity()) return;
      if (!$confirmed.prop('checked')) { toast('Review the PSAN and confirm the declaration before issuing.'); $confirmed.trigger('focus'); return; }
      openIssueVerification();
    });
    /* Leaving the page: send the latest draft (photos still uploading cannot be sent, the next visit shows what was saved) */
    $(window).on('pagehide', function () {
      clearTimeout(saveTimer);
      if (S.issued || S.images.some(function (p) { return p.blob && !p.file; })) return;
      if (navigator.sendBeacon) navigator.sendBeacon(cfg.urls.save, new Blob([JSON.stringify(serialize())], { type: 'application/json' }));
    });
  }

  /* Start --------------------------------------------------------------------------- */
  /* Prepare derived values for a first load. */
  S.images = S.images || [];
  S.observations = S.observations || [];
  if (!S.overviewRevision) S.overviewRevision = fingerprint();
  if (S.overviewAcknowledged && !S.overviewAcknowledgedRevision) S.overviewAcknowledgedRevision = ackKey();
  Object.keys(S.data).forEach(function (name) { setField(name, S.data[name]); });
  bindPage();
  bindGallery();
  bindPicker();
  bindEditor();
  bindAssessment();
  bindBatch();
  bindPin();
  renderAll();
  refreshAreas();
});
