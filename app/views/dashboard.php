<?php require_once __DIR__ . '/../views/header.php'; ?>

<header class="bg-light text-dark py-4 border-bottom">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
        <span class="badge bg-primary fs-6 text-capitalize"><?php echo htmlspecialchars($_SESSION['user_role']); ?></span>
    </div>
</header>

<section class="py-5">
    <div class="container">
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                    if($_GET['error'] == 'passwords_do_not_match') echo "New passwords do not match.";
                    if($_GET['error'] == 'incorrect_old_password') echo "Incorrect old password.";
                    if($_GET['error'] == 'invalid_file_type') echo "Invalid file format! Only JPG, JPEG, and PNG are allowed.";
                    if($_GET['error'] == 'file_too_large') echo "File is too large! Maximum size allowed is 2MB.";
                    if($_GET['error'] == 'upload_failed') echo "There was an error uploading your file. Please try again.";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php
                    if($_GET['success'] == 'password_updated') echo "Password updated successfully!";
                    if($_GET['success'] == 'profile_pic_updated') echo "Profile picture updated successfully!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4 mb-4">
                
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white fw-bold">
                        <i class="fas fa-user-circle me-1"></i> My Profile
                    </div>
                    <div class="card-body text-center">
                        <?php 
                            $profilePic = isset($_SESSION['user_profile_pic']) && !empty($_SESSION['user_profile_pic']) 
                                          ? 'uploads/' . $_SESSION['user_profile_pic'] 
                                          : 'uploads/default.png'; 
                        ?>
                        <img src="<?php echo htmlspecialchars($profilePic); ?>" alt="Profile Picture" class="rounded-circle mb-3 border border-3 border-primary shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                        
                        <p class="mb-2 text-start"><strong>Name:</strong><br> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                        <p class="mb-2 text-start"><strong>NRIC:</strong><br> <?php echo htmlspecialchars($_SESSION['user_nric']); ?></p>
                        <p class="mb-3 text-start"><strong>Program:</strong><br> <?php echo htmlspecialchars($_SESSION['user_program']); ?></p>

                        <hr>
                        
                        <form action="index.php?action=upload_pic" method="POST" enctype="multipart/form-data" class="text-start">
                            <div class="mb-3">
                                <label for="profile_pic" class="form-label small fw-bold">Update Profile Picture</label>
                                <input class="form-control form-control-sm" type="file" id="profile_pic" name="profile_pic" accept=".jpg, .jpeg, .png" required>
                                <div class="form-text" style="font-size: 0.75rem;">Max size: 2MB. Format: JPG, PNG.</div>
                            </div>
                            <button type="submit" class="btn btn-sm btn-outline-primary w-100">Upload Image</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Quick Actions
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><a href="#" class="text-decoration-none">📝 Create New Task</a></li>
                        <li class="list-group-item"><a href="#" class="text-decoration-none">✅ View Completed</a></li>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none text-dark" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                🔑 Change Password
                            </a>
                        </li>
                        <li class="list-group-item"><a href="index.php?action=logout" class="text-danger text-decoration-none">🚪 Logout</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold">My Active Tasks</span>
                        <button class="btn btn-sm btn-primary">+ New Task</button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info-emphasis">
                            <i class="fas fa-info-circle me-2"></i> You currently have no active tasks. Click "+ New Task" to get started!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?action=change_password" method="POST" id="passwordForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Old Password</label>
                        <input type="password" name="old_password" class="form-control" placeholder="Enter current password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Enter new password" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Re-enter new password" required minlength="6">
                        <div class="invalid-feedback">
                            New passwords do not match!
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('passwordForm').addEventListener('submit', function(event) {
    var newPass = document.getElementById('new_password').value;
    var confirmPass = document.getElementById('confirm_password').value;
    var confirmInput = document.getElementById('confirm_password');
    
    // Check if new password matches confirm password
    if (newPass !== confirmPass) {
        event.preventDefault(); // Stop the form from submitting
        confirmInput.classList.add('is-invalid'); // Show Bootstrap error message
    } else {
        confirmInput.classList.remove('is-invalid');
    }
});
</script>

<?php require_once __DIR__ . '/../views/footer.php'; ?>