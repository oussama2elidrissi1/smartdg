<div class="space-y-6">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Nom *</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm" required>
        @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">
            @error('slug')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Type *</label>
            <select name="type" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm" required>
                @foreach($types as $type)
                    <option value="{{ $type }}" @selected(old('type', $category->type) === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            @error('type')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
        <textarea name="description" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">{{ old('description', $category->description) }}</textarea>
    </div>
    <label class="inline-flex items-center gap-3">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="rounded border-gray-300 text-blue-600">
        <span class="text-sm font-medium text-gray-700">Categorie active</span>
    </label>
</div>



