<?php
require_once 'config.php';
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $title = sanitize($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    $category = sanitize($_POST['category'] ?? 'General');
    $slug = generateSlug($title);
    $excerpt = substr(strip_tags($content), 0, 150);

    try {
        $stmt = $db->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, author, category) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $content, $excerpt, 'Administrator', $category]);
        $success = "Blog post published successfully!";
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

$posts = $db->query("SELECT * FROM blog_posts WHERE published = 1 ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-section">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-indigo-900 mb-2">News & Updates</h1>
        <p class="text-gray-600">Latest updates and announcements for CSIR-SERC pensioners</p>
    </div>

    <!-- Publish New Post Form -->
    <div class="bg-white rounded-xl p-8 shadow-md mb-8">
        <h2 class="text-2xl font-bold text-indigo-900 mb-6">Publish News</h2>
        <?php if (isset($success)): ?>
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4 flex items-center">
            <i class="fas fa-check-circle mr-3"></i><?php echo $success; ?>
        </div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4 flex items-center">
            <i class="fas fa-exclamation-circle mr-3"></i><?php echo $error; ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="create">

            <div>
                <label class="block text-sm font-bold text-indigo-900 mb-2">Title *</label>
                <input type="text" name="title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none" placeholder="Enter news title">
            </div>

            <div>
                <label class="block text-sm font-bold text-indigo-900 mb-2">Category *</label>
                <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                    <option value="General">General Announcement</option>
                    <option value="Policy">Policy Update</option>
                    <option value="Benefits">Benefits Information</option>
                    <option value="Alert">Important Alert</option>
                    <option value="Event">Event Notice</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-indigo-900 mb-2">Content *</label>
                <textarea name="content" required rows="8" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none font-inter" placeholder="Write the news content here..."></textarea>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-indigo-700 transition">
                <i class="fas fa-paper-plane mr-2"></i>Publish
            </button>
        </form>
    </div>

    <!-- News Posts -->
    <div class="space-y-6">
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
            <div class="bg-white rounded-xl p-8 shadow-md card-hover border-l-4 border-indigo-600">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="text-2xl font-bold text-indigo-900 mb-2"><?php echo htmlspecialchars($post['title']); ?></h3>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-tag mr-1"></i><?php echo htmlspecialchars($post['category']); ?></span>
                            <span><i class="fas fa-calendar mr-1"></i><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                            <span><i class="fas fa-user mr-1"></i><?php echo htmlspecialchars($post['author']); ?></span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 leading-relaxed mb-4"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                <a href="#" class="text-indigo-600 font-semibold hover:text-indigo-700 transition flex items-center">
                    Read Full Story <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-8 text-center">
            <i class="fas fa-info-circle text-3xl text-blue-600 mb-3"></i>
            <p class="text-gray-700">No news articles yet. Check back soon for updates!</p>
        </div>
        <?php endif; ?>
    </div>
</div>
