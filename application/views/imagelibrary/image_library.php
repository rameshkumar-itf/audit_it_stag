<!-- Image Library popup -->

<div class="modal fade" id="imageLibraryModal" tabindex="-1" aria-labelledby="imageLibraryModalLabel" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered image-library-modal-dialog">

        <div class="modal-content image-library-modal">
            <!-- Header -->
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="imageLibraryModalLabel">
                        Image Library
                    </h5>
                    <p class="image-library-modal-subtitle mb-0">
                        Select an image to edit, crop or remove
                    </p>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>


            <!-- Body -->

            <div class="modal-body">

                <!-- Upload / Add Image -->

                <div class="image-library-popup-header">

                    <div>
                        <h6 class="image-library-popup-title">
                            Installation Images
                        </h6>

                        <span class="image-library-count">
                            0 Images
                        </span>
                    </div>

                    <button type="button" class="image-library-add-btn" id="addImageLibrary">
						<i class="fa fa-plus"></i>
						Add Image
					</button>

                </div>


                <!-- Image Grid -->
				<div class="image-library-grid" id="imageLibraryGrid">

					<div class="image-library-add-card" id="addImageLibraryCard">

						<div class="image-library-add-icon">
							<i class="fa fa-plus"></i>
						</div>

						<div class="image-library-add-text">
							Add Image
						</div>

						<div class="image-library-add-description">
							Upload installation image
						</div>

					</div>

				</div>


                <!-- Empty state -->

                <!-- <div class="image-library-empty d-none">

                    <div class="image-library-empty-icon">
                        <i class="fa fa-images"></i>
                    </div>

                    <h6>
                        No Images Available
                    </h6>

                    <p>
                        Add installation images to your library.
                    </p>

                </div> -->

				<input type="file" id="imageLibraryFile" class="d-none" accept="image/jpeg,image/jpg,image/png,image/webp">

            </div>


            <!-- Footer -->

            <div class="modal-footer gap-2">

                <button type="button" class="btn image-library-popup-cancel" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn image-library-popup-select">
                    Select Image
                </button>

            </div>

        </div>

    </div>
</div>

<div class="modal fade" id="imageLibraryEditorModal" tabindex="-1" aria-hidden="true"  data-mode="">

    <div class="modal-dialog modal-dialog-centered image-library-editor-dialog">

        <div class="modal-content image-library-editor-modal">

             <div class="modal-header">
                <div>
                    <h6 class="image-library-editor-title">
                        Edit, Crop or Remove your image
                    </h6>
                    
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>


            <div class="modal-body">

                <!-- <h6 class="image-library-editor-title">
                    Edit, Crop or Remove your image
                </h6> -->

                <div class="image-library-editor-image-wrapper">
                    <!-- <img id="imageLibraryEditorImage"
                         src=""
                         alt="Image"> -->
					<canvas id="imageLibraryEditorCanvas"></canvas>

                </div>

                <div class="image-library-editor-tools">

                    <button type="button" class="image-editor-tool" id="imageEditorDraw">
                        <i class="fa fa-pen"></i>
                        <span>Draw</span>
                    </button>

                    <button type="button" class="image-editor-tool" id="imageEditorUndo">
                        <i class="fa fa-rotate-left"></i>
                        <span>Undo</span>
                    </button>

                    <button type="button" class="image-editor-tool" id="imageEditorRedo">
                        <i class="fa fa-rotate-right"></i>
                        <span>Redo</span>
                    </button>

                    <button type="button" class="image-editor-tool" id="imageEditorCrop">
                        <i class="fa fa-crop"></i>
                        <span>Crop</span>
                    </button>

                    <button type="button" class="image-editor-tool image-editor-delete" id="imageEditorDelete">
                        <i class="fa fa-xmark"></i>
                        <span>Delete</span>
                    </button>

                </div>

                <button type="button" class="btn image-editor-save" id="imageEditorSave">
                    Save and Return
                </button>

            </div>

        </div>

    </div>

</div>