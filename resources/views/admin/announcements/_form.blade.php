<div class="space-y-4">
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
            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
        >
        @error('title')
            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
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
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
        >{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Gambar Pengumuman (Opsional — JPG, PNG, maks. 2 MB)
        </label>

        @if (! empty($announcement?->image_path))
            <div class="mb-3">
                <img src="{{ Storage::url($announcement->image_path) }}" alt="{{ $announcement->title }}" class="h-32 rounded-xl border border-gray-200 object-cover dark:border-gray-700">
            </div>
        @endif

        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png"
            class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-brand-600 hover:file:bg-brand-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
        >
        @error('image')
            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
        @enderror
    </div>
</div>
