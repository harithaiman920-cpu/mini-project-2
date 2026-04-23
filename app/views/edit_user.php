<?php require_once __DIR__ . '/../views/header.php'; ?>

<header class="bg-primary text-white text-center py-5 bg-gradient">
    <div class="container">
        <h1 class="display-4 fw-bold">Edit User</h1>
        <p class="lead">Update user information</p>
    </div>
</header>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Edit Details</h3>
                        
                        <?php if (isset($error) && $error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="post" action="index.php?action=edit&id=<?php echo $student['id']; ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" 
                                       value="<?php echo htmlspecialchars($student['name']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="ic" class="form-label">NRIC</label>
                                <input type="text" class="form-control" name="ic" 
                                       value="<?php echo htmlspecialchars($student['nric']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="program" class="form-label">Program</label>
                                <select class="form-select" name="program" required>
                                    <option value="" disabled>Select program</option>
                                    <option value="JTMK" <?php echo ($student['program'] == 'JTMK') ? 'selected' : ''; ?>>Jabatan Teknologi Maklumat & Komunikasi</option>
                                    <option value="JKE" <?php echo ($student['program'] == 'JKE') ? 'selected' : ''; ?>>Jabatan Kejuruteraan Elektrik</option>
                                    <option value="JKM" <?php echo ($student['program'] == 'JKM') ? 'selected' : ''; ?>>Jabatan Kejuruteraan Mekanikal</option>
                                    <option value="JP" <?php echo ($student['program'] == 'JP') ? 'selected' : ''; ?>>Jabatan Perdagangan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="marks" class="form-label">Marks</label>
                                <input type="number" class="form-control" name="marks" 
                                       value="<?php echo htmlspecialchars($student['marks'] ?? 0); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="role" class="form-label">System Role</label>
                                <select class="form-select" name="role" required>
                                    <option value="student" <?php echo ($student['role'] == 'student') ? 'selected' : ''; ?>>Student</option>
                                    <option value="admin" <?php echo ($student['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                <a href="index.php?action=admin_dashboard" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../views/footer.php'; ?>