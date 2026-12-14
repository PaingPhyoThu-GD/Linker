-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2025 at 04:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `linker_db1`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cover_letter` text DEFAULT NULL,
  `status` enum('pending','reviewing','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookmarks`
--

CREATE TABLE `bookmarks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employer_profiles`
--

CREATE TABLE `employer_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `logo` varchar(255) DEFAULT NULL,
  `company_size` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employer_profiles`
--

INSERT INTO `employer_profiles` (`id`, `user_id`, `industry`, `website`, `about`, `phone`, `location`, `created_at`, `updated_at`, `logo`, `company_size`) VALUES
(1, 1, 'Technology', 'https://techinnovators.com', 'Leading provider of innovative tech solutions', '+959798000111', 'Yangon, Bahan', '2025-01-05 03:30:00', '2025-01-05 03:30:00', '../uploads/logos/l1.png', '501+'),
(2, 2, 'Healthcare', 'https://healthcareplus.com', 'Premium healthcare services provider', '+959798000222', 'Mandalay, Amarapura', '2025-01-06 04:30:00', '2025-01-06 04:30:00', '../uploads/logos/l2.png', '201-500'),
(3, 3, 'Energy', 'https://greenenergy.com', 'Sustainable energy solutions provider', '+959798000333', 'Naypyidaw, Pobbathiri', '2025-01-07 05:30:00', '2025-01-07 05:30:00', '../uploads/logos/l3.png', '51-200'),
(4, 4, 'Logistics', 'https://logisticspro.com', 'Nationwide logistics and transportation solutions', '+959798000444', 'Yangon, Thaketa', '2025-01-08 08:30:00', '2025-01-08 08:30:00', '../uploads/logos/l4.png', '201-500'),
(5, 5, 'Digital Media', 'https://digitalcreatives.com', 'Creative digital solutions and content production', '+959798000555', 'Yangon, Yankin', '2025-01-09 09:30:00', '2025-01-09 09:30:00', '../uploads/logos/l5.png', '11-50'),
(6, 6, 'Retail', 'https://retailmasters.com', 'Leading chain of department stores', '+959798000666', 'Mandalay, Mahaaungmye', '2025-01-10 10:30:00', '2025-01-10 10:30:00', '../uploads/logos/l6.png', '501+'),
(7, 7, 'Construction', 'https://constructionexperts.com', 'Infrastructure development specialists', '+959798000777', 'Yangon, Hlaing', '2025-01-11 02:30:00', '2025-01-11 02:30:00', '../uploads/logos/l7.png', '501+'),
(8, 8, 'Food Technology', 'https://foodtech.com', 'Innovative food processing solutions', '+959798000888', 'Mandalay, Chanayethazan', '2025-01-12 03:30:00', '2025-01-12 03:30:00', '../uploads/logos/l8.png', '51-200'),
(9, 9, 'Education', 'https://edufuture.com', 'Professional certification programs', '+959798000999', 'Naypyidaw, Zeyarthiri', '2025-01-13 04:30:00', '2025-01-13 04:30:00', '../uploads/logos/l9.png', '11-50'),
(10, 10, 'Finance', 'https://fintechmm.com', 'Digital banking solutions provider', '+959798001010', 'Yangon, Kyauktada', '2025-01-14 05:30:00', '2025-01-14 05:30:00', '../uploads/logos/l10.png', '201-500');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `employer_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `salary` decimal(12,2) DEFAULT NULL,
  `skills` text NOT NULL,
  `deadline` date DEFAULT NULL,
  `experience_level` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `employer_id`, `title`, `company`, `description`, `type`, `location`, `salary`, `skills`, `deadline`, `experience_level`, `created_at`) VALUES
(20, 1, 'Senior Software Engineer', 'Tech Innovators', 'Develop and maintain enterprise software solutions', 'Full-time', 'Yangon, Bahan', 2500000.00, 'Problem-Solving,Teamwork,Data Analysis', '2025-06-01', 'Experienced', '2025-01-10 02:30:00'),
(21, 1, 'UX Designer', 'Tech Innovators', 'Design user interfaces for mobile applications', 'Contract', 'Remote', 1800000.00, 'Graphic Design,Communication Skills', '2025-05-15', 'Some Experience', '2025-01-11 03:30:00'),
(22, 1, 'DevOps Engineer', 'Tech Innovators', 'Manage cloud infrastructure and CI/CD pipelines', 'Full-time', 'Yangon, Yankin', 2200000.00, 'Project Management,Technical Writing', '2025-07-01', 'Highly Experienced', '2025-01-12 04:30:00'),
(23, 1, 'Data Analyst', 'Tech Innovators', 'Analyze business data and create reports', 'Part-time, Afternoon', 'Yangon, Dagon', 1500000.00, 'Data Analysis,Communication Skills', '2025-04-30', 'Some Experience', '2025-01-13 05:30:00'),
(24, 1, 'Mobile Developer', 'Tech Innovators', 'Develop cross-platform mobile applications', 'Full-time', 'Mandalay, Chanmyathazi', 2000000.00, 'Teamwork,Problem-Solving', '2025-05-20', 'Experienced', '2025-01-14 06:30:00'),
(25, 2, 'Medical Director', 'HealthCare Plus', 'Oversee hospital operations and staff', 'Full-time', 'Mandalay, Amarapura', 3500000.00, 'Teamwork,Project Management', '2025-07-01', 'Highly Experienced', '2025-01-15 07:30:00'),
(26, 2, 'Registered Nurse', 'HealthCare Plus', 'Provide patient care in emergency department', 'Part-time, Night', 'Mandalay, Chanayethazan', 1200000.00, 'Communication Skills,Patient Care', '2025-04-15', 'Experienced', '2025-01-16 08:30:00'),
(27, 2, 'Pharmacist', 'HealthCare Plus', 'Manage pharmacy operations and inventory', 'Full-time', 'Yangon, North Okkalapa', 1800000.00, 'Data Analysis,Teamwork', '2025-03-01', 'Some Experience', '2025-01-17 09:30:00'),
(28, 2, 'Lab Technician', 'HealthCare Plus', 'Conduct medical laboratory tests', 'Contract', 'Naypyidaw, Zeyarthiri', 1400000.00, 'Technical Writing,Data Analysis', '2025-05-01', 'Some Experience', '2025-01-18 10:30:00'),
(29, 2, 'Hospital Administrator', 'HealthCare Plus', 'Manage hospital daily operations', 'Full-time', 'Yangon, Tamwe', 2800000.00, 'Project Management,Communication Skills', '2025-06-15', 'Experienced', '2025-01-19 11:30:00'),
(30, 3, 'Solar Engineer', 'Green Energy Co', 'Design and install solar power systems', 'Full-time', 'Naypyidaw, Pobbathiri', 2000000.00, 'Technical Writing,Data Analysis', '2025-05-30', 'Some Experience', '2025-01-20 12:30:00'),
(31, 3, 'Wind Turbine Technician', 'Green Energy Co', 'Maintain and repair wind turbines', 'Contract', 'Mandalay, Pyigyidagun', 1600000.00, 'Problem-Solving,Teamwork', '2025-04-20', 'Experienced', '2025-01-21 13:30:00'),
(32, 3, 'Energy Consultant', 'Green Energy Co', 'Advise clients on energy efficiency', 'Part-time, Morning', 'Yangon, Thaketa', 1800000.00, 'Communication Skills,Data Analysis', '2025-03-15', 'Some Experience', '2025-01-22 14:30:00'),
(33, 3, 'Project Manager', 'Green Energy Co', 'Manage renewable energy projects', 'Full-time', 'Remote', 2500000.00, 'Project Management,Teamwork', '2025-06-30', 'Highly Experienced', '2025-01-23 15:30:00'),
(34, 3, 'Electrical Engineer', 'Green Energy Co', 'Design electrical systems for power plants', 'Full-time', 'Naypyidaw, Tatkon', 2200000.00, 'Problem-Solving,Technical Writing', '2025-05-15', 'Experienced', '2025-01-24 16:30:00'),
(35, 4, 'Warehouse Manager', 'Logistics Pro', 'Oversee daily warehouse operations', 'Full-time', 'Yangon, Thaketa', 1800000.00, 'Teamwork,Project Management', '2025-03-01', 'Experienced', '2025-01-12 02:30:00'),
(36, 4, 'Delivery Driver', 'Logistics Pro', 'Handle package deliveries nationwide', 'Full-time', 'Mandalay, Patheingyi', 1200000.00, 'Communication Skills', '2025-02-25', 'Some Experience', '2025-01-13 03:30:00'),
(37, 4, 'Supply Chain Analyst', 'Logistics Pro', 'Optimize logistics network efficiency', 'Contract', 'Yangon, Dagon', 2000000.00, 'Data Analysis,Problem-Solving', '2025-04-15', 'Highly Experienced', '2025-01-14 04:30:00'),
(38, 4, 'Fleet Supervisor', 'Logistics Pro', 'Manage vehicle maintenance schedule', 'Part-time, Morning', 'Naypyidaw, Ottarathiri', 1500000.00, 'Project Management', '2025-03-10', 'Some Experience', '2025-01-15 05:30:00'),
(39, 4, 'Customs Coordinator', 'Logistics Pro', 'Handle import/export documentation', 'Full-time', 'Yangon, Pazundaung', 1600000.00, 'Technical Writing,Communication Skills', '2025-05-01', 'Experienced', '2025-01-16 06:30:00'),
(40, 5, 'Graphic Designer', 'Digital Creatives', 'Create visual content for digital platforms', 'Full-time', 'Yangon, Yankin', 1500000.00, 'Graphic Design,Communication Skills', '2025-04-01', 'Some Experience', '2025-01-17 07:30:00'),
(41, 5, 'Video Editor', 'Digital Creatives', 'Edit and produce video content', 'Contract', 'Remote', 1800000.00, 'Video Editing,Content Creation', '2025-03-15', 'Experienced', '2025-01-18 08:30:00'),
(42, 5, 'Social Media Manager', 'Digital Creatives', 'Manage social media campaigns', 'Part-time, Afternoon', 'Yangon, Bahan', 1300000.00, 'Social Media Management,SEO/SEM', '2025-02-28', 'Some Experience', '2025-01-19 09:30:00'),
(43, 5, 'Content Writer', 'Digital Creatives', 'Create engaging blog articles', 'Full-time', 'Mandalay, Chanmyathazi', 1400000.00, 'Content Creation,Technical Writing', '2025-05-10', 'Experienced', '2025-01-20 10:30:00'),
(44, 5, 'UI/UX Designer', 'Digital Creatives', 'Design user interfaces for web apps', 'Full-time', 'Yangon, Tamwe', 2200000.00, 'Graphic Design,Problem-Solving', '2025-06-01', 'Highly Experienced', '2025-01-21 11:30:00'),
(45, 6, 'Store Manager', 'Retail Masters', 'Oversee daily retail operations', 'Full-time', 'Mandalay, Mahaaungmye', 1700000.00, 'Teamwork,Customer Support', '2025-03-15', 'Experienced', '2025-01-22 12:30:00'),
(46, 6, 'Sales Associate', 'Retail Masters', 'Handle customer sales and service', 'Part-time, Evening', 'Yangon, North Dagon', 1000000.00, 'Sales,Communication Skills', '2025-02-20', 'No Experience', '2025-01-23 13:30:00'),
(47, 6, 'Inventory Specialist', 'Retail Masters', 'Manage stock levels and orders', 'Contract', 'Naypyidaw, Tatkon', 1500000.00, 'Data Analysis,Problem-Solving', '2025-04-01', 'Some Experience', '2025-01-24 14:30:00'),
(48, 6, 'Visual Merchandiser', 'Retail Masters', 'Design product displays', 'Full-time', 'Mandalay, Pyigyidagun', 1600000.00, 'Graphic Design,Content Creation', '2025-05-01', 'Experienced', '2025-01-25 15:30:00'),
(49, 6, 'E-commerce Manager', 'Retail Masters', 'Manage online sales platform', 'Full-time', 'Remote', 2500000.00, 'Digital Marketing,SEO/SEM', '2025-06-30', 'Highly Experienced', '2025-01-26 16:30:00'),
(50, 7, 'Site Engineer', 'Construction Experts', 'Supervise construction projects', 'Full-time', 'Yangon, Hlaing', 1800000.00, 'Project Management,Teamwork', '2025-04-15', 'Experienced', '2025-01-15 06:30:00'),
(51, 7, 'Safety Officer', 'Construction Experts', 'Ensure OSHA compliance on sites', 'Contract', 'Mandalay, Patheingyi', 1500000.00, 'Communication Skills', '2025-03-01', 'Some Experience', '2025-01-16 07:30:00'),
(52, 7, 'Architect', 'Construction Experts', 'Design residential buildings', 'Full-time', 'Naypyidaw, Pobbathiri', 2500000.00, 'Graphic Design,Problem-Solving', '2025-05-30', 'Highly Experienced', '2025-01-17 08:30:00'),
(53, 7, 'Crane Operator', 'Construction Experts', 'Operate heavy machinery', 'Full-time', 'Yangon, Thaketa', 1200000.00, 'Teamwork', '2025-02-28', 'Some Experience', '2025-01-18 09:30:00'),
(54, 7, 'Quantity Surveyor', 'Construction Experts', 'Manage construction costs', 'Part-time, Morning', 'Yangon, Dagon', 2000000.00, 'Data Analysis,Project Management', '2025-06-01', 'Experienced', '2025-01-19 10:30:00'),
(55, 8, 'Food Scientist', 'FoodTech Ventures', 'Develop new food products', 'Full-time', 'Mandalay, Chanayethazan', 2200000.00, 'Data Analysis,Problem-Solving', '2025-05-15', 'Experienced', '2025-01-20 11:30:00'),
(56, 8, 'Quality Control', 'FoodTech Ventures', 'Ensure product safety standards', 'Part-time, Afternoon', 'Yangon, North Okkalapa', 1300000.00, 'Teamwork,Communication Skills', '2025-03-15', 'Some Experience', '2025-01-21 12:30:00'),
(57, 8, 'Packaging Designer', 'FoodTech Ventures', 'Design food packaging', 'Contract', 'Remote', 1800000.00, 'Graphic Design,Content Creation', '2025-04-30', 'Some Experience', '2025-01-22 13:30:00'),
(58, 8, 'Sales Manager', 'FoodTech Ventures', 'Manage B2B food sales', 'Full-time', 'Naypyidaw, Ottarathiri', 2400000.00, 'Sales,Communication Skills', '2025-06-15', 'Highly Experienced', '2025-01-23 14:30:00'),
(59, 8, 'Supply Chain', 'FoodTech Ventures', 'Manage ingredient logistics', 'Full-time', 'Yangon, Pazundaung', 1600000.00, 'Project Management,Data Analysis', '2025-04-01', 'Experienced', '2025-01-24 15:30:00'),
(60, 9, 'IELTS Trainer', 'EduFuture Academy', 'Conduct English training', 'Part-time, Evening', 'Naypyidaw, Zeyarthiri', 1400000.00, 'Teaching,Communication Skills', '2025-03-10', 'Experienced', '2025-01-25 16:30:00'),
(61, 9, 'Curriculum Developer', 'EduFuture Academy', 'Design course materials', 'Full-time', 'Yangon, Bahan', 2000000.00, 'Content Creation,Technical Writing', '2025-05-01', 'Highly Experienced', '2025-01-26 02:30:00'),
(62, 9, 'Student Counselor', 'EduFuture Academy', 'Provide academic guidance', 'Full-time', 'Mandalay, Mahaaungmye', 1200000.00, 'Customer Support,Communication Skills', '2025-02-15', 'Some Experience', '2025-01-27 03:30:00'),
(63, 9, 'IT Instructor', 'EduFuture Academy', 'Teach programming courses', 'Contract', 'Remote', 2500000.00, 'Technical Writing,Problem-Solving', '2025-06-30', 'Expert', '2025-01-28 04:30:00'),
(64, 9, 'Marketing Officer', 'EduFuture Academy', 'Promote educational programs', 'Full-time', 'Yangon, Tamwe', 1800000.00, 'Digital Marketing,Social Media Management', '2025-04-15', 'Experienced', '2025-01-29 05:30:00'),
(65, 10, 'Blockchain Dev', 'FinTech Myanmar', 'Develop smart contracts', 'Full-time', 'Yangon, Kyauktada', 3000000.00, 'Problem-Solving,Data Analysis', '2025-07-01', 'Expert', '2025-01-30 06:30:00'),
(66, 10, 'Risk Analyst', 'FinTech Myanmar', 'Assess financial risks', 'Contract', 'Remote', 2200000.00, 'Data Analysis,Financial Analysis', '2025-05-15', 'Highly Experienced', '2025-01-31 07:30:00'),
(67, 10, 'Mobile Bank Dev', 'FinTech Myanmar', 'Develop banking apps', 'Full-time', 'Mandalay, Pyigyidagun', 2500000.00, 'Teamwork,Project Management', '2025-06-15', 'Experienced', '2025-02-01 08:30:00'),
(68, 10, 'Customer Support', 'FinTech Myanmar', 'Handle fintech inquiries', 'Part-time, Night', 'Yangon, South Okkalapa', 1200000.00, 'Customer Support,Communication Skills', '2025-03-01', 'Some Experience', '2025-02-02 09:30:00'),
(69, 10, 'Finance Manager', 'FinTech Myanmar', 'Oversee company finances', 'Full-time', 'Naypyidaw, Tatkon', 2800000.00, 'Financial Analysis,Accounting', '2025-08-01', 'Highly Experienced', '2025-02-03 10:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `jobseeker_profiles`
--

CREATE TABLE `jobseeker_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `education` text DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `pfimg` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_status` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expiry` datetime NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('employer','job_seeker') NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `google_id`, `profile_picture`, `created_at`) VALUES
(1, 'Tech Innovators', 'tech@innovators.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-05 02:30:00'),
(2, 'HealthCare Plus', 'contact@healthcareplus.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-06 04:00:00'),
(3, 'Green Energy Co', 'info@greenenergy.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-07 05:15:00'),
(4, 'Logistics Pro', 'info@logisticspro.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-08 07:45:00'),
(5, 'Digital Creatives', 'team@digitalcreatives.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-09 08:50:00'),
(6, 'Retail Masters', 'careers@retailmasters.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-10 10:00:00'),
(7, 'Construction Experts', 'hr@constructionexperts.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-11 01:30:00'),
(8, 'FoodTech Ventures', 'careers@foodtech.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-12 02:45:00'),
(9, 'EduFuture Academy', 'info@edufuture.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-13 04:00:00'),
(10, 'FinTech Myanmar', 'contact@fintechmm.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1...', 'employer', NULL, NULL, '2025-01-14 05:15:00'),
(22, 'John Doe', 'johndoe@email.com', '$2y$10$o.VxwsowYV/p6Q9v2TRQIu4Kv12cYMXr4HjGqYscfO1axMaBzP.Sy', 'job_seeker', NULL, NULL, '2025-02-07 23:14:10'),
(23, '', '', '$2y$10$TrNES6cacAQZ7JjzXoUesuhptP4ttJaQbXi21s8KxvV/hIeQqqfb6', 'job_seeker', NULL, NULL, '2025-02-07 23:15:02'),
(24, 'Michael', 'michael.j@email.com', '$2y$10$wuiZPk1rKB2tHOCxO8KKQ.tT2CzsL/GJs0E6cABUueS1wyrI8BeIi', 'job_seeker', NULL, NULL, '2025-02-07 23:15:50'),
(25, 'Hein', 'hein@gmail.comm', '$2y$10$JayBAlRJjhz1WrwExQwjMulWYALLdksG7ahw3bfD2WtCh1PfOKRaS', 'employer', NULL, NULL, '2025-02-10 01:32:33'),
(26, 'Zayar', 'zayar@gmail.com', '$2y$10$/xD//SpvkfTcnXFIEiZG5.qXS/xQH/5ozns.dLqgi.F9gYxgoLLoy', 'employer', NULL, NULL, '2025-02-10 01:33:25'),
(27, 'alic_General', 'alic@gmail.com', '$2y$10$9MyfcWH/vpIVq6FAfTIkce2RFJyh/SiBXLShBX8mYra.b8tA.tfLO', 'job_seeker', NULL, NULL, '2025-02-15 07:02:09'),
(28, 'UIT', 'thupaingphyo222@gmail.com', '$2y$10$QunsJPgSMK7u3Yy2F/EgeuC2Hurtfh4k88wbj.bXxtVqb5Ze1KCUC', 'employer', '110031820922157302105', 'https://lh3.googleusercontent.com/a/ACg8ocLk1xHVL493uJKibFCz3oltkqHHAKO1Ake3J0Kjh4fY61Qo1A=s96-c', '2025-02-16 04:31:48'),
(29, 'Paingphyo Thu', 'thupaingphyo298@gmail.com', '$2y$10$H/c8Jy0k0Ws7gs8Xef28leLIUBz5m6MWkQqLNkz0jolm6r2Fdlkje', 'job_seeker', '108985079797113662748', 'https://lh3.googleusercontent.com/a/ACg8ocKUrTjV8RvWTHCRSCvT9xvFDCt0BRUFLpxDHiO1cBdI1aPH0Q=s96-c', '2025-03-02 02:20:01'),
(30, 'Test User', 'testuser@example.com', '$2y$10$zCWZTFdd3blUdRNz5kGxuuiNgKAcNAhSwsS9NnvpPnZxib8s3bTGK', '', NULL, NULL, '2025-03-02 10:48:59'),
(31, 'beta_tester(emp)', 'betatest@gmail.com', '$2y$10$kk.77MHRe0rJg5krs1y9TO.dvP0dOITyRiWp9h7NIA5q/BDZOHAr2', 'employer', NULL, NULL, '2025-03-03 04:43:47'),
(32, 'beta_tester(js)', 'betatest2@gamil.com', '$2y$10$Su8VkMSsXxfX4i4K/j2rve4rxtfDCgs/t0TeJlfoJuCHyT.Wfm/Ci', 'job_seeker', NULL, NULL, '2025-03-03 10:43:54'),
(33, 'myname', 'workemail99@gm', '$2y$10$b9FAaKhxQxx9MNMAe4VcAOLn6GWg2voXWr24MUDg3LZQxTer4ZVzq', 'job_seeker', NULL, NULL, '2025-03-03 13:17:10'),
(34, 'I Am', 'aim@gmail.com', '$2y$10$Qgxe56z2gKHpUUGGEGzg/ueBmUJEzC96Qbnx2X8RbkkPhqV2W3wBu', 'job_seeker', NULL, NULL, '2025-03-03 13:56:28'),
(35, 'qwee', 'qwe@g', '$2y$10$fUGe9JGgy0aM3hFSeA.jEevHak5pJzu9my6YGw.sP6T3138UurP3a', 'employer', NULL, NULL, '2025-03-03 20:38:06'),
(36, 'SU PYAE PYAE HTUT', 'supyae@gmail.com', '$2y$10$rR9iUbWXmYwr/ZQxDkt1julQOAuW4SgELXhbv.sAHIZQ4bnJUzW0u', 'employer', NULL, NULL, '2025-03-03 22:05:01'),
(37, 'Paing', 'paing@gmail.com', '$2y$10$MQq1d9CYNX.uPCSFMTD9f.9QiGEKQyVWZyz/7r8qPOBTf3H.8VrCC', 'job_seeker', NULL, NULL, '2025-03-03 22:13:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_job_unique` (`user_id`,`job_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `employer_profiles`
--
ALTER TABLE `employer_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_ibfk_1` (`employer_id`);

--
-- Indexes for table `jobseeker_profiles`
--
ALTER TABLE `jobseeker_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `token` (`token`),
  ADD KEY `ip_address` (`ip_address`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `bookmarks`
--
ALTER TABLE `bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employer_profiles`
--
ALTER TABLE `employer_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `jobseeker_profiles`
--
ALTER TABLE `jobseeker_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD CONSTRAINT `bookmarks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookmarks_ibfk_2` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
