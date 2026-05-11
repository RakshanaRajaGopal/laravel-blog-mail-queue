@component('mail::message')
New Blog Created!

Hello Admin, a new blog has been published on your site.

Title: {{ $blog->title }}

Content:
{{ $blog->content }}

Thanks,<br>
 Blog App
@endcomponent