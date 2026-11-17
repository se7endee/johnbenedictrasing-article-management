 <header class="top-header d-flex align-items-center justify-content-between px-3">
     <div class="d-flex align-items-center gap-3">
         <button class="btn btn-light btn-sm shadow-sm" onclick="toggleSidebar()">
             <i class="bi bi-list fs-5"></i>
         </button>
         <h5 class="mb-0 fw-semibold">My App</h5>
     </div>

     <div class="d-none d-md-block flex-grow-1 mx-4" style="max-width: 400px;">
         <div class="input-group input-group-sm">
             <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
             <input type="text" class="form-control bg-light border-start-0" placeholder="Search...">
         </div>
     </div>

     <div class="d-flex align-items-center gap-2 fs-6">
         <div class="d-flex align-items-center">
             <div class="fw-bold" style="font-size: 13px">
                 <p>Ipsum Dolor</p>

                 <a class="btn btn-link p-0 d-flex fw-bold align-items-center"
                     style="font-size: 13px; margin-top: -5px; color: red">
                     <p class="bi bi-box-arrow-in-left" style="font-size: 15px"></p>Log Out
                 </a>
             </div>
         </div>
         <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle me-2" width="37" height="37">

     </div>
 </header>

 <div class="wrapper">
     <!-- Main Content -->
     <div class="main-content">
         <h1 class="mb-4">Main Content Area</h1>
         <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et
             dolore magna aliqua.</p>
         <!-- Add more content here -->
     </div>

     <!-- Sidebar -->
     <div class="sidebar" id="sidebar">
         {{-- <div class="sidebar-header p-3">
             <div class="d-flex align-items-center justify-content-between">
                 <h5 class="mb-0">Dashboard</h5>
                 <div class="d-flex gap-2">
                     <button class="btn btn-sm btn-light">
                         <i class="bi bi-gear"></i>
                     </button>
                     <button class="btn btn-sm btn-light">
                         <i class="bi bi-bell"></i>
                     </button>
                 </div>
             </div>
         </div> --}}

         <!-- User Profile -->
         {{-- <div class="p-3 border-bottom">
             <div class="d-flex align-items-center">
                 <img src="{{ asset('assets/images/einstein.jpg') }}" class="rounded-circle me-2" width="40"
                     height="40">
                 <div>
                     <h6 class="mb-0">John Doe</h6>
                     <small class="text-muted">
                         <span class="user-status"></span>
                         Online
                     </small>
                 </div>
             </div>
         </div> --}}

         <!-- Navigation -->
         <nav class="nav flex-column mt-2">
             <a href="#" class="nav-link active">
                 <i class="bi bi-house me-2"></i>
                 Dashboard
             </a>
             <a href="#" class="nav-link">
                 <i class="bi bi-person me-2 active"></i>
                 Profile
             </a>
             <a href="#" class="nav-link d-flex justify-content-between align-items-center">
                 <div>
                     <i class="bi bi-chat me-2"></i>
                     Messages
                 </div>
                 <span class="notification-badge">3</span>
             </a>
             <a href="#" class="nav-link">
                 <i class="bi bi-calendar me-2"></i>
                 Calendar
             </a>
             <a href="#" class="nav-link">
                 <i class="bi bi-graph-up me-2"></i>
                 Analytics
             </a>
             <a href="#" class="nav-link">
                 <i class="bi bi-folder me-2"></i>
                 Projects
             </a>
         </nav>

         <!-- Recent Activity -->
         <div class="p-3 mt-3">
             <h6 class="text-muted mb-3">Recent Activity</h6>
             <div class="d-flex align-items-center mb-3">
                 <div class="bg-light rounded p-2 me-2">
                     <i class="bi bi-file-text"></i>
                 </div>
                 <div>
                     <small class="d-block">Updated Project Files</small>
                     <small class="text-muted">2 hours ago</small>
                 </div>
             </div>
             <div class="d-flex align-items-center">
                 <div class="bg-light rounded p-2 me-2">
                     <i class="bi bi-people"></i>
                 </div>
                 <div>
                     <small class="d-block">Team Meeting</small>
                     <small class="text-muted">4 hours ago</small>
                 </div>
             </div>
         </div>
     </div>
 </div>


 @section('page-styles')
     <style>
         :root {
             --header-height: 60px;
             --sidebar-width: 300px;
         }

         .top-header {
             position: fixed;
             top: 0;
             left: 0;
             right: 0;
             height: var(--header-height);
             background: #ffffff;
             border-bottom: 1px solid #e5e7eb;
             box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
             z-index: 1030;
             /* above the sidebar */
         }

         .wrapper {
             display: flex;
             min-height: 100vh;
             padding-top: var(--header-height);
         }

         .main-content {
             flex: 1;
             padding: 20px;
             margin-left: var(--sidebar-width);
             transition: margin-left 0.3s;
         }

         .main-content.expanded {
             margin-left: 0;
         }

         .sidebar {
             width: var(--sidebar-width);
             background: #ffffff;
             border-right: 1px solid #e5e7eb;
             height: calc(100vh - var(--header-height));
             position: fixed;
             top: var(--header-height);
             left: 0;
             transition: transform 0.3s;
             box-shadow: 5px 0 15px rgba(0, 0, 0, 0.05);
             overflow-y: auto;
             z-index: 1020;
         }

         .sidebar.collapsed {
             transform: translateX(-100%);
         }

         .toggle-btn {
             position: fixed;
             left: 310px;
             top: 20px;
             z-index: 1000;
             transition: left 0.3s;
         }

         .toggle-btn.collapsed {
             left: 20px;
         }

         .nav-link {
             color: #4b5563;
             padding: 0.75rem 1.25rem;
             transition: all 0.2s;
         }

         .nav-link:hover {
             background: #f3f4f6;
             color: #1f2937;
         }

         .nav-link.active {
             background: #e5e7eb;
             color: #1f2937;
             font-weight: 500;
         }

         .sidebar-header {
             border-bottom: 1px solid #e5e7eb;
         }

         .notification-badge {
             background: #ef4444;
             color: white;
             padding: 0.25rem 0.5rem;
             border-radius: 9999px;
             font-size: 0.75rem;
         }

         .user-status {
             width: 10px;
             height: 10px;
             background: #10b981;
             border-radius: 50%;
             display: inline-block;
             margin-right: 5px;
         }

         @media (max-width: 768px) {
             .sidebar {
                 width: 100%;
             }

             .main-content {
                 margin-left: 0;
             }
         }
     </style>
 @endsection

 @section('page-scripts')
     <script>
         function toggleSidebar() {
             document.getElementById('sidebar').classList.toggle('collapsed');
             document.getElementById('mainContent').classList.toggle('expanded');
         }
     </script>
 @endsection
