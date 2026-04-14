

<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>

<script>
    function sign_up() {
        window.open("sign_up", "_blank");
    }

    function sign_in() {
        window.open("sign_in", "_blank");
    }
</script>
<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #f8f9fa;">
    <div class="container">
        <!-- Brand 
        <a class="navbar-brand text-dark" href="">My Project</a>
-->
        <!-- Hamburger toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Collapsible menu -->
        <!-- ToDo: define css -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?php if($currentPage == '/') echo 'active'; if ($_SERVER['REQUEST_URI']=== '/') {echo (' text-success');}?>" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('tree_tack') ? 'active --bs-secondary-bg text-success' :'bg-gray-100'?> " href="/tree_track">Tree Track</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('album') ? 'active --bs-secondary-bg text-success' :'bg-gray-100'?> " href="/album">Album</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('about') ? 'active --bs-secondary-bg text-success' :'bg-gray-100'?> " href="/about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('contact') ? 'active --bs-secondary-bg text-success' :'bg-gray-100'?> " href="/contact">Contact</a>
                </li>
                
              
                <!-- ToDo: add map-->
            </ul>
        </div>
        <div class="position-relative">
            <button  onclick="sign_up()" type="button" class="btn btn-light mb-3 btn-s">
                Sign up </button>
        </div>
        <div class="position-relative">
            <button  onclick="sign_in()" type="button" class="btn btn-light mb-3 btn-s">
                Sign in </button>
        </div>
    </div>
</nav>




