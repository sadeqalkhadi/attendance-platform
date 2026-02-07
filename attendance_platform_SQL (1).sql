-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 13 مارس 2025 الساعة 20:51
-- إصدار الخادم: 10.4.21-MariaDB
-- PHP Version: 8.0.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `attendance_platform`
--

-- --------------------------------------------------------

--
-- بنية الجدول `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `courses`
--

INSERT INTO `courses` (`id`, `name`, `teacher_id`) VALUES
(2, 'c++', 2),
(3, 'c#', 4),
(4, 'Html', 4),
(5, 'web', 9),
(6, 'dbms', 4),
(7, 'web2', 2),
(8, 'dbms', 4);

-- --------------------------------------------------------

--
-- بنية الجدول `excuses`
--

CREATE TABLE `excuses` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `excuse_text` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `excuses`
--

INSERT INTO `excuses` (`id`, `student_id`, `teacher_id`, `course_id`, `excuse_text`, `file_path`, `status`, `created_at`) VALUES
(3, 1, 4, 3, 'aaaaaa', 'uploads/اضافة موظف (2).vsdx', 'approved', '2025-03-09 00:50:58'),
(5, 1, 2, 2, 'i am sick', 'uploads/اضافة موظف (2).vsdx', 'rejected', '2025-03-11 01:43:23'),
(7, 1, 4, 4, 'tttttttttttttt', 'uploads/اضافة موظف (1).vsdx', 'approved', '2025-03-12 01:16:21'),
(10, 1, 4, 3, 'yyyyyyy', '', 'approved', '2025-03-12 03:47:59'),
(12, 1, 4, 4, 'tttt', 'uploads/اضافة موظف.vsdx', 'approved', '2025-03-12 19:08:52'),
(14, 1, 4, 3, 'rrrrrrrr', 'C:/xampp/htdocs/project/excuses_file/اضافة موظف (1).vsdx', 'approved', '2025-03-12 21:05:36'),
(16, 1, 4, 4, 'ppppppppppppppp', 'C:/xampp/htdocs/project/excuses_file/اضافة موظف.vsdx', 'approved', '2025-03-12 21:13:05'),
(18, 1, 4, 4, 'wwwwwwwwwwww', 'excuses_file/مشروع فردي.docx', 'approved', '2025-03-12 21:41:14'),
(21, 1, 2, 2, 'i am sick', 'excuses_file/اضافة موظف.vsdx', 'approved', '2025-03-12 21:50:17'),
(23, 1, 4, 3, 'sick', 'excuses_file/اضافة موظف (3).vsdx', 'rejected', '2025-03-12 22:00:04'),
(25, 1, 2, 2, 'ooooo', 'excuses_file/اضافة موظف (3).vsdx', 'pending', '2025-03-12 22:13:13'),
(27, 1, 2, 2, '', 'excuses_file/مشروع فردي (2).docx', 'pending', '2025-03-12 22:24:01'),
(29, 1, 4, 3, '', 'excuses_file/مشروع فردي (2).docx', 'approved', '2025-03-12 22:38:14'),
(30, 1, 4, 4, '', 'excuses_file/مشروع فردي (2).docx', 'approved', '2025-03-13 00:00:48');

-- --------------------------------------------------------

--
-- بنية الجدول `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `created_at`) VALUES
(5, 1, 4, 'hi', '2025-03-09 01:09:12'),
(6, 4, 1, 'welcome', '2025-03-09 01:10:21'),
(7, 5, 4, 'hello', '2025-03-09 01:11:44'),
(8, 9, 1, 'aaaaaaaaaaa', '2025-03-11 01:37:26'),
(9, 1, 9, 'hello', '2025-03-11 01:38:40'),
(10, 9, 1, 'how are you?', '2025-03-11 01:39:59'),
(11, 1, 9, 'fine', '2025-03-11 01:40:54'),
(12, 2, 5, 'yyy', '2025-03-11 03:38:21'),
(13, 2, 6, 'hello', '2025-03-12 21:54:09'),
(14, 6, 2, 'hi sadeq', '2025-03-12 21:54:54'),
(15, 1, 4, 'hi teacher', '2025-03-12 23:35:54');

-- --------------------------------------------------------

