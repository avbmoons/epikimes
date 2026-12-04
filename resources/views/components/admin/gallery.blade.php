@props(['item' => null, 'existingFiles' => [],])

<div class="input-box admin" name="gallery-box">
  <label for="" class="input-lable">{{ ___('Images') }}</label>

  <div class="admin-gallery">
    {{-- 1. Current touched images (show just editing) --}}
    @if ($item && $item->images->isNotEmpty())
        <div class="admin-gallery__subtitle">{{ ___('Attached images') }}:</div>
        <div class="admin-gallery__grid">
          @foreach ($item->images as $img)
              <div class="admin-gallery__card {{ $img->is_main ? 'admin-gallery__card--main' : '' }}">
                <img src="{{ asset('storage/catalog/' . $img->file_path) }}" alt="{{ $img->file_path }}" class="admin-gallery__thumb">
                <div class="admin-gallery__filename" title="{{ $img->file_path }}">
                  {{ $img->file_path }}
                </div>

                <div class="admin-gallery__controls">
                  <label for="">
                    <input type="radio" name="main_image" value="id_{{ $img->id }}" {{ $img->is_main ? 'checked' : '' }}/>
                    <span>{{ ___('Main') }}</span>
                  </label>
                  <label for="" class="admin-gallery__delete">
                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" />
                    <span>{{ ___('Unlink') }}</span>
                  </label>
                </div>
              </div>
          @endforeach
        </div>
    @endif

    {{-- 2. Loading new files form local disk --}}
    <div class="admin-gallery__upload-box" style="{{ (!$item || $item->images->isEmpty()) ? 'border-top: none; margin-top: 0; padding-top: 0;' : '' }}">
      <div class="input-box file-button" style="margin-bottom: 0; justify-content: flex-start; gap: 15px;">
        <label for="new_images" class="input-lable file-label" style="width: auto; padding: 0 20px; margin-left: 8px;">{{ ___('Selected files') }}</label>
        <input type="file" class="input-text file-input" name="new_images[]" id="new_images" accept=".jpg,.jpeg,.png,.webp" multiple>

        <span class="file-name" id="new-files-count">{{ ___('Files not selected') }}</span>
      </div>

      {{-- <div class="input-box file-button" style="margin-bottom: 0; justify-content: flex-start; gap: 15px;">
        <div class="input-lable file-label" style="position: relative; width: auto; padding: 0 20px; overflow: hidden; cursor: pointer;">
          <span>{{ ___('Select files') }}</span>
          <input type="file" 
                name="new_images[]" 
                id="new_images" 
                accept=".jpg,.jpeg,.png,.webp" 
                multiple 
                style="position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; margin: 0;">
        </div>
        <span class="file-name" id="new-files-count">{{ ___('Files not selected') }}</span>
      </div> --}}

      @error('new_images.*')
          <span class="error">{{ $message }}</span>
      @enderror

      <div id="new-images-preview" class="admin-gallery__grid" style="margin-top: 12px;"></div>
    </div>

    {{-- 3. Selection from files in Storage --}}
    <div class="admin-gallery__upload-box">
      <button type="button" class="admin-gallery__toggle-btn" id="toggle-storage-gallery">
        {{ ___('Select from server storage') }} ({{ count($existingFiles) }})
      </button>

      <div class="admin-gallery__storage-panel" id="storage-gallery-panel">
        <div class="admin-gallery__search">
          <input type="text" id="storage-search-input" class="admin-gallery__search-input" placeholder="{{ ___('Search by filename...') }}">
        </div>

        @php
            $attachedFiles = $item ? $item->images->pluck('file_path')->toArray() : [];
        @endphp

        <div class="admin-gallery__grid" id="storage-gallery-grid">
          @foreach ($existingFiles as $file)
              @continue(in_array($file, $attachedFiles))
              <div class="admin-gallery__card js-storage-card" data-filename="{{ mb_strtolower($file) }}">
                <img src="{{ asset('storage/catalog/' . $file) }}" alt="{{ $file }}" class="admin-gallery__thumb" loading="lazy">
                <div class="admin-gallery__filename" title="{{ $file }}">
                  {{ $file }}
                </div>
                <div class="admin-gallery__controls">
                  <label for="">
                    <input type="checkbox" name="existing_images[]" value="{{ $file }}" class="js-exist-checkbox">
                    <span>{{ ___('Add') }}</span>
                  </label>
                  <label for="">
                    <input type="radio" name="main_image" value="file_{{ $file }}" class="js-exist-main">
                    <span>{{ ___('Main') }}</span>
                  </label>
                </div>
              </div>              
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>

@push('js')
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const fileInput = document.getElementById('new_images');
        const previewContainer = document.getElementById('new-images-preview');
        const filesCountSpan = document.getElementById('new-files-count');
        const toggleBtn = document.getElementById('toggle-storage-gallery');
        const storagePanel = document.getElementById('storage-gallery-panel');

        if (fileInput && previewContainer) {
          fileInput.addEventListener('change', (event) => {
            previewContainer.innerHTML = '';
            const files = Array.from(event.target.files);

            if (filesCountSpan) {
              filesCountSpan.textContent = files.length > 0
                ? `${files.length} file(s) selected`
                : "{{ ___('Files not selected') }}";
            }

            files.forEach((file, index) => {
              const reader = new FileReader();
              reader.onload = (e) => {
                const card = document.createElement('div');
                card.className = 'admin-gallery__card';
                card.innerHTML = `
                  <img src="${e.target.result}" class="admin-gallery__thumb" alt="${file.name}">
                  <div class="admin-gallery__filename" title="${file.name}">${file.name}</div>
                  <div class="admin-gallery__controls">
                    <label>
                      <input type="radio" name="main_image" value="new_${index}">
                      <span>{{ ___('Main') }}</span>
                    </label>
                  </div>
                `;
                previewContainer.appendChild(card);
              };
              reader.readAsDataURL(file);
            });
          });
        }

        if (toggleBtn && storagePanel) {
          toggleBtn.addEventListener('click', () => {
            storagePanel.classList.toggle('is-open');
          });

          storagePanel.addEventListener('change', (event) => {
            if (event.target.classList.contains('js-exist-main') && event.target.checked) {
              const card = event.target.closest('.admin-gallery__card');
              const checkbox = card?.querySelector('.js-exist-checkbox');
              if (checkbox) checkbox.checked = true;
            }
          });

          const searchInput = document.getElementById('storage-search-input');
          const storageCards = storagePanel.querySelectorAll('.js-storage-card');

          if (searchInput) {
            searchInput.addEventListener('input', (event) => {
              const query = event.target.value.toLowerCase().trim();
              storageCards.forEach((card) => {
                const filename = card.dataset.filename || '';
                card.style.display = filename.includes(query) ? '' : 'none';
              });
            });

            searchInput.addEventListener('keydown', (event) => {
              if (event.key === 'Enter') event.preventDefault();
            });
          }
        }
      });
    </script>
@endpush
