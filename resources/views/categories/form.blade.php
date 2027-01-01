{{-- Shared category fields, used by both the create and edit pages. --}}
{{-- On the create page $category does not exist, so the ?? defaults are used. --}}
<div class="form-group">
    <label for="name">Name</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $category->name ?? '') }}"
        maxlength="255"
        required
    >

    @error('name')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>

    <textarea
        id="description"
        name="description"
        rows="4"
    >{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="is_active">Status</label>

    <select name="is_active" id="is_active">
        <option value="1" @selected(old('is_active', $category->is_active ?? true) == 1)>
            Active
        </option>

        <option value="0" @selected(old('is_active', $category->is_active ?? true) == 0)>
            Inactive
        </option>
    </select>

    @error('is_active')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>
