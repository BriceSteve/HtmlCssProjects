
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a href="" class="navbar-brand">Tutorial Republic</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav">
          <a href="/" class="nav-item nav-link <?= urlIs('/')?'active':''?>">Home</a>
          <a href="/about" class="nav-item nav-link <?= urlIs('/about')?'active':''?>">About</a>
          <a href="/notes" class="nav-item nav-link <?= urlIs('/notes')?'active':''?>">Notes</a>
          <a href="/contact" class="nav-item nav-link <?= urlIs('/contact')?'active':''?>">Contact</a>
        </div>
      </div>
    </div>
  </nav>