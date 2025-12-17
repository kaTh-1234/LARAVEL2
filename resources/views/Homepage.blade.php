<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Homepage</title>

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
        <li class="nav-item">
            <a class="nav-link active" href="/home">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/about">About</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/contact">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="container my-5">
    <div class="p-5 bg-light rounded-3">
        <h1 class="display-5">Welcome to My Website!</h1>
        <p class="lead">
            Learn Laravel and web development with hands-on projects designed for beginners.
        </p>
        <a href="/about" class="btn btn-outline-secondary">Learn More</a>
    </div>
</div>

<!-- Features Section -->
<div class="container mb-5">
    <div class="row text-center">
        <div class="col-md-4">
            <h4>Easy Tutorials</h4>
            <p>Simple and beginner-friendly Laravel tutorials.</p>
        </div>
        <div class="col-md-4">
            <h4>Hands-on Projects</h4>
            <p>Practice by building real-world applications.</p>
        </div>
        <div class="col-md-4">
            <h4>Supportive Community</h4>
            <p>Learn together with fellow students and developers.</p>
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
