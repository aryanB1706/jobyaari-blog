@csrf

@php
    $categories = ['Career', 'Education', 'Jobs', 'Interview Tips', 'News'];
    $selectedCategory = old('category', $blog->category ?? '');
@endphp

<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input
        id="title"
        type="text"
        name="title"
        value="{{ old('title', $blog->title ?? '') }}"
        class="form-control @error('title') is-invalid @enderror"
        required
    >
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="short_description" class="form-label">Short Description</label>
    <textarea
        id="short_description"
        name="short_description"
        class="form-control @error('short_description') is-invalid @enderror"
        rows="3"
        required
    >{{ old('short_description', $blog->short_description ?? '') }}</textarea>
    @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="content" class="form-label">Content</label>
    <textarea
        id="content"
        name="content"
        class="form-control @error('content') is-invalid @enderror"
        rows="10"
        required
    >{{ old('content', $blog->content ?? '') }}</textarea>
    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="category" class="form-label">Category</label>
        <select
            id="category"
            name="category"
            class="form-select @error('category') is-invalid @enderror"
            required
        >
            <option value="">Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected($selectedCategory === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="published_date" class="form-label">Published Date</label>
        <input
            id="published_date"
            type="datetime-local"
            name="published_date"
            value="{{ old('published_date', isset($blog) && $blog->published_date ? $blog->published_date->format('Y-m-d\TH:i') : '') }}"
            class="form-control @error('published_date') is-invalid @enderror"
        >
        @error('published_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label for="image" class="form-label">Image</label>
    <input
        id="image"
        type="file"
        name="image"
        class="form-control @error('image') is-invalid @enderror"
        @isset($blog) @else required @endisset
        accept="image/*"
    >
    @isset($blog)
        <div class="mt-3">
            <p class="text-muted small mb-2">Current image</p>
            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="rounded border object-fit-cover" style="width: 180px; height: 110px;">
        </div>
    @endisset
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $buttonText }}</button>
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
