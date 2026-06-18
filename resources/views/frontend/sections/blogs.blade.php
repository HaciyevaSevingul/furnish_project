<div class="blog-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-6">
                <h2 class="section-title">Recent Blog</h2>
            </div>
            <div class="col-md-6 text-start text-md-end">
                <a href="#" class="more">View All Posts</a>
            </div>
        </div>

       <div class="row">
    @forelse($blogs as $blog)
        <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
            <div class="post-entry">
                <a href="#" class="post-thumbnail">
                    <img src="{{ asset('storage/' . $blog->image) }}" alt="Image" class="img-fluid">
                </a>
                <div class="post-content-entry">
                    <h3><a href="#">{{ $blog->title }}</a></h3>
                    <div class="meta">
                        <span>by <a href="#">{{ $blog->author }}</a></span> 
                        <span>on <a href="#">{{ $blog->created_at->format('M d, Y') }}</a></span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p>Hələ heç bir bloq yazısı tapılmadı.</p>
        </div>
    @endforelse
</div>