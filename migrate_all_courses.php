<?php
if (php_sapi_name() !== 'cli') {
    echo "This script must be run from command line.\n";
    exit(1);
}

require_once 'config/db.php';

echo "Starting Full Database Migration...\n";

// Helper function to download images
function downloadImage($url, $filepath) {
    echo "Downloading to: $filepath... ";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    $data = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($data !== false && $http_code === 200) {
        if (file_put_contents($filepath, $data) !== false) {
            echo "SUCCESS\n";
            return true;
        } else {
            echo "FAILED (Save error)\n";
        }
    } else {
        echo "FAILED (HTTP code $http_code)\n";
    }
    return false;
}

// 1. Clear database tables
echo "Clearing existing courses, categories, and sliders...\n";
$conn->query("SET FOREIGN_KEY_CHECKS = 0;");
$conn->query("TRUNCATE TABLE courses;");
$conn->query("TRUNCATE TABLE categories;");
$conn->query("TRUNCATE TABLE sliders;");
$conn->query("SET FOREIGN_KEY_CHECKS = 1;");

// 2. Insert Categories
$categories = [
    'Music Classes',
    'Instrumental Classes',
    'Language Classes',
    'Software Courses',
    'Dance Classes',
    'Wellness & Fitness',
    'Academics',
    'Arts & Crafts',
    'Chess & Abacus'
];

$category_ids = [];
foreach ($categories as $cat_name) {
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $cat_name);
    $stmt->execute();
    $category_ids[$cat_name] = $stmt->insert_id;
    echo "Inserted Category: $cat_name (ID: {$category_ids[$cat_name]})\n";
}

// 3. Define Courses
$courses = [
    // Music Classes
    [
        'category' => 'Music Classes',
        'title' => 'Carnatic Music',
        'desc' => 'Learn Carnatic classical vocal music from professional teachers.',
        'image' => 'carnatic_music.jpg',
        'url' => 'https://images.unsplash.com/photo-1465847899084-d164df4dedc6?q=80&w=800',
        'duration' => '6 Months'
    ],
    [
        'category' => 'Music Classes',
        'title' => 'Hindustani Music',
        'desc' => 'Master Hindustani classical singing techniques.',
        'image' => 'hindustani_music.jpg',
        'url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=800',
        'duration' => '6 Months'
    ],
    [
        'category' => 'Music Classes',
        'title' => 'Vocal Training',
        'desc' => 'Professional voice training and singing techniques.',
        'image' => 'vocal_training.jpg',
        'url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=800',
        'duration' => '6 Months'
    ],
    // Instrumental Classes
    [
        'category' => 'Instrumental Classes',
        'title' => 'Keyboard',
        'desc' => 'Learn to play piano and keyboard from basics to advanced.',
        'image' => 'keyboard.jpg',
        'url' => 'https://images.unsplash.com/photo-1552422535-c45813c61732?q=80&w=800',
        'duration' => '6 Months'
    ],
    [
        'category' => 'Instrumental Classes',
        'title' => 'Guitar',
        'desc' => 'Master acoustic, electric, or classical guitar.',
        'image' => 'guitar.jpg',
        'url' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?q=80&w=800',
        'duration' => '6 Months'
    ],
    [
        'category' => 'Instrumental Classes',
        'title' => 'Violin',
        'desc' => 'Classical and modern violin classes for all levels.',
        'image' => 'violin.jpg',
        'url' => 'https://images.unsplash.com/photo-1612222869065-2eeee69e7828?q=80&w=800',
        'duration' => '6 Months'
    ],
    [
        'category' => 'Instrumental Classes',
        'title' => 'Drums',
        'desc' => 'Learn rhythm, beats, and drum patterns.',
        'image' => 'drums.jpg',
        'url' => 'https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?q=80&w=800',
        'duration' => '6 Months'
    ],
    // Language Classes
    [
        'category' => 'Language Classes',
        'title' => 'Tamil',
        'desc' => 'Learn to speak, read, and write Tamil fluently.',
        'image' => 'tamil.jpg',
        'url' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Language Classes',
        'title' => 'English',
        'desc' => 'Improve your spoken English and grammar.',
        'image' => 'english.jpg',
        'url' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Language Classes',
        'title' => 'Telugu',
        'desc' => 'Spoken and written Telugu language classes.',
        'image' => 'telugu.jpg',
        'url' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Language Classes',
        'title' => 'Hindi',
        'desc' => 'Learn Hindi speaking and writing step-by-step.',
        'image' => 'hindi.jpg',
        'url' => 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Language Classes',
        'title' => 'Malayalam',
        'desc' => 'Learn Malayalam language from scratch.',
        'image' => 'malayalam.jpg',
        'url' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Language Classes',
        'title' => 'German',
        'desc' => 'German language training (A1 to B2 levels).',
        'image' => 'german.jpg',
        'url' => 'https://images.unsplash.com/photo-1527891751199-7225231a68dd?q=80&w=800',
        'duration' => '4 Months'
    ],
    [
        'category' => 'Language Classes',
        'title' => 'Spanish',
        'desc' => 'Learn Spanish language from native speakers.',
        'image' => 'spanish.jpg',
        'url' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=800',
        'duration' => '4 Months'
    ],
    [
        'category' => 'Language Classes',
        'title' => 'French',
        'desc' => 'French language classes for beginners to advanced.',
        'image' => 'french.jpg',
        'url' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?q=80&w=800',
        'duration' => '4 Months'
    ],
    // Software Courses
    [
        'category' => 'Software Courses',
        'title' => 'C Programming',
        'desc' => 'Learn the fundamentals of C programming language.',
        'image' => 'c_programming.jpg',
        'url' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=800',
        'duration' => '2 Months'
    ],
    [
        'category' => 'Software Courses',
        'title' => 'C++',
        'desc' => 'Object-oriented programming concepts using C++.',
        'image' => 'cpp.jpg',
        'url' => 'https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Software Courses',
        'title' => 'Python',
        'desc' => 'Python scripting, data structures, and web dev basics.',
        'image' => 'python.jpg',
        'url' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=800',
        'duration' => '3 Months'
    ],
    // Dance Classes
    [
        'category' => 'Dance Classes',
        'title' => 'Bollywood',
        'desc' => 'Energetic and fun Bollywood dance choreography.',
        'image' => 'bollywood.jpg',
        'url' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Dance Classes',
        'title' => 'Bharatanatyam',
        'desc' => 'Traditional Indian classical dance training.',
        'image' => 'bharatanatyam.jpg',
        'url' => 'https://images.unsplash.com/photo-1601758174114-e711c0cbaa69?q=80&w=800',
        'duration' => '6 Months'
    ],
    [
        'category' => 'Dance Classes',
        'title' => 'Kuchipudi',
        'desc' => 'Classical Kuchipudi dance training from experts.',
        'image' => 'kuchipudi.jpg',
        'url' => 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?q=80&w=800',
        'duration' => '6 Months'
    ],
    [
        'category' => 'Dance Classes',
        'title' => 'Kathak',
        'desc' => 'Graceful Kathak classical dance lessons.',
        'image' => 'kathak.jpg',
        'url' => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?q=80&w=800',
        'duration' => '6 Months'
    ],
    // Wellness & Fitness
    [
        'category' => 'Wellness & Fitness',
        'title' => 'Yoga, Meditation & Fitness Programs',
        'desc' => 'Improve mental and physical well-being with daily yoga and meditation.',
        'image' => 'yoga_fitness.jpg',
        'url' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=800',
        'duration' => '3 Months'
    ],
    // Academics
    [
        'category' => 'Academics',
        'title' => 'Academic Subjects | Grades 1–12',
        'desc' => 'Tuition classes for school subjects from grade 1 to 12.',
        'image' => 'academics.jpg',
        'url' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=800',
        'duration' => '1 Year'
    ],
    [
        'category' => 'Academics',
        'title' => 'SAT Math',
        'desc' => 'Prep classes for SAT Mathematics section.',
        'image' => 'sat_math.jpg',
        'url' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?q=80&w=800',
        'duration' => '3 Months'
    ],
    [
        'category' => 'Academics',
        'title' => 'SAT English',
        'desc' => 'Prep classes for SAT Evidence-Based Reading & Writing.',
        'image' => 'sat_english.jpg',
        'url' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?q=80&w=800',
        'duration' => '3 Months'
    ],
    // Arts & Crafts
    [
        'category' => 'Arts & Crafts',
        'title' => 'Arts, Drawing & Mehandi',
        'desc' => 'Unleash creativity with sketching, painting, and Mehandi art.',
        'image' => 'arts_crafts.jpg',
        'url' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=800',
        'duration' => '3 Months'
    ],
    // Chess & Abacus
    [
        'category' => 'Chess & Abacus',
        'title' => 'Chess & Abacus',
        'desc' => 'Improve logic, memory and brain power with Chess and Abacus training.',
        'image' => 'chess_abacus.jpg',
        'url' => 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?q=80&w=800',
        'duration' => '3 Months'
    ]
];

