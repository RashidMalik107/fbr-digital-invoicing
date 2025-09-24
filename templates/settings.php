<div
    class="wrap fbr-settings-wrapper container mx-auto p-6 lg:p-12 bg-gradient-to-br from-emerald-50 to-teal-100 rounded-2xl shadow-xl border border-gray-200">
    <div class="flex flex-col items-center justify-center text-center mb-10">
        <div class="p-3 bg-gradient-to-r from-emerald-600 to-teal-500 text-white rounded-full mb-4 shadow-lg">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-.97 1.625-.97 2.05 0a3.235 3.235 0 013.58 3.58c.97.426.97 1.625 0 2.05a3.235 3.235 0 01-3.58 3.58c-.426.97-1.625.97-2.05 0a3.235 3.235 0 01-3.58-3.58c-.97-.426-.97-1.625 0-2.05a3.235 3.235 0 013.58-3.58zM15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-800 mb-2 leading-tight">FBR Digital Invoicing Settings
        </h1>
        <p class="text-lg text-gray-600 font-medium">Manage your API credentials and business details</p>
    </div>

    <form method="post" action="options.php" class="space-y-8">
        <?php settings_fields('fbr_settings_group'); ?>
        <?php do_settings_sections('fbr-settings'); ?>


        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="fbr-form-section bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h3 class="flex items-center gap-3 text-2xl font-bold text-gray-700 mb-6">
                    <i class="fas fa-key text-teal-500"></i> API Credentials
                </h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="fbr-form-group">
                            <label for="fbr_security_token" class="block text-gray-700 font-medium mb-2">Security
                                Token</label>
                            <input type="text" id="fbr_security_token" name="fbr_security_token"
                                value="<?php echo esc_attr(get_option('fbr_security_token')); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                        </div>
                        <div class="fbr-form-group">
                            <label for="fbr_post_api" class="block text-gray-700 font-medium mb-2">Post API URL</label>
                            <input type="url" id="fbr_post_api" name="fbr_post_api"
                                value="<?php echo esc_attr(get_option('fbr_post_api')); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                        </div>
                    </div>
                    <div class="fbr-form-group">
                        <label for="fbr_validate_api" class="block text-gray-700 font-medium mb-2">Validate API
                            URL</label>
                        <input type="url" id="fbr_validate_api" name="fbr_validate_api"
                            value="<?php echo esc_attr(get_option('fbr_validate_api')); ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    </div>
                </div>
            </div>

            <div class="fbr-form-section bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h3 class="flex items-center gap-3 text-2xl font-bold text-gray-700 mb-6">
                    <i class="fas fa-user-circle text-teal-500"></i> Seller Information
                </h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="fbr-form-group">
                            <label for="fbr_seller_ntn" class="block text-gray-700 font-medium mb-2">Seller NTN</label>
                            <input type="text" id="fbr_seller_ntn" name="fbr_seller_ntn"
                                value="<?php echo esc_attr(get_option('fbr_seller_ntn', '3616293')); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                        </div>
                        <div class="fbr-form-group">
                            <label for="fbr_seller_name" class="block text-gray-700 font-medium mb-2">Seller Business
                                Name</label>
                            <input type="text" id="fbr_seller_name" name="fbr_seller_name"
                                value="<?php echo esc_attr(get_option('fbr_seller_name', 'PAK NIPPON BEARINGS CORPORATION')); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                        </div>
                    </div>
                    <div class="fbr-form-group">
                        <label for="fbr_seller_province" class="block text-gray-700 font-medium mb-2">Seller
                            Province</label>
                        <input type="text" id="fbr_seller_province" name="fbr_seller_province"
                            value="<?php echo esc_attr(get_option('fbr_seller_province', 'PUNJAB')); ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    </div>
                    <div class="fbr-form-group">
                        <label for="fbr_seller_address" class="block text-gray-700 font-medium mb-2">Seller
                            Address</label>
                        <textarea id="fbr_seller_address" name="fbr_seller_address"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200 h-28"
                            rows="2"><?php echo esc_textarea(get_option('fbr_seller_address', 'H. NO.67 KHAYABAN-E-ZAHRA, PGECHS, LAHORE, PAKISTAN')); ?></textarea>
                    </div>
                </div>
            </div>

        </div>

        <!-- <div class="flex justify-end mt-8">
            <button type="submit" name="submit" id="submit"
                class="button button-primary flex-1 md:flex-none px-8 py-4 bg-gradient-to-r from-emerald-600 to-teal-500 text-white font-bold rounded-lg shadow-lg hover:from-emerald-700 hover:to-teal-600 transition-colors duration-200">
                Save Changes
            </button>
        </div> -->
    </form>
</div>

<?php
// Add settings registration
add_action('admin_init', function() {
    register_setting('fbr_settings_group', 'fbr_security_token');
    register_setting('fbr_settings_group', 'fbr_post_api');
    register_setting('fbr_settings_group', 'fbr_validate_api');
    register_setting('fbr_settings_group', 'fbr_seller_ntn');
    register_setting('fbr_settings_group', 'fbr_seller_name');
    register_setting('fbr_settings_group', 'fbr_seller_province');
    register_setting('fbr_settings_group', 'fbr_seller_address');
});
?>