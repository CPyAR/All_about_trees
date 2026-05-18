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
       
        <a class="navbar-brand text-dark" href="">Admin</a>

        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

      
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= url_is('/dashboard') ? 'active --bs-secondary-bg text-success' :'bg-gray-100'?> " href="/dashboard">Dashboard</a>
                </li>
            </ul>
        </div>
        <div class="position-relative">
            <button  onclick="sign_in()" type="button" class="btn btn-light mb-3 btn-s">
                Sign out </button>
        </div>
    </div>
</nav>
