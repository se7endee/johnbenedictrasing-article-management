<header class="top-header d-flex align-items-center justify-content-between px-3">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light btn-sm shadow-sm d-lg-none" onclick="toggleSidebar()">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h5 class="mb-0 fw-semibold anton-regular">Lorem Ipsum</h5>
    </div>

    <div class="d-none d-lg-block flex-grow-1 mx-4" style="max-width: 400px;">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control bg-light border-start-0" placeholder="Search...">
        </div>
    </div>

    <div class="btn-group dropstart">
        <button type="button" class="profile-toggle btn p-0 border-0 bg-transparent" id="userDropdown"
            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open user menu">
            <img src="{{ asset('assets/images/einstein.jpg') }}"
                class="rounded-circle border border-2 border-white shadow-sm" width="40" height="40"
                alt="Profile">
        </button>

        <ul class="dropdown-menu profile-menu shadow border-0 p-2" aria-labelledby="userDropdown">
            <li class="px-1 py-0 d-flex align-items-center gap-2">
                <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle" width="40"
                    height="40" alt="">
                <div class="">
                    <div class="fw-semibold">{{ auth()->user()->username ?? 'John Doe' }}</div>
                    <small class="text-muted">{{ auth()->user()->email ?? 'johndoe@example.com' }}</small>
                </div>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <a class="dropdown-item rounded d-flex align-items-center gap-2" href="#">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </li>
            <li>
                <a class="dropdown-item rounded d-flex align-items-center gap-2" href="#">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <form method="POST" action="{{ route('portal.logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item rounded d-flex align-items-center gap-2 text-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</header>


<style>
    .profile-toggle img {
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .profile-toggle:hover img,
    .profile-toggle[aria-expanded="true"] img {
        transform: scale(1.06);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .25) !important;
    }

    .profile-menu {
        min-width: 220px;
        border-radius: .75rem;
        font-size: 14px;
        width: 220px;
        background-color: #fffbf4;
    }

    .profile-menu .dropdown-item {
        padding: .5rem .75rem;
        font-size: 14px;
    }

    .profile-menu .dropdown-item i {
        font-size: 15px;
        width: 1.25rem;
        text-align: center;
    }

    .profile-menu .dropdown-item.text-danger:hover {
        background-color: rgba(220, 53, 69, .1);
        color: #dc3545;
    }
</style>
