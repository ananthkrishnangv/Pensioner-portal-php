<?php
require_once 'config.php';
$db = getDB();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message_text = sanitize($_POST['message'] ?? '');

    try {
        $stmt = $db->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $subject, $message_text]);
        $message = '<div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4 flex items-center"><i class="fas fa-check-circle mr-3"></i>Message sent successfully! We will respond within 24 hours.</div>';
    } catch (Exception $e) {
        $message = '<div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4 flex items-center"><i class="fas fa-exclamation-circle mr-3"></i>Error: ' . $e->getMessage() . '</div>';
    }
}
?>

<div class="page-section">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-indigo-900 mb-2">Contact Us</h1>
        <p class="text-gray-600">Get in touch with our support team for any queries or assistance</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <!-- Contact Form -->
        <div class="bg-white rounded-xl p-8 shadow-md">
            <h2 class="text-2xl font-bold text-indigo-900 mb-6">Send us a Message</h2>
            <?php if ($message): echo $message; endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-indigo-900 mb-2">Email *</label>
                        <input type="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-indigo-900 mb-2">Phone</label>
                        <input type="tel" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Subject *</label>
                    <input type="text" name="subject" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Message *</label>
                    <textarea name="message" required rows="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-indigo-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-paper-plane"></i>Send Message
                </button>
            </form>
        </div>

        <!-- Contact Information -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl p-8 shadow-md border-l-4 border-indigo-600">
                <h3 class="text-xl font-bold text-indigo-900 mb-4 flex items-center">
                    <i class="fas fa-map-marker-alt text-indigo-600 mr-3"></i>Office Location
                </h3>
                <p class="text-gray-700">CSIR-SERC<br>Structural Engineering Research Centre<br>Taramani, Chennai - 600113<br>Tamil Nadu, India</p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-md border-l-4 border-indigo-600">
                <h3 class="text-xl font-bold text-indigo-900 mb-4 flex items-center">
                    <i class="fas fa-phone text-indigo-600 mr-3"></i>Phone
                </h3>
                <p class="text-gray-700">
                    <a href="tel:+914423541256" class="text-indigo-600 hover:text-indigo-700 font-semibold">+91 44 2354 1256</a><br>
                    <a href="tel:+914423540493" class="text-indigo-600 hover:text-indigo-700 font-semibold">+91 44 2354 0493</a>
                </p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-md border-l-4 border-indigo-600">
                <h3 class="text-xl font-bold text-indigo-900 mb-4 flex items-center">
                    <i class="fas fa-envelope text-indigo-600 mr-3"></i>Email
                </h3>
                <p class="text-gray-700">
                    <a href="mailto:pensioners@csir-serc.res.in" class="text-indigo-600 hover:text-indigo-700 font-semibold">pensioners@csir-serc.res.in</a><br>
                    <a href="mailto:info@csir-serc.res.in" class="text-indigo-600 hover:text-indigo-700 font-semibold">info@csir-serc.res.in</a>
                </p>
            </div>

            <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-xl p-8 border border-indigo-200">
                <h3 class="text-xl font-bold text-indigo-900 mb-4 flex items-center">
                    <i class="fas fa-clock text-indigo-600 mr-3"></i>Office Hours
                </h3>
                <p class="text-gray-700">
                    <strong>Monday - Friday:</strong> 9:00 AM - 5:30 PM<br>
                    <strong>Saturday & Sunday:</strong> Closed<br>
                    <strong>Lunch Break:</strong> 1:00 PM - 2:00 PM
                </p>
            </div>
        </div>
    </div>
</div>
