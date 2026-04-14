<?php
require(MASTER_ROOT .'src/partials/head.php');
?>
<?php
require(MASTER_ROOT .'src/partials/nav.php');
?>
<?php
require(MASTER_ROOT .'src/partials/header.php');
?>
    <main >
    <div class="d-flex justify-content-center">


            <!-- Your content -->

            <div class=" mb-3">
                <form class="row g-3 align-items-center">
                    <div class=" mb-3" >
                    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

                        <label for="floatingInput" class="col-form-label-sm  g-3">Email address</label>
                        <input
                                type="email"
                                class="form-control"
                                id="floatingInput"
                                placeholder="name@example.com"
                                required
                        />

                    </div>
                    <div class="form-floating">
                        <label for="floatingPassword" class="col-form-label-sm ">Password</label>
                        <input
                                type="password"
                                class="form-control"
                                id="floatingPassword"
                                placeholder="Password"
                        />

                    </div>
                    <div class="form-check text-start my-3">
                        <label class="col-form-label-sm " for="checkDefault">
                        <input
                                class="form-check-input"
                                type="checkbox"
                                value="remember-me"
                                id="checkDefault"
                        />

                            Remember me
                        </label>
                    </div>
                    <div class="mb-3 text-center">
                    <button class="btn btn-light mb-3 btn-sm" type="submit">
                        Sign in
                    </button>
                    </div>
                </form>
        </div>
    </div>
    </main>


<?php
require(MASTER_ROOT .'src/partials/footer.php');
?>