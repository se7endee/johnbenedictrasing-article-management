@extends('web._layout.main')

@section('content')
    <main class="align-items-center justify-content-center">

        <div class="">
            <hr class="pt-5 mb-4 mt-0" style="background-color: black">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5">
                <div class="col-9">
                    <figure class="figure">
                        <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}"
                            class="figure-img img-fluid rounded" alt="...">
                        <p class="fw-bold redaction-35-bold" style="font-size: 29px">
                            {{ $title }}
                        </p>
                    </figure>
                    <div class="d-flex gap-2">
                        <div class="">
                            <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle" width="40"
                                height="40">
                        </div>
                        <div class="">
                            <p class="fw-bolder" style="font-size: 15px">
                                Ipsum Dolor
                            </p>
                            <p class="fw-light" style="font-size: 13px">
                                November {{ rand(01, 30) }}, {{ rand(2020, 2026) }}
                            </p>
                        </div>
                    </div>
                    <div class="pt-3 fs-4">
                        {{ $content }}<br><br>{{ $content }}<br><br>{{ $content }}<br><br>{{ $content }}<br><br>{{ $content }}
                    </div>
                </div>


                @include('web._components.sidebar')
            </div>
        </div>

    @section('page-styles')
        <style>
            .pfs-3 {
                font-size: 10px;
            }
        </style>
    @endsection
</main>
@endsection
