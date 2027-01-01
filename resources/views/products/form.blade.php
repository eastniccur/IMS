{{-- Shared fields, used by both the create and edit pages. --}}
<div class="form-group">
    <label for="subcategory_id">Subcategory</label>

    <select name="subcategory_id" id="subcategory_id" required>

        <option value="">Select Subcategory</option>

        @foreach ($subcategories as $subcategory)

            <option
                value="{{ $subcategory->id }}"
                @selected(
                    old('subcategory_id', $product->subcategory_id ?? '')
                    == $subcategory->id
                )
            >
                {{ $subcategory->category->name }}
                -
                {{ $subcategory->name }}
            </option>

        @endforeach

    </select>

    @error('subcategory_id')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="name">Product Name</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $product->name ?? '') }}"
        maxlength="255"
        required
    >

    @error('name')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="sku">SKU</label>

    <input
        type="text"
        id="sku"
        name="sku"
        value="{{ old('sku', $product->sku ?? '') }}"
        maxlength="64"
        required
    >

    @error('sku')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>

    <textarea
        name="description"
        id="description"
        rows="4"
        cols="40"
    >{{ old('description', $product->description ?? '') }}</textarea>

    @error('description')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="buying_price">Buying Price ({{ config('app.currency') }})</label>

    <input
        type="number"
        id="buying_price"
        name="buying_price"
        min="0"
        step="0.01"
        value="{{ old('buying_price', $product->buying_price ?? '') }}"
        required
    >

    @error('buying_price')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="selling_price">Selling Price ({{ config('app.currency') }})</label>

    <input
        type="number"
        id="selling_price"
        name="selling_price"
        min="0"
        step="0.01"
        value="{{ old('selling_price', $product->selling_price ?? '') }}"
        required
    >

    @error('selling_price')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">

    <label for="quantity">
        Product Quantity
    </label>

    <input
        type="number"
        name="quantity"
        id="quantity"
        min="0"
        step="1"
        value="{{ old('quantity', $product->quantity ?? 0) }}"
        required
    >

    @error('quantity')

        <p class="error-text">
            {{ $message }}
        </p>

    @enderror

</div>

<div class="form-group">
    <label for="is_active">Status</label>

    <select name="is_active" id="is_active">

        <option
            value="1"
            @selected(old('is_active', $product->is_active ?? true) == 1)
        >
            Active
        </option>

        <option
            value="0"
            @selected(old('is_active', $product->is_active ?? true) == 0)
        >
            Inactive
        </option>

    </select>

    @error('is_active')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>
