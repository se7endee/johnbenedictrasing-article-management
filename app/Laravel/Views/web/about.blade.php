@extends('web._layout.main')

@section('content')
    <main class="align-items-center justify-content-center d-grid mx-5" style="margin-top: 50px">
        <div class="row align-items-center justify-content-between g-4">
            <div class="d-grid gap-5">
                <p class="header-articles redaction-35-bold text-center">
                    About Us.
                </p>
                <div class="pt-4 d-grid gap-200">
                    <div class="row align-items-center justify-content-between g-4 flex-column-reverse flex-lg-row ">
                        <div class="col-12 col-lg-6">
                            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}"
                                class="figure-img img-fluid rounded" alt="...">
                        </div>
                        <div class="col-12 col-lg-5">
                            <p class="header-articles redaction-35-bold">
                                Lorem Ipsum
                            </p>
                            <p class="subhead-articles fjalla-one-regular">
                                {{ $content }}
                            </p>
                        </div>
                    </div>
                    <div class="row align-items-center justify-content-between g-4 flex-column-reverse flex-lg-row">
                        <div class="col-12 col-lg-5">
                            <p class="header-articles redaction-35-bold">
                                Our Mission
                            </p>
                            <p class="subhead-articles fjalla-one-regular">
                                {{ $content }}
                            </p>
                        </div>
                        <div class="col-12 col-lg-6">
                            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}"
                                class="figure-img img-fluid rounded" alt="...">
                        </div>
                    </div>
                    <div class="row align-items-center justify-content-between g-4 flex-column-reverse flex-lg-row">
                        <div class="col-12 col-lg-6">
                            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}"
                                class="figure-img img-fluid rounded" alt="...">
                        </div>
                        <div class="col-12 col-lg-5">
                            <p class="header-articles redaction-35-bold">
                                Our Vission
                            </p>
                            <p class="subhead-articles fjalla-one-regular">
                                {{ $content }}
                            </p>
                        </div>
                    </div>
                    <div class="d-grid gap-5">
                        <p class="header-articles redaction-35-bold text-center">
                            Frequently Asked Question.
                        </p>
                        <div class="accordion" id="accordionExample">
                            @for ($i = 1; $i < 8; $i++)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $i }}">
                                        <button class="accordion-button {{ $i != 1 ? 'collapsed' : '' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $i }}"
                                            aria-expanded="{{ $i == 1 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{ $i }}">
                                            Lorem ipsum dolor sit, amet consectetur adipisicing elit?
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $i }}"
                                        class="accordion-collapse collapse {{ $i != 1 ? '' : 'show' }}"
                                        aria-labelledby="heading{{ $i }}" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <strong>This is the first item's accordion body.</strong> It is shown by
                                            default,
                                            until the collapse plugin adds the appropriate classes that we use to style each
                                            element. These classes control the overall appearance, as well as the showing
                                            and
                                            hiding via CSS transitions. You can modify any of this with custom CSS or
                                            overriding
                                            our default variables. It's also worth noting that just about any HTML can go
                                            within
                                            the <code>.accordion-body</code>, though the transition does limit overflow.
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
