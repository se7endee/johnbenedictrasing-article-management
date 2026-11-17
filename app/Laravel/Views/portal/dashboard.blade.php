@extends('portal._layout.main')

@extends('portal._components.sidebar') 
{{-- @extends('portal._components.sidebar2')  --}}

{{-- @section('content')
    <aside class="sidebar" id="sidebar">
        <a href="#" class="brand"><i class="bi bi-layers-fill"></i> NovaCMS</a>

        <div class="nav-section">Main</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#postsMenu" role="button" aria-expanded="false"
                    aria-controls="postsMenu">
                    <i class="bi bi-file-earmark-text"></i> Posts <i class="bi bi-chevron-right chev"></i>
                </a>
                <div class="collapse submenu" id="postsMenu">
                    <ul class="nav flex-column">
                        <li><a class="nav-link" href="#">All Posts</a></li>
                        <li><a class="nav-link" href="#">Add New</a></li>
                        <li><a class="nav-link" href="#">Categories</a></li>
                        <li><a class="nav-link" href="#">Tags</a></li>
                    </ul>
                </div>
            </li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-window-stack"></i> Pages</a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-images"></i> Media</a></li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="bi bi-chat-dots"></i> Comments
                    <span class="badge bg-danger rounded-pill ms-auto">7</span></a>
            </li>
        </ul>

        <div class="nav-section">Manage</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people"></i> Users</a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-palette"></i> Appearance</a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-plug"></i> Plugins</a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-gear"></i> Settings</a></li>
        </ul>

        <div class="sidebar-footer">
            <div class="d-flex justify-content-between mb-1"><span>Storage</span><span>6.2 / 10 GB</span></div>
            <div class="progress" style="height:6px;">
                <div class="progress-bar" style="width:62%"></div>
            </div>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="backdrop"></div>

    <!-- ================= MAIN ================= -->
    <div class="main">

        <!-- Top bar -->
        <nav class="topbar navbar navbar-expand px-3 px-lg-4 py-2">
            <button class="btn btn-light me-3" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>

            <form class="d-none d-md-flex flex-grow-1" style="max-width:380px;" onsubmit="return false;">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="search" class="form-control bg-light border-0" placeholder="Search content..."
                        id="globalSearch">
                </div>
            </form>

            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item dropdown">
                    <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell fs-5"></i>
                        <span
                            class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:280px;">
                        <li>
                            <h6 class="dropdown-header">Notifications</h6>
                        </li>
                        <li><a class="dropdown-item small" href="#"><strong>Maria</strong> commented on "Spring
                                Launch"</a></li>
                        <li><a class="dropdown-item small" href="#">Backup completed successfully</a></li>
                        <li><a class="dropdown-item small" href="#">3 plugins have updates</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar">AD</span>
                        <span class="d-none d-sm-inline">Admin</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="#"><i
                                    class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- Content -->
        <main class="p-3 p-lg-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h1 class="h3 mb-0">Dashboard</h1>
                    <small class="text-muted">Welcome back — here's what's happening on your site.</small>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newPostModal">
                    <i class="bi bi-plus-lg me-1"></i> New Post
                </button>
            </div>

            <!-- Stat cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i
                                    class="bi bi-file-earmark-text"></i></span>
                            <div>
                                <div class="text-muted small">Total Posts</div>
                                <div class="fs-4 fw-semibold">248</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-eye"></i></span>
                            <div>
                                <div class="text-muted small">Page Views</div>
                                <div class="fs-4 fw-semibold">18.4k <small class="text-success fs-6"><i
                                            class="bi bi-arrow-up-short"></i>12%</small></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i
                                    class="bi bi-chat-dots"></i></span>
                            <div>
                                <div class="text-muted small">Comments</div>
                                <div class="fs-4 fw-semibold">1,092</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <span class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-people"></i></span>
                            <div>
                                <div class="text-muted small">Subscribers</div>
                                <div class="fs-4 fw-semibold">3,570</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <!-- Traffic -->
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div
                            class="card-header bg-transparent border-0 pt-3 d-flex justify-content-between align-items-center">
                            <h2 class="h6 mb-0">Weekly Traffic</h2>
                            <span class="badge bg-light text-dark">Last 7 days</span>
                        </div>
                        <div class="card-body">
                            <div class="bar-chart" id="trafficChart"></div>
                        </div>
                    </div>
                </div>
                <!-- Quick draft -->
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header bg-transparent border-0 pt-3">
                            <h2 class="h6 mb-0">Quick Draft</h2>
                        </div>
                        <div class="card-body">
                            <form id="quickDraft">
                                <div class="mb-2"><input type="text" class="form-control" placeholder="Title"
                                        required></div>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="4" placeholder="What's on your mind?"></textarea>
                                </div>
                                <button class="btn btn-outline-primary w-100" type="submit">Save Draft</button>
                            </form>
                            <div class="alert alert-success d-none mt-3 mb-0 py-2 small" id="draftSaved">Draft saved.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Posts table -->
            <div class="card mb-4">
                <div
                    class="card-header bg-transparent border-0 pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h6 mb-0">Recent Posts</h2>
                    <div class="btn-group btn-group-sm" role="group" id="statusFilter">
                        <button type="button" class="btn btn-outline-secondary active" data-filter="all">All</button>
                        <button type="button" class="btn btn-outline-secondary"
                            data-filter="Published">Published</button>
                        <button type="button" class="btn btn-outline-secondary" data-filter="Draft">Draft</button>
                        <button type="button" class="btn btn-outline-secondary"
                            data-filter="Scheduled">Scheduled</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="postsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-status="Published">
                                <td class="fw-medium">Spring Launch Announcement</td>
                                <td>Maria L.</td>
                                <td>News</td>
                                <td><span class="badge bg-success">Published</span></td>
                                <td>Nov 14, 2026</td>
                                <td class="text-end"><button class="btn btn-sm btn-light"><i
                                            class="bi bi-pencil"></i></button> <button
                                        class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr data-status="Draft">
                                <td class="fw-medium">10 Tips for Better SEO</td>
                                <td>James K.</td>
                                <td>Guides</td>
                                <td><span class="badge bg-secondary">Draft</span></td>
                                <td>Nov 13, 2026</td>
                                <td class="text-end"><button class="btn btn-sm btn-light"><i
                                            class="bi bi-pencil"></i></button> <button
                                        class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr data-status="Scheduled">
                                <td class="fw-medium">Holiday Sale Preview</td>
                                <td>Admin</td>
                                <td>Promotions</td>
                                <td><span class="badge bg-warning text-dark">Scheduled</span></td>
                                <td>Nov 20, 2026</td>
                                <td class="text-end"><button class="btn btn-sm btn-light"><i
                                            class="bi bi-pencil"></i></button> <button
                                        class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr data-status="Published">
                                <td class="fw-medium">Behind the Scenes: Our Team</td>
                                <td>Priya S.</td>
                                <td>Company</td>
                                <td><span class="badge bg-success">Published</span></td>
                                <td>Nov 10, 2026</td>
                                <td class="text-end"><button class="btn btn-sm btn-light"><i
                                            class="bi bi-pencil"></i></button> <button
                                        class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr data-status="Draft">
                                <td class="fw-medium">Year in Review 2026</td>
                                <td>Maria L.</td>
                                <td>News</td>
                                <td><span class="badge bg-secondary">Draft</span></td>
                                <td>Nov 8, 2026</td>
                                <td class="text-end"><button class="btn btn-sm btn-light"><i
                                            class="bi bi-pencil"></i></button> <button
                                        class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <footer class="text-center text-muted small py-3">&copy; 2026 NovaCMS &middot; Built with Bootstrap 5.0.2
            </footer>
        </main>
    </div>

    <!-- New Post Modal -->
    <div class="modal fade" id="newPostModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h5 class="modal-title">New Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Title</label><input type="text"
                            class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Category</label>
                        <select class="form-select">
                            <option>News</option>
                            <option>Guides</option>
                            <option>Promotions</option>
                            <option>Company</option>
                        </select>
                    </div>
                    <div><label class="form-label">Content</label>
                        <textarea class="form-control" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Create</button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('page-styles')
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e2433;
            --sidebar-link: #aab2c5;
            --sidebar-active: #ffffff;
            --accent: #4f7cff;
        }

        body {
            background: #f4f6fb;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: var(--sidebar-link);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .25s ease;
            overflow-y: auto;
        }

        .sidebar .brand {
            padding: 1.1rem 1.5rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .sidebar .brand i {
            color: var(--accent);
        }

        .sidebar .nav-section {
            font-size: .7rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 1.25rem 1.5rem .4rem;
            color: #6c7590;
        }

        .sidebar .nav-link {
            color: var(--sidebar-link);
            padding: .65rem 1.5rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            border-left: 3px solid transparent;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .04);
        }

        .sidebar .nav-link.active {
            color: var(--sidebar-active);
            background: rgba(79, 124, 255, .15);
            border-left-color: var(--accent);
        }

        .sidebar .nav-link .chev {
            margin-left: auto;
            font-size: .75rem;
            transition: transform .2s;
        }

        .sidebar .nav-link[aria-expanded="true"] .chev {
            transform: rotate(90deg);
        }

        .sidebar .submenu .nav-link {
            padding-left: 3.4rem;
            font-size: .9rem;
        }

        .sidebar .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, .08);
            font-size: .85rem;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1030;
        }

        /* ---------- Main ---------- */
        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin .25s ease;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e6e9f2;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main {
                margin-left: 0;
            }

            body.sidebar-open .sidebar {
                transform: none;
            }

            body.sidebar-open .sidebar-backdrop {
                display: block;
            }
        }

        /* Desktop collapse */
        @media (min-width: 992px) {
            body.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-collapsed .main {
                margin-left: 0;
            }
        }

        /* ---------- Cards ---------- */
        .card {
            border: 0;
            box-shadow: 0 1px 3px rgba(20, 30, 60, .06);
            border-radius: .75rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: .75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .bar-chart {
            display: flex;
            align-items: flex-end;
            gap: .6rem;
            height: 180px;
        }

        .bar-chart .bar-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .35rem;
            height: 100%;
            justify-content: flex-end;
        }

        .bar-chart .bar {
            width: 100%;
            background: var(--accent);
            border-radius: .35rem .35rem 0 0;
            opacity: .85;
            transition: opacity .15s;
        }

        .bar-chart .bar:hover {
            opacity: 1;
        }

        .table> :not(caption)>*>* {
            padding: .85rem 1rem;
            vertical-align: middle;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            background: #dfe5f5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #4a5680;
            font-size: .85rem;
        }
    </style>
