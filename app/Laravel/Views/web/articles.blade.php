@extends('web._layout.main')

@section('content')
    <main class="align-items-center justify-content-center">
        <div class="fw-bolder text-center">
            <p class="header-articles redaction-35-bold">
                Explore Our Articles.
            </p>
            <p class="subhead-articles redaction-35-bold">
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Minima,<br> distinctio fugit doloribus tempore est
                quisquam.
            </p>
        </div>
        <div class=" mt-5 mb-3">
            <hr class="my-2">
        </div>
        <div class=" pt-3">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3">
                @for ($i = 0; $i < 15; $i++)
                    @include('web._components.article-card')
                @endfor
            </div>
        </div>
    </main>
@endsection
