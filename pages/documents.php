<?php
require_once 'config.php';
$db = getDB();

$upload_message = '';
$structure = getFolderStructure();

// Create default folder structure if not exists
$default_folders = ['Retirement_Certificates', 'Pension_Slips', 'CGHS_Documents', 'Bank_Details', 'Medical_Records', 'Other_Documents'];
foreach ($default_folders as $folder) {
    $folder_path = UPLOAD_DIR . $folder . '/';
    if (!is_dir($folder_path)) {
        mkdir($folder_path, 0755, true);
    }
}

// Refresh structure after creating folders
$structure = getFolderStructure();

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $category = sanitize($_POST['category'] ?? 'Other_Documents');

    if ($file['error'] === UPLOAD_ERR_OK) {
        $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext) && $file['size'] <= 5242880) {
            $upload_dir = UPLOAD_DIR . $category . '/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $new_filename = uniqid() . '_' . basename($file['name']);
            $file_path = $upload_dir . $new_filename;

            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                $upload_message = '<div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4 flex items-center"><i class="fas fa-check-circle mr-3"></i>File uploaded successfully!</div>';
                $structure = getFolderStructure();
            } else {
                $upload_message = '<div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4 flex items-center"><i class="fas fa-exclamation-circle mr-3"></i>Error moving file</div>';
            }
        } else {
            $upload_message = '<div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4 flex items-center"><i class="fas fa-exclamation-circle mr-3"></i>Invalid file type or size exceeds 5MB</div>';
        }
    }
}

function renderFolder($structure, $name = '', $level = 0) {
    $html = '';
    $indent = str_repeat('  ', $level);

    foreach ($structure as $item_name => $item) {
        if ($item['type'] === 'folder') {
            $folder_display_name = str_replace('_', ' ', $item_name);
            $html .= $indent . '<div class="mb-4 bg-white rounded-lg shadow-sm overflow-hidden">' . "
";
            $html .= $indent . '  <div class="bg-indigo-100 p-4 cursor-pointer hover:bg-indigo-200 transition flex items-center justify-between" onclick="toggleFolder(this)">' . "
";
            $html .= $indent . '    <span class="font-semibold text-indigo-900 flex items-center gap-2">' . "
";
            $html .= $indent . '      <i class="fas fa-chevron-right transition transform folder-icon"></i>' . "
";
            $html .= $indent . '      <i class="fas fa-folder text-xl text-indigo-600"></i>' . $folder_display_name . "
";
            $html .= $indent . '    </span>' . "
";
            $html .= $indent . '    <span class="text-xs bg-indigo-600 text-white px-3 py-1 rounded-full">' . count($item['children']) . ' files</span>' . "
";
            $html .= $indent . '  </div>' . "
";

            if (!empty($item['children'])) {
                $html .= $indent . '  <div class="folder-content hidden" style="max-height: 0; overflow: hidden; transition: max-height 0.3s;">' . "
";
                foreach ($item['children'] as $child_name => $child) {
                    if ($child['type'] === 'file') {
                        $size_kb = round($child['size'] / 1024, 2);
                        $html .= $indent . '    <div class="p-4 border-t border-gray-200 hover:bg-indigo-50 transition flex items-center justify-between">' . "
";
                        $html .= $indent . '      <div class="flex items-center gap-3">' . "
";
                        $html .= $indent . '        <i class="fas fa-file-pdf text-red-600 text-lg"></i>' . "
";
                        $html .= $indent . '        <div>' . "
";
                        $html .= $indent . '          <p class="font-semibold text-gray-800">' . htmlspecialchars($child_name) . '</p>' . "
";
                        $html .= $indent . '          <p class="text-xs text-gray-500">' . $size_kb . ' KB</p>' . "
";
                        $html .= $indent . '        </div>' . "
";
                        $html .= $indent . '      </div>' . "
";
                        $html .= $indent . '      <button class="text-indigo-600 hover:text-indigo-700 transition" title="Download"><i class="fas fa-download"></i></button>' . "
";
                        $html .= $indent . '    </div>' . "
";
                    }
                }
                $html .= $indent . '  </div>' . "
";
            }
            $html .= $indent . '</div>' . "
";
        }
    }

    return $html;
}
?>

<div class="page-section">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-indigo-900 mb-2">Document Manager</h1>
        <p class="text-gray-600">Manage and organize your important documents in folders</p>
    </div>

    <!-- Upload Section -->
    <div class="bg-white rounded-xl p-8 shadow-md mb-8">
        <h2 class="text-2xl font-bold text-indigo-900 mb-6">Upload Documents</h2>
        <?php if ($upload_message): echo $upload_message; endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-indigo-900 mb-2">Select Folder *</label>
                <select name="category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
                    <option value="">Choose a folder</option>
                    <option value="Retirement_Certificates">📄 Retirement Certificates</option>
                    <option value="Pension_Slips">📋 Pension Slips</option>
                    <option value="CGHS_Documents">🏥 CGHS Documents</option>
                    <option value="Bank_Details">🏦 Bank Details</option>
                    <option value="Medical_Records">⚕️ Medical Records</option>
                    <option value="Other_Documents">📁 Other Documents</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-indigo-900 mb-2">Select File (PDF, JPG, PNG, DOC - Max 5MB) *</label>
                <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none">
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-indigo-700 transition flex items-center gap-2">
                <i class="fas fa-cloud-upload-alt"></i>Upload Document
            </button>
        </form>
    </div>

    <!-- Folder Structure -->
    <div class="bg-white rounded-xl p-8 shadow-md">
        <h2 class="text-2xl font-bold text-indigo-900 mb-6 flex items-center">
            <i class="fas fa-folder-open text-indigo-600 mr-3"></i>Document Folders
        </h2>
        <?php echo renderFolder($structure); ?>
    </div>
</div>

<script>
function toggleFolder(element) {
    const content = element.nextElementSibling;
    const icon = element.querySelector('.folder-icon');

    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        content.style.maxHeight = content.scrollHeight + 'px';
        icon.style.transform = 'rotate(90deg)';
    } else {
        content.classList.add('hidden');
        content.style.maxHeight = '0';
        icon.style.transform = 'rotate(0deg)';
    }
}
</script>
