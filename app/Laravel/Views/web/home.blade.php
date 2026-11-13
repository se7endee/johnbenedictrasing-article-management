@extends('web._layout.main')

@section('content')
    <main class="align-items-center justify-content-center d-grid mx-5 gap-200" style="margin-top: 100px">
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-12 col-lg-7">
                <p class="header-articles redaction-35-bold">
                    Lorem Ipsum
                </p>
                <p class="subhead-articles fjalla-one-regular">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Corrupti dolor sint veritatis, quibusdam ea
                    optio
                    sequi iure eos. Rem, ex nesciunt laboriosam cumque possimus hic error iure quasi labore assumenda.
                </p>
            </div>
            <div class="col-12 col-lg-5">
                <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                    alt="...">
            </div>
        </div>
        <div class="row align-items-center justify-content-between g-4 flex-column-reverse flex-lg-row">
            <div class="col-12 col-lg-6">
                <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                    alt="...">
            </div>
            <div class="col-12 col-lg-5">
                <p class="header-articles redaction-35-bold">
                    Lorem Ipsum
                </p>
                <p class="subhead-articles fjalla-one-regular">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Corrupti dolor sint veritatis, quibusdam ea
                    optio
                    sequi iure eos. Rem, ex nesciunt laboriosam cumque possimus hic error iure quasi labore assumenda.
                </p>
            </div>
        </div>
        <div class="align-items-center justify-content-center">
            <p class="subhead-articles fjalla-one-regular">
                {{ $content }}{{ $content }}{{ $content }}<br><br>{{ $content }}{{ $content }}
                {{ $content }}<br><br>{{ $content }}{{ $content }}{{ $content }}
            </p>
        </div>
        <div class=" row row-cols-1 row-cols-md-2 row-cols-lg-3 align-items-center justify-content-center">
            @for ($i = 0; $i < 9; $i++)
                <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                    alt="...">
            @endfor
        </div>
    </main>
@endsection
