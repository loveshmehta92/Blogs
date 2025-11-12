@extends('admin.nav')
@section('content')
<div class="Manage-blogs">


    <div class="add blogs">
        <a href="{{ route('admin.write_blogs') }}">Write</a>


        @foreach ($display_blog as $blog)

<img src="{{ asset('storage/'. $blog->Thumbnail) }}" alt="Thumbnail" width="500px" >

<h2>{{ $blog->blog_title }}</h2>

<br>

        <p>{!! Str::words( $blog->blogs_data,20) !!}</p>         <a href={{ route('admin.show_blog', $blog->id) }}> Read More </a>

<br>

        

        <strong> {{ $blog->Author }}</strong>
            
        @endforeach

    </div>

</div>

@endsection