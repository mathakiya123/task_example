<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Laravel CRM</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- FontAwesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container-fluid">

<a class="navbar-brand"
   href="/customer">

Laravel CRM

</a>

<button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
     id="navbarNav">

<ul class="navbar-nav">

<li class="nav-item">

<a class="nav-link"
   href="{{ route('country.index') }}">

Country

</a>

</li>

<li class="nav-item">

<a class="nav-link"
   href="{{ route('states.index') }}">

State

</a>

</li>

<li class="nav-item">

<a class="nav-link"
   href="{{ route('city.index') }}">

City

</a>

</li>

<li class="nav-item">

<a class="nav-link"
   href="{{ route('customers.index') }}">

Customer

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- Main Content -->

<div class="container mt-4">

@yield('content')

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>


























