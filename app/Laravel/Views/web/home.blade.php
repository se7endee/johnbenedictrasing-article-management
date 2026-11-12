@extends('web._layout.main')

@section('content')
    <main class="align-items-center justify-content-center d-grid" style="gap: 200px; margin-top: 150px">

        <div class=" row row-cols-1 row-cols-md-3 row-cols-lg-3 align-items-center justify-content-center">
            <div class="fw-bolder col-7">
                <p class="header-articles anton-regular">
                    Lorem Ipsum
                </p>
                <p class="subhead-articles fjalla-one-regular w-75">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Corrupti dolor sint veritatis, quibusdam ea
                    optio
                    sequi iure eos. Rem, ex nesciunt laboriosam cumque possimus hic error iure quasi labore assumenda.
                </p>
            </div>

            <div class="fw-bolder col-5">
                <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                    alt="...">
            </div>
        </div>

        <div class=" row row-cols-3 align-items-center justify-content-center">
            <div class="fw-bolder col-6">
                <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                    alt="...">
            </div>
            <div class="fw-bolder col-4">
                <p class="header-articles anton-regular">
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
                {{ $content }}{{ $content }}{{ $content }}<br><br>{{ $content }}{{ $content }}{{ $content }}<br><br>{{ $content }}{{ $content }}{{ $content }}
            </p>
        </div>

        <div class=" row row-cols-1 row-cols-md-2 row-cols-lg-3 align-items-center justify-content-center">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="figure-img img-fluid rounded"
                alt="...">
        </div>





    @section('page-styles')
        <style>
            .pfs-3 {
                font-size: 13px;
            }
        </style>
    @endsection
</main>
@endsection
