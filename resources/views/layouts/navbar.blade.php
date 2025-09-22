<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gradient Navbar</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Boxicons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

  <style>
    .navbar-gradient {
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
      padding: 0.8rem 1rem;
      border-radius: 0 0 1rem 1rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .navbar-gradient .navbar-brand,
    .navbar-gradient .nav-link {
      color: #fff !important;
    }
    .navbar-gradient .nav-link:hover {
      color: #e5e5e5 !important;
    }
    .avatar img {
      border: 2px solid #fff;
      transition: transform 0.2s ease;
    }
    .avatar img:hover {
      transform: scale(1.1);
    }
    .dropdown-menu {
      border-radius: 0.75rem;
      border: none;
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    .dropdown-item:hover {
      background-color: #f5f6fa;
    }
  </style>
</head>
<body class="bg-light">

  {{-- ===== NAVBAR START ===== --}}
  <nav class="navbar navbar-expand-lg navbar-gradient">
    <div class="container-fluid">

      <!-- Brand tanpa teks -->
      <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
        <i class="bx bxs-cube"></i>
      </a>

      <!-- Toggle -->
      <button class="navbar-toggler border-0 text-white" type="button"
              data-bs-toggle="collapse" data-bs-target="#navbarGradient"
              aria-controls="navbarGradient" aria-expanded="false">
        <i class="bx bx-menu bx-sm"></i>
      </button>

      <!-- Navbar Content -->
      <div class="collapse navbar-collapse" id="navbarGradient">
        <!-- User Dropdown (ms-auto untuk ke kanan) -->
        <ul class="navbar-nav mb-2 mb-lg-0 ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
               role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="avatar me-2">
                <img src="{{ asset('assets/img/avatars/1.png') }}" class="rounded-circle" width="40" alt="avatar">
              </div>
              <span class="fw-semibold">Dwiintan</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li class="px-3 py-2">
                <strong>{{ Auth::user()->name ?? 'Dwiintan' }}</strong><br>
                <small class="text-muted">Admin</small>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#"><i class="bx bx-user me-2"></i> Profile</a></li>
              <li><a class="dropdown-item" href="#"><i class="bx bx-cog me-2"></i> Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="#"><i class="bx bx-power-off me-2"></i> Log Out</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  {{-- ===== NAVBAR END ===== --}}


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
