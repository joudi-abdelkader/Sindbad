<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome to Sindbad Travel</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <link rel="stylesheet" href="landing.css" />
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #092F4E;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="img/092F4E.png" alt="Sindbad Logo" style="max-width: 100px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sindbadNavbar" aria-controls="sindbadNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="sindbadNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item mx-2">
            <a class="nav-link" href="login.php">Login</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="register.php">Sing_Up</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>


    <!-- Hero Section -->
    <header class="hero d-flex align-items-center text-center text-white" style="padding-top: 150px;">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Travel. Connect. Experience.</h1>
            <p class="lead mb-4">
                Find verified local hosts, explore hidden gems, and make unforgettable memories.
            </p>
            <a href="login.php" class="btn btn-primary btn-lg mx-2">Log In</a>
            <a href="register.php" class="btn btn-primary btn-lg mx-2">Sign Up</a>
        </div>
    </header>

    <!-- Features Section -->
    <section class="features py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Authentic Exchange</h5>
                            <p class="card-text">
                                Stay with locals and experience real culture firsthand.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Secure Payments</h5>
                            <p class="card-text">
                                Our escrow system keeps your deposit safe until check-in.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Verified Hosts</h5>
                            <p class="card-text">
                                All hosts are screened for your comfort and security.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function() {
            // Only on small screens (width less than 992px)
            if (window.innerWidth < 992) {
                var navCollapse = document.getElementById('sindbadNavbar');
                if (navCollapse.classList.contains('show')) {
                    var toggler = document.querySelector('.navbar-toggler');
                    toggler.click();
                }
            }
        });
    </script>
</body>

</html>