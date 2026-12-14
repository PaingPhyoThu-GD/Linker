<?php
include 'db.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$location = isset($_GET['location']) ? $_GET['location'] : '';
$minSalary = isset($_GET['minSalary']) ? (int)$_GET['minSalary'] : 0;

$query = "SELECT title, location, salary FROM jobs WHERE 1";

if ($keyword) $query .= " AND title LIKE '%$keyword%'";
if ($category) $query .= " AND category='$category'";
if ($location) $query .= " AND location='$location'";
if ($minSalary > 0) $query .= " AND salary >= $minSalary";

$result = $conn->query($query);
$jobs = $result->fetch_all(MYSQLI_ASSOC);

header('Content-Type: application/json');
echo json_encode($jobs);
$conn->close();
?>
