<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blogs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('blogs.index') }}">Jobyaari Blog</a>
            <a href="{{ route('admin.login') }}" class="btn btn-sm btn-outline-primary">Admin Login</a>
        </div>
    </nav>

    <header class="bg-white border-bottom">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <p class="text-primary fw-semibold mb-2">Latest Articles</p>
                    <h1 class="display-5 fw-bold mb-3">Career insights, job updates, and interview guidance</h1>
                    <p class="lead text-muted mb-0">Browse fresh posts dynamically loaded from the blog database.</p>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <section class="bg-white border rounded-3 shadow-sm p-3 p-lg-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label for="blog-search" class="form-label">Search</label>
                    <input
                        id="blog-search"
                        type="search"
                        class="form-control blog-filter"
                        name="search"
                        placeholder="Search by title or keyword"
                    >
                </div>

                <div class="col-md-6 col-lg-4">
                    <label for="blog-category" class="form-label">Category</label>
                    <select id="blog-category" class="form-select blog-filter" name="category">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-3">
                    <label for="blog-date" class="form-label">Published Date</label>
                    <input id="blog-date" type="date" class="form-control blog-filter" name="date">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center gap-3 mt-3">
                <p id="filter-status" class="text-muted small mb-0">Showing latest blogs</p>
                <button id="clear-filters" type="button" class="btn btn-sm btn-outline-secondary">Clear Filters</button>
            </div>
        </section>

        <div id="blog-loader" class="text-center py-4 d-none">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <div id="blog-results" class="row g-4">
            @include('frontend._blog_cards', ['blogs' => $blogs])
        </div>

        <div id="blog-pagination" class="mt-5">
            {{ $blogs->links() }}
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(function () {
            let filterTimer = null;

            function fetchBlogs() {
                $('#blog-loader').removeClass('d-none');
                $('#blog-results').addClass('opacity-50');

                $.ajax({
                    url: '{{ route('blogs.filter') }}',
                    type: 'GET',
                    data: {
                        search: $('#blog-search').val(),
                        category: $('#blog-category').val(),
                        date: $('#blog-date').val()
                    },
                    success: function (response) {
                        $('#blog-results').html(response.html);
                        $('#blog-pagination').hide();
                        $('#filter-status').text(response.count + ' blog' + (response.count === 1 ? '' : 's') + ' found');
                    },
                    error: function () {
                        $('#filter-status').text('Unable to load filtered blogs. Please try again.');
                    },
                    complete: function () {
                        $('#blog-loader').addClass('d-none');
                        $('#blog-results').removeClass('opacity-50');
                    }
                });
            }

            $('.blog-filter').on('keyup change', function () {
                clearTimeout(filterTimer);
                filterTimer = setTimeout(fetchBlogs, 300);
            });

            $('#clear-filters').on('click', function () {
                $('#blog-search').val('');
                $('#blog-category').val('');
                $('#blog-date').val('');
                $('#blog-pagination').show();
                $('#filter-status').text('Showing latest blogs');
                fetchBlogs();
            });
        });
    </script>
</body>
</html>
