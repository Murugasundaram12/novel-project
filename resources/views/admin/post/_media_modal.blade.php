<!-- MEDIA / IMAGE MANAGER POPUP MODAL matching reference screenshot -->
<style>
    /* Prevent TinyMCE floating popover / sticky header / auxiliary containers from showing on top of the modal */
    body.media-modal-open .tox-tinymce-aux,
    body.media-modal-open .tox-pop,
    body.media-modal-open .tox-toolbar-over,
    body.media-modal-open .tox-tinymce--toolbar-sticky-on,
    body.media-modal-open .tox-tinymce--toolbar-sticky-on .tox-editor-header,
    body.media-modal-open .tox-editor-header,
    body.media-modal-open .tox-menu,
    body.media-modal-open .tox-dialog-wrap {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
        z-index: -9999 !important;
    }
</style>

<div id="media-manager-modal"
    onclick="if(event.target === this) closeMediaModal();"
    class="hidden"
    style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999999 !important; background-color: rgba(0, 0, 0, 0.65); align-items: center; justify-content: center; padding: 1rem; box-sizing: border-box;">
    <div class="relative w-full max-w-4xl rounded-lg bg-white shadow-2xl dark:bg-gray-800 overflow-hidden border border-gray-200 dark:border-gray-700 flex flex-col" style="max-height: 85vh;">
        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 px-5 py-3 bg-gray-50/50 dark:bg-gray-800">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                Images
            </h3>
            
            <div class="flex items-center gap-3">
                <!-- Search input -->
                <div class="relative">
                    <input type="text" id="media-modal-search" placeholder="Search"
                        oninput="filterMediaImages(this.value)"
                        class="h-8 w-44 md:w-56 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 text-xs text-gray-800 dark:text-white placeholder-gray-400 focus:border-[#0073b7] focus:outline-none focus:ring-1 focus:ring-[#0073b7]">
                </div>

                <!-- Close 'x' button -->
                <button type="button" onclick="closeMediaModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 cursor-pointer" title="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Modal Body: 2 Columns (Upload Box on Left, Image Grid on Right) -->
        <div class="p-4 md:p-5 flex flex-col md:flex-row gap-5 overflow-hidden flex-1" style="min-height: 380px;">
            <!-- Left Side: Upload Zone -->
            <div class="w-full md:w-64 shrink-0 flex flex-col">
                <div id="media-dropzone"
                    class="flex-1 flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg text-center bg-gray-50/60 dark:bg-gray-850 hover:bg-gray-100/60 transition cursor-pointer"
                    onclick="document.getElementById('media-modal-file-input').click()">
                    
                    <!-- Format badges -->
                    <div class="flex items-center gap-1.5 mb-4">
                        <span class="px-1.5 py-0.5 text-[10px] font-semibold text-gray-500 bg-gray-200 dark:bg-gray-700 rounded">JPG</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-semibold text-gray-500 bg-gray-200 dark:bg-gray-700 rounded">JPEG</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-semibold text-gray-500 bg-gray-200 dark:bg-gray-700 rounded">PNG</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-semibold text-gray-500 bg-gray-200 dark:bg-gray-700 rounded">GIF</span>
                    </div>

                    <!-- Cloud Upload Icon -->
                    <div class="w-12 h-12 rounded-full bg-gray-200/80 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-300 mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>

                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                        Drag and drop files here or
                    </p>

                    <button type="button"
                        class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 px-4 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 shadow-xs cursor-pointer">
                        Browse Files
                    </button>

                    <!-- Hidden file input -->
                    <input type="file" id="media-modal-file-input" multiple accept="image/jpeg,image/png,image/gif,image/webp" class="hidden" onchange="handleMediaUpload(this.files)">
                </div>

                <!-- Upload Progress / Status -->
                <div id="media-upload-status" class="mt-2 text-center text-xs text-blue-600 hidden font-medium">
                    Uploading...
                </div>
            </div>

            <!-- Right Side: Scrollable Images Grid -->
            <div class="flex-1 min-w-0 flex flex-col">
                <div id="media-images-grid"
                    class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2.5 overflow-y-auto pr-1"
                    style="max-height: 400px; min-height: 250px;">
                    <!-- Thumbnails rendered dynamically via JavaScript -->
                    <div class="col-span-full py-12 text-center text-xs text-gray-400" id="media-loading-placeholder">
                        Loading images...
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-end border-t border-gray-200 dark:border-gray-700 px-5 py-3 bg-gray-50/50 dark:bg-gray-800">
            <button type="button" onclick="closeMediaModal()"
                class="rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 px-4 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 shadow-xs cursor-pointer">
                Close
            </button>
        </div>
    </div>
