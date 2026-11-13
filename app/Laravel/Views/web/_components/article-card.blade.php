<div class="col pt-3">
    <figure class="figure">
        <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}" class="figure-img img-fluid rounded"
            alt="...">
        <a class="redaction-35-bold text-dark hover-link" href="{{ route('web.article') }}"
            style="display: inline-block; width: 75%">
            {{ $title }}
        </a>
        <div class="d-flex justify-content-between pt-2">
            <p class="archivo-black-regular" style="font-size: 11px">
                Nov {{ rand(01, 30) }}, {{ rand(2020, 2026) }}
            </p>
            <div class="d-flex justify-content-between articles-subtext author-padding">
                <p class="">Written By:&nbsp;</p>
                <p class="fw-bolder text-decoration-underline">
                    Ipsum Dolor
                </p>
            </div>
        </div>
    </figure>
</div>
