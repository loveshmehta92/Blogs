@extends('navbar')

@section('content')


<div class=blogs>
    @foreach ($viewblogs as $view )
    <div class="card_blog_guest">
        <div class="blog_image_guest">
    <img src="{{ asset("storage/".$view->Thumbnail) }}">
        </div>
                <div class="blog_title_guest">
    <h2>{{ $view->blog_title }} </h2>
                </div>
                        <div class="blog_data_guest">
    <p> {!! Str::words($view->blogs_data,30) !!}<p>
    </div>
            <div class="blog_author_guest">
        <strong>{{ $view->Author }}</strong>
            </div>
            </div>
    @endforeach
        </div>



<div class="Lifestleblogs">

    <h2>Lifestyle blogs</h2>

    <div class="lifestyle_blog_container">
        @foreach ($lifestyleblog as $lifestyle)
            <div class="card_blog_lifestyle">
                <div class="blog_image_lifestyle">
                    <img src="{{ asset('storage/'.$lifestyle->Thumbnail) }}">
                </div>

                <div class="blog_title_lifestyle">
                    <h2>{{ $lifestyle->blog_title }}</h2>
                </div>

                <div class="blog_data_lifestyle">
                    <p>{!! Str::words($lifestyle->blogs_data,15) !!}</p>
                </div>

                <div class="blog_author_lifestyle">
                    <strong>{{ $lifestyle->Author }}</strong>
                </div>
            </div>
        @endforeach
    </div>
</div>


<div class="Lifestleblogs">
    <h2>Lifestyle blogs</h2>
    <div class="lifestyle_blog_container">
        @foreach ($lifestyleblog as $lifestyle)
            <div class="card_blog_lifestyle">
                <div class="blog_image_lifestyle">
                    <img src="{{ asset('storage/'.$lifestyle->Thumbnail) }}">
                </div>

                <div class="blog_title_lifestyle">
                    <h2>{{ $lifestyle->blog_title }}</h2>
                </div>

                <div class="blog_data_lifestyle">
                    <p>{!! Str::words($lifestyle->blogs_data,15) !!}</p>
                </div>

                <div class="blog_author_lifestyle">
                    <strong>{{ $lifestyle->Author }}</strong>
                </div>
            </div>
        @endforeach
    </div>
</div>



<div class="Lifestleblogs">
    <h2>Lifestyle blogs</h2>
    <div class="lifestyle_blog_container">
        @foreach ($lifestyleblog as $lifestyle)
            <div class="card_blog_lifestyle">
                <div class="blog_image_lifestyle">
                    <img src="{{ asset('storage/'.$lifestyle->Thumbnail) }}">
                </div>

                <div class="blog_title_lifestyle">
                    <h2>{{ $lifestyle->blog_title }}</h2>
                </div>

                <div class="blog_data_lifestyle">
                    <p>{!! Str::words($lifestyle->blogs_data,15) !!}</p>
                </div>

                <div class="blog_author_lifestyle">
                    <strong>{{ $lifestyle->Author }}</strong>
                </div>
            </div>
        @endforeach
    </div>
</div>



@endsection