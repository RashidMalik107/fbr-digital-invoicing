<div class="wrap fbr-dashboard-wrapper container mx-auto p-6 lg:p-12 bg-gray-50 rounded-2xl shadow-lg border border-gray-200">
    <div class="flex flex-col items-center justify-center text-center mb-10">
        <div class="p-4 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-full mb-4 shadow-xl">
            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-800 mb-2 leading-tight">FBR Digital Invoicing Dashboard</h1>
        <p class="text-lg text-gray-600 font-medium">Your hub for managing digital invoices with the Federal Board of Revenue.</p>
    </div>

    <div class="fbr-welcome-panel bg-white p-8 rounded-xl shadow-md border border-gray-100 mb-8">
        <h2 class="text-2xl lg:text-3xl font-bold text-gray-700 mb-4">Welcome to FBR Digital Invoicing</h2>
        <p class="text-gray-600 mb-6 leading-relaxed">This plugin allows you to seamlessly integrate your invoicing process with the Federal Board of Revenue (FBR) Digital Invoicing System. You can create, validate, and submit invoices directly from your WordPress dashboard.</p>
        <p class="text-gray-600 mb-6 leading-relaxed">Use the links below to get started or navigate to other sections of the plugin.</p>
        <div class="fbr-quick-links flex flex-col md:flex-row gap-4">
            <a href="<?php echo admin_url('admin.php?page=fbr-create-invoice'); ?>" class="button button-primary flex-1 text-center px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-bold rounded-lg shadow-lg hover:from-blue-700 hover:to-indigo-800 transition-colors duration-200">
                <i class="fas fa-file-invoice mr-2"></i> Create New Invoice
            </a>
            <a href="<?php echo admin_url('admin.php?page=fbr-settings'); ?>" class="button button-secondary flex-1 text-center px-8 py-4 bg-indigo-100 text-indigo-700 font-bold rounded-lg shadow-sm hover:bg-indigo-200 transition-colors duration-200">
                <i class="fas fa-cog mr-2"></i> Plugin Settings
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="fbr-dashboard-section bg-white p-8 rounded-xl shadow-md border border-gray-100">
            <h3 class="text-2xl font-bold text-gray-700 mb-4"><i class="fas fa-history text-indigo-500 mr-3"></i> Recent Invoice Submissions</h3>
            <div class="bg-gray-50 p-6 rounded-lg border border-dashed border-gray-300">
                <p class="text-gray-500 italic text-center">This section will show a list of your most recent invoices submitted to FBR, including their status (Valid/Invalid) and FBR Invoice Number. This feature requires database integration and will be available in a future update.</p>
                <p class="text-gray-500 italic text-center mt-4">For now, please refer to the response messages on the "Create Invoice" page to confirm successful submissions.</p>
            </div>
        </div>
    
        <div class="fbr-dashboard-section bg-white p-8 rounded-xl shadow-md border border-gray-100">
            <h3 class="text-2xl font-bold text-gray-700 mb-4"><i class="fas fa-book-open text-indigo-500 mr-3"></i> Helpful Resources</h3>
            <ul class="list-none space-y-3">
                <li class="flex items-center">
                    <i class="fas fa-external-link-alt text-indigo-500 mr-3"></i>
                    <a href="https://www.fbr.gov.pk/digital-invoicing-system" target="_blank" class="text-blue-600 hover:underline font-medium">Official FBR Digital Invoicing System Page</a>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-question-circle text-indigo-500 mr-3"></i>
                    <a href="https://www.fbr.gov.pk/faqs-digital-invoicing-system" target="_blank" class="text-blue-600 hover:underline font-medium">FBR Digital Invoicing FAQs</a>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-file-alt text-indigo-500 mr-3"></i>
                    <a href="#" target="_blank" class="text-gray-500 cursor-not-allowed">Plugin Documentation (Coming Soon)</a>
                </li>
            </ul>
        </div>
    </div>
</div>