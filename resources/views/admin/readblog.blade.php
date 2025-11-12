@extends('admin.nav')
@section('content')
<div class="read-blogs">


        {{-- @foreach ($blog as $view_blog) --}}

        <div class="read_blog_img">
<img src="{{ asset('storage/'. $blog->Thumbnail ) }}" alt="Thumbnail" width="500px" >
        </div>

        <div class="blog_title_read_blog">
<h2>{{ $blog->blog_title }}</h2>

        </div>
<br>


<div class="content_read_blog">
        <p>{!! $blog->blogs_data !!}</p>

</div>

   <div class="blog_author">
        <strong>By {{ $blog->Author }}</strong>
    </div>

            
        {{-- @endforeach --}}

    </div>



@endsection