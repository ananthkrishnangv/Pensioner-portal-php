<?php
?>

<div class="page-section">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-indigo-900 mb-2">Events & Activities</h1>
        <p class="text-gray-600">Photo gallery from CSIR-SERC events and activities</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php for ($i = 1; $i <= 12; $i++): ?>
        <div class="group relative overflow-hidden rounded-lg shadow-md cursor-pointer card-hover">
            <div class="aspect-square bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white text-5xl group-hover:scale-110 transition duration-300">
                <i class="fas fa-image"></i>
            </div>
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition duration-300 flex items-center justify-center">
                <button class="opacity-0 group-hover:opacity-100 transition duration-300 text-white text-3xl">
                    <i class="fas fa-search-plus"></i>
                </button>
            </div>
        </div>
        <?php endfor; ?>
    </div>
</div>
