<?php
include 'db.php';

// Fetch all users with job preferences
$result = $conn->query("SELECT id, email, preferences FROM users WHERE preferences != ''");
$users = $result->fetch_all(MYSQLI_ASSOC);

foreach ($users as $user) {
    $preferences = explode(",", $user["preferences"]);

    $query = "SELECT title FROM jobs WHERE";
    foreach ($preferences as $index => $pref) {
        $query .= ($index > 0 ? " OR " : " ") . "title LIKE '%$pref%'";
    }

    $job_result = $conn->query($query);
    $jobs = $job_result->fetch_all(MYSQLI_ASSOC);

    if (count($jobs) > 0) {
        $job_list = "";
        foreach ($jobs as $job) {
            $job_list .= "- " . $job["title"] . "\n";
        }

        $to = $user["email"];
        $subject = "New Job Listings for You!";
        $message = "Hello,\n\nWe found new job listings that match your preferences:\n\n" . $job_list;
        $headers = "From: noreply@linker.com";

        mail($to, $subject, $message, $headers);
    }
}

$conn->close();
?>
