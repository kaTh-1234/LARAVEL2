<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        .bg-pink {
            background-color: #f8c8dc; /* light pink */
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-pink">
  <div class="container">
    <a class="navbar-brand" href="/home">MyWebsite</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="/about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- About Content -->
<div class="container my-5">
    <h1 class="mb-4">About Us</h1>
    <p class="lead">
        We are a team of web developers passionate about teaching Laravel and modern web technologies.
        Our goal is to make web development accessible for everyone.
    </p>

    <div class="row mt-4">
        <div class="col-md-4">
            <h4>Our Mission</h4>
            <p>
                To provide quality learning resources and hands-on projects that help students grow their skills.
            </p>
        </div>

        <div class="col-md-4">
            <h4>Our Story</h4>
            <p>
                Founded in 2020, we started with a simple mission: make web development easier to understand.
            </p>
        </div>

        <div class="col-md-4">
            <h4>Our Values</h4>
            <ul>
                <li>Continuous Learning</li>
                <li>Teamwork</li>
                <li>Innovation</li>
            </ul>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    © 2025 MyWebsite. All Rights Reserved.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
