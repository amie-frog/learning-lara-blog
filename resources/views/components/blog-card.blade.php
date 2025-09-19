<div class="card blog-card">
    <div class="blog-image-container">
        <img
            src="{{ asset('storage/' . $blog->image) }}"
            class="card-img-top blog-card-img"
            alt="..."
        />
        <div class="blog-card-overlay">
            <a href="/?category={{ $blog->category->slug }}">
                <div class="category-badge-container">
                    <span class="badge category-badge">{{ $blog->category->name }}</span>
                </div>
            </a>
            <div class="triangle-shape"></div>
        </div>
    </div>
    <div class="card-body blog-card-body">
        <h3 class="card-title">{{ $blog->title }}</h3>
        <p class="fs-6 text-secondary">{{ $blog->author->name }}</p>
        <p>Published: {{ $blog->created_at->diffForHumans() }}</p>

        <p class="card-text blog-intro-text">
            {{ $blog->intro }}
        </p>
        <a href="/blog/{{ $blog->slug }}" class="btn btn-primary w-100 mt-auto">Read More</a>
    </div>
</div>
