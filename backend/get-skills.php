<?php
header('Content-Type: application/json');

$skills = [
    "Communication Skills", "Problem-Solving", "Teamwork", "Data Analysis", "Project Management",
    "Graphic Design", "Video Editing", "Content Creation", "Technical Writing", "Customer Support",
    "Sales", "Digital Marketing", "Social Media Management", "SEO/SEM", "Financial Analysis",
    "Accounting", "Teaching", "Training", "Event Planning", "Logistics Coordination",
    "Programming", "Web Development", "Mobile Development", "Database Management", "Cloud Computing",
    "UI/UX Design", "Network Security", "System Administration", "DevOps", "Quality Assurance"
];

echo json_encode($skills);
?> 