-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2026 at 05:16 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yoogam2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'e6e061838856bf47e1de730719fb2609', '2026-06-10 06:42:09');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(10, 'Music Classes', '2026-07-01 13:36:51'),
(11, 'Instrumental Classes', '2026-07-01 13:37:03'),
(12, 'Language Classes', '2026-07-01 13:37:12'),
(13, 'Software Courses', '2026-07-01 13:37:24'),
(14, 'Dance Classes', '2026-07-01 13:37:33'),
(20, 'Chess & Abacus', '2026-07-01 13:38:53');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `category_id`, `title`, `description`, `image`, `duration`, `created_at`) VALUES
(1, 10, 'Carnatic Music', 'Carnatic Music is one of the oldest and most respected forms of Indian classical music, known for its rich melodies, rhythmic patterns, and devotional essence. Our Carnatic Music classes provide systematic training in vocal techniques, swaras, ragas, talas, and classical compositions. Students are guided by experienced instructors through practical sessions and performances, helping them develop confidence, discipline, and a deep appreciation for South Indian classical music. Classes are suitable for beginners as well as advanced learners of all age groups.', 'carnatic music aesthetic.jpg', '1hour', '2026-07-01 13:53:49'),
(2, 10, 'Hindustani Music', 'Hindustani Music is a prominent tradition of Indian classical music celebrated for its expressive melodies, improvisation, and emotional depth. Our Hindustani Music classes offer comprehensive training in vocal techniques, ragas, talas, alap, bandish, and classical compositions. Under the guidance of experienced instructors, students develop their musical skills through structured lessons, regular practice, and performance opportunities. These classes are designed for learners of all ages, from beginners to advanced students, fostering creativity, confidence, and a lifelong appreciation for North Indian classical music.', 'ChatGPT Image Jul 1, 2026, 07_26_46 PM.png', '1hour', '2026-07-01 13:57:33'),
(3, 10, 'Vocal Training', 'Our Vocal Training classes are designed to help students develop a strong, clear, and expressive singing voice. The course focuses on voice modulation, breathing techniques, pitch accuracy, rhythm, pronunciation, and stage confidence. Guided by experienced instructors, students learn proper vocal exercises, song interpretation, and performance skills through regular practice sessions. Suitable for beginners and advanced learners alike, these classes help build a solid musical foundation while enhancing confidence and overall vocal quality.', 'vocal_training.jpg', '1hour', '2026-07-01 14:01:14'),
(4, 11, 'Keyboard', 'Our Keyboard classes provide structured training for students to develop strong musical and instrumental skills. The course covers finger techniques, scales, chords, rhythm, music notation, and keyboard performance. Students learn to play a variety of melodies while improving coordination, timing, and musical expression under the guidance of experienced instructors. Suitable for beginners as well as advanced learners, these classes build confidence, creativity, and a solid foundation in keyboard playing.', 'keyboard.jpg', '1hour', '2026-07-01 14:03:58'),
(5, 11, 'Guitar', 'Our Guitar classes are designed to help students master the fundamentals of guitar playing while developing confidence and musical creativity. The course covers finger positioning, chords, scales, strumming patterns, rhythm, music reading, and performance techniques. Guided by experienced instructors, students learn to play a wide range of songs and styles through structured lessons and regular practice. Suitable for beginners and advanced learners, these classes provide a strong foundation for both acoustic and electric guitar.', 'guitar.jpg', '1hour', '2026-07-01 14:04:53'),
(6, 11, 'Violin', 'Our Violin classes provide comprehensive training in one of the most expressive and versatile musical instruments. Students learn proper posture, bowing techniques, finger placement, scales, rhythm, music notation, and performance skills through structured lessons. Guided by experienced instructors, the classes focus on developing precision, musical expression, and confidence. Suitable for beginners and advanced learners, our violin program builds a strong foundation while nurturing a lifelong passion for music.', 'Violin Night Poster by BlackWhiteMouse Design.jpg', '1hour', '2026-07-01 14:10:07'),
(7, 11, 'Drums', 'Our Drums classes are designed to help students build strong rhythm, coordination, and performance skills. The course covers basic drum techniques, stick control, timing, drum patterns, fills, grooves, and music notation. Under the guidance of experienced instructors, students develop confidence through structured lessons, regular practice, and live performance opportunities. Suitable for beginners and advanced learners, these classes provide a solid foundation for playing a variety of musical styles.', 'drums.jpg', '1hour', '2026-07-01 14:13:30'),
(8, 12, 'Tamil', 'Our Tamil language classes are designed to help students develop strong reading, writing, speaking, and comprehension skills. The course covers Tamil grammar, vocabulary, pronunciation, literature, and effective communication through interactive lessons and practical activities. Guided by experienced instructors, students gain confidence in using the language fluently while also learning about Tamil culture and heritage. Suitable for learners of all ages and proficiency levels, these classes provide a strong foundation for academic, personal, and cultural growth.', 'tamil.jpg', '1hour', '2026-07-01 14:14:19'),
(9, 12, 'English', 'Our English language classes are designed to improve students\' reading, writing, speaking, and listening skills through a structured and engaging learning approach. The course focuses on grammar, vocabulary, pronunciation, communication, comprehension, and creative writing to build confidence and fluency. Guided by experienced instructors, students participate in interactive activities, discussions, and practical exercises that enhance both academic and everyday communication. Suitable for learners of all ages and skill levels, these classes provide a strong foundation for personal, academic, and professional success.', 'english.jpg', '1hour', '2026-07-01 14:14:52'),
(10, 12, 'Telugu', 'Our Telugu language classes are designed to help students develop proficiency in reading, writing, speaking, and understanding Telugu. The course covers grammar, vocabulary, pronunciation, sentence formation, and conversational skills through interactive and engaging lessons. Guided by experienced instructors, students gain confidence in communicating effectively while exploring the rich culture, literature, and traditions of the Telugu language. Suitable for learners of all ages and proficiency levels, these classes provide a strong foundation for both academic and personal growth.', 'telugu.jpg', '1hour', '2026-07-01 14:16:08'),
(11, 12, 'Hindi', 'Our Hindi language classes are designed to help students build strong reading, writing, speaking, and listening skills through a structured and interactive learning approach. The course covers Hindi grammar, vocabulary, pronunciation, sentence formation, and conversational skills to improve fluency and confidence. Guided by experienced instructors, students also explore Hindi literature, culture, and traditions while developing effective communication skills. Suitable for learners of all ages and proficiency levels, these classes provide a strong foundation for academic, personal, and professional growth.', 'hindi.jpg', '1hour', '2026-07-01 14:16:46'),
(12, 12, 'Malayalam', 'Our Malayalam language classes are designed to help students develop strong reading, writing, speaking, and comprehension skills in a supportive learning environment. The course covers grammar, vocabulary, pronunciation, sentence formation, and conversational practice through interactive lessons and practical activities. Guided by experienced instructors, students gain confidence in communicating effectively while exploring the rich culture, literature, and traditions of the Malayalam language. Suitable for learners of all ages and proficiency levels, these classes provide a solid foundation for academic, personal, and cultural growth.', 'malayalam.jpg', '1hour', '2026-07-01 14:17:47'),
(13, 12, 'German', 'Our German language classes are designed to help students develop confidence in reading, writing, speaking, and listening through a structured and interactive learning approach. The course covers grammar, vocabulary, pronunciation, sentence formation, and everyday conversation while introducing students to German culture and traditions. Guided by experienced instructors, learners build practical communication skills through engaging activities, role-plays, and real-life exercises. Suitable for beginners and advanced learners, these classes provide a strong foundation for higher education, career opportunities, travel, and international communication.', 'german.jpg', '1hour', '2026-07-01 14:18:22'),
(14, 12, 'Spanish', 'Our Spanish language classes are designed to help students develop fluency in reading, writing, speaking, and listening through engaging and interactive lessons. The course covers grammar, vocabulary, pronunciation, sentence formation, and everyday conversational skills while introducing students to Spanish culture and traditions. Guided by experienced instructors, learners gain confidence through practical exercises, role-plays, and real-life communication activities. Suitable for beginners and advanced learners, these classes provide a strong foundation for travel, higher education, career opportunities, and global communication.', 'spanish.jpg', '1hour', '2026-07-01 14:19:02'),
(15, 12, 'French ', 'Our French language classes are designed to help students develop strong reading, writing, speaking, and listening skills through a structured and interactive learning approach. The course covers grammar, vocabulary, pronunciation, sentence formation, and everyday conversational French while introducing students to French culture and traditions. Guided by experienced instructors, learners build confidence through practical exercises, role-plays, and interactive activities. Suitable for beginners and advanced learners, these classes provide a strong foundation for higher education, career growth, travel, and international communication.', 'french.jpg', '1hour', '2026-07-01 14:19:42'),
(16, 13, 'C Programming', 'Our C Programming classes are designed to provide students with a strong foundation in programming and problem-solving. The course covers the fundamentals of C, including variables, data types, operators, control statements, functions, arrays, pointers, structures, file handling, and basic algorithms. Guided by experienced instructors, students gain hands-on coding experience through practical exercises and real-world projects. Suitable for beginners and aspiring programmers, these classes help build logical thinking and programming skills essential for higher studies and software development careers.', 'c_programming.jpg', '1hour', '2026-07-01 14:20:38'),
(17, 13, 'C++ programming', 'Our C++ Programming classes are designed to help students build a strong foundation in programming and object-oriented concepts. The course covers variables, data types, control statements, functions, classes, objects, inheritance, polymorphism, file handling, and the Standard Template Library (STL). Guided by experienced instructors, students gain practical coding experience through hands-on exercises and real-world projects. Suitable for beginners and advanced learners, these classes enhance logical thinking, problem-solving abilities, and programming skills for academic and professional success.', 'cpp.jpg', '1hour', '2026-07-01 14:21:34'),
(18, 12, 'Python', 'Our Python Programming classes are designed to help students learn one of the most popular and beginner-friendly programming languages. The course covers Python fundamentals, variables, data types, control statements, functions, lists, dictionaries, object-oriented programming, file handling, and basic application development. Guided by experienced instructors, students gain hands-on coding experience through practical exercises and real-world projects. Suitable for beginners and advanced learners, these classes build strong problem-solving skills and provide an excellent foundation for careers in software development, data science, automation, and artificial intelligence.', 'python.jpg', '1hour', '2026-07-01 14:22:15'),
(19, 14, 'Bollywood', 'Our Bollywood Dance classes are designed to help students learn energetic and expressive dance routines inspired by popular Indian cinema. The course covers basic dance techniques, body coordination, rhythm, facial expressions, stage presence, and choreography set to a variety of Bollywood songs. Guided by experienced instructors, students develop confidence, flexibility, fitness, and performance skills through fun and engaging practice sessions. Suitable for all age groups and skill levels, these classes provide an enjoyable way to stay active while celebrating the vibrant spirit of Bollywood dance.', 'bollywood.jpg', '1hour', '2026-07-01 14:22:50'),
(20, 14, 'Bharatanatyam', 'Our Bharatanatyam classes provide comprehensive training in one of India\'s oldest and most revered classical dance forms. The course covers basic adavus (dance steps), mudras (hand gestures), facial expressions (abhinaya), rhythm, posture, and traditional choreography. Guided by experienced instructors, students develop grace, discipline, flexibility, and confidence through structured lessons and regular practice. Suitable for beginners and advanced learners, these classes nurture a deep appreciation for Indian culture while building strong technical and performance skills in Bharatanatyam.', 'Grace of Bharatanatyam.jpg', '1hour', '2026-07-01 14:23:53'),
(21, 14, 'Kuchipudi', 'Our Kuchipudi classes offer comprehensive training in one of India\'s renowned classical dance forms, celebrated for its graceful movements, expressive storytelling, and rhythmic footwork. The course covers basic steps, mudras (hand gestures), abhinaya (facial expressions), talas (rhythms), and traditional choreography. Guided by experienced instructors, students develop technique, flexibility, confidence, and stage presence through structured lessons and regular practice. Suitable for beginners and advanced learners, these classes help preserve the rich cultural heritage of Kuchipudi while nurturing artistic expression and performance excellence.', 'kuchipudi.jpg', '1hour', '2026-07-01 14:25:40'),
(22, 14, 'Kathak', 'Our Kathak classes provide structured training in one of India\'s most elegant classical dance forms, known for its graceful movements, intricate footwork, expressive storytelling, and rhythmic precision. The course covers basic techniques, tatkar (footwork), chakkars (spins), mudras (hand gestures), abhinaya (facial expressions), and traditional choreography. Guided by experienced instructors, students develop balance, coordination, confidence, and stage presence through regular practice and performance opportunities. Suitable for beginners and advanced learners, these classes foster artistic expression while preserving the rich heritage of Kathak.', 'kathak.jpg', '1hour', '2026-07-01 14:26:53'),
(23, NULL, 'Yoga, Meditation & Fitness Programs', 'Our Yoga, Meditation & Fitness Programs are designed to promote overall physical health, mental well-being, and inner balance. The program includes yoga postures (asanas), breathing techniques (pranayama), meditation practices, stretching exercises, and fitness routines that improve flexibility, strength, posture, and endurance. Guided by certified instructors, participants learn techniques to reduce stress, enhance concentration, and maintain a healthy lifestyle. Suitable for all age groups and fitness levels, these programs help cultivate a balanced mind, a strong body, and lasting wellness.', 'yoga_fitness.jpg', '1 Hour', '2026-07-01 14:54:11'),
(24, NULL, 'Academic Subjects | Grades 1–12', 'Our Academic Subjects program provides comprehensive coaching for students from Grades 1 to 12, helping them build a strong foundation and achieve academic excellence. The curriculum covers core subjects such as Mathematics, Science, English, Social Studies, and other grade-specific subjects, with lessons tailored to each student\'s learning needs. Guided by experienced educators, students benefit from interactive teaching, regular assessments, doubt-clearing sessions, and personalized attention. Suitable for learners of all abilities, our classes enhance conceptual understanding, critical thinking, problem-solving skills, and confidence for success in school examinations and beyond.', 'academics.jpg', '1 Hour', '2026-07-01 14:54:59'),
(25, NULL, 'SAT Math', 'Our SAT Math preparation program is designed to help students achieve high scores through comprehensive and structured training. The course covers all key topics, including Algebra, Advanced Math, Problem-Solving and Data Analysis, Geometry, and Trigonometry, with a strong focus on the concepts tested in the Digital SAT. Guided by experienced instructors, students practice with exam-style questions, timed mock tests, and effective test-taking strategies to improve speed, accuracy, and confidence. Suitable for students preparing for college admissions, this program builds the skills needed to excel in the SAT Math section and achieve academic goals.', 'sat_math.jpg', '1 Hour', '2026-07-01 14:55:44'),
(26, NULL, 'SAT English', 'Our SAT English preparation program is designed to help students excel in the Reading and Writing section of the Digital SAT. The course focuses on reading comprehension, grammar, vocabulary, sentence structure, rhetorical skills, and effective editing techniques. Guided by experienced instructors, students practice with exam-style questions, timed mock tests, and proven test-taking strategies to improve accuracy, speed, and confidence. Suitable for students preparing for college admissions, this program builds the language and analytical skills needed to achieve a high SAT score and succeed in higher education.', 'sat_english.jpg', '1 Hour', '2026-07-01 15:11:01'),
(27, NULL, 'Arts, Drawing & Mehandi', 'Our Arts, Drawing & Mehandi classes are designed to inspire creativity and develop artistic skills in students of all ages. The program covers freehand drawing, sketching, shading, coloring techniques, painting, craft activities, and traditional as well as contemporary Mehandi (Henna) designs. Guided by experienced instructors, students enhance their imagination, fine motor skills, and artistic expression through hands-on practice and creative projects. Suitable for beginners and advanced learners, these classes provide a fun and engaging environment to explore art, build confidence, and showcase creativity.', 'Professional Graphic Design Services by Mehedi Design.jpg', '1 Hour', '2026-07-01 15:13:03');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `parent_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `country` varchar(100) NOT NULL,
  `course_interest` varchar(255) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','contacted','resolved') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `image`, `created_at`) VALUES
(1, 'Professional Musical Classes', 'Learn keyboard, guitar, and other instruments from world-class tutors.', 'musical_classes_slide.jpg', '2026-06-22 15:59:39'),
(2, 'Expert Vocal Training', 'Train your voice and master the art of singing from anywhere in the world.', 'vocal_training_slide.jpg', '2026-06-22 15:59:39');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_registrations`
--

CREATE TABLE `teacher_registrations` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `experience` varchar(50) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','reviewed','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_registrations`
--
ALTER TABLE `teacher_registrations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teacher_registrations`
--
ALTER TABLE `teacher_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