</div>

<script>
    // Media Manager State
    let mediaManagerCurrentTarget = null; // { type: 'gallery_item_image' | 'main_image' | 'tinymce', itemIndex?: number, editorId?: string }
    let allMediaImages = [];

    // Open Modal
    function openMediaModal(targetConfig) {
        mediaManagerCurrentTarget = targetConfig;

        // Blur any focused TinyMCE editor or input
        if (document.activeElement && typeof document.activeElement.blur === 'function') {
            document.activeElement.blur();
        }

        // Add class to body to suppress TinyMCE floating popovers
        document.body.classList.add('media-modal-open');

        const modal = document.getElementById('media-manager-modal');
        if (modal) {
            // Append directly to document.body to break free from any stacking contexts
            if (modal.parentNode !== document.body) {
                document.body.appendChild(modal);
            }
            modal.style.display = 'flex';
            modal.classList.remove('hidden');
        }
        loadMediaImages();
    }

    // Close Modal
    function closeMediaModal() {
        const modal = document.getElementById('media-manager-modal');
        if (modal) {
            modal.style.display = 'none';
            modal.classList.add('hidden');
        }
        document.body.classList.remove('media-modal-open');
        mediaManagerCurrentTarget = null;
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' || e.key === 'Esc') {
            const modal = document.getElementById('media-manager-modal');
            if (modal && modal.style.display === 'flex') {
                closeMediaModal();
            }
        }
    });

    // Fetch Images from Backend
    function loadMediaImages(searchTerm = '') {
        const grid = document.getElementById('media-images-grid');
        const url = '{{ route("admin.media.index") }}' + (searchTerm ? '?search=' + encodeURIComponent(searchTerm) : '');

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && Array.isArray(data.images)) {
                allMediaImages = data.images;
                renderMediaImagesGrid(data.images);
            }
        })
        .catch(err => {
            if (grid) grid.innerHTML = '<div class="col-span-full py-8 text-center text-xs text-red-500">Failed to load images.</div>';
        });
    }

    // Filter Images by Search Input
    function filterMediaImages(query) {
        if (!query || !query.trim()) {
            renderMediaImagesGrid(allMediaImages);
            return;
        }
        const q = query.toLowerCase().trim();
        const filtered = allMediaImages.filter(img => (img.file_name || '').toLowerCase().includes(q));
        renderMediaImagesGrid(filtered);
    }

    // Render Grid Cards
    function renderMediaImagesGrid(images) {
        const grid = document.getElementById('media-images-grid');
        if (!grid) return;

        if (!images || images.length === 0) {
            grid.innerHTML = '<div class="col-span-full py-12 text-center text-xs text-gray-400">No images found. You can drag and drop or browse files to upload.</div>';
            return;
        }

        let html = '';
        images.forEach(img => {
            const safeName = (img.file_name || '').replace(/"/g, '&quot;');
            html += `
                <div class="media-image-card group relative flex flex-col rounded border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-[#0073b7] hover:shadow-md cursor-pointer transition overflow-hidden"
                    onclick='selectMediaImage(${JSON.stringify(img).replace(/'/g, "&#39;")})'
                    title="${safeName}">
                    <div class="w-full h-20 bg-gray-100 dark:bg-gray-900 flex items-center justify-center overflow-hidden">
                        <img src="${img.url}" alt="${safeName}" class="w-full h-full object-cover group-hover:scale-105 transition duration-150" loading="lazy">
                    </div>
                    <div class="p-1 text-[10px] text-gray-700 dark:text-gray-300 truncate text-center bg-gray-50 dark:bg-gray-850 border-t border-gray-100 dark:border-gray-700">
                        ${safeName}
                    </div>
                </div>
            `;
        });
        grid.innerHTML = html;
    }

    // Handle Upload (drag-and-drop or browse)
    function handleMediaUpload(files) {
        if (!files || files.length === 0) return;

        const statusEl = document.getElementById('media-upload-status');
        if (statusEl) {
            statusEl.textContent = 'Uploading ' + files.length + ' file(s)...';
            statusEl.classList.remove('hidden');
        }

        const formData = new FormData();
        Array.from(files).forEach(f => {
            formData.append('files[]', f);
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

        fetch('{{ route("admin.media.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (statusEl) statusEl.classList.add('hidden');
            if (data.success && Array.isArray(data.uploaded)) {
                // Prepend newly uploaded images to allMediaImages
                allMediaImages = [...data.uploaded, ...allMediaImages];
                renderMediaImagesGrid(allMediaImages);
            }
        })
        .catch(err => {
            if (statusEl) {
                statusEl.textContent = 'Upload failed.';
                setTimeout(() => statusEl.classList.add('hidden'), 3000);
            }
        });
    }

    // Drag and Drop Event Listeners for Dropzone
    document.addEventListener('DOMContentLoaded', function() {
        const dropzone = document.getElementById('media-dropzone');
        if (dropzone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('border-[#0073b7]', 'bg-blue-50/50');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('border-[#0073b7]', 'bg-blue-50/50');
                }, false);
            });

            dropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;
                handleMediaUpload(files);
            }, false);
        }
    });

    // Handle Selection of an Image
    function selectMediaImage(image) {
        if (!mediaManagerCurrentTarget) {
            closeMediaModal();
            return;
        }

        const target = mediaManagerCurrentTarget;

        // CASE 1: Gallery or Sorted List Item Image
        if ((target.type === 'gallery_item_image' || target.type === 'sorted_list_item_image') && target.itemElement) {
            const item = target.itemElement;
            const previewContainer = item.querySelector('.image-preview-container');
            const placeholder = item.querySelector('.image-empty-placeholder');
            const img = previewContainer ? previewContainer.querySelector('img') : null;
            const existingInput = item.querySelector('.gallery-existing-input, .list-existing-input');
            const isSortedList = target.type === 'sorted_list_item_image';

            if (img) img.src = image.url;
            if (previewContainer) previewContainer.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
            if (existingInput) existingInput.value = image.file_path || image.url;

            // Update or create hidden URL input
            const inputName = isSortedList ? 'list_image_urls[]' : 'gallery_image_urls[]';
            const inputClass = isSortedList ? 'list-url-input' : 'gallery-url-input';
            let hiddenUrlInput = item.querySelector('.' + inputClass);
            if (!hiddenUrlInput) {
                hiddenUrlInput = document.createElement('input');
                hiddenUrlInput.type = 'hidden';
                hiddenUrlInput.name = inputName;
                hiddenUrlInput.className = inputClass;
                item.appendChild(hiddenUrlInput);
            }
            hiddenUrlInput.value = image.file_path || image.url;
        }

        // CASE 1B: Generic Image Box (Used by Quiz Questions, Answers, Results)
        else if (target.boxElement) {
            const box = target.boxElement;
            const previewContainer = box.querySelector('.image-preview-container');
            const placeholder = box.querySelector('.image-empty-placeholder');
            const img = previewContainer ? previewContainer.querySelector('img') : null;
            const urlInput = box.querySelector('.image-url-input');
            const existingInput = box.querySelector('.image-existing-input');

            if (img) img.src = image.url;
            if (previewContainer) previewContainer.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
            if (urlInput) {
                urlInput.value = image.file_path || image.url;
            }
            if (existingInput) {
                existingInput.value = image.file_path || image.url;
            }
        }

        // CASE 2: Main Image in Sidebar
        else if (target.type === 'main_image') {
            const mainImgInput = document.querySelector('input[name="image_url"]');
            if (mainImgInput) {
                mainImgInput.value = image.url;
                mainImgInput.dispatchEvent(new Event('input'));
            }
            // Also directly update Alpine preview if present
            const sidebarCard = mainImgInput?.closest('[x-data]');
            if (sidebarCard && window.Alpine) {
                const alpineData = Alpine.$data(sidebarCard);
                if (alpineData) {
                    alpineData.previewUrl = image.url;
                    alpineData.imageUrlInput = image.url;
                }
            }
        }

        // CASE 3: TinyMCE Content Editor (from + Add Image)
        else if (target.type === 'tinymce' && target.editorId) {
            if (typeof tinymce !== 'undefined') {
                const editor = tinymce.get(target.editorId);
                if (editor) {
                    editor.insertContent(`<p><img src="${image.url}" alt="${image.file_name}" class="img-fluid" style="max-width:100%; height:auto;" /></p>`);
                }
            }
        }

        closeMediaModal();
    }
</script>

