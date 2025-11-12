<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cmrx";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection and handle errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the total number of patients
$sql = "SELECT COUNT(MED_ID) as total_patients FROM patient_details";
$result = $conn->query($sql);

$total_patients = 0;
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_patients = $row['total_patients'];
}

// Fetch registered hospitals
$hospital_sql = "SELECT Hospital_Name, Address, Registration_No FROM hospital";
$hospital_result = $conn->query($hospital_sql);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central Medical Records & Disease Tracking</title>
    
    <!-- Modern Meta Tags -->
    <meta name="description" content="Secure, decentralized medical records with AI-powered disease tracking for better healthcare outcomes">
    <meta name="theme-color" content="#6366f1">
    <meta property="og:title" content="Central Medical Records & Disease Tracking">
    <meta property="og:description" content="Secure, decentralized medical records with AI-powered disease tracking">
    <meta property="og:type" content="website">
    
    <!-- Performance Optimized Tailwind -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,aspect-ratio,line-clamp"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter var', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'gradient-x': 'gradient-x 15s ease infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        'gradient-x': {
                            '0%, 100%': {'background-position': '0% 50%'},
                            '50%': {'background-position': '100% 50%'}
                        },
                        'float': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' }
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Modern Font Loading -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- GSAP with Tree Shaking -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.webmanifest">
    
    <!-- Modern CSS with CSS Variables -->
    <style>
        :root {
            --primary: 99 102 241;
            --secondary: 139 92 246;
            --accent: 236 72 153;
            --bg-gradient: linear-gradient(135deg, #e0e7ff, #f5f3ff);
        }
        
        body {
            background: var(--bg-gradient);
            font-feature-settings: 'cv02', 'cv03', 'cv04', 'cv11';
        }
        
        .gradient-text {
            background: linear-gradient(90deg, rgb(var(--primary)), rgb(var(--secondary)), rgb(var(--accent)));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .animated-gradient {
            background: linear-gradient(270deg, rgb(var(--primary)), rgb(var(--secondary)), rgb(var(--accent)));
            background-size: 200% 200%;
            animation: gradient-x 12s ease infinite;
        }
        
        @media (prefers-reduced-motion: reduce) {
            .animated-gradient {
                animation: none;
            }
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .dark .glass-card {
            background: rgba(15, 23, 42, 0.7);
            border-color: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-gray-50">


      <!-- Sleek Header with Light Blue Theme and Dark Mode Toggle -->
<header class="bg-white shadow-md sticky top-0 z-50 border-b border-blue-100">
    <div class="container mx-auto px-4 sm:px-6 py-5 flex justify-between items-center">
        <div>
            
            <h1 class="text-3xl sm:text-4xl font-extrabold text-blue-700 tracking-tight">CMRx</h1>
            <p class="text-blue-500 mt-1 text-sm sm:text-base font-medium">
                Streamlining Healthcare Data for a Healthier Future
            </p>
        </div>
        <button id="themeToggle" class="p-2 rounded-full bg-blue-50 hover:bg-blue-100 transition-colors duration-300 border border-blue-100 shadow-sm">
            <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
            </svg>
            <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 hidden" viewBox="0 0 20 20" fill="currentColor">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
            </svg>
        </button>
    </div>
</header>


    
<!-- Enhanced Navigation with Mobile Menu -->
<nav class="bg-gradient-to-r from-indigo-600 to-indigo-700 dark:from-indigo-800 dark:to-indigo-900 text-white sticky top-[72px] z-40 shadow-md">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-center py-3">
            <!-- Desktop Menu -->
            <div class="hidden md:flex gap-2">
                <a href="login.php" class="px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-2 font-medium group">
                    <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg group-hover:bg-white/20 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Patient Login
                </a>
                <a href="signup.php" class="px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-2 font-medium group">
                    <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg group-hover:bg-white/20 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z" />
                        </svg>
                    </span>
                    Patient Signup
                </a>
                <a href="login_doc.php" class="px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-2 font-medium group">
                    <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg group-hover:bg-white/20 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    Doctor Login
                </a>
                <a href="signup_doc.php" class="px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-2 font-medium group">
                    <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg group-hover:bg-white/20 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v1h8v-1zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-1a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v1h-3zM4.75 12.094A5.973 5.973 0 004 15v1H1v-1a3 3 0 013.75-2.906z" />
                        </svg>
                    </span>
                    Doctor Signup
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="p-2 rounded-md hover:bg-indigo-500/20 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="md:hidden hidden pb-3 space-y-2">
            <a href="login.php" class="block px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-3 font-medium">
                <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </span>
                Patient Login
            </a>
            <a href="signup.php" class="block px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-3 font-medium">
                <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z" />
                    </svg>
                </span>
                Patient Signup
            </a>
            <a href="login_doc.php" class="block px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-3 font-medium">
                <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd" />
                    </svg>
                </span>
                Doctor Login
            </a>
            <a href="signup_doc.php" class="block px-4 py-2 hover:bg-indigo-500/20 dark:hover:bg-indigo-700/50 rounded-lg transition-all flex items-center gap-3 font-medium">
                <span class="p-1.5 bg-indigo-500/10 dark:bg-indigo-700/30 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v1h8v-1zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-1a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v1h-3zM4.75 12.094A5.973 5.973 0 004 15v1H1v-1a3 3 0 013.75-2.906z" />
                    </svg>
                </span>
                Doctor Signup
            </a>
        </div>
    </div>
</nav>

<script>
    // Mobile menu toggle functionality
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
                
                <!-- Mobile Menu Button -->
                <button id="mobileMenuButton" class="md:hidden p-2 rounded-md hover:bg-indigo-600 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
            




<!-- Enhanced Hero Section with Optimized 3D Animation -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-800 dark:to-purple-800 text-white py-16 sm:py-24 px-6 relative overflow-hidden">
    <!-- Optimized floating medical illustrations -->
    <div class="absolute top-1/4 left-1/4 w-32 h-32 opacity-20 animate-float">
        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="currentColor" d="M45-59c13-10,21-26,24-42s-1-34-14-44c-12-10-34-10-47,0s-13,34,0,44S32-49,45-59z" transform="translate(100 100)"/>
        </svg>
    </div>
    <div class="absolute bottom-1/4 right-1/4 w-40 h-40 opacity-15 animate-float-delay">
        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="currentColor" d="M30-50c8-8,8-20,0-28s-20-8-28,0-8,20,0,28S22-42,30-50z" transform="translate(100 100)"/>
        </svg>
    </div>
    
    <div class="container mx-auto text-center relative z-10">
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold mb-4 drop-shadow-md">
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-200">Your Health,</span> Our Priority
        </h1>
        <p class="text-xl sm:text-2xl mb-8 max-w-3xl mx-auto leading-relaxed text-white/90">
            Empowering patients and doctors through decentralized medical records and AI-powered disease tracking.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="signup.php" class="bg-white text-indigo-700 px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 active:translate-y-0 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                Get Started as Patient
            </a>
            <a href="hospital_signup.php" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 active:translate-y-0 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M11 17a1 1 0 001.447.894l4-2A1 1 0 0017 15V9.236a1 1 0 00-1.447-.894l-4 2a1 1 0 00-.553.894V17zM15.211 6.276a1 1 0 000-1.788l-4.764-2.382a1 1 0 00-.894 0L4.789 4.488a1 1 0 000 1.788l4.764 2.382a1 1 0 00.894 0l4.764-2.382zM4.447 8.342A1 1 0 003 9.236V15a1 1 0 00.553.894l4 2A1 1 0 009 17v-5.764a1 1 0 00-.553-.894l-4-2z" />
                </svg>
                Join as Healthcare Provider
            </a>
        </div>
    </div>

    <!-- Animated circles background -->
    <div class="absolute inset-0 overflow-hidden opacity-10">
        <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-white animate-pulse"></div>
        <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-purple-300 mix-blend-screen animate-pulse delay-1000"></div>
    </div>
</section>

<style>
    .animate-float {
        animation: float 8s ease-in-out infinite;
    }
    .animate-float-delay {
        animation: float 8s ease-in-out 2s infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }
</style>


    <main class="container mx-auto px-4 py-8">

        <!-- Stats Section -->
        <section class="mb-12">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-semibold mb-4">Registered People</h3>
                    <p class="text-4xl font-bold text-indigo-600"><?php echo htmlspecialchars($total_patients); ?></p>
                </div>
                
                <button onclick="toggleHospitals()" 
                        class="bg-white p-6 rounded-xl shadow-md hover:bg-gray-50 transition text-left">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Registered Hospitals</h3>
                            <p class="text-gray-600">Click to view all affiliated hospitals</p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>
            </div>
        </section>

  <!-- Hospitals Section (Sleek Light Design) -->
<section id="hospitalSection" class="hidden mb-12 bg-white rounded-2xl shadow-xl overflow-hidden border border-blue-100">
    <div class="p-6 border-b border-blue-100 bg-gradient-to-r from-blue-50 to-white">
        <h2 class="text-3xl font-semibold text-blue-700 tracking-wide flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18M4 4h16v16H4z" />
            </svg>
            Registered Hospitals
        </h2>
    </div>

    <div class="p-6 bg-white">
        <?php if ($hospital_result && $hospital_result->num_rows > 0): ?>
            <ul class="hospital-list space-y-4">
                <?php while($hospital = $hospital_result->fetch_assoc()): ?>
                    <li class="hospital-item p-5 rounded-xl bg-blue-50 hover:bg-blue-100 transition duration-200 border border-blue-100">
                        <h3 class="text-lg font-medium text-blue-800">
                            <?php echo htmlspecialchars($hospital['Hospital_Name']); ?>
                        </h3>
                        <?php if (!empty($hospital['Address'])): ?>
                            <p class="text-sm text-blue-600 mt-1">
                                <?php echo htmlspecialchars($hospital['Address']); ?>
                            </p>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <div class="text-center py-12 text-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <p class="mt-4 text-lg">No hospitals registered yet</p>
            </div>
        <?php endif; ?>
    </div>
</section>


        <!-- Features Section -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-8 text-center">Our Features</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                    <div class="bg-indigo-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Secure Records</h3>
                    <p class="text-gray-600">Your medical data is encrypted and protected with industry-leading security.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                    <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Disease Tracking</h3>
                    <p class="text-gray-600">Real-time monitoring of disease trends to keep you informed.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Doctor Collaboration</h3>
                    <p class="text-gray-600">Seamless communication between healthcare providers and patients.</p>
                </div>
            </div>
        </section>
    </main>

  <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-8">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">Central Medical Records</h3>
                    <p class="text-sm">Empowering the future of healthcare through secure, decentralized medical data management.</p>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">For Patients</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white transition">Sign Up</a></li>
                        <li><a href="#" class="hover:text-white transition">Login</a></li>
                        <li><a href="#" class="hover:text-white transition">Mobile App</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">For Providers</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white transition">Provider Sign Up</a></li>
                        <li><a href="#" class="hover:text-white transition">Provider Login</a></li>
                        <li><a href="#" class="hover:text-white transition">API Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition">Integration Guide</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-4">Company</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white transition">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition">Careers</a></li>
                        <li><a href="#" class="hover:text-white transition">Press</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-6 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center">
                <div class="text-sm mb-4 md:mb-0">
                    &copy; <?php echo date("Y"); ?> Central Medical Records & Disease Tracking. All Rights Reserved.
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-white transition">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                        </svg>
                    </a>
                    <a href="#" class="hover:text-white transition">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="#" class="hover:text-white transition">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleHospitals() {
            const section = document.getElementById('hospitalSection');
            const isHidden = section.classList.contains('hidden');
            
            // Toggle with smooth animation
            if (isHidden) {
                section.classList.remove('hidden');
                setTimeout(() => {
                    section.style.opacity = '0';
                    section.style.transition = 'opacity 0.3s ease';
                    section.style.opacity = '1';
                }, 10);
            } else {
                section.style.opacity = '0';
                setTimeout(() => {
                    section.classList.add('hidden');
                }, 300);
            }
        }
    </script>

    <script>
        // Dark mode toggle
        const themeToggle = document.getElementById('themeToggle');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        }
        
        themeToggle.addEventListener('click', () => {
            sunIcon.classList.toggle('hidden');
            moonIcon.classList.toggle('hidden');
            
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });
        
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        
        // Animated counter
        function animateCounter(element, target, duration = 2000) {
            const start = 0;
            const increment = target / (duration / 16);
            let current = start;
            const counter = () => {
                current += increment;
                if (current < target) {
                    element.textContent = Math.floor(current).toLocaleString();
                    requestAnimationFrame(counter);
                } else {
                    element.textContent = target.toLocaleString();
                }
            };
            counter();
        }
        
        // Start counter when element is in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.textContent);
                    animateCounter(entry.target, target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        const counterElement = document.getElementById('patientCounter');
        if (counterElement) {
            observer.observe(counterElement);
        }
        
        // Toggle hospitals section
        function toggleHospitals() {
            const section = document.getElementById('hospitalSection');
            section.classList.toggle('hidden');
            
            // Smooth scroll to section if opening
            if (!section.classList.contains('hidden')) {
                section.scrollIntoView({ behavior: 'smooth' });
            }
        }
        
        // GSAP Animations with ScrollTrigger
        gsap.registerPlugin(ScrollTrigger);
        
        // Animate stat boxes
        gsap.from(".stat-box", {
            opacity: 0,
            y: 50,
            duration: 1,
            stagger: 0.2,
            ease: "power2.out",
            scrollTrigger: {
                trigger: ".stat-box",
                start: "top 80%",
                toggleActions: "play none none none"
            }
        });
        
        // Animate feature boxes with stagger
        gsap.from(".feature-box", {
            opacity: 0,
            y: 60,
            duration: 0.8,
            stagger: {
                each: 0.15,
                from: "random"
            },
            ease: "back.out(1.2)",
            scrollTrigger: {
                trigger: ".feature-box",
                start: "top 85%",
                toggleActions: "play none none none"
            }
        });
        
        // Floating animation for hero elements
        gsap.to(".animate-float", {
            y: 20,
            duration: 6,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });
        
        // Service Worker Registration for PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then(registration => {
                    console.log('ServiceWorker registration successful');
                }).catch(err => {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
</body>



</html>