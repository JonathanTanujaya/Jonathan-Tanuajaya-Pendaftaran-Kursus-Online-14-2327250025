<div class="announcement-form-grid">
<section class="announcement-fields space-y-6">
    <div>
        <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Judul Pengumuman <span class="text-error-500">*</span>
        </label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $announcement->title ?? '') }}"
            required
            maxlength="150"
            placeholder="Masukkan judul pengumuman"
            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
        >
        @error('title')
            <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="content" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Isi Pengumuman <span class="text-error-500">*</span>
        </label>
        <textarea
            id="content"
            name="content"
            rows="5"
            required
            placeholder="Tuliskan isi pengumuman secara lengkap"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
        >{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
        @enderror
    </div>

</section>
<aside class="announcement-upload-panel" x-data="{
    preview: @js(! empty($announcement?->image_path) ? Storage::url($announcement->image_path) : ''),
    fileName: '',
    updatePreview(event) {
        const file = event.target.files[0];
        if (!file) return;
        this.fileName = file.name;
        if (!['image/jpeg', 'image/png'].includes(file.type)) { this.preview = ''; return; }
        const reader = new FileReader();
        reader.onload = () => { this.preview = reader.result; };
        reader.readAsDataURL(file);
    }
}">
    <label for="image" class="announcement-upload-title">Gambar Pengumuman (Opsional)</label>
    <div class="announcement-dropzone">
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png" @change="updatePreview($event)" aria-describedby="image-hint">
        <span class="announcement-upload-icon" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V3m-5 5 5-5 5 5M3 15v6h18v-6"/></svg></span>
        <p><strong>Pilih file</strong> atau seret ke sini</p>
        <p id="image-hint">JPG, PNG · Maksimal 2 MB</p>
    </div>
    @error('image')<p class="mt-2 text-sm text-error-700 dark:text-error-400">{{ $message }}</p>@enderror
    <h2 class="announcement-preview-title">Pratinjau Gambar</h2>
    <div class="announcement-image-preview">
        <template x-if="preview"><img :src="preview" alt="Pratinjau gambar pengumuman"></template>
        <div x-show="!preview">
            <svg aria-hidden="true" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8" cy="8" r="1.5"/><path d="m3 17 6-6 12 10m-7-5 3-3 4 4"/></svg>
            <p>Belum ada gambar dipilih</p>
        </div>
    </div>
    <p x-show="fileName" x-text="fileName" class="announcement-file-name"></p>
    <div class="announcement-form-actions">
        <a href="{{ route('admin.announcements.index') }}">Batal</a>
        <button type="submit" :disabled="submitting">
            <span x-show="!submitting">{{ $announcement ? 'Perbarui Pengumuman' : 'Simpan Pengumuman' }}</span>
            <span x-show="submitting" x-cloak>Menyimpan...</span>
        </button>
    </div>
</aside>
</div>
