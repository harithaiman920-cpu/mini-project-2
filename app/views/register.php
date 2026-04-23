<?php require_once __DIR__ . '/../views/header.php'; ?>

<header class="bg-primary text-white text-center py-5 bg-gradient">
    <div class="container">
        <h1 class="display-4 fw-bold">Register</h1>
        <p class="lead">Create a new account</p>
    </div>
</header>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Student Registration</h3>

                        <?php if (isset($error) && $error != null): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="post" action="index.php?action=register">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       placeholder="Enter your full name" required>
                            </div>

                            <div class="mb-3">
                                <label for="ic" class="form-label">IC Number</label>
                                <input type="text" class="form-control" id="ic" name="ic"
                                       placeholder="Enter your IC number" required>
                            </div>

                            <div class="mb-3">
                                <label for="program" class="form-label">Program</label>
                                <select class="form-select" id="program" name="program" required>
                                    <option value="" disabled selected>Select your program</option>
                                    <option value="JTMK">Jabatan Teknologi Maklumat & Komunikasi</option>
                                    <option value="JKE">Jabatan Kejuruteraan Elektrik</option>
                                    <option value="JKM">Jabatan Kejuruteraan Mekanikal</option>
                                    <option value="JP">Jabatan Perdagangan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Enter your password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Register</button>
                            </div>
                        </form>

                        <hr class="my-4">
                        <div class="text-center">
                            <p class="mb-0">Already have an account?
                                <a href="index.php?action=login" class="text-decoration-none">Login here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../views/footer.php'; ?>