@endsection

@section('page-scripts')
    <script>
        // Sidebar toggle (offcanvas on mobile, collapse on desktop)
        const body = document.body;
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            if (window.innerWidth >= 992) body.classList.toggle('sidebar-collapsed');
            else body.classList.toggle('sidebar-open');
        });
        document.getElementById('backdrop').addEventListener('click', () => body.classList.remove('sidebar-open'));

        // Active nav link
        document.querySelectorAll('.sidebar .nav-link:not([data-bs-toggle])').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                document.querySelectorAll('.sidebar .nav-link').forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                if (window.innerWidth < 992) body.classList.remove('sidebar-open');
            });
        });

        // Traffic chart
        const data = [{
            d: 'Mon',
            v: 62
        }, {
            d: 'Tue',
            v: 78
        }, {
            d: 'Wed',
            v: 55
        }, {
            d: 'Thu',
            v: 90
        }, {
            d: 'Fri',
            v: 84
        }, {
            d: 'Sat',
            v: 48
        }, {
            d: 'Sun',
            v: 40
        }];
        document.getElementById('trafficChart').innerHTML = data.map(x =>
            `<div class="bar-col"><div class="bar" style="height:${x.v}%" title="${x.v * 40} views"></div><small class="text-muted">${x.d}</small></div>`
        ).join('');

        // Table filter + search
        const rows = [...document.querySelectorAll('#postsTable tbody tr')];
        let statusFilter = 'all',
            query = '';

        function applyFilters() {
            rows.forEach(r => {
                const okStatus = statusFilter === 'all' || r.dataset.status === statusFilter;
                const okQuery = r.textContent.toLowerCase().includes(query);
                r.style.display = okStatus && okQuery ? '' : 'none';
            });
        }
        document.querySelectorAll('#statusFilter button').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#statusFilter button').forEach(b => b.classList.remove(
                'active'));
                btn.classList.add('active');
                statusFilter = btn.dataset.filter;
                applyFilters();
            });
        });
        document.getElementById('globalSearch').addEventListener('input', e => {
            query = e.target.value.trim().toLowerCase();
            applyFilters();
        });

        // Quick draft
        document.getElementById('quickDraft').addEventListener('submit', e => {
            e.preventDefault();
            const note = document.getElementById('draftSaved');
            note.classList.remove('d-none');
            e.target.reset();
            setTimeout(() => note.classList.add('d-none'), 2500);
        });
    </script>
@endsection --}}
