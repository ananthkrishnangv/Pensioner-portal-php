<?php
require_once 'config.php';
$db = getDB();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $employee_id = sanitize($_POST['employee_id'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $dob = sanitize($_POST['dob'] ?? '');
    $retirement_date = sanitize($_POST['retirement_date'] ?? '');
    $service_years = (int)($_POST['service_years'] ?? 0);
    $last_designation = sanitize($_POST['last_designation'] ?? '');
    $benefit_type = sanitize($_POST['benefit_type'] ?? '');

    $app_id = generateApplicationId();

    try {
        $stmt = $db->prepare("
            INSERT INTO pension_applications 
            (application_id, full_name, employee_id, email, phone, date_of_birth, retirement_date, service_years, last_designation, benefit_type)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$app_id, $full_name, $employee_id, $email, $phone, $dob, $retirement_date, $service_years, $last_designation, $benefit_type]);
        $message = '<div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4 flex items-center"><i class="fas fa-check-circle mr-3"></i><div><strong>Application Submitted Successfully!</strong><br>Your Application ID: <strong>' . $app_id . '</strong></div></div>';
    } catch (Exception $e) {
        $message = '<div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4 flex items-center"><i class="fas fa-exclamation-circle mr-3"></i>Error: ' . $e->getMessage() . '</div>';
    }
}
?>

<div class="page-section">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-indigo-900 mb-2">Apply for Benefits</h1>
        <p class="text-gray-600">Submit your application for pension and other benefits</p>
    </div>

    <div class="bg-white rounded-xl p-8 shadow-md max-w-2xl mx-auto">
        <?php if ($message): echo $message; endif; ?>

        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Full Name *</label>
                    <input type="text" name="full_name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none" placeholder="Your full name">
                </div>

                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Employee ID *</label>
                    <input type="text" name="employee_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none" placeholder="CSIR-SERC Employee ID">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Email *</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Phone *</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Date of Birth *</label>
                    <input type="date" name="dob" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Retirement Date *</label>
                    <input type="date" name="retirement_date" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Years of Service *</label>
                    <input type="number" name="service_years" required min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                </div>

                <div>
                    <label class="block text-sm font-bold text-indigo-900 mb-2">Last Designation *</label>
                    <input type="text" name="last_designation" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none" placeholder="e.g., Senior Scientist">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-indigo-900 mb-2">Benefit Type *</label>
                <select name="benefit_type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                    <option value="">Select benefit type</option>
                    <option value="pension">Monthly Pension</option>
                    <option value="gratuity">Gratuity Settlement</option>
                    <option value="commuted">Commuted Value</option>
                    <option value="health">CGHS Benefits</option>
                    <option value="housing">Housing Assistance</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-indigo-700 transition flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane"></i>Submit Application
            </button>
        </form>
    </div>
</div>
