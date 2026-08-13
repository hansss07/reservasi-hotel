<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" integrity="sha384-dpuaG1suU0eT09tx5plTaGMLBsfDLzUCCUXOY2j/LSvXYuG6Bqs43ALlhIqAJVRb" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
      .nav-link{
        font-size: 20px;
      }
    body {
      background: linear-gradient(to bottom, #00ffff 0%, #0000ff 100%);
      color: white;
      margin: 0;
      min-height: 100vh; /* Mengatur tinggi minimum layar */
      display: flex;
      flex-direction: column;
  }
    
    html, body {
    height: auto;
  }

  .container {
    flex: 1; /* Memastikan kontainer mengisi ruang kosong */
    margin-top: 20px;
  }

  footer {
    background: #0000ff;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: auto; /* Menempatkan footer di bagian bawah */
  }

  footer p {
    margin: 0;
    font-size: 0.9rem;
  }


    </style>

  <title>Stay-EASY | {{ $title }}</title>
  </head>
  <body>

  <nav class="navbar navbar-expand-lg navbar-black bg-info">
    <div class="container-lg">
        <a class="navbar-brand" href="/home">
          <img src="{{ asset('backend/images/logo2.png') }}" width="200px" height="80px"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon"></span>
        </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ ($title === "Home") ? 'active' : '' }}" href="/home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ ($title === "About") ? 'active' : '' }}" href="/about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ ($title === "Galeri") ? 'active' : '' }}" href="/galeri">Galeri</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ ($title === "Contact") ? 'active' : '' }}" href="/kontak">Contact</a>
        </li>
      </ul>

      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ ($title === "Login") ? 'active' : '' }}" href="/login"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        </li>
      </ul>
    </div>
    </div>
  </nav>

  <div class="container mt-4">
    @yield('container')
  </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!-- sweetalert -->
<script src="{{ asset('sweetalert/sweetalert2.all.min.js') }}"></script>
    <!-- sweetalert End -->
    <!-- Konfirmasi Success -->
    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}"
        });
    </script>
    @endif
    <!-- konfirmasi success End -->
    <footer>
        <div class="footer-container">
            <p>&copy; 2024 Stay-EASY. All Rights Reserved.</p>
        </div>
    </footer>

  </body>
</html>