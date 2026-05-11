<h2>Yesterday Blogs Report</h2>

@if($blogs->isEmpty())
    <p>No blogs were created yesterday.</p>
@else
    @foreach($blogs as $blog)
        <p><strong>{{ $blog->title }}</strong></p>
        <p>{{ $blog->content }}</p>
        <hr>
    @endforeach
@endif