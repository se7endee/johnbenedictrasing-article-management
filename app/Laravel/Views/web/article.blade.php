@extends('web._layout.main')

@section('content')
    <main class="align-items-center justify-content-center">
        <div class="">
            <hr class="pt-4 mb-4 mt-0" style="border: none; height: 2px; background-color: black; opacity: 0.7;">
            <div class="row">
                <div class="col-12 col-lg-9">
                    <figure class="figure">
                        <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}"
                            class="figure-img img-fluid rounded" alt="...">
                        <p class="fw-bold redaction-35-bold" style="font-size: 30px">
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
                    <hr class="my-3 py-2" style="border: none; height: 2px; background-color: black; opacity: 0.7;">
                    <div class="fs-5">
                        {{ $content }}<br><br>{{ $content }} {{ $content }}
                        {{ $content }}<br><br>{{ $content }} {{ $content }}<br><br>{{ $content }}
                        {{ $content }} {{ $content }}<br><br>{{ $content }}
                    </div>
                </div>
                <div class="col-12 col-lg-3 mt-4 mt-lg-0">
                    @include('web._components.sidebar')
                </div>
            </div>
        </div>
    </main>
@endsection
