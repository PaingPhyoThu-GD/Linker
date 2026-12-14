<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job | Linker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6B46C1;
            --success-color: #10B981;
            --secondary-color: #6B7280;
            --background-color: #F9FAFB;
            --border-radius: 0.75rem;
            --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            --tag-border: #D3BDF0;
        }

        body {
            background-color: var(--background-color);
            color: #1F2937;
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
        }

        /* Navigation Bar (Adjusted for Gap Fix) */
        #nav-container .navbar {
            background: #1F2937;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            margin-bottom: 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff !important;
        }
        .navbar-nav .nav-link {
            color: #fff;
            font-weight: 500;
            padding: 10px 15px;
            transition: color 0.3s ease;
        }
        .navbar-nav .nav-link:hover {
            color: #6B46C1;
        }
        .notification-badge {
            position: relative;
            top: -8px;
            right: 5px;
            font-size: 0.7rem;
            padding: 0.25em 0.6em;
            background: #EF4444;
            border-radius: 50%;
        }

        /* Hero Section */
        .dashboard-hero {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.9), rgba(124, 58, 237, 0.7)),
                        url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c') no-repeat center center / cover;
            padding: 3rem 0;
            text-align: center;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            animation: fadeInDown 0.8s ease-out;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .dashboard-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dashboard-hero .container {
            position: relative;
            z-index: 2;
        }

        .dashboard-hero h1 {
            color: #fff;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .dashboard-hero p {
            color: #D1D5DB;
            font-weight: 300;
            font-size: 1.1rem;
            margin-bottom: 0;
        }

        /* Form Container */
        .form-container {
            background: #fff;
            border-radius: var(--border-radius);
            padding: 2.5rem;
            box-shadow: var(--card-shadow);
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .form-container:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        /* Form Elements */
        .form-label {
            font-weight: 500;
            color: #1F2937;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #E5E7EB;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(107, 70, 193, 0.25);
            transform: scale(1.02);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }
        .form-control[type="number"] {
            /* Removed -webkit-appearance: none to show increment/decrement arrows */
        }

        /* Buttons */
        .btn-primary {
            background: var(--primary-color);
            border: none;
            color: #fff;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #8E44AD;
            transform: scale(1.03);
            box-shadow: 0 6px 20px rgba(107, 70, 193, 0.3);
        }
        .btn-secondary {
            background: #6B7280;
            border: none;
            color: #fff;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: #4B5563;
            transform: scale(1.03);
            box-shadow: 0 6px 20px rgba(107, 114, 128, 0.3);
        }
        .btn:focus {
            box-shadow: 0 0 0 0.25rem rgba(107, 70, 193, 0.5);
        }

        /* Loading Spinner */
        .loading-spinner {
            display: none;
            margin-left: 1rem;
        }

        /* Error and Success Messages */
        #error-message, #success-message {
            display: none;
            margin-top: 1rem;
            border-radius: 0.5rem;
            padding: 1rem;
        }
        #error-message {
            background-color: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FCA5A5;
        }
        #success-message {
            background-color: #F0FFF4;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        /* Skill Tag Input */
        .tag-input {
            border: 1px solid var(--tag-border);
            border-radius: 0.5rem;
            padding: 0.75rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            background: #fff;
            transition: box-shadow 0.3s ease;
        }
        .tag-input:hover {
            box-shadow: 0 0 0 2px rgba(107, 70, 193, 0.1);
        }
        .tag-input input {
            border: none;
            outline: none;
            flex-grow: 1;
            padding: 0;
            font-size: 1rem;
        }

        /* Tags Display */
        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .tag {
            background: var(--tag-border);
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            transition: background 0.3s ease;
        }
        .tag:hover {
            background: #C4B5E2;
        }
        .tag .remove {
            cursor: pointer;
            color: var(--secondary-color);
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }
        .tag .remove:hover {
            color: #DC2626;
        }

        /* Location Input */
        .location-input {
            position: relative;
            border: 1px solid var(--tag-border);
            border-radius: 0.5rem;
            padding: 0.75rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            background: #fff;
            transition: box-shadow 0.3s ease;
        }
        .location-input:hover {
            box-shadow: 0 0 0 2px rgba(107, 70, 193, 0.1);
        }
        .location-input input {
            border: none;
            outline: none;
            flex-grow: 1;
            padding: 0;
            font-size: 1rem;
        }

        /* Dropdown */
        .location-dropdown, .dropdown {
            position: relative;
            width: 100%;
        }
        .location-dropdown-content, .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 0.5rem;
            max-height: 200px;
            overflow-y: auto;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 0.25rem;
        }
        .location-dropdown-content.show, .dropdown-content.show {
            display: block;
        }
        .location-dropdown-item, .dropdown-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background 0.3s ease;
        }
        .location-dropdown-item:hover, .dropdown-item:hover {
            background: #F1F5F9;
        }

        /* Clear Location Button */
        .clear-location {
            margin-top: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--tag-border);
            border: none;
            border-radius: 0.5rem;
            color: var(--secondary-color);
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .clear-location:hover {
            background: #C4B5E2;
            color: #1F2937;
        }
        .location-input:has(input[value=""]) ~ .clear-location {
            display: none;
        }
        .location-input:not(:has(input[value=""])) ~ .clear-location {
            display: inline-block;
        }

        /* Time Selection */
        #time-selection-container {
            margin-top: 1rem;
            padding: 1.25rem;
            background: #F9FAFB;
            border-radius: 0.5rem;
            border: 1px solid #E5E7EB;
            transition: box-shadow 0.3s ease;
        }
        #time-selection-container:hover {
            box-shadow: 0 0 0 2px rgba(107, 70, 193, 0.1);
        }
        #time-selection-container .form-select {
            flex: 0 0 100px;
            font-size: 1rem;
        }

        /* Experience Level Dropdown */
        .form-select {
            border: 1px solid #E5E7EB;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
        }
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(107, 70, 193, 0.25);
        }

        /* Preview Modal */
        .modal-content {
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
        }
        .modal-header {
            border-bottom: 1px solid #E5E7EB;
        }
        .modal-body p {
            margin-bottom: 0.75rem;
        }
        #preview-skills .badge {
            white-space: normal;
            text-align: left;
            margin: 2px;
            background: var(--tag-border);
            color: #1F2937;
            border-radius: 0.5rem;
        }

        /* Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-hero { padding: 2rem 0; }
            .dashboard-hero h1 { font-size: 2rem; }
            .dashboard-hero p { font-size: 1rem; }            
            .form-container { padding: 1.5rem; }
            .form-control, .form-select { padding: 0.5rem 1rem; }
            .btn { padding: 0.5rem 1rem; }
            #time-selection-container { padding: 1rem; }
            .clear-location { padding: 0.375rem 0.75rem; }
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation will be loaded here -->
    <div id="nav-container"></div>

    <!-- Post Job Form -->
    <div class="container pb-5">
        <header class="dashboard-hero mb-4">
            <div class="container">
                <h1>Post a New Job</h1>
                <p>Create and manage your job listings with ease.</p>
            </div>
        </header>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <h2 class="mb-4">Post a New Job</h2>
                    <form id="post-job-form" onsubmit="submitJob(event)">
                        <!-- Job Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label">Job Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>

                        <!-- Company Name -->
                        <div class="mb-4">
                            <label for="company" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company" name="company" required>
                        </div>

                        <!-- Job Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Job Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Please describe the role and requirements..."></textarea>
                        </div>

                        <!-- Job Type -->
                        <div class="mb-4">
                            <label for="type" class="form-label">Job Type</label>
                            <select class="form-select" id="type" name="type" required onchange="handleWorkingTimeChange()">
                                <option value="">Select Job Type</option>
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                            </select>
                        </div>

                        <div class="mb-4" id="time-selection-container" style="display: none;">
                            <label class="form-label" for="time-range">Working Time</label>
                            <select name="time-range" id="time-range" class="form-select">
                                <option value="">Select Working Time</option>
                                <option value="Morning">Morning</option>
                                <option value="Noon">Noon</option>
                                <option value="Afternoon">Afternoon</option>
                                <option value="Night">Night</option>
                            </select>
                        </div>

                        <!-- Experience Level -->
                        <div class="mb-4">
                            <label for="experience_level" class="form-label">Experience Level</label>
                            <select class="form-select" id="experience_level" name="experience_level">
                                <option value="">Select Experience Level</option>
                                <option value="No Experience">No Experience</option>
                                <option value="Some Experience">Some Experience (6 months–1 year)</option>
                                <option value="Experienced">Experienced (1–3 years)</option>
                                <option value="Highly Experienced">Highly Experienced (3+ years)</option>
                                <option value="Expert">Expert (5+ years)</option>
                            </select>
                        </div>



                        <!-- Location -->
                        <div class="mb-4">
                            <label for="location" class="form-label">Location</label>
                            <div class="location-input">
                                <input type="text" id="region-search" class="form-control" placeholder="Search and select a region..." name="region" autocomplete="off">
                                <div class="dropdown">
                                    <div class="dropdown-content" id="region-dropdown">
                                        <!-- Regions will be populated dynamically -->
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" id="state-container" style="display: none;">
                                <label for="state" class="form-label">State/Subregion</label>
                                <div class="location-input">
                                    <input type="text" id="state-search" class="form-control" placeholder="Search and select a state..." name="state" autocomplete="off">
                                    <div class="dropdown">
                                        <div class="dropdown-content" id="state-dropdown">
                                            <!-- States will be populated dynamically based on the selected region -->
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="clear-location" onclick="clearLocation()">Clear Location</button>
                            </div>
                        </div>

                        <!-- Salary -->
                        <div class="mb-4">
                            <label for="salary" class="form-label">Salary (MMK)</label>
                            <input type="number" class="form-control" id="salary" name="salary" placeholder="e.g., 50000" min="0" step="50000">
                        </div>
                        
                        <!-- Required Skills -->
                        <div class="mb-4">
                            <label for="skills" class="form-label">Required Skills/Requirements</label>
                            <div class="tag-input">
                                <input type="text" id="skill-search" class="form-control" placeholder="Search and select skills..." name="skills">
                                <div class="tags" id="skill-tags"></div>
                            </div>
                            <input type="hidden" id="skills" name="skills">
                            <div class="dropdown">
                                <div class="dropdown-content" id="skill-dropdown">
                                    <?php
                                    $skills = [
                                        "Communication Skills", "Problem-Solving", "Teamwork", "Data Analysis", "Project Management",
                                        "Graphic Design", "Video Editing", "Content Creation", "Technical Writing", "Customer Support",
                                        "Sales", "Digital Marketing", "Social Media Management", "SEO/SEM", "Financial Analysis",
                                        "Accounting", "Teaching", "Training", "Event Planning", "Logistics Coordination"
                                    ];
                                    foreach ($skills as $skill) {
                                        echo "<div class='dropdown-item' onclick='addSkillTag(\"$skill\")'>$skill</div>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <!-- Application Deadline -->
                        <div class="mb-4">
                            <label for="deadline" class="form-label">Application Deadline</label>
                            <input type="date" class="form-control" id="deadline" name="deadline" min="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i> Post Job
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="previewJob()">
                                <i class="bi bi-eye me-2"></i> Preview
                            </button>
                            <div class="loading-spinner spinner-border spinner-border-sm text-primary ms-2" role="status" style="display: none;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>

                        <!-- Error Message -->
                        <div id="error-message" class="alert alert-danger mt-3" style="display: none;">
                            Error posting job. Please try again.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Job Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 id="preview-title" class="mb-3"></h4>
                    <p class="mb-2"><strong>Company:</strong> <span id="preview-company"></span></p>
                    <p class="mb-2"><strong>Description:</strong> <span id="preview-description"></span></p>
                    <p class="mb-2"><strong>Type:</strong> <span id="preview-type"></span></p>
                    <p class="mb-2"><strong>Experience Level:</strong> <span id="preview-experience"></span></p>
                    <p class="mb-2"><strong>Location:</strong> <span id="preview-location"></span></p>
                    <p class="mb-2"><strong>Salary:</strong> <span id="preview-salary"></span></p>
                    <p class="mb-2"><strong>Skills/Requirements:</strong> <span id="preview-skills"></span></p>
                    <p class="mb-0"><strong>Deadline:</strong> <span id="preview-deadline"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load navigation based on user role
        async function loadNavigation() {
            try {
                const response = await fetch('../backend/get-navigation.php');
                const data = await response.json();
                const navContainer = document.getElementById('nav-container');
                
                // Load the appropriate navigation file
                const navResponse = await fetch(`../nav_bar/${data.type}.html`);
                const navHtml = await navResponse.text();
                navContainer.innerHTML = navHtml;
            } catch (error) {
                console.error('Error loading navigation:', error);
            }
        }

        // Initialize navigation and form
        document.addEventListener('DOMContentLoaded', async () => {
            await loadNavigation();
            loadEditData();
        });

        // Check for edit parameter
        function loadEditData() {
            const urlParams = new URLSearchParams(window.location.search);
            const jobId = urlParams.get('edit');
            
            if (jobId) {
                document.title = "Edit Job | Linker";
                document.querySelector('h2').textContent = "Edit Job Posting";
                document.querySelector('button[type="submit"]').textContent = "Update Job";
                
                // Load job data
                fetch(`../backend/get-job-faj.php?job_id=${jobId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success' && data.job) {
                            const job = data.job;
                            document.getElementById('title').value = job.title;
                            document.getElementById('company').value = job.company;
                            document.getElementById('description').value = job.description;
                            document.getElementById('experience_level').value = job.experience_level;
                            document.getElementById('salary').value = job.salary || '';
                            document.getElementById('deadline').value = job.deadline || '';

                            const [region, state] = job.location.includes(', ') ? job.location.split(', ') : [job.location, ''];
                            doublecheck_location[0] = region;
                            doublecheck_location[1] = state;
                            document.getElementById('region-search').value = region;
                            
                            document.getElementById('state-container').style.display = 'block';
                            if (state) {
                                document.getElementById('state-search').value = state;
                            }

                            const [type, range] = job.type.includes(', ') ? job.type.split(', ') : [job.type, ''];
                            document.getElementById('type').value = type;
                            if (range) {
                                document.getElementById('time-range').style.display = 'block';
                                document.getElementById('time-range').value = range;
                            }
                            
                            if (job.skills) {
                                const skills = job.skills.split(', ');
                                skills.forEach(skill => addSkillTag(skill));
                            }
                            
                            const jobIdInput = document.createElement('input');
                            jobIdInput.type = 'hidden';
                            jobIdInput.name = 'job_id';
                            jobIdInput.value = jobId;
                            document.getElementById('post-job-form').appendChild(jobIdInput);
                        } else {
                            showError(data.error || "Job not found");
                        }
                    })
                    .catch(error => {
                        showError("Error loading job details");
                    });
            }
        }

        // Preview job posting
        function previewJob() {
            const form = document.getElementById('post-job-form');
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
            
            const location = (document.getElementById('state-search').value == '') ? 
                document.getElementById('region-search').value :
                `${document.getElementById('region-search').value}, ${document.getElementById('state-search').value}`;

            const jobType = document.getElementById('type').value;
            let timeDetails = '';
            let time_range = document.getElementById('time-range').value;

            if (time_range) {
                timeDetails = ` (${time_range})`;
            }

            document.getElementById('preview-title').textContent = form.title.value;
            document.getElementById('preview-company').textContent = form.company.value;
            document.getElementById('preview-description').textContent = form.description.value;
            document.getElementById('preview-type').textContent = jobType + timeDetails;
            document.getElementById('preview-experience').textContent = form.experience_level.value || 'Not specified';
            document.getElementById('preview-location').textContent = location;
            document.getElementById('preview-salary').textContent = form.salary.value 
                ? `${form.salary.value} MMK` 
                : 'Not specified';
            document.getElementById('preview-skills').innerHTML = form.skills.value.split(', ')
                .map(skill => `<span class="badge bg-secondary me-1">${skill}</span>`).join('');
            document.getElementById('preview-deadline').textContent = form.deadline.value 
                ? new Date(form.deadline.value).toLocaleDateString() 
                : 'Not specified';

            previewModal.show();
        }

        // Submit job form
        function submitJob(event) {
            event.preventDefault();
            const form = document.getElementById('post-job-form');
            const loadingSpinner = document.querySelector('.loading-spinner');
            const errorMessage = document.getElementById('error-message');

            errorMessage.style.display = 'none';
            loadingSpinner.style.display = 'inline-block';
            const formData = new FormData(form);

            // Validate location
            if (!(doublecheck_location[0] === regionSearch.value && doublecheck_location[1] === stateSearch.value)) {
                loadingSpinner.style.display = 'none';
                errorMessage.style.display = 'block';
                errorMessage.textContent = "Please select a valid location from the dropdown.";
                return;
            }

            // Ensure skills are properly formatted
            const skillsInput = document.getElementById('skills');
            if (!skillsInput.value) {
                loadingSpinner.style.display = 'none';
                errorMessage.style.display = 'block';
                errorMessage.textContent = "Please select at least one skill.";
                return;
            }

            fetch('../backend/post-job.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                loadingSpinner.style.display = 'none';
                if (data.status === 'success') {
                    window.location.href = 'employer-dashboard.html';
                } else {
                    errorMessage.textContent = data.message || 'Error posting job';
                    errorMessage.style.display = 'block';
                }
            })
            .catch(error => {
                loadingSpinner.style.display = 'none';
                errorMessage.textContent = 'Error submitting job. Please try again.';
                errorMessage.style.display = 'block';
                console.error('Error:', error);
            });
        }

        // Skill Tag Selection
        const skillSearch = document.getElementById('skill-search');
        const skillTagsContainer = document.getElementById('skill-tags');
        const skillDropdown = document.getElementById('skill-dropdown');
        const skillsInput = document.getElementById('skills');
        const selectedSkills = new Set();

        skillSearch.addEventListener('focus', () => {
            skillDropdown.classList.add('show');
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.tag-input')) {
                skillDropdown.classList.remove('show');
            }
        });

        function addSkillTag(skill) {
            if (selectedSkills.has(skill)) {
                alert('This skill is already selected.');
                return;
            }
            if (selectedSkills.size >= 10) {
                alert('You can select up to 10 skills.');
                return;
            }
            selectedSkills.add(skill);
            const skillElement = document.createElement('div');
            skillElement.className = 'tag';
            skillElement.innerHTML = `
                ${skill}
                <span class="remove" onclick="removeSkillTag(this, '${skill}')">×</span>
            `;
            skillTagsContainer.appendChild(skillElement);
            skillSearch.value = '';
            updateSkillsInput();
        }

        function removeSkillTag(removeButton, skill) {
            removeButton.parentElement.remove();
            selectedSkills.delete(skill);
            updateSkillsInput();
        }

        function updateSkillsInput() {
            skillsInput.value = Array.from(selectedSkills).join(', ');
        }

        skillSearch.addEventListener('input', () => {
            const searchTerm = skillSearch.value.toLowerCase();
            const items = skillDropdown.querySelectorAll('.dropdown-item');
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Location Input
        const regionSearch = document.getElementById('region-search');
        const regionDropdown = document.getElementById('region-dropdown');
        const stateContainer = document.getElementById('state-container');
        const stateSearch = document.getElementById('state-search');
        const stateDropdown = document.getElementById('state-dropdown');
        let doublecheck_location = [];

        const regions = {
            "Yangon": ["Bahan", "Dagon", "East Dagon", "North Dagon", "North Okkalapa", "South Okkalapa", "Pazundaung", "Tamwe", "Thingangyun", "Yankin"],
            "Mandalay": ["Amarapura", "Chanayethazan", "Chanmyathazi", "Mahaaungmye", "Patheingyi", "Pyigyidagun"],
            "Naypyidaw": ["Ottarathiri", "Pobbathiri", "Tatkon", "Zeyarthiri"],
            "Sagaing": ["Sagaing", "Monywa", "Shwebo", "Katha", "Kawlin"],
            "Bago": ["Bago", "Taungoo", "Pyay", "Tharrawaddy"],
            "Magway": ["Magway", "Minbu", "Thayet", "Pakokku"],
            "Mawlamyine": ["Mawlamyine", "Thanbyuzayat", "Ye"],
            "Taunggyi": ["Taunggyi", "Nyaungshwe", "Kalaw"],
            "Remote": ["Remote"]
        };

        Object.keys(regions).forEach(region => {
            const item = document.createElement('div');
            item.className = 'location-dropdown-item';
            item.textContent = region;
            item.onclick = () => selectRegion(region);
            regionDropdown.appendChild(item);
        });

        function selectRegion(region) {
            regionSearch.value = region;
            doublecheck_location[0] = region;
            if (stateSearch.value && !regions[region].includes(stateSearch.value)) {
                stateSearch.value = "";
                doublecheck_location[1] = "";
            }
            regionDropdown.classList.remove('show');
            stateContainer.style.display = regions[region].length > 0 ? 'block' : 'none';
            stateDropdown.innerHTML = '';
            if (regions[region].length > 0) {
                regions[region].forEach(state => {
                    const item = document.createElement('div');
                    item.className = 'location-dropdown-item';
                    item.textContent = state;
                    item.onclick = () => selectState(state);
                    stateDropdown.appendChild(item);
                });
            }
            updateClearButtonVisibility();
            regionDropdown.blur(); // Ensure dropdown closes
        }

        function selectState(state) {
            stateSearch.value = state;
            doublecheck_location[1] = state;
            stateDropdown.classList.remove('show');
            updateClearButtonVisibility();
            stateDropdown.blur(); // Ensure dropdown closes
        }

        function clearLocation() {
            regionSearch.value = "";
            stateSearch.value = "";
            doublecheck_location = [];
            stateContainer.style.display = 'none';
            updateClearButtonVisibility();
            regionDropdown.classList.remove('show');
            stateDropdown.classList.remove('show');
        }

        function updateClearButtonVisibility() {
            const clearButton = document.querySelector('.clear-location');
            if (regionSearch.value || stateSearch.value) {
                clearButton.style.display = 'inline-block';
            } else {
                clearButton.style.display = 'none';
            }
        }

        regionSearch.addEventListener('focus', () => {
            regionDropdown.classList.add('show');
            stateDropdown.classList.remove('show');
        });

        stateSearch.addEventListener('focus', () => {
            if (regionSearch.value && regions[regionSearch.value].length > 0) {
                stateDropdown.classList.add('show');
            }
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.location-input')) {
                regionDropdown.classList.remove('show');
                stateDropdown.classList.remove('show');
            }
        });

        regionSearch.addEventListener('input', () => {
            const searchTerm = regionSearch.value.toLowerCase();
            const items = regionDropdown.querySelectorAll('.location-dropdown-item');
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            if (!searchTerm) regionDropdown.classList.remove('show');
        });

        stateSearch.addEventListener('input', () => {
            const searchTerm = stateSearch.value.toLowerCase();
            const items = stateDropdown.querySelectorAll('.location-dropdown-item');
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            if (!searchTerm && regionSearch.value) stateDropdown.classList.add('show');
            else if (!searchTerm) stateDropdown.classList.remove('show');
        });

        function handleWorkingTimeChange() {
            const type = document.getElementById('type').value;
            const timeContainer = document.getElementById('time-selection-container');
            
            if (type === 'Part-time') {
                timeContainer.style.display = 'block';  
            } else {
                timeContainer.style.display = 'none';
            }
        }

        function showError(message) {
            const errorMessage = document.getElementById('error-message');
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
        }
    </script>
</body>
</html>