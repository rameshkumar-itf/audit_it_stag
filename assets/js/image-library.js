
	/** image library 01-10-2026 */
	function getImageLibrary(callback) {

		var formData = new FormData();

		formData.append('reference_type', imageLibraryReferenceType);
		formData.append('reference_id', imageLibraryReferenceId);

		ajax(
			baseurl() + 'auditor/auditstatement/index/getImageLibrary',
			formData,
			function (response) {

				if (typeof response !== 'object') {
					response = $.parseJSON(response);
				}

				if (response.status) {

					renderImageLibrary(response.images || []);
					if (typeof callback === 'function') {
						callback();
					}

				} else {

					alert(
						response.message || 'Unable to load image library.'
					);

				}
			},
			{
				contenttype: 1,
				processdata: 1
			}
		);
	}

	function renderImageLibrary(images) {

		var $grid = $('#imageLibraryGrid');

		$grid.find('.image-library-popup-image').remove();

		$('.image-library-count').text(
			images.length + (images.length == 1 ? ' Image' : ' Images')
		);

		if (images.length === 0) {
			$('.image-library-empty').removeClass('d-none');
			return;
		}

		$('.image-library-empty').addClass('d-none');

		$.each(images, function(index, image) {

			var imageUrl = baseurl() + image.file_path + '?v=' + Date.now();

			var html = `
				<div class="image-library-popup-image"
					data-image-id="${image.id}">

					<div class="image-library-popup-thumbnail">

						<img src="${imageUrl}"
							alt="${escapeHtml(image.original_name || image.file_name)}">

						<button type="button"
								class="image-library-view"
								data-id="${image.id}"
								title="View / Edit">

							<i class="fa fa-eye"></i>

						</button>

					</div>

				</div>
			`;

			$grid.append(html);
		});
	}

	function escapeHtml(value) {

		return $('<div>')
			.text(value || '')
			.html();
	}

	$(document).on('click','#addImageLibrary, #addImageLibraryCard',function () {

			$('#imageLibraryFile').trigger('click');

		}
	);

	function saveImageLibraryRecord(file) {

		var formData = new FormData();

		formData.append('reference_type', imageLibraryReferenceType);
		formData.append('reference_id', imageLibraryReferenceId);
		formData.append('file_name', file);

		ajax(
			baseurl() + 'auditor/auditstatement/index/saveImageLibrary',
			formData,
			function (response) {
				console.log(response);
				if (typeof response !== 'object') {
					response = $.parseJSON(response);
				}

				if(response.status) {

					getImageLibrary();

				} else {

					alert(
						response.message || 'Unable to save image.'
					);
				}
			},
			{
				contenttype: 1,
				processdata: 1
			}
		);
	}

	imagelibraryfileupload(
		['#imageLibraryFile', './assets/uploads/image_library/', ['jpg', 'jpeg', 'png', 'webp']],
		[],
		'',
		function (file) {
			console.log('Uploaded file:', file);
			saveImageLibraryRecord(file);
		}
	);

	$(document).on('click', '.image-library-popup-image', function(e) {

		if ($(e.target).closest('.image-library-popup-action').length) {
			return;
		}

		$('.image-library-popup-image').removeClass('selected');

		$(this).addClass('selected');

		selectedImageLibraryId = $(this).data('image-id');

	});

	$(document).on('click', '.image-library-popup-select', function() {

		if (!selectedImageLibraryId) {
			alert('Please select an image.');
			return;
		}

		selectImageLibrary(selectedImageLibraryId);

		var modalElement = document.getElementById('imageLibraryModal');
		var modal = bootstrap.Modal.getInstance(modalElement);

		if (modal) {
			modal.hide();
		}

		selectedImageLibraryId = '';
	});

	var currentImageLibraryId = '';

	$(document).on('click', '.image-library-view', function(e) {

		e.preventDefault();
		e.stopPropagation();

		var imageId = $(this).data('id');

		var imageUrl = $(this)
			.closest('.image-library-popup-image')
			.find('img')
			.attr('src');

		if (!imageId || !imageUrl) {
			alert('Image not found.');
			return;
		}

		openImageLibraryEditor(imageId, imageUrl);
	});

	$(document).on('click', '.image-library-selected-view', function(e) {

		e.preventDefault();
		e.stopPropagation();

		var imageId = $(this).data('id');

		var imageUrl = $(this)
			.closest('.image-library-selected-image-wrapper')
			.find('img')
			.attr('src');

		

		openImageLibraryEditor(imageId, imageUrl,isViewMode ? 'view' : '');
	});


	$(document).on('click', '.image-library-selected-viewmode', function(e) {

		e.preventDefault();
		e.stopPropagation();

		var imageId = $(this).data('id');

		var imageUrl = $(this)
			.closest('.image-library-selected-image-wrapper')
			.find('img')
			.attr('src');

		

		openImageLibraryEditor(imageId, imageUrl,'view');
	});


	function selectImageLibrary(imageId) {

		var $image = $(
			'.image-library-popup-image[data-image-id="' +
			imageId +
			'"]'
		);

		if (!$image.length) {
			alert('Selected image not found.');
			return;
		}

		var imageUrl = $image.find('img').attr('src');

		if (!imageUrl) {
			alert('Image URL not found.');
			return;
		}

		var imageName =
			$image.find('img').attr('alt') ||
			'Installation Image';

		/* Finding-specific image */

		if (currentFindingImageId) {

			var $preview = $(
				'.finding-image-preview[data-finding-id="' +
				currentFindingImageId +
				'"]'
			);

			if (!$preview.length) {
				alert('Finding image area not found.');
				return;
			}

			var html = `
				<div
					class="image-library-selected-image"
					data-image-library-id="${imageId}"
					data-finding-id="${currentFindingImageId}">

					<input
						type="hidden"
						name="finding_image_library_ids[${currentFindingImageId}][]"
						value="${imageId}">

					<div class="image-library-selected-image-wrapper">

						<img
							src="${imageUrl}"
							alt="${escapeHtml(imageName)}">

						<button
							type="button"
							class="image-library-selected-view"
							data-id="${imageId}"
							title="View / Edit">

							<i class="fa fa-eye"></i>

						</button>

					</div>

				</div>
			`;

			$preview.append(html);

			return;
		}

		/* Existing Installation Images */

		var html = `
			<div
				class="image-library-selected-image"
				data-image-library-id="${imageId}">

				<input
					type="hidden"
					name="installation_image_library_ids[]"
					value="${imageId}">

				<div class="image-library-selected-image-wrapper">

					<img
						src="${imageUrl}"
						alt="${escapeHtml(imageName)}">

					<button
						type="button"
						class="image-library-selected-view"
						data-id="${imageId}"
						title="View / Edit">

						<i class="fa fa-eye"></i>

					</button>

				</div>

			</div>
		`;

		$('#preview-template').append(html);
	}
	
	function openImageLibraryEditor(imageId, imageUrl, mode = '') {

		if (!imageId || !imageUrl) {
			alert('Image not found.');
			return;
		}

		var isReadOnly = mode === 'view';

		currentImageLibraryId = imageId;
		currentImageLibraryUrl = imageUrl;

		var $modal = $('#imageLibraryEditorModal');

		$modal.find('.image-library-editor-tools, #imageEditorSave')
			.toggle(!isReadOnly);

		$('#imageLibraryEditorTitle').text(
			isReadOnly ? 'View Image' : 'Edit, Crop or Remove your image'
		);

		var image = new Image();

		image.onload = function() {

			imageEditorCanvas = document.getElementById(
				'imageLibraryEditorCanvas'
			);

			imageEditorContext = imageEditorCanvas.getContext('2d');

			imageEditorCanvas.width = image.naturalWidth;
			imageEditorCanvas.height = image.naturalHeight;

			imageEditorContext.clearRect(
				0,
				0,
				imageEditorCanvas.width,
				imageEditorCanvas.height
			);

			imageEditorContext.drawImage(image, 0, 0);

			imageEditorUndoStack = [];
			imageEditorRedoStack = [];

			saveImageEditorState();

			imageEditorDrawEnabled = false;

			$('#imageEditorDraw').removeClass('active');

			var modal = bootstrap.Modal.getOrCreateInstance(
				document.getElementById('imageLibraryEditorModal')
			);

			modal.show();
		};

		image.onerror = function() {
			alert('Unable to load image.');
		};

		image.src = imageUrl;
	}

	var imageEditorCanvas = null;
	var imageEditorContext = null;

	var imageEditorDrawing = false;
	var imageEditorDrawEnabled = false;

	var imageEditorUndoStack = [];
	var imageEditorRedoStack = [];

	var imageEditorLastX = 0;
	var imageEditorLastY = 0;

	$(document).on('click', '#imageEditorDelete', function() {

		if (!currentImageLibraryId) {
			return;
		}

		if (!confirm('Are you sure you want to remove this image?')) {
			return;
		}

		removeImageLibrary(currentImageLibraryId);

		var modal = bootstrap.Modal.getInstance(
			document.getElementById('imageLibraryEditorModal')
		);

		if (modal) {
			modal.hide();
		}

		currentImageLibraryId = '';
	});

	function saveImageEditorState() {

		if (!imageEditorCanvas) {
			return;
		}

		imageEditorUndoStack.push(
			imageEditorContext.getImageData(
				0,
				0,
				imageEditorCanvas.width,
				imageEditorCanvas.height
			)
		);

		imageEditorRedoStack = [];

		if (imageEditorUndoStack.length > 20) {
			imageEditorUndoStack.shift();
		}
	}

	$(document).on('click', '#imageEditorDraw', function() {

		imageEditorDrawEnabled = !imageEditorDrawEnabled;

		$(this).toggleClass(
			'active',
			imageEditorDrawEnabled
		);

	});

	$(document).on('mousedown', '#imageLibraryEditorCanvas', function(e) {

		if (!imageEditorDrawEnabled) {
			return;
		}

		imageEditorDrawing = true;

		var position = getCanvasPosition(e);

		imageEditorLastX = position.x;
		imageEditorLastY = position.y;

		saveImageEditorState();
	});

	$(document).on('mousemove', '#imageLibraryEditorCanvas', function(e) {

		if (!imageEditorDrawing || !imageEditorDrawEnabled) {
			return;
		}

		var position = getCanvasPosition(e);

		imageEditorContext.beginPath();

		imageEditorContext.moveTo(
			imageEditorLastX,
			imageEditorLastY
		);

		imageEditorContext.lineTo(
			position.x,
			position.y
		);

		imageEditorContext.strokeStyle = '#ff0000';
		imageEditorContext.lineWidth = 5;
		imageEditorContext.lineCap = 'round';

		imageEditorContext.stroke();

		imageEditorLastX = position.x;
		imageEditorLastY = position.y;
	});

	$(document).on('mouseup mouseleave', '#imageLibraryEditorCanvas', function() {

		imageEditorDrawing = false;

	});

	function getCanvasPosition(e) {

		var rect = imageEditorCanvas.getBoundingClientRect();

		var scaleX = imageEditorCanvas.width / rect.width;
		var scaleY = imageEditorCanvas.height / rect.height;

		return {
			x: (e.clientX - rect.left) * scaleX,
			y: (e.clientY - rect.top) * scaleY
		};
	}

	//undo
	$(document).on('click', '#imageEditorUndo', function() {

		if (imageEditorUndoStack.length <= 1) {
			return;
		}

		var currentState = imageEditorUndoStack.pop();

		imageEditorRedoStack.push(currentState);

		var previousState =
			imageEditorUndoStack[
				imageEditorUndoStack.length - 1
			];

		imageEditorContext.putImageData(
			previousState,
			0,
			0
		);

	});

	//Redo

	$(document).on('click', '#imageEditorRedo', function() {

		if (!imageEditorRedoStack.length) {
			return;
		}

		var redoState = imageEditorRedoStack.pop();

		imageEditorContext.putImageData(
			redoState,
			0,
			0
		);

		imageEditorUndoStack.push(redoState);

	});

	//crop
	var imageEditorCropper = null;

	$(document).on('click', '#imageEditorCrop', function () {

		if (imageEditorCropper) {
			applyImageEditorCrop();
			return;
		}

		if (!currentImageLibraryUrl) {
			return;
		}

		startImageEditorCrop();
	});

	function startImageEditorCrop() {

		var $wrapper = $('.image-library-editor-image-wrapper');

		$wrapper.html(
			'<img id="imageLibraryCropImage" src="' +
			currentImageLibraryUrl +
			'" alt="Crop Image">'
		);

		var cropImage = document.getElementById('imageLibraryCropImage');

		imageEditorCropper = new Cropper(cropImage, {
			viewMode: 1,
			dragMode: 'crop',
			autoCropArea: 0.8,
			responsive: true,
			background: false
		});

		$('#imageEditorCrop')
			.addClass('active')
			.find('span')
			.text('Apply Crop');
	}

	$(document).on('click', '#imageEditorCrop.active', function () {

		applyImageEditorCrop();

	});


	function applyImageEditorCrop() {

		if (!imageEditorCropper) {
			return;
		}

		var croppedCanvas = imageEditorCropper.getCroppedCanvas();

		if (!croppedCanvas) {
			return;
		}

		var imageWrapper = $('.image-library-editor-image-wrapper');

		imageEditorCropper.destroy();
		imageEditorCropper = null;

		imageWrapper.html(
			'<canvas id="imageLibraryEditorCanvas"></canvas>'
		);

		imageEditorCanvas = document.getElementById(
			'imageLibraryEditorCanvas'
		);

		imageEditorContext = imageEditorCanvas.getContext('2d');

		imageEditorCanvas.width = croppedCanvas.width;
		imageEditorCanvas.height = croppedCanvas.height;

		imageEditorContext.drawImage(
			croppedCanvas,
			0,
			0
		);

		$('#imageEditorCrop')
			.removeClass('active')
			.find('span')
			.text('Crop');

		saveImageEditorState();
	}

	//save
	$(document).on('click', '#imageEditorSave', function () {

		if (!imageEditorCanvas) {
			alert('Image is not available.');
			return;
		}

		saveEditedImageLibrary();
	});

	function saveEditedImageLibrary() {

		if (!currentImageLibraryId) {
			alert('Image ID is missing.');
			return;
		}

		imageEditorCanvas.toBlob(function (blob) {

			if (!blob) {
				alert('Unable to process image.');
				return;
			}

			var formData = new FormData();

			formData.append('id', currentImageLibraryId);
			formData.append('image', blob, 'edited_image.png');

			ajax(
				baseurl() + 'auditor/auditstatement/index/updateImageLibrary',
				formData,
				function (response) {

					if (typeof response !== 'object') {
						response = $.parseJSON(response);
					}

				if (response.status) {

						var imageId = currentImageLibraryId;

						var newImageUrl =
							currentImageLibraryUrl.split('?')[0] +
							'?v=' +
							Date.now();

						$('.image-library-selected-image[data-image-library-id="' + imageId + '"]')
							.find('img')
							.attr('src', newImageUrl);

						var modal = bootstrap.Modal.getInstance(
							document.getElementById('imageLibraryEditorModal')
						);

						if (modal) {
							modal.hide();
						}

						currentImageLibraryId = '';
						currentImageLibraryUrl = '';
						currentImageLibraryMimeType = '';

						getImageLibrary();

					} else {

						alert(
							response.message ||
							'Unable to save image.'
						);
					}
				},
				{
					contenttype: 1,
					processdata: 1
				}
			);

		}, 'image/png');
	}

	$(document).on('click', '.remove-image', function () {

		var imageId = $(this).data('id');

		if (!confirm('Are you sure you want to remove this image?')) {
			return;
		}

		removeImageLibrary(imageId);
	});

	function removeImageLibrary(imageId) {

		var formData = new FormData();

		formData.append('id', imageId);

		ajax(
			baseurl() + 'auditor/auditstatement/index/removeImageLibrary',
			formData,
			function (response) {

				if (typeof response !== 'object') {
					response = $.parseJSON(response);
				}

				if (response.status) {

					getImageLibrary();

				} else {

					alert(
						response.message || 'Unable to remove image.'
					);

				}
			},
			{
				contenttype: 1,
				processdata: 1
			}
		);
	}
