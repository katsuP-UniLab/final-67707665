<template>
  <nav class="navbar navbar-expand-lg border-bottom border-body" style="background: #fe6e6f !important;">
    <div class="container">
      <a class="navbar-brand" href="#" style="color: whitesmoke !important;">Navbar</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item dropdown"></li>
          <li class="nav-item">
            <a class="nav-link" href="/employee" style="color: whitesmoke !important;">Employee</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="/employee/show"
              style="color: whitesmoke !important;">Show Employee</a>
          </li>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
          <button class="btn btn-success" type="submit">Search</button>
        </form>
      </div>
    </div>
  </nav>
</template>
