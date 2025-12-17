<?php
$db = getDB();
$recent_posts = $db->query("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-section">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-indigo-900 to-indigo-800 rounded-xl p-12 text-white mb-12 shadow-lg">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to CSIR-SERC Pensioners Portal</h1>
        <p class="text-xl text-indigo-100 mb-6">Supporting retired employees with comprehensive benefits information and services</p>
        <div class="flex flex-wrap gap-4">
            <a href="?page=apply" class="bg-white text-indigo-900 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition shadow-lg">
                <i class="fas fa-file-alt mr-2"></i>Apply for Benefits
            </a>
            <a href="?page=benefits" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white hover:text-indigo-900 transition">
                <i class="fas fa-info-circle mr-2"></i>Learn More
            </a>
        </div>
    </div>

    <!-- Key Information Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white rounded-xl p-8 shadow-md card-hover border-l-4 border-indigo-600">
            <div class="text-4xl text-indigo-600 mb-4"><i class="fas fa-users"></i></div>
            <h3 class="text-xl font-bold text-indigo-900 mb-2">Retired Employees</h3>
            <p class="text-gray-600">Comprehensive support and benefits for all retired CSIR-SERC staff members and their families</p>
        </div>

        <div class="bg-white rounded-xl p-8 shadow-md card-hover border-l-4 border-indigo-600">
            <div class="text-4xl text-indigo-600 mb-4"><i class="fas fa-shield-alt"></i></div>
            <h3 class="text-xl font-bold text-indigo-900 mb-2">Secure & Reliable</h3>
            <p class="text-gray-600">Government of India certified portal with highest security standards and data protection</p>
        </div>

        <div class="bg-white rounded-xl p-8 shadow-md card-hover border-l-4 border-indigo-600">
            <div class="text-4xl text-indigo-600 mb-4"><i class="fas fa-headset"></i></div>
            <h3 class="text-xl font-bold text-indigo-900 mb-2">24/7 Support</h3>
            <p class="text-gray-600">Dedicated support team ready to assist with queries and service requests anytime</p>
        </div>
    </div>

    <!-- Quick Services -->
    <div class="bg-white rounded-xl p-8 shadow-md mb-12">
        <h2 class="text-2xl font-bold text-indigo-900 mb-6">Popular Services</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="?page=apply" class="p-6 border border-indigo-200 rounded-lg hover:bg-indigo-50 transition">
                <i class="fas fa-file-alt text-2xl text-indigo-600 mb-3"></i>
                <h4 class="font-bold text-indigo-900">Apply for Benefits</h4>
                <p class="text-sm text-gray-600">Submit applications for various benefit schemes</p>
            </a>

            <a href="?page=documents" class="p-6 border border-indigo-200 rounded-lg hover:bg-indigo-50 transition">
                <i class="fas fa-folder text-2xl text-indigo-600 mb-3"></i>
                <h4 class="font-bold text-indigo-900">Document Manager</h4>
                <p class="text-sm text-gray-600">Manage and organize your important documents</p>
            </a>

            <a href="?page=benefits" class="p-6 border border-indigo-200 rounded-lg hover:bg-indigo-50 transition">
                <i class="fas fa-info-circle text-2xl text-indigo-600 mb-3"></i>
                <h4 class="font-bold text-indigo-900">Benefits Info</h4>
                <p class="text-sm text-gray-600">Learn about available pension and welfare schemes</p>
            </a>

            <a href="?page=services" class="p-6 border border-indigo-200 rounded-lg hover:bg-indigo-50 transition">
                <i class="fas fa-link text-2xl text-indigo-600 mb-3"></i>
                <h4 class="font-bold text-indigo-900">Government Services</h4>
                <p class="text-sm text-gray-600">Links to CGHS, EPFO and other govt services</p>
            </a>
        </div>
    </div>

    <!-- Recent News -->
    <div class="bg-white rounded-xl p-8 shadow-md">
        <h2 class="text-2xl font-bold text-indigo-900 mb-6">Latest News & Updates</h2>
        <div class="space-y-6">
            <?php foreach ($recent_posts as $post): ?>
            <div class="border-l-4 border-indigo-600 pl-6 py-2">
                <h4 class="font-bold text-indigo-900 mb-2"><?php echo htmlspecialchars($post['title']); ?></h4>
                <p class="text-gray-600 mb-2"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                <small class="text-gray-500"><i class="fas fa-calendar mr-2"></i><?php echo date('M d, Y', strtotime($post['created_at'])); ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