// 4. Download images and insert courses
echo "Inserting courses and downloading images...\n";
if (!file_exists('assets/img/courses/')) {
    mkdir('assets/img/courses/', 0777, true);
}

foreach ($courses as $c) {
    $cat_id = $category_ids[$c['category']];
    $title = $c['title'];
    $desc = $c['desc'];
    $image_name = $c['image'];
    $duration = $c['duration'];
    $image_url = $c['url'];
    
    // Download image
    downloadImage($image_url, 'assets/img/courses/' . $image_name);
    
    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO courses (category_id, title, description, image, duration) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $cat_id, $title, $desc, $image_name, $duration);
    $stmt->execute();
}

// 5. Setup Sliders (Vocal Training and Musical Classes only)
echo "Setting up sliders and downloading images...\n";
if (!file_exists('assets/img/slider/')) {
    mkdir('assets/img/slider/', 0777, true);
}

$sliders = [
    [
        'title' => 'Professional Musical Classes',
        'sub' => 'Learn keyboard, guitar, and other instruments from world-class tutors.',
        'image' => 'musical_classes_slide.jpg',
        'url' => 'https://images.unsplash.com/photo-1514119412350-e174d90d280e?q=80&w=1920'
    ],
    [
        'title' => 'Expert Vocal Training',
        'sub' => 'Train your voice and master the art of singing from anywhere in the world.',
        'image' => 'vocal_training_slide.jpg',
        'url' => 'https://images.unsplash.com/photo-1465847899084-d164df4dedc6?q=80&w=1920'
    ]
];

foreach ($sliders as $s) {
    downloadImage($s['url'], 'assets/img/slider/' . $s['image']);
    
    $stmt = $conn->prepare("INSERT INTO sliders (title, subtitle, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $s['title'], $s['sub'], $s['image']);
    $stmt->execute();
}

echo "Database successfully re-seeded with 26 courses!\n";
?>
