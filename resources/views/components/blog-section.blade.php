
<section class="premium-courses-section py-5">
    <div class="container text-center">
          <x-category-dropdown/>
        <div class="row justify-content-center mb-5">
    <div class="col-md-6">
        <form action="/" class="my-3">
            <div class="input-group search-form-group">
                @if (request('category'))
                    <input name="category" type="hidden" value="{{ request('category') }}" />
                @endif
                @if (request('username'))
                    <input name="username" type="hidden" value="{{ request('username') }}" />
                @endif
                <input
                    name="search"
                    type="text"
                    autocomplete="false"
                    class="form-control custom-search-input"
                    placeholder="Search Blogs..."
                    value="{{ request('search') }}"
                />
                <button
                    class="btn custom-search-btn"
                    id="basic-addon2"
                    type="submit"
                >
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

        <div class="row">
            @forelse ($blogs as $blog)
                <div class="col-md-4 mb-4">
                    <x-blog-card :blog='$blog'/>
                </div>
            @empty
                <div class="text-white">There are no Blogs here!</div>
            @endforelse
        </div>
        {{ $blogs->links() }}
    </div>
</section>



