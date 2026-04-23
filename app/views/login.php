<?php require_once __DIR__ . '/../views/header.php'; ?>

<header class="bg-primary text-white text-center py-5 bg-gradient">
    <div class="container">
        <h1 class="display-4 fw-bold">Login</h1>
        <p class="lead">Access Your Student Portal</p>
    </div>
</header>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Student Login</h3>

                        <?php if (isset($error) && $error != null): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
                            <div class="alert alert-success">Registration successful! Please login.</div>
                        <?php endif; ?>

                        <form method="post" action="index.php?action=login">
                            <div class="mb-3">
                                <label for="username" class="form-label">IC Number (Username)</label>
                                <input type="text" class="form-control" id="username" name="username"
                                       placeholder="Enter your IC number" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Enter your password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Login</button>
                            </div>
                        </form>

                        <hr class="my-4">
                        <div class="text-center">
                            <p class="mb-0">Don't have an account?
                                <a href="index.php?action=register" class="text-decoration-none">Register here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../views/footer.php'; ?>