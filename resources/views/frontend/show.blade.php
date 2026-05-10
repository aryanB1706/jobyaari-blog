<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $blog->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('blogs.index') }}">Jobyaari Blog</a>
            <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-secondary">All Blogs</a>
        </div>
    </nav>

    <main>
        <article>
            <header class="bg-white border-bottom">
                <div class="container py-4 py-lg-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <a href="{{ route('blogs.index') }}" class="text-decoration-none small">&larr; Back to blogs</a>
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-4 mb-3">
                                <span class="badge text-bg-primary">{{ $blog->category }}</span>
                                <span class="text-muted small">
                                    {{ optional($blog->published_date)->format('d M Y, h:i A') ?? $blog->created_at->format('d M Y, h:i A') }}
                                </span>
                            </div>
                            <h1 class="display-5 fw-bold mb-3">{{ $blog->title }}</h1>
                            <p class="lead text-muted mb-0">{{ $blog->short_description }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <div class="container py-4 py-lg-5">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <img
                            src="{{ asset('storage/' . $blog->image) }}"
                            alt="{{ $blog->title }}"
                            class="img-fluid rounded-3 shadow-sm mb-4 w-100 object-fit-cover"
                            style="max-height: 480px;"
                        >

                        <div class="bg-white rounded-3 shadow-sm p-4 p-lg-5">
                            <div class="fs-5 lh-lg text-dark">
                                {!! nl2br(e($blog->content)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
