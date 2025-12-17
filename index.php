<?php
session_start();
require_once 'config.php';

// Initialize database
initializeDatabase();

$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';
$allowed_pages = ['home', 'news', 'benefits', 'apply', 'gallery', 'documents', 'contact', 'services'];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Track page views
logPageView($page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSIR-SERC Pensioners Portal - Government of India</title>
    <meta name="description" content="Official CSIR-SERC Pensioners Portal for retired employees and their families">
    <meta name="keywords" content="CSIR-SERC, Pensioners, Government of India, Pension, Benefits">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        :root {
            --primary: #1A237E;
            --nav-bg: #eef2ff;
            --nav-text: #312c85;
            --bg-light: #F5F5F5;
            --text-dark: #1A237E;
            --accent: #5E35B1;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .page-section {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .gov-badge {
            background: linear-gradient(135deg, #1A237E 0%, #312c85 100%);
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(26, 35, 126, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header with Government India Branding -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <div class="gov-badge">
                        <i class="fas fa-leaf mr-1"></i>Government of India
                    </div>
                </div>
                <button id="fontIncrease" class="text-sm px-2 py-1 hover:bg-gray-100 rounded transition">A+</button>
                <button id="fontReset" class="text-sm px-2 py-1 hover:bg-gray-100 rounded transition">A</button>
                <button id="fontDecrease" class="text-sm px-2 py-1 hover:bg-gray-100 rounded transition">A-</button>
            </div>

            <div class="flex items-center justify-between py-4">
                <div class="flex items-center gap-4">
                    <div class="text-center">
                        <h1 class="text-2xl font-bold text-indigo-950">CSIR-SERC</h1>
                        <p class="text-xs text-gray-600 font-medium">Structural Engineering Research Centre</p>
                    </div>
                </div>

                <div class="text-right">
                    <h2 class="text-xl font-bold text-indigo-900">Pensioners Portal</h2>
                    <p class="text-xs text-gray-500">Supporting Our Retirees</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Bar -->
    <nav class="bg-indigo-50 border-b border-indigo-100 sticky top-16 z-40">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between overflow-x-auto">
                <a href="?page=home" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="?page=news" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-newspaper mr-2"></i>News
                </a>
                <a href="?page=benefits" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-info-circle mr-2"></i>Benefits
                </a>
                <a href="?page=apply" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-file-alt mr-2"></i>Apply
                </a>
                <a href="?page=gallery" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-images mr-2"></i>Gallery
                </a>
                <a href="?page=documents" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-folder mr-2"></i>Documents
                </a>
                <a href="?page=services" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-link mr-2"></i>Services
                </a>
                <a href="?page=contact" class="px-4 py-3 text-indigo-900 font-600 text-sm hover:text-indigo-600 transition border-b-2 border-transparent hover:border-indigo-600 whitespace-nowrap">
                    <i class="fas fa-envelope mr-2"></i>Contact
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="page-section">
            <?php include("pages/{$page}.php"); ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-indigo-950 text-gray-100 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Organization Info -->
                <div>
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-building text-indigo-400"></i>CSIR-SERC
                    </h3>
                    <p class="text-sm text-gray-300 mb-4">Structural Engineering Research Centre, A premier research organization under CSIR, Government of India.</p>
                    <div class="flex gap-4">
                        <a href="#" class="text-indigo-400 hover:text-white transition"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-indigo-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-indigo-400 hover:text-white transition"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-link text-indigo-400"></i>Quick Links
                    </h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="?page=home" class="text-gray-300 hover:text-white transition">Home</a></li>
                        <li><a href="?page=benefits" class="text-gray-300 hover:text-white transition">Benefits Info</a></li>
                        <li><a href="?page=apply" class="text-gray-300 hover:text-white transition">Apply for Benefits</a></li>
                        <li><a href="?page=documents" class="text-gray-300 hover:text-white transition">Document Manager</a></li>
                    </ul>
                </div>

                <!-- Government Services -->
                <div>
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-landmark text-indigo-400"></i>Government Services
                    </h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="https://cghs.gov.in" target="_blank" class="text-gray-300 hover:text-white transition">CGHS <i class="fas fa-external-link-alt text-xs ml-1"></i></a></li>
                        <li><a href="https://www.epfo.gov.in" target="_blank" class="text-gray-300 hover:text-white transition">EPFO <i class="fas fa-external-link-alt text-xs ml-1"></i></a></li>
                        <li><a href="https://dopt.gov.in" target="_blank" class="text-gray-300 hover:text-white transition">DoP&T <i class="fas fa-external-link-alt text-xs ml-1"></i></a></li>
                        <li><a href="https://indiastack.org" target="_blank" class="text-gray-300 hover:text-white transition">DigiLocker <i class="fas fa-external-link-alt text-xs ml-1"></i></a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-phone text-indigo-400"></i>Contact Us
                    </h3>
                    <div class="text-sm space-y-3">
                        <p class="text-gray-300">
                            <strong>Email:</strong><br>
                            <a href="mailto:pensioners@csir-serc.res.in" class="text-indigo-400 hover:text-white">pensioners@csir-serc.res.in</a>
                        </p>
                        <p class="text-gray-300">
                            <strong>Phone:</strong><br>
                            <a href="tel:+914423541256" class="text-indigo-400 hover:text-white">+91 44 2354 1256</a>
                        </p>
                        <p class="text-gray-300">
                            <strong>Address:</strong><br>
                            Chennai, Tamil Nadu, India
                        </p>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-indigo-800 py-6"></div>

            <!-- Bottom Footer -->
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                <p>&copy; 2025 CSIR-SERC Pensioners Portal. Government of India.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                    <a href="#" class="hover:text-white transition">Accessibility</a>
                    <a href="https://www.csir.res.in" target="_blank" class="hover:text-white transition">CSIR Website</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
