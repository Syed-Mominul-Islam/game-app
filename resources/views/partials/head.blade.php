<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Live Admin Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- <link rel="icon" href="https://www.nazrulcity.com/images/icons/logo.svg" type="image/x-icon"> -->

    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/main.css')}}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" />

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




   
   
</head>
<body>
    @include('partials.sidebar')
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Topbar -->
        <nav class="navbar topbar navbar-expand navbar-light mb-4 static-top">
            <div class="container-fluid">
                <!-- Sidebar Toggle (Topbar) -->
                <button class="btn btn-link text-dark rounded-circle me-3" id="sidebarToggle">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Topbar Search -->
                <form class="d-none d-sm-inline-block form-inline me-auto ms-md-3 my-2 my-md-0 mw-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </form>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ms-auto">
                    <!-- Dark Mode Toggle -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        <button class="btn btn-link nav-link" id="darkModeToggle">
                            <i class="fas fa-moon fa-fw"></i>
                        </button>
                    </li>
                    
                    <!-- Notifications Dropdown -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell fa-fw"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="badge bg-danger badge-counter">{{ auth()->user()->unreadNotifications->count() }}</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-notifications shadow animated--grow-in" aria-labelledby="alertsDropdown" style="max-height: 500px; overflow-y: auto;">
                            <li>
                                <h6 class="dropdown-header">Notifications Center</h6>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <div id="notificationsContainer">
                                @foreach(auth()->user()->unreadNotifications as $notification)
                                    <li id="notification-{{ $notification->id }}">
                                        <a href="{{ $notification->data['url'] ?? '#' }}" 
                                           class="dropdown-item notification-item" 
                                           data-id="{{ $notification->id }}">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <i class="{{ $notification->data['icon'] ?? 'fas fa-info-circle' }} text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="small text-gray-500">{{ $notification->created_at->diffForHumans() }}</div>
                                                    <span class="fw-bold">{{ $notification->data['message'] ?? 'New notification' }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </div>


                        </ul>
                    </li>

                    
                    <div class="topbar-divider d-none d-sm-block"></div>
                    
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="me-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()->name }}</span>
                            @if(auth()->user()->photo)
                            <img class="img-profile rounded-circle" src="{{ asset(auth()->user()->photo) }}" width="32" height="32">
                            @else
                                        <img class="img-profile rounded-circle" src="https://img.freepik.com/premium-vector/vector-flat-illustration-grayscale-avatar-user-profile-person-icon-profile-picture-suitable-social-media-profiles-icons-screensavers-as-templatex9xa_719432-1256.jpg?semt=ais_hybrid&w=740&q=80" width="32" height="32">

                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                         <li>
                                <a class="dropdown-item" href="{{route('profile.edit')}}" >
                                    <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>
                                    Profile
                                </a>
                            </li>
                            {{--
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#settingsModal-1">
                                    <i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i>
                                    Settings
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw me-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                            </li>
                            --}}
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                 <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>



 <script>
document.addEventListener('DOMContentLoaded', function () {

    // Mark notification as read & redirect on click
    document.querySelectorAll('.notification-item').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            const notificationId = this.getAttribute('data-id');
            const url = this.getAttribute('href');

            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove notification from DOM
                    const notifElem = document.getElementById(`notification-${notificationId}`);
                    if (notifElem) notifElem.remove();

                    // Optionally update badge count
                    updateNotificationBadge();

                    // Redirect
                    window.location.href = url;
                } else {
                    alert('Failed to mark notification as read.');
                }
            })
            .catch(() => alert('Error processing the request.'));
        });
    });

    // Function to update the badge count
    function updateNotificationBadge() {
        const badge = document.querySelector('.nav-link .badge-counter');
        const remaining = document.querySelectorAll('.notification-item').length;
        if (badge) {
            if (remaining > 0) {
                badge.textContent = remaining;
            } else {
                badge.remove();
            }
        }
    }

    // Load more notifications on "Show All Notifications" click
    document.getElementById('showAllNotifications').addEventListener('click', function (e) {
        e.preventDefault();

        const container = document.getElementById('notificationsContainer');
        // You can load all notifications or older notifications via AJAX here

        fetch('/notifications/all')  // You will create this route to return notifications JSON
        .then(response => response.json())
        .then(data => {
            // Clear current notifications and add all notifications (or append)
            container.innerHTML = '';

            data.notifications.forEach(notification => {
                const li = document.createElement('li');
                li.id = `notification-${notification.id}`;
                li.innerHTML = `
                    <a href="${notification.data.url || '#'}" class="dropdown-item notification-item" data-id="${notification.id}">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="${notification.data.icon || 'fas fa-info-circle'} text-primary"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">${notification.created_at_diff}</div>
                                <span class="fw-bold">${notification.data.message}</span>
                            </div>
                        </div>
                    </a>
                `;
                container.appendChild(li);
            });

            // Optionally hide "Show All" link after expanding
            this.style.display = 'none';

            // Re-attach click handlers for new notifications
            attachNotificationClicks();
        });
    });

    function attachNotificationClicks() {
        document.querySelectorAll('.notification-item').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                const notificationId = this.getAttribute('data-id');
                const url = this.getAttribute('href');

                fetch(`/notifications/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const notifElem = document.getElementById(`notification-${notificationId}`);
                        if (notifElem) notifElem.remove();
                        updateNotificationBadge();
                        window.location.href = url;
                    } else {
                        alert('Failed to mark notification as read.');
                    }
                })
                .catch(() => alert('Error processing the request.'));
            });
        });
    }

});
</script>

