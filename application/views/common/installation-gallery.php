<?php
/**
 * Installation photo gallery - shared by the COC log and the PSAN statement.
 * Renders the gallery section, the photo picker dialog and the photo editor dialog. The page's own script adds the behaviour.
 *
 * Load with: echo $this->load->view('common/installation-gallery', [...], true);
 *
 *   gallery_prefix 		required. Starts the dialog ids, e.g. coc -> coc_photo_picker, coc_photo_editor
 *   gallery_description 	text under the heading
 *   gallery_attach_label 	label of the bulk attach button; leave out for no button
 *   gallery_picker_title 	picker heading
 *   gallery_picker_help 	picker text above the photos
 *   gallery_picker_full 	true: picker also offers Take photo and a drop area. false: Add from gallery only
 */

$galleryPrefix 		= html_escape($gallery_prefix);
$galleryAttach 		= isset($gallery_attach_label) ? $gallery_attach_label : '';
$galleryPickerFull 	= !empty($gallery_picker_full);

$galleryCameraIcon 	= '<svg class="job-capture-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h4l2-3h4l2 3h4a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Z" /><circle cx="12" cy="12.5" r="4" /></svg>';
$galleryPhotoIcon 	= '<svg class="job-capture-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" /><circle cx="8" cy="8" r="1.5" /><path d="m3 17 5-5 4 4 4-6 5 7" /></svg>';
?>
<section class="ds-card coc-flow-card" id="job-photos">
    <div class="job-photo-heading">
        <div>
            <h2 class="coc-flow-title">Installation photo gallery <span class="job-photo-count">0</span></h2>
            <p><?php echo html_escape($gallery_description); ?></p>
        </div>
        <div class="job-photo-capture">
            <button type="button" class="ds-button job-photo-camera">
                <?php echo $galleryCameraIcon; ?>
                Take photo
            </button>
            <button type="button" class="ds-button outline job-photo-add">
                <?php echo $galleryPhotoIcon; ?>
                Add from gallery
            </button>
            <button type="button" class="ds-button outline job-photo-toggle" aria-expanded="false" aria-controls="job-photo-library">
                <span class="job-photo-toggle-text">View gallery</span>
                <span class="job-photo-chevron" aria-hidden="true"></span>
            </button>
        </div>
    </div>
    <input type="file" id="job_gallery_input" accept="image/jpeg,image/png,image/webp" multiple hidden>
    <input type="file" id="job_camera_input" accept="image/*" capture="environment" hidden>

    <div class="job-photo-library" id="job-photo-library" hidden>
        <div class="installation-photo-drop">
            <div class="job-photo-grid"></div>
            <div class="gallery-drop-guidance">
                <strong>Drag and Drop Installation Photos here</strong>
                <span>Or use Take photo / Add from gallery · JPG, PNG or WebP · up to 10 MB each</span>
                <span>Tap a photo to select · Tap Edit to draw, crop or rotate</span>
            </div>
        </div>
        <div class="job-photo-bulk">
            <span class="job-photo-selected-count">No photos selected</span>
            <?php if ($galleryAttach != '') { ?>
                <button type="button" class="ds-button outline job-photo-attach" disabled><?php echo html_escape($galleryAttach); ?></button>
            <?php } ?>
            <button type="button" class="ds-button outline job-photo-delete" disabled>Delete selected</button>
        </div>
    </div>

    <dialog class="job-photo-dialog" id="<?php echo $galleryPrefix; ?>_photo_picker" aria-labelledby="<?php echo $galleryPrefix; ?>_picker_title">
        <header class="job-dialog-header">
            <h2 id="<?php echo $galleryPrefix; ?>_picker_title"><?php echo html_escape($gallery_picker_title); ?></h2>
            <button type="button" class="ds-button outline job-picker-cancel">Cancel</button>
        </header>
        <div class="job-picker-body">
            <p><?php echo html_escape($gallery_picker_help); ?></p>
            <?php if ($galleryPickerFull) { ?>
                <div class="job-photo-capture">
                    <button type="button" class="ds-button job-picker-camera">
                        <?php echo $galleryCameraIcon; ?>
                        Take photo
                    </button>
                    <button type="button" class="ds-button outline job-picker-add">
                        <?php echo $galleryPhotoIcon; ?>
                        Add from gallery
                    </button>
                </div>
                <input type="file" id="<?php echo $galleryPrefix; ?>_picker_input" accept="image/jpeg,image/png,image/webp" multiple hidden>
                <input type="file" id="<?php echo $galleryPrefix; ?>_picker_camera" accept="image/*" capture="environment" hidden>
                <div class="installation-photo-drop">
                    <div class="job-picker-grid"></div>
                    <div class="gallery-drop-guidance">
                        <strong>Drag and Drop Installation Photos here</strong>
                        <span>Or use Take photo / Add from gallery · JPG, PNG or WebP · up to 10 MB each</span>
                        <span>Select photo(s) to attach to the required document or observation.</span>
                    </div>
                </div>
            <?php } else { ?>
                <button type="button" class="ds-button outline job-picker-add">Add from gallery</button>
                <div class="job-picker-grid"></div>
            <?php } ?>
        </div>
        <footer class="job-dialog-footer">
            <span class="job-picker-count">0 selected</span>
            <button type="button" class="ds-button job-picker-done">Use selected photos</button>
        </footer>
    </dialog>

    <dialog class="job-photo-dialog job-photo-editor" id="<?php echo $galleryPrefix; ?>_photo_editor" aria-labelledby="<?php echo $galleryPrefix; ?>_editor_title">
        <header class="job-dialog-header">
            <div>
                <h2 id="<?php echo $galleryPrefix; ?>_editor_title">Edit photo</h2>
                <p>Save an edited copy. The original and attached photos stay unchanged.</p>
            </div>
            <button type="button" class="ds-button outline editor-cancel">Cancel</button>
        </header>
        <div class="job-editor-body">
            <div class="job-editor-tools">
                <button type="button" class="ds-button outline" data-tool="draw" aria-pressed="true">Draw</button>
                <button type="button" class="ds-button outline" data-tool="crop" aria-pressed="false">Crop</button>
                <label>Colour <input type="color" id="<?php echo $galleryPrefix; ?>_editor_colour" value="#d62828"></label>
                <label>Pen size <input type="range" id="<?php echo $galleryPrefix; ?>_editor_size" min="2" max="24" value="6"></label>
                <button type="button" class="ds-button outline editor-undo">Undo</button>
                <button type="button" class="ds-button outline editor-redo">Redo</button>
                <button type="button" class="ds-button outline editor-rotate">Rotate</button>
                <button type="button" class="ds-button editor-apply-crop" hidden>Apply crop</button>
            </div>
            <div class="job-canvas-wrap">
                <canvas id="<?php echo $galleryPrefix; ?>_editor_canvas"></canvas>
                <div class="job-crop-selection" id="<?php echo $galleryPrefix; ?>_editor_crop" hidden></div>
            </div>
        </div>
        <footer class="job-dialog-footer">
            <span class="editor-status">Original photo · no changes yet</span>
            <button type="button" class="ds-button editor-save" disabled>Save as new photo</button>
        </footer>
    </dialog>
</section>
