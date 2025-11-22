<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Frontend App')</title>

  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Axios CDN -->
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    * {
      font-family: 'Inter', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
    }

    .navbar {
      background: rgba(255, 255, 255, 0.95) !important;
      backdrop-filter: blur(10px);
      box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
      border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }

    .navbar-brand {
      font-weight: 700;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      font-size: 1.3rem;
    }

    .nav-link {
      color: #4a5568 !important;
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
      margin: 0 8px;
    }

    .nav-link:hover {
      color: #667eea !important;
      transform: translateY(-2px);
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 80%;
    }

    .main-wrapper {
      min-height: calc(100vh - 76px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: none;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 70px rgba(0, 0, 0, 0.25);
    }

    .card h4 {
      color: #2d3748;
      font-weight: 700;
      margin-bottom: 1.5rem;
      font-size: 1.8rem;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .form-label {
      color: #4a5568;
      font-weight: 600;
      font-size: 0.9rem;
      margin-bottom: 0.5rem;
    }

    .form-control {
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      padding: 12px 16px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      background: #f8fafc;
    }

    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
      background: white;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 12px;
      padding: 12px 32px;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
      width: 100%;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    .btn-primary:active {
      transform: translateY(0);
    }

    .alert {
      border: none;
      border-radius: 12px;
      padding: 14px 18px;
      font-weight: 500;
      margin-bottom: 1.5rem;
    }

    .alert-success {
      background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
      color: white;
    }

    .alert-danger {
      background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
      color: white;
    }

    .input-group {
      position: relative;
    }

    .toggle-password {
      color: #a0aec0;
      transition: color 0.3s ease;
      font-size: 1.1rem;
    }

    .toggle-password:hover {
      color: #667eea;
    }

    #captchaQuestion {
      color: #2d3748;
      font-weight: 600;
      font-size: 1rem;
      padding: 12px;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
      border-radius: 12px;
      border-left: 4px solid #667eea;
    }

    .position-relative .bi {
      z-index: 10;
    }

    /* Animated background particles */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
      pointer-events: none;
      z-index: -1;
    }

    .container {
      position: relative;
    }

    /* Modal fixes - IMPORTANT for clickability */
    .modal-backdrop { z-index: 20000 !important; }
.modal { z-index: 20001 !important; }
.modal-dialog { z-index: 20002 !important; }
.modal-content { z-index: 20003 !important; }


    .modal-content {
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(20px);
      border: none;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      position: relative;
    }

    .modal-header {
      border-bottom: 1px solid rgba(102, 126, 234, 0.2);
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    }

    .modal-title {
      color: #2d3748;
      font-weight: 700;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .modal-footer {
      border-top: 1px solid rgba(102, 126, 234, 0.2);
    }

    /* Ensure navbar doesn't overlap modal */
    .navbar {
      z-index: 1030 !important;
    }

    /* Ensure main wrapper doesn't overlap modal */
   

    @media (max-width: 768px) {
      .card h4 {
        font-size: 1.5rem;
      }
      
      .navbar-brand {
        font-size: 1.1rem;
      }
    }
  </style>

  <script>
    // Set your backend API base URL here
    const API_BASE = 'http://localhost:8000/api';

    // Token handling
    function setApiToken(token) {
        if(!token) {
            delete axios.defaults.headers.common['Authorization'];
            localStorage.removeItem('api_token');
            return;
        }
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
        localStorage.setItem('api_token', token);
    }

    // Restore token on page load
    const savedToken = localStorage.getItem('api_token');
    if(savedToken) {
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + savedToken;
    }
  </script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">
      <i class="bi bi-shield-lock-fill me-2"></i>User Management System
    </a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('login') }}">Login</a></li>
      <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('register') }}">Register</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" id="logout-link" href="#" style="display:none">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="main-wrapper">
  <div class="container py-4">
    @yield('content')
  </div>
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

<script>
// Second script

const logoutLink = document.getElementById('logout-link');

if (savedToken) {
    axios.defaults.headers.common['Authorization'] = 'Bearer ' + savedToken;
    if (logoutLink) logoutLink.style.display = 'inline-block';

    document.querySelectorAll('a[href="{{ route('login') }}"], a[href="{{ route('register') }}"]')
        .forEach(el => el.style.display = 'none');
}

if (logoutLink) {
    logoutLink.addEventListener('click', async function(e) {
        e.preventDefault();
        try {
            await axios.post(API_BASE + '/logout');
        } catch (err) {
            console.error(err);
        }
        localStorage.removeItem('api_token');
        delete axios.defaults.headers.common['Authorization'];
        window.location = '/login';
    });
}

</script>

</body>
</html>