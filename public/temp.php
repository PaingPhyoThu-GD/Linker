<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linker - Job Portal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons (optional) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Roboto', Arial, Helvetica, sans-serif;
        }
        .hero-section .hero-image {
            background: url('../assets/img/index_bg02.png') no-repeat center center / cover;
            height: 90vh;
            position: relative;
        }
        .hero-section .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Linker</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="browse-jobs.html">Browse Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.html">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.html">Sign up</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="hero-image">
            <div class="overlay"></div>
            <div class="container h-100 d-flex align-items-center justify-content-center position-relative text-center">
                <div class="text-white">
                    <h1 class="display-3 fw-bold">Discover Your Next Career Opportunity</h1>
                    <p class="lead">Explore jobs tailored to your skills and aspirations.</p>
                    <a href="browse-jobs.html" class="btn btn-primary btn-lg mt-3">Browse Jobs</a>
                </div>
            </div>
        </div>
    </header>

    <!-- About Us Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">About Us</h2>
            <p>At Linker, we connect job seekers with employers to help you find the perfect match. Our platform is designed to make the job search process seamless and efficient.</p>
        </div>
    </section>

    <!-- Featured Jobs Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Featured Jobs</h2>
            <div class="row g-4">
                <!-- Job Card 1 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Software Engineer</h5>
                            <p class="card-text">Join our team to develop innovative software solutions.</p>
                            <a href="apply-job.html?job_id=1" class="btn btn-outline-primary mt-3">View Details</a>
                        </div>
                    </div>
                </div>
                                <!-- Job Card 2 -->
                                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Product Manager</h5>
                            <p class="card-text">Lead product development and strategic planning.</p>
                            <a href="apply-job.html?job_id=2" class="btn btn-outline-primary mt-3">View Details</a>
                        </div>
                    </div>
                </div>
                <!-- Job Card 3 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body">
                            <h5 class="card-title">UX Designer</h5>
                            <p class="card-text">Craft intuitive and impactful user designs.</p>
                            <a href="apply-job.html?job_id=3" class="btn btn-outline-primary mt-3">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">What Our Users Say</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="card-text fst-italic">"Linker helped me land my dream job in just weeks!"</p>
                            <p class="text-end fw-bold mb-0">John Doe</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="card-text fst-italic">"The job application process has never been so engaging."</p>
                            <p class="text-end fw-bold mb-0">Jane Smith</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-5" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
        <div class="container text-center text-white">
            <h2 class="fw-bold">Join Our Community Today!</h2>
            <p class="lead">Sign up now to find your dream job or post opportunities that attract top talent.</p>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="register.html" class="btn btn-light">Sign Up</a>
                <a href="post-job.html" class="btn btn-outline-light">Post a Job</a>
            </div>
        </div>
    </section>

    <!-- Additional Resources Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">Additional Resources</h2>
            <p>Check out our blog for tips on job searching, resume writing, and interview preparation.</p>
            <a href="blog.html" class="btn btn-primary mt-3">Visit Our Blog</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-1">&copy; 2025 Linker. All rights reserved.</p>
            <ul class="list-inline">
                <li class="list-inline-item"><a href="#" class="text-white text-decoration-none">Privacy Policy</a></li>
                <li class="list-inline-item"><a href="#" class="text-white text-decoration-none">Terms of Service</a></li>
            </ul>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<!--I still donest make any thing to this section since the employee profi
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit();
}

$employer_id = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("
        SELECT 
            u.id,
            u.name as company_name,
            u.email,
            e.industry,
            e.company_size,
            e.website,
            e.about,
            e.phone,
            e.location
        FROM users u
        LEFT JOIN employer_profiles e ON u.id = e.user_id
        WHERE u.id = ? AND u.role = 'employer'
    ");

    $stmt->bind_param("i", $employer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            "status" => "success",
            "profile" => $row
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Profile not found"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Error fetching profile: " . $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>

"This is going to need change with the company right.I think am employer is going to be in only one company right i think that is why 
my previous did make the company table since it assume employer are also act like company.Adding company name and location while posting 
job.What might be the efficient way to change.We stack at this section making because i am knot sure to edit the code since i dont know 
how to code probperly I am a little bit scare if i change one code here 
and other page will destory by the compay input being id.So before changing i going to give you all the file name taht previous one made.
-->