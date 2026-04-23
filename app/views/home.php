<?php require_once __DIR__ . '/../views/header.php'; ?>

<header class="bg-primary text-white text-center py-5 bg-gradient">
    <div class="container">
        <h1 class="display-4 fw-bold">Politeknik Seberang Perai</h1>
        <p class="lead fs-4">Student Portal - Your Gateway to Academic Excellence</p>
        <p class="mb-4">For educational purposes only for course DFP40443 - Full Stack Web Development</p>
        <a href="index.php?action=login" class="btn btn-light btn-lg me-2">Login</a>
        <a href="index.php?action=register" class="btn btn-outline-light btn-lg">Register</a>
    </div>
</header>


<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Quick Access</h2>
        <div class="row text-center g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body">
                        <i class="fas fa-calendar-alt fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">Timetable</h5>
                        <p class="card-text">View your class schedule and academic calendar</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body">
                        <i class="fas fa-graduation-cap fa-3x mb-3 text-success"></i>
                        <h5 class="card-title">Examination</h5>
                        <p class="card-text">Check exam schedules and results</p>
                        <a href="#" class="btn btn-sm btn-outline-success">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body">
                        <i class="fas fa-book fa-3x mb-3 text-info"></i>
                        <h5 class="card-title">E-Learning</h5>
                        <p class="card-text">Access course materials and assignments</p>
                        <a href="#" class="btn btn-sm btn-outline-info">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body">
                        <i class="fas fa-file-alt fa-3x mb-3 text-warning"></i>
                        <h5 class="card-title">Results</h5>
                        <p class="card-text">View your academic results and transcript</p>
                        <a href="#" class="btn btn-sm btn-outline-warning">View</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">Latest Announcements</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger">Important</span>
                            <small class="text-muted">March 25, 2026</small>
                        </div>
                        <h5 class="card-title">Mid-Semester Examination Schedule</h5>
                        <p class="card-text">The mid-semester examination will commence on April 15, 2026. Please check your individual schedules in the examination portal.</p>
                        <a href="#" class="btn btn-sm btn-primary">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-info">Notice</span>
                            <small class="text-muted">March 20, 2026</small>
                        </div>
                        <h5 class="card-title">Library Operating Hours Extended</h5>
                        <p class="card-text">The library will now operate until 10:00 PM on weekdays to support students during the examination period.</p>
                        <a href="#" class="btn btn-sm btn-primary">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <a href="#" class="btn btn-outline-primary">View All Announcements</a>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Student Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-university fa-2x text-primary me-3 mt-1"></i>
                    <div>
                        <h5>Course Registration</h5>
                        <p>Register for courses each semester and manage your academic program.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-book-reader fa-2x text-success me-3 mt-1"></i>
                    <div>
                        <h5>Digital Library</h5>
                        <p>Access thousands of e-books, journals, and research materials online.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-credit-card fa-2x text-info me-3 mt-1"></i>
                    <div>
                        <h5>Fee Payment</h5>
                        <p>Pay tuition fees and check payment history conveniently online.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-laptop-code fa-2x text-warning me-3 mt-1"></i>
                    <div>
                        <h5>IT Support</h5>
                        <p>Get technical assistance for email, Wi-Fi, and software issues.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-user-friends fa-2x text-danger me-3 mt-1"></i>
                    <div>
                        <h5>Student Affairs</h5>
                        <p>Information on clubs, societies, and student activities.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-briefcase fa-2x text-secondary me-3 mt-1"></i>
                    <div>
                        <h5>Career Services</h5>
                        <p>Explore internship opportunities and career guidance programs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Study at PSP?</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-award fa-2x text-primary me-3"></i>
                    <div>
                        <h4>Industry-Recognized Programs</h4>
                        <p>Our diploma programs are accredited and recognized by professional bodies, ensuring quality education aligned with industry standards.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-chalkboard-teacher fa-2x text-success me-3"></i>
                    <div>
                        <h4>Experienced Lecturers</h4>
                        <p>Learn from qualified and experienced lecturers with both academic excellence and industry experience.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-tools fa-2x text-info me-3"></i>
                    <div>
                        <h4>Modern Facilities</h4>
                        <p>State-of-the-art laboratories, workshops, and equipment to support hands-on learning experiences.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-handshake fa-2x text-warning me-3"></i>
                    <div>
                        <h4>Industry Partnerships</h4>
                        <p>Strong collaborations with industry partners providing internship and job placement opportunities.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h3 class="mb-4">Contact Us</h3>
                <p><i class="fas fa-map-marker-alt text-primary me-2"></i> Jalan Permatang Pauh, 13500 Permatang Pauh, Pulau Pinang</p>
                <p><i class="fas fa-phone text-success me-2"></i> +604-538 9000</p>
                <p><i class="fas fa-envelope text-info me-2"></i> info@psp.edu.my</p>
                <p><i class="fas fa-globe text-warning me-2"></i> www.psp.edu.my</p>
            </div>
            <div class="col-md-6">
                <h3 class="mb-4">Office Hours</h3>
                <p><strong>Monday - Thursday:</strong> 8:00 AM - 5:00 PM</p>
                <p><strong>Friday:</strong> 8:00 AM - 12:00 PM, 2:00 PM - 5:00 PM</p>
                <p><strong>Saturday - Sunday:</strong> Closed</p>
                <p class="text-muted mt-3"><small>*Office hours may vary during holidays and special occasions</small></p>
            </div>
        </div>
    </div>
</section>

<style>
    .hover-shadow {
        transition: all 0.3s ease;
    }
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>

<?php require_once __DIR__ . '/../views/footer.php'; ?>