<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','KasApp')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { min-height: 100vh; background: linear-gradient(120deg,#f6d365,#fda085); }
    .glass {
      backdrop-filter: blur(8px);
      background: rgba(255,255,255,0.7);
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0,0,0,.08);
    }
    .brand {
      background: linear-gradient(45deg,#6a11cb,#2575fc);
      -webkit-background-clip: text; background-clip: text; color: transparent;
      font-weight: 800; letter-spacing:.5px;
    }
    .nav-pills .nav-link.active { background: linear-gradient(45deg,#6a11cb,#2575fc); }
    .badge-soft { background: rgba(106,17,203,.1); color:#6a11cb; }
    .btn-primary {
      background: linear-gradient(45deg,#6a11cb,#2575fc); border:0;
      box-shadow: 0 6px 14px rgba(37,117,252,.3);
    }
    .btn-outline-light:hover { color:#333; background:#fff; }
  </style>
  @stack('head')
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="{{ route('siswas.index') }}">KasApp</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto nav-pills">
        <li class="nav-item">
          <a class="nav-link {{ request()->is('siswas*') ? 'active' : '' }}" href="{{ route('siswas.index') }}">Siswa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('kas*') ? 'active' : '' }}" href="{{ route('kas.index') }}">Kas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('bulan-kas*') ? 'active' : '' }}" href="{{ route('bulan-kas.index') }}">Bulan Kas</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
  <div class="glass p-4">
    @include('partials.flash')
    @yield('content')
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
