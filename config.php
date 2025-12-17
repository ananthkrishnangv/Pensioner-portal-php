<?php
define('DB_PATH', __DIR__ . '/db/csir_serc_pensioners.db');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('LOG_DIR', __DIR__ . '/logs/');

// Create directories if they don't exist
if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
if (!is_dir(LOG_DIR)) mkdir(LOG_DIR, 0755, true);

function getDB() {
    try {
        $db = new PDO('sqlite:' . DB_PATH);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $db;
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

function initializeDatabase() {
    $db = getDB();

    $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='blog_posts'");
    if ($result->fetch()) return;

    // Blog Posts Table
    $db->exec("
        CREATE TABLE blog_posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            content TEXT NOT NULL,
            excerpt TEXT,
            author TEXT,
            category TEXT,
            image_url TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            published INTEGER DEFAULT 1
        )
    ");

    // Blog Comments Table
    $db->exec("
        CREATE TABLE blog_comments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            post_id INTEGER NOT NULL,
            author_name TEXT NOT NULL,
            author_email TEXT,
            content TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            approved INTEGER DEFAULT 0,
            FOREIGN KEY(post_id) REFERENCES blog_posts(id) ON DELETE CASCADE
        )
    ");

    // Applications Table
    $db->exec("
        CREATE TABLE pension_applications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            application_id TEXT UNIQUE,
            full_name TEXT NOT NULL,
            employee_id TEXT,
            email TEXT,
            phone TEXT,
            date_of_birth DATE,
            retirement_date DATE,
            service_years INTEGER,
            last_designation TEXT,
            benefit_type TEXT,
            status TEXT DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Documents Table
    $db->exec("
        CREATE TABLE documents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            application_id INTEGER,
            doc_name TEXT NOT NULL,
            file_name TEXT NOT NULL,
            file_path TEXT NOT NULL,
            file_type TEXT,
            file_size INTEGER,
            category TEXT,
            folder_path TEXT,
            document_type TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(application_id) REFERENCES pension_applications(id)
        )
    ");

    // Page Views Table
    $db->exec("
        CREATE TABLE page_views (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            page_name TEXT,
            view_count INTEGER DEFAULT 1,
            last_viewed DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Contact Messages Table
    $db->exec("
        CREATE TABLE contact_messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT,
            subject TEXT,
            message TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            status TEXT DEFAULT 'new'
        )
    ");

    // Insert sample data
    $db->exec("INSERT OR IGNORE INTO blog_posts (title, slug, content, excerpt, author, category) VALUES (
        'Welcome to CSIR-SERC Pensioners Portal',
        'welcome-to-portal',
        'Welcome to the official CSIR-SERC Pensioners Portal. This platform provides comprehensive support for retired employees and their families.',
        'Welcome to our pensioners portal',
        'Administrator',
        'General'
    )");
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function generateSlug($title) {
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

function generateApplicationId() {
    return 'APP-' . strtoupper(uniqid()) . '-' . date('Ymd');
}

function logPageView($page) {
    try {
        $db = getDB();
        $stmt = $db->prepare("
            INSERT OR REPLACE INTO page_views (page_name, view_count, last_viewed)
            SELECT ?, COALESCE((SELECT view_count FROM page_views WHERE page_name = ?), 0) + 1, datetime('now')
        ");
        $stmt->execute([$page, $page]);
    } catch (Exception $e) {
        // Silent fail for logging
    }
}

function getFolderStructure($dir = null) {
    if ($dir === null) {
        $dir = UPLOAD_DIR;
    }

    if (!is_dir($dir)) {
        return [];
    }

    $structure = [];
    $items = scandir($dir);

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;

        $path = $dir . $item;

        if (is_dir($path)) {
            $structure[$item] = [
                'type' => 'folder',
                'path' => $path,
                'children' => getFolderStructure($path . '/')
            ];
        } else {
            $structure[$item] = [
                'type' => 'file',
                'size' => filesize($path),
                'path' => $path,
                'modified' => filemtime($path)
            ];
        }
    }

    return $structure;
}
?>
