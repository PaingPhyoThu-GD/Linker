<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Profile | Linker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #0061f2 0%, #00a6e8 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 5px solid white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            object-fit: cover;
        }

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.25rem 1.5rem;
            border-radius: 0.75rem 0.75rem 0 0 !important;
        }

        .skill-badge {
            background: #e9ecef;
            color: #495057;
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            margin: 0.25rem;
            display: inline-block;
            font-size: 0.875rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
            margin: 0;
        }

        .info-label {
            font-weight: 500;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }

        .info-value {
            color: #2d3748;
            margin-bottom: 1rem;
        }

        .resume-download {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            padding: 1.5rem;
            border-radius: 0.75rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .resume-download:hover {
            background: #e9ecef;
            border-color: #dee2e6;
        }

        .back-button {
            position: absolute;
            top: 1rem;
            left: 1rem;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .back-button:hover {
            opacity: 1;
            color: white;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation will be loaded here -->
    <div id="nav-container"></div>

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="container position-relative">
            <a href="javascript:history.back()" class="back-button">
                <i class="bi bi-arrow-left"></i>
                Back to Applications
            </a>
            <div class="text-center">
                <img src="../assets/img/download.png" alt="Profile" class="profile-img mb-3" id="profile-image">
                <h2 class="mb-1 fw-bold" id="display-name">Loading...</h2>
                <p class="mb-0 opacity-75" id="display-title">Loading...</p>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Personal Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="section-title">
                            <i class="bi bi-person me-2"></i>Personal Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="info-label">Full Name</div>
                            <div class="info-value" id="full-name">Loading...</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Professional Title</div>
                            <div class="info-value" id="title">Loading...</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Email</div>
                            <div class="info-value" id="email">Loading...</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Phone</div>
                            <div class="info-value" id="phone">Loading...</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Location</div>
                            <div class="info-value" id="location">Loading...</div>
                        </div>
                    </div>
                </div>

                <!-- Professional Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="section-title">
                            <i class="bi bi-briefcase me-2"></i>Professional Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="info-label">Skills</div>
                            <div id="skills-container" class="mt-2">Loading...</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Experience</div>
                            <div class="info-value" id="experience">Loading...</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Education</div>
                            <div class="info-value" id="education">Loading...</div>
                        </div>
                    </div>
                </div>

                <!-- Resume Download -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="section-title">
                            <i class="bi bi-file-earmark-text me-2"></i>Resume
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="resume-download" id="resume-container">
                            <i class="bi bi-download mb-3" style="font-size: 2rem; color: #0061f2;"></i>
                            <h5>Download Resume</h5>
                            <p class="text-muted mb-0">Click to download the candidate's resume</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Load navigation based on user role
    async function loadNavigation() {
        try {
            const response = await fetch('../backend/get-navigation.php');
            const data = await response.json();
            const navContainer = document.getElementById('nav-container');
            
            const navResponse = await fetch(`../nav_bar/${data.type}.html`);
            const navHtml = await navResponse.text();
            navContainer.innerHTML = navHtml;
        } catch (error) {
            console.error('Error loading navigation:', error);
        }
    }

    // Initialize navigation and profile
    document.addEventListener('DOMContentLoaded', async () => {
        await loadNavigation();
        
        // Get user_id from URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const userId = urlParams.get('user_id');
        
        if (userId) {
            loadProfileData(userId);
        } else {
            alert('No user ID provided');
            window.history.back();
        }
    });

    // Load profile data
    function loadProfileData(userId) {
        fetch(`../backend/get-jobseeker-profile.php?user_id=${userId}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Update display elements
                    document.getElementById('display-name').textContent = data.profile.full_name;
                    document.getElementById('display-title').textContent = data.profile.title || 'No title specified';
                    document.getElementById('profile-image').src = data.profile.pfimg || '../assets/img/download.png';
                    
                    // Update information fields
                    document.getElementById('full-name').textContent = data.profile.full_name;
                    document.getElementById('title').textContent = data.profile.title || 'No title specified';
                    document.getElementById('email').textContent = data.profile.email;
                    document.getElementById('phone').textContent = data.profile.phone || 'No phone specified';
                    document.getElementById('location').textContent = data.profile.location || 'No location specified';
                    document.getElementById('experience').textContent = data.profile.experience || 'No experience listed';
                    document.getElementById('education').textContent = data.profile.education || 'No education listed';
                    
                    // Update skills display
                    updateSkillsDisplay(data.profile.skills);
                    
                    // Update resume download
                    if (data.profile.resume) {
                        const resumeContainer = document.getElementById('resume-container');
                        resumeContainer.onclick = () => window.open(`../uploads/resumes/${data.profile.resume}`, '_blank');
                        resumeContainer.style.cursor = 'pointer';
                    } else {
                        document.getElementById('resume-container').innerHTML = `
                            <i class="bi bi-x-circle mb-3" style="font-size: 2rem; color: #dc3545;"></i>
                            <h5>No Resume Available</h5>
                            <p class="text-muted mb-0">The candidate hasn't uploaded a resume yet</p>
                        `;
                    }
                } else {
                    console.error('Error:', data.message);
                    alert('Failed to load profile data: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load profile data. Please try again later.');
            });
    }

    function updateSkillsDisplay(skills) {
        const container = document.getElementById('skills-container');
        container.innerHTML = '';
        if (skills && skills.length > 0) {
            skills.forEach(skill => {
                const badge = document.createElement('span');
                badge.className = 'skill-badge';
                badge.textContent = skill.trim();
                container.appendChild(badge);
            });
        } else {
            container.textContent = 'No skills listed';
        }
    }
    </script>
</body>
</html> 