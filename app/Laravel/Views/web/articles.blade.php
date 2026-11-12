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
                @for ($j = 0; $j < 9; $j++)
                    <div class="col pt-3">
                        <figure class="figure">
                            <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}"
                                class="figure-img img-fluid rounded" alt="...">
                            <a class="redaction-35-bold text-dark hover-link" href="{{ route('web.article') }}"
                                style="display: inline-block; width: 75%">
                                {{ $title }}
                            </a>
                            <div class="d-flex justify-content-between pt-2 pfs-3">

                                <p class="archivo-black-regular" style="font-size: 11px">
                                    Nov {{ rand(01, 30) }}, {{ rand(2020, 2026) }}
                                </p>
                                <div class="d-flex justify-content-between" style="padding-right: 10px">
                                    <p class="">Written By:&nbsp;</p>
                                    <p class="fw-bolder text-decoration-underline">
                                        Ipsum Dolor
                                    </p>
                                </div>
                            </div>
                        </figure>
                    </div>
                @endfor
            </div>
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
