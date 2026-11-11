<nav class="navbar navbar-expand-lg">
    <div class="container-fluid anton-regular" style="font-size: 25px">
        <a class="text-dark text-decoration-none" href="/">
            Lorem Ipsum
        </a>

        <div class="d-flex gap-3 justify-content-between " style="font-size: 16px">


            <a class="text-decoration-none text-dark {{ request()->routeIs('web.home') ? 'border-2 border-dark border-bottom' : '' }}"
                href="/">
                Home
            </a>
            <a class="text-decoration-none text-dark {{ request()->routeIs('web.articles') ? 'border-2 border-dark border-bottom' : '' }}"
                href="/articles">
                Articles
            </a>
            <a class="text-decoration-none text-dark {{ request()->routeIs('web.featured') ? 'border-2 border-dark border-bottom' : '' }}"
                href="/featured">
                Featured
            </a>
            <a class="text-decoration-none text-dark  {{ request()->routeIs('web.trending') ? 'border-2 border-dark border-bottom' : '' }}"
                href="/trending">
                Trending
            </a>
            <a class="text-decoration-none text-dark {{ request()->routeIs('web.about') ? 'border-2 border-dark border-bottom' : '' }}"
                href="/about">
                About Us
            </a>

        </div>

        <a class="text-dark {{ request()->routeIs('web.contact') ?: 'text-decoration-none' }}" href="/">
            Contact Us
        </a>
    </div>
</nav>
