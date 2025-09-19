<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Showcase')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f7f7fa;
        }
        .navbar, .card-header, .nav-tabs .nav-link.active {
            background: #f37021 !important;
            color: #fff !important;
        }
        .navbar .navbar-brand {
            color: #fff !important;
        }
        .nav-tabs .nav-link {
            color: #ffffffff;
            border-radius: 8px 8px 0 0;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #fff !important;
            border: none;
        }
        .card {
            border-radius: 18px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.07);
        }
        .card-header {
            border-radius: 18px 18px 0 0 !important;
            border-bottom: none;
        }
        .form-check-input:checked {
            background-color: #f37021;
            border-color: #f37021;
        }
        .btn-primary, .btn-primary:active, .btn-primary:focus {
            background: #f37021;
            border-color: #f37021;
        }
        .alert-info {
            background: #eaf6fb;
            color: #31708f;
            border: none;
        }
        .tab-content {
            background: #fff;
            border-radius: 0 0 18px 18px;
            box-shadow: none;
        }
        label.col-form-label {
            color: #f37021;
            font-weight: 500;
        }
        .form-control:focus {
            border-color: #f37021;
            box-shadow: 0 0 0 0.2rem rgba(243,112,33,.15);
        }
        .navbar .navbar-toggler {
            border: none;
        }
        .navbar .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(243,112,33, 1)' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4 sticky-top" style="background: #f37021;">
        <div class="container-fluid px-4 d-flex align-items-center justify-content-between">
            <a class="navbar-brand fw-bold text-white me-3 p-0" href="#" style="font-size: 1.6rem;">
                <img src="https://travproconnect.com/img/trav_logo.png" alt="TravPro Logo" style="height: 38px; width: auto; display: block;">
            </a>
            <nav class="menu-bar flex-grow-1 d-flex justify-content-center align-items-center gap-2" aria-label="Main menu" style="background: transparent; box-shadow: none; padding: 0;">
                <a href="/showcase" class="menu-link fw-semibold text-white text-decoration-underline">Edit Showcase</a>
                <span class="mx-2 text-white">|</span>
                <a href="{{ route('showcase.view') }}" class="menu-link text-white">View My Showcase</a>
                <span class="mx-2 text-white">|</span>
                <a href="#" class="menu-link text-white">+ Add Offers</a>
                <span class="mx-2 text-white">|</span>
                <a href="#" class="menu-link text-white">Offer Archive</a>
                <span class="mx-2 text-white">|</span>
                <a href="#" class="menu-link text-white">Chat</a>
                <span class="mx-2 text-white">|</span>
                <a href="#" class="menu-link text-white">Analytics</a>
                <span class="mx-2 text-white">|</span>
                <a href="#" class="menu-link text-white">Meetings</a>
            </nav>
            <div class="d-flex align-items-center ms-3 gap-3">
                <a href="#" id="notificationBtn" class="text-white position-relative" style="font-size: 1.5rem;">
                    <i class="bi bi-bell-fill"></i>
                </a>
    <!-- Notification Sidebar & Overlay -->
    <div id="notificationOverlay" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.25); z-index:2000;"></div>
    <aside id="notificationSidebar" style="display:none; position:fixed; top:0; right:0; width:340px; height:100vh; background:#f8fafb; box-shadow:-2px 0 16px rgba(0,0,0,0.08); z-index:2100; transition:right 0.3s;">
        <div class="d-flex border-bottom" style="background:#fff;">
            <button id="notifTab" class="flex-fill py-2 border-0 bg-transparent fw-semibold" style="outline:none;">NOTIFICATIONS</button>
            <button id="annTab" class="flex-fill py-2 border-0 bg-transparent text-secondary" style="outline:none;">ANNOUNCEMENTS</button>
        </div>
        <div id="notifContent" class="p-3">
            <div class="alert alert-warning small mb-0">We don't have anything to show you right now!<br>But when we do, we'll be sure to let you know.<br>Talk to you soon!</div>
        </div>
        <div id="annContent" class="p-3" style="display:none;">
            <div class="alert alert-info small mb-0">No announcements at this time.</div>
        </div>
        <button id="closeNotifSidebar" class="btn btn-light position-absolute" style="bottom:16px; right:16px;">CLOSE</button>
    </aside>
    <script>
        const notifBtn = document.getElementById('notificationBtn');
        const notifSidebar = document.getElementById('notificationSidebar');
        const notifOverlay = document.getElementById('notificationOverlay');
        const closeNotifSidebar = document.getElementById('closeNotifSidebar');
        const notifTab = document.getElementById('notifTab');
        const annTab = document.getElementById('annTab');
        const notifContent = document.getElementById('notifContent');
        const annContent = document.getElementById('annContent');
        notifBtn.addEventListener('click', function(e) {
            e.preventDefault();
            notifSidebar.style.display = 'block';
            notifOverlay.style.display = 'block';
        });
        notifOverlay.addEventListener('click', function() {
            notifSidebar.style.display = 'none';
            notifOverlay.style.display = 'none';
        });
        closeNotifSidebar.addEventListener('click', function() {
            notifSidebar.style.display = 'none';
            notifOverlay.style.display = 'none';
        });
        notifTab.addEventListener('click', function() {
            notifTab.classList.add('fw-semibold');
            notifTab.classList.remove('text-secondary');
            annTab.classList.remove('fw-semibold');
            annTab.classList.add('text-secondary');
            notifContent.style.display = 'block';
            annContent.style.display = 'none';
        });
        annTab.addEventListener('click', function() {
            annTab.classList.add('fw-semibold');
            annTab.classList.remove('text-secondary');
            notifTab.classList.remove('fw-semibold');
            notifTab.classList.add('text-secondary');
            notifContent.style.display = 'none';
            annContent.style.display = 'block';
        });
    </script>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="rounded-circle bg-white d-inline-block text-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-person" style="color: #f37021; font-size: 1.7rem; line-height: 38px;"></i>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><a class="dropdown-item" href="#">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <style>
        .menu-bar {
            background: #f37021;
        }
        .menu-link {
            color: #fff;
            font-size: 1.08rem;
            padding: 0 2px;
            transition: text-decoration 0.2s;
        }
        .menu-link:hover, .menu-link:focus {
            text-decoration: underline;
            color: #fff;
        }
        .menu-link.fw-semibold {
            font-weight: 600;
        }
        .menu-link.text-decoration-underline {
            text-decoration: underline;
        }
    </style>
    <main>
        @yield('content')
    </main>
    <footer class="text-center py-4 text-muted">
    <small>Terms & Privacy Policy</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
