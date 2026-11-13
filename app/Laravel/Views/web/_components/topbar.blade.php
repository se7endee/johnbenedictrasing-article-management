<nav class="navbar navbar-expand-lg navbar-light pt-3">
    <div class="container-fluid anton-regular" style="font-size: 25px;">
        <a class="text-dark text-decoration-none navbar-brand fs-3" style="margin-right: -15px"
            href="{{ route('web.home') }}">
            Lorem Ipsum
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <div class="d-flex flex-column flex-lg-row gap-3 mx-auto my-3 my-lg-0" style="font-size: 16px">
                <div class="d-flex">
                    <a class="text-decoration-none text-dark {{ request()->routeIs('web.home') ? 'border-2 border-dark border-bottom' : '' }}"
                        href="{{ route('web.home') }}">
                        Home
                    </a>
                </div>
                <div class="d-flex">
                    <a class="text-decoration-none text-dark {{ request()->routeIs('web.articles') ? 'border-2 border-dark border-bottom' : '' }}"
                        href="{{ route('web.articles') }}">
                        Articles
                    </a>
                </div>
                <div class="d-flex">
                    <a class="text-decoration-none text-dark {{ request()->routeIs('web.featured') ? 'border-2 border-dark border-bottom' : '' }}"
                        href="{{ route('web.featured') }}">
                        Featured
                    </a>
                </div>
                <div class="d-flex">
                    <a class="text-decoration-none text-dark {{ request()->routeIs('web.trending') ? 'border-2 border-dark border-bottom' : '' }}"
                        href="{{ route('web.trending') }}">
                        Trending
                    </a>
                </div>
                <div class="d-flex">
                    <a class="text-decoration-none text-dark {{ request()->routeIs('web.about') ? 'border-2 border-dark border-bottom' : '' }}"
                        href="{{ route('web.about') }}">
                        About Us
                    </a>
                </div>
            </div>
            <div class="d-flex">
                <a class="text-decoration-none text-dark {{ request()->routeIs('web.contact') ? 'border-2 border-dark border-bottom' : '' }}"
                    href="{{ route('web.contact') }}">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</nav>
