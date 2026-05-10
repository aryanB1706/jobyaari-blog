@forelse ($blogs as $blog)
    <div class="col-sm-6 col-lg-4">
        <article class="card h-100 border-0 shadow-sm">
            <a href="{{ route('blogs.show', $blog) }}" class="text-decoration-none">
                <img
                    src="{{ asset('storage/' . $blog->image) }}"
                    alt="{{ $blog->title }}"
                    class="card-img-top object-fit-cover"
                    style="height: 220px;"
                >
            </a>

            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <span class="badge text-bg-primary">{{ $blog->category }}</span>
                    <span class="text-muted small">
                        {{ optional($blog->published_date)->format('d M Y') ?? $blog->created_at->format('d M Y') }}
                    </span>
                </div>

                <h2 class="h5 card-title">
                    <a href="{{ route('blogs.show', $blog) }}" class="text-dark text-decoration-none">
                        {{ $blog->title }}
                    </a>
                </h2>

                <p class="card-text text-muted flex-grow-1">
                    {{ \Illuminate\Support\Str::limit($blog->short_description, 130) }}
                </p>

                <a href="{{ route('blogs.show', $blog) }}" class="btn btn-outline-primary mt-2">Read More</a>
            </div>
        </article>
    </div>
@empty
    <div class="col-12">
        <div class="bg-white border rounded-3 p-5 text-center">
            <h2 class="h4">No blogs found</h2>
            <p class="text-muted mb-0">Try changing the search, category, or date filter.</p>
        </div>
    </div>
@endforelse