--
-- بنية الجدول `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `created_at`) VALUES
(1, 'ah@gmail.com', '21c623304805e510c20b03681fa4374d720aefdf6964a2922634aafc61c1869c', '2025-03-09 00:22:06'),
(2, 'a@gmail.com', '680864153d5fb1ce6d5d54611b0823262d0240412f7d524e8b3223e7c56d7085', '2025-03-09 01:12:37'),
(4, 'ak@gmail.com', '222b09b90499b6a2fe945d4bf2333fd38a416e3025a4e941e9787ba6f3f30f51', '2025-03-10 23:02:13');

-- --------------------------------------------------------

--
-- بنية الجدول `teacher_codes`
--

CREATE TABLE `teacher_codes` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `teacher_codes`
--

INSERT INTO `teacher_codes` (`id`, `code`, `created_at`) VALUES
(5, '2222', '2025-03-13 00:48:58'),
(6, '3333', '2025-03-13 00:49:07'),
(7, '1111', '2025-03-13 00:49:29'),
(8, '4444', '2025-03-13 00:49:34'),
(9, '5555', '2025-03-13 00:49:38'),
(11, '6666', '2025-03-13 01:00:31'),
(15, '7777', '2025-03-13 01:02:28');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','teacher','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'ahmed', 'ah@gmail.com', '$2y$10$0ErLun0eh6QGYswAiWxxZ.ecOH0R7dLANf8B44pb0SzC6djejqUKm', 'student'),
(2, 'sadeq', 'sa@gmail.com', '$2y$10$ifmB051gfP.a0PtabsGrNejzxWWYNCcHgL9E7/VAWzVJ8dXZ8S2Q2', 'teacher'),
(3, 'akrm', 'ak@gmail.com', '$2y$10$rNShRpo3kW1thm8L79LZ.O.tswpSzxczsvnt4V6HDfZUs0j8kUYb.', 'admin'),
(4, 'akram', 'akr@gmail.com', '$2y$10$BlsRf474QC5rEzx2qszhxOYUtx.P2mMqQXyQ9TwcD9F3tuTzSkDwu', 'teacher'),
(5, 'a', 'a@gmail.com', '$2y$10$Sr5ooiFoEz7p9Uxba76zFOCBzi8cQxA9OCOu8ai17HSGSPoovSy8a', 'student'),
(6, 'jawad', 'j@gmail.com', '$2y$10$EMszGjjRPXDPjq0wBB44xu.bTG0lcr7fxESp12n4EIEO7GeSdukzu', 'student'),
(7, 'Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(9, 'ww', 'w@gmail.com', '$2y$10$.GAsL/M6ay10PSJCpRLJdutUP/rjKM7tuBTHyj3gZYbCPvW73QFD2', 'teacher'),
(10, 'alkohadi', 'kohadi@example.com', '$2y$10$HOrT93TospdmA882udxDPuWcRfn6RlNlSoIgI4kNAnhuzJJRpMEoe', 'admin'),
(13, 'bashar', 'bb@gmail.com', '$2y$10$VSy2PgZh6cOvZoKhjySbXuOp10dCgKkXyont9W5WiW7tjVk6yvgaC', 'admin'),
(14, 'ee', 'e@gmail.com', '$2y$10$rYrLB36URTI.78Gw6SyTLu6.V82gg4OmpBL2sf/enW6GVpfXRtUS6', 'student'),
(17, 'norah', 'n@gmail.com', '$2y$10$1ZWDb7dmi1XfcCyE4Mo/6ufdwVDMrVIONq6Orujdn3hsgfGZPSTsK', 'teacher'),
(25, 'arwa', 'ar@gmail.com', '$2y$10$YXNBs7LOcflmHtZNwuArPOnlBnibcrTO8wds6hztRPElDnKb0gMim', 'teacher'),
(27, 'reem', 're@gmail.com', '$2y$10$iPc5qGnlBXHg0aOSTOUEZO9gWZ63brR/Hl7ecv7RbMmeKqnw43k.S', 'teacher'),
(28, 'adeeb', 'ad@gmail.com', '$2y$10$oEyZEEiJCZFeMvobo0gqUOW.B4scZ4rUe/Fwsc1KM2kS/9eFJd2pq', 'teacher');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `excuses`
--
ALTER TABLE `excuses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `teacher_codes`
--
ALTER TABLE `teacher_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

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
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `excuses`
--
ALTER TABLE `excuses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teacher_codes`
--
ALTER TABLE `teacher_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- قيود الجداول المحفوظة
--

--
-- القيود للجدول `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`);

--
-- القيود للجدول `excuses`
--
ALTER TABLE `excuses`
  ADD CONSTRAINT `excuses_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `excuses_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `excuses_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- القيود للجدول `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
