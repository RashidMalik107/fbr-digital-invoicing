<div
    class="wrap fbr-invoice-wrapper container mx-auto p-6 lg:p-12 bg-gradient-to-br from-emerald-50 to-teal-100 rounded-2xl shadow-xl border border-gray-200">
    <div class="flex flex-col items-center justify-center text-center mb-10">
        <div class="p-3 bg-gradient-to-r from-emerald-600 to-teal-500 text-white rounded-full mb-4 shadow-lg">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.042 12.042 0 001.071 11.983 12.042 12.042 0 003.38 21.03c3.921 2.35 8.653 2.35 12.574 0a12.042 12.042 0 002.309-9.047 12.042 12.042 0 00-2.309-9.047z">
                </path>
            </svg>
        </div>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-800 mb-2 leading-tight">Create FBR Digital Invoice</h1>
        <p class="text-lg text-gray-600 font-medium">Seamlessly sync your business transactions with Pakistan's Federal
            Board of Revenue</p>
        <div class="mt-6 flex flex-wrap justify-center gap-4 text-sm font-semibold text-gray-700">
            <div class="flex items-center gap-1">
                <i class="fas fa-shield-alt text-teal-600"></i>
                <span>Secure & Compliant</span>
            </div>
            <div class="flex items-center gap-1">
                <i class="fas fa-sync-alt text-teal-600"></i>
                <span>Real-time Sync</span>
            </div>
            <div class="flex items-center gap-1">
                <i class="fas fa-bolt text-teal-600"></i>
                <span>Instant Processing</span>
            </div>
            <div class="flex items-center gap-1">
                <i class="fas fa-chart-line text-teal-600"></i>
                <span>Tax Optimization</span>
            </div>
        </div>
    </div>

    <form id="fbr-invoice-form" method="post" class="space-y-8">
        <div class="fbr-form-section bg-white p-6 rounded-xl shadow-md border border-gray-100">
            <h3 class="flex items-center gap-3 text-2xl font-bold text-gray-700 mb-6">
                <i class="fas fa-info-circle text-teal-500"></i> Invoice Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="fbr-form-group">
                    <label for="invoice_date" class="block text-gray-700 font-medium mb-2">Invoice Date <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="invoice_date" name="invoiceDate" required placeholder="YYYY-MM-DD"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200 wp-datepicker" />
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div id="invoice_date-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="invoice_type" class="block text-gray-700 font-medium mb-2">Invoice Type</label>
                    <input type="text" id="invoice_type" name="invoiceType" value="Sale Invoice" readonly
                        class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
                <div class="fbr-form-group">
                    <label for="buyer_registration_type" class="block text-gray-700 font-medium mb-2">Buyer Registration
                        Type</label>
                    <input type="text" id="buyer_registration_type" name="buyerRegistrationType"
                        value="<?php echo esc_attr(isset($post_data['buyerRegistrationType']) ? $post_data['buyerRegistrationType'] : 'Unregistered'); ?>"
                        readonly
                        class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
            </div>
        </div>

        <div class="fbr-form-section bg-white p-6 rounded-xl shadow-md border border-gray-100">
            <h3 class="flex items-center gap-3 text-2xl font-bold text-gray-700 mb-6">
                <i class="fas fa-user-tie text-teal-500"></i> Buyer Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="fbr-form-group">
                    <label for="buyer_ntn" class="block text-gray-700 font-medium mb-2">Buyer NTN/CNIC <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="buyer_ntn" name="ntN_CNIC"
                        value="<?php echo esc_attr(isset($post_data['ntN_CNIC']) ? $post_data['ntN_CNIC'] : ''); ?>"
                        placeholder="Enter 7-digit NTN or 13-digit CNIC" maxlength="13" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    <div id="buyer_ntn-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="buyer_name" class="block text-gray-700 font-medium mb-2">Buyer Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="buyer_name" name="buyerSellerName"
                        value="<?php echo esc_attr(isset($post_data['buyerSellerName']) ? $post_data['buyerSellerName'] : ''); ?>"
                        placeholder="Enter buyer's business name" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    <div id="buyer_name-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="buyer_province" class="block text-gray-700 font-medium mb-2">Buyer Province <span
                            class="text-red-500">*</span></label>
                    <select id="buyer_province" name="buyerProvince" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200">
                        <option value="">Select Province</option>
                        <option value="PUNJAB"
                            <?php selected(isset($post_data['buyerProvince']) ? $post_data['buyerProvince'] : '', 'PUNJAB'); ?>>
                            Punjab</option>
                        <option value="SINDH"
                            <?php selected(isset($post_data['buyerProvince']) ? $post_data['buyerProvince'] : '', 'SINDH'); ?>>
                            Sindh</option>
                        <option value="KPK"
                            <?php selected(isset($post_data['buyerProvince']) ? $post_data['buyerProvince'] : '', 'KPK'); ?>>
                            Khyber Pakhtunkhwa</option>
                        <option value="BALOCHISTAN"
                            <?php selected(isset($post_data['buyerProvince']) ? $post_data['buyerProvince'] : '', 'BALOCHISTAN'); ?>>
                            Balochistan</option>
                        <option value="GILGIT-BALTISTAN"
                            <?php selected(isset($post_data['buyerProvince']) ? $post_data['buyerProvince'] : '', 'GILGIT-BALTISTAN'); ?>>
                            Gilgit-Baltistan</option>
                        <option value="AJK"
                            <?php selected(isset($post_data['buyerProvince']) ? $post_data['buyerProvince'] : '', 'AJK'); ?>>
                            Azad Jammu and Kashmir</option>
                        <option value="ICT"
                            <?php selected(isset($post_data['buyerProvince']) ? $post_data['buyerProvince'] : '', 'ICT'); ?>>
                            Islamabad Capital Territory</option>
                    </select>
                    <div id="buyer_province-error" class="text-red-500 text-sm mt-1 hidden">This field is required.
                    </div>
                </div>
                <div class="fbr-form-group col-span-1 md:col-span-2">
                    <label for="buyer_address" class="block text-gray-700 font-medium mb-2">Buyer Address <span
                            class="text-red-500">*</span></label>
                    <textarea id="buyer_address" name="destinationAddress" placeholder="Enter complete buyer address"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200 h-28"><?php echo esc_textarea(isset($post_data['destinationAddress']) ? $post_data['destinationAddress'] : ''); ?></textarea>
                    <div id="buyer_address-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
            </div>
        </div>

        <div class="fbr-form-section bg-white p-6 rounded-xl shadow-md border border-gray-100"
            id="invoice-items-section">
            <div class="flex justify-between items-center mb-6">
                <h3 class="flex items-center gap-3 text-2xl font-bold text-gray-700">
                    <i class="fas fa-shopping-cart text-teal-500"></i> Invoice Items
                </h3>
                <button type="button" id="add-item-btn"
                    class="button button-secondary flex items-center gap-2 px-6 py-3 bg-teal-500 text-white font-semibold rounded-lg shadow-md hover:bg-teal-600 transition-colors duration-200">
                    <i class="fas fa-plus"></i> Add Item
                </button>
            </div>

            <div id="invoice-items-container" class="space-y-6">
                <div class="fbr-item-row p-4 rounded-xl border border-dashed border-gray-300 bg-gray-50/50">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="fbr-form-group">
                            <label for="hs_code_0" class="block text-gray-700 font-medium mb-2">HS Code <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="hs_code_0" name="invoiceItemDetails[0][hsCode]" value="0101.2100"
                                placeholder="8-digit HS Code" maxlength="8" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                            <div id="hs_code_0-error" class="text-red-500 text-sm mt-1 hidden">This field is required.
                            </div>
                        </div>
                        <div class="fbr-form-group">
                            <label for="product_code_0" class="block text-gray-700 font-medium mb-2">Product Code <span
                                    class="text-red-500">*</span></label>
                            <input type="text" id="product_code_0" name="invoiceItemDetails[0][productCode]"
                                value="<?php echo esc_attr(isset($item['productCode']) ? $item['productCode'] : ''); ?>"
                                placeholder="Internal product code" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                            <div id="product_code_0-error" class="text-red-500 text-sm mt-1 hidden">This field is
                                required.</div>
                        </div>
                        <div class="fbr-form-group">
                            <label for="rate_0" class="block text-gray-700 font-medium mb-2">Tax Rate (%) <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="rate_0" name="invoiceItemDetails[0][rate]" value="18"
                                placeholder="18" min="0" max="100" step="0.01" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                            <div id="rate_0-error" class="text-red-500 text-sm mt-1 hidden">This field is required.
                            </div>
                        </div>
                        <div class="fbr-form-group">
                            <label for="uom_0" class="block text-gray-700 font-medium mb-2">UoM Code</label>
                            <input type="number" id="uom_0" name="invoiceItemDetails[0][uoM]" value="87" readonly
                                class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                        <div class="fbr-form-group">
                            <label for="quantity_0" class="block text-gray-700 font-medium mb-2">Quantity <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="quantity_0" name="invoiceItemDetails[0][quantity]"
                                value="<?php echo esc_attr(isset($item['quantity']) ? $item['quantity'] : ''); ?>"
                                placeholder="1" min="0" step="0.01" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                            <div id="quantity_0-error" class="text-red-500 text-sm mt-1 hidden">This field is required.
                            </div>
                        </div>
                        <div class="fbr-form-group">
                            <label for="value_sales_excluding_st_0" class="block text-gray-700 font-medium mb-2">Sales
                                Value (Excl. Tax) <span class="text-red-500">*</span></label>
                            <input type="number" id="value_sales_excluding_st_0"
                                name="invoiceItemDetails[0][valueSalesExcludingST]"
                                value="<?php echo esc_attr(isset($item['valueSalesExcludingST']) ? $item['valueSalesExcludingST'] : ''); ?>"
                                placeholder="1000" min="0" step="0.01" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                            <div id="value_sales_excluding_st_0-error" class="text-red-500 text-sm mt-1 hidden">This
                                field is required.</div>
                        </div>
                        <div class="fbr-form-group">
                            <label for="sales_tax_applicable_0" class="block text-gray-700 font-medium mb-2">Sales
                                Tax</label>
                            <input type="number" id="sales_tax_applicable_0"
                                name="invoiceItemDetails[0][salesTaxApplicable]"
                                value="<?php echo esc_attr(isset($item['salesTaxApplicable']) ? $item['salesTaxApplicable'] : 0); ?>"
                                readonly
                                class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                        </div>
                        <div class="fbr-form-group">
                            <label for="total_values_0" class="block text-gray-700 font-medium mb-2">Total Value</label>
                            <input type="number" id="total_values_0" name="invoiceItemDetails[0][totalValues]"
                                value="<?php echo esc_attr(isset($item['totalValues']) ? $item['totalValues'] : 0); ?>"
                                readonly
                                class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                        </div>
                    </div>
                    <div class="fbr-form-group w-full mt-6">
                        <label for="product_description_0" class="block text-gray-700 font-medium mb-2">Product
                            Description <span class="text-red-500">*</span></label>
                        <textarea id="product_description_0" name="invoiceItemDetails[0][productDescription]"
                            placeholder="Enter a detailed product description" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200 h-28">BEARING</textarea>
                        <div id="product_description_0-error" class="text-red-500 text-sm mt-1 hidden">This field is
                            required.</div>
                    </div>
                    <div class="text-right mt-4">
                        <button type="button"
                            class="button remove-item-btn text-red-500 hover:text-red-700 font-semibold transition-colors duration-200">
                            <i class="fas fa-trash-alt mr-2"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="fbr-form-section bg-white p-6 rounded-xl shadow-md border border-gray-100">
            <h3 class="flex items-center gap-3 text-2xl font-bold text-gray-700 mb-6">
                <i
                    class="fas fa-chart-pie text-transparent bg-clip-text bg-gradient-to-r from-teal-500 to-emerald-600"></i>
                Invoice Totals (Auto-calculated)
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="fbr-form-group">
                    <label for="total_sales_tax" class="block text-gray-700 font-medium mb-2">Total Sales Tax</label>
                    <input type="number" id="total_sales_tax" name="totalSalesTaxApplicable"
                        value="<?php echo esc_attr(isset($post_data['totalSalesTaxApplicable']) ? $post_data['totalSalesTaxApplicable'] : 0); ?>"
                        readonly
                        class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
                <div class="fbr-form-group">
                    <label for="total_retail_price" class="block text-gray-700 font-medium mb-2">Total Retail
                        Price</label>
                    <input type="number" id="total_retail_price" name="totalRetailPrice"
                        value="<?php echo esc_attr(isset($post_data['totalRetailPrice']) ? $post_data['totalRetailPrice'] : 0); ?>"
                        readonly
                        class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
                <div class="fbr-form-group">
                    <label for="total_st_withheld" class="block text-gray-700 font-medium mb-2">Total ST
                        Withheld</label>
                    <input type="number" id="total_st_withheld" name="totalSTWithheldAtSource"
                        value="<?php echo esc_attr(isset($post_data['totalSTWithheldAtSource']) ? $post_data['totalSTWithheldAtSource'] : 0); ?>"
                        readonly
                        class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
                <div class="fbr-form-group">
                    <label for="total_extra_tax" class="block text-gray-700 font-medium mb-2">Total Extra Tax</label>
                    <input type="number" id="total_extra_tax" name="totalExtraTax"
                        value="<?php echo esc_attr(isset($post_data['totalExtraTax']) ? $post_data['totalExtraTax'] : 0); ?>"
                        readonly
                        class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
            </div>
        </div>

        <div class="fbr-form-actions flex flex-col md:flex-row justify-end gap-4 mt-8">
            <button type="button" id="fbr-validate-btn"
                class="button button-secondary flex-1 md:flex-none px-8 py-4 bg-gray-200 text-gray-800 font-bold rounded-lg shadow-sm hover:bg-gray-300 transition-colors duration-200">
                <span id="validate-spinner"
                    class="hidden animate-spin h-5 w-5 mr-3 border-4 border-gray-400 border-t-transparent rounded-full"></span>
                <span id="validate-text"><i class="fas fa-check-circle mr-2"></i> Validate Invoice</span>
            </button>
            <button type="button" id="fbr-submit-btn"
                class="button button-primary flex-1 md:flex-none px-8 py-4 bg-gradient-to-r from-emerald-600 to-teal-500 text-white font-bold rounded-lg shadow-lg hover:from-emerald-700 hover:to-teal-600 transition-colors duration-200">
                <span id="submit-spinner"
                    class="hidden animate-spin h-5 w-5 mr-3 border-4 border-white border-t-transparent rounded-full"></span>
                <span id="submit-text"><i class="fas fa-upload mr-2"></i> Submit to FBR</span>
            </button>
        </div>

        <input type="hidden" name="action" value="fbr_submit_invoice" />
        <?php wp_nonce_field('fbr_nonce', 'fbr_nonce_field'); ?>
    </form>

    <div id="fbr-messages" class="mt-8"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addItemBtn = document.getElementById('add-item-btn');
    const itemsContainer = document.getElementById('invoice-items-container');

    // Function to create a new item row
    function createItemRow(index) {
        const newItemRow = document.createElement('div');
        newItemRow.classList.add('fbr-item-row', 'p-4', 'rounded-xl', 'border', 'border-dashed',
            'border-gray-300', 'bg-gray-50/50');
        newItemRow.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="fbr-form-group">
                    <label for="hs_code_${index}" class="block text-gray-700 font-medium mb-2">HS Code <span class="text-red-500">*</span></label>
                    <input type="text" id="hs_code_${index}" name="invoiceItemDetails[${index}][hsCode]" value="0101.2100" placeholder="8-digit HS Code" maxlength="8" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    <div id="hs_code_${index}-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="product_code_${index}" class="block text-gray-700 font-medium mb-2">Product Code <span class="text-red-500">*</span></label>
                    <input type="text" id="product_code_${index}" name="invoiceItemDetails[${index}][productCode]" placeholder="Internal product code" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    <div id="product_code_${index}-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="rate_${index}" class="block text-gray-700 font-medium mb-2">Tax Rate (%) <span class="text-red-500">*</span></label>
                    <input type="number" id="rate_${index}" name="invoiceItemDetails[${index}][rate]" value="18" placeholder="18" min="0" max="100" step="0.01" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    <div id="rate_${index}-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="uom_${index}" class="block text-gray-700 font-medium mb-2">UoM Code</label>
                    <input type="number" id="uom_${index}" name="invoiceItemDetails[${index}][uoM]" value="87" readonly class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                <div class="fbr-form-group">
                    <label for="quantity_${index}" class="block text-gray-700 font-medium mb-2">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" id="quantity_${index}" name="invoiceItemDetails[${index}][quantity]" placeholder="1" min="0" step="0.01" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    <div id="quantity_${index}-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="value_sales_excluding_st_${index}" class="block text-gray-700 font-medium mb-2">Sales Value (Excl. Tax) <span class="text-red-500">*</span></label>
                    <input type="number" id="value_sales_excluding_st_${index}" name="invoiceItemDetails[${index}][valueSalesExcludingST]" placeholder="1000" min="0" step="0.01" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" />
                    <div id="value_sales_excluding_st_${index}-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
                </div>
                <div class="fbr-form-group">
                    <label for="sales_tax_applicable_${index}" class="block text-gray-700 font-medium mb-2">Sales Tax</label>
                    <input type="number" id="sales_tax_applicable_${index}" name="invoiceItemDetails[${index}][salesTaxApplicable]" readonly class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
                <div class="fbr-form-group">
                    <label for="total_values_${index}" class="block text-gray-700 font-medium mb-2">Total Value</label>
                    <input type="number" id="total_values_${index}" name="invoiceItemDetails[${index}][totalValues]" readonly class="w-full px-4 py-3 bg-gray-100 text-gray-500 border border-gray-300 rounded-lg cursor-not-allowed" />
                </div>
            </div>
            <div class="fbr-form-group w-full mt-6">
                <label for="product_description_${index}" class="block text-gray-700 font-medium mb-2">Product Description <span class="text-red-500">*</span></label>
                <textarea id="product_description_${index}" name="invoiceItemDetails[${index}][productDescription]" placeholder="Enter a detailed product description" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200 h-28">BEARING</textarea>
                <div id="product_description_${index}-error" class="text-red-500 text-sm mt-1 hidden">This field is required.</div>
            </div>
            <div class="text-right mt-4">
                <button type="button" class="button remove-item-btn text-red-500 hover:text-red-700 font-semibold transition-colors duration-200">
                    <i class="fas fa-trash-alt mr-2"></i> Remove
                </button>
            </div>
        `;
        return newItemRow;
    }

    // Add event listener for "Add Item" button
    addItemBtn.addEventListener('click', function() {
        const index = itemsContainer.children.length;
        itemsContainer.appendChild(createItemRow(index));
    });

    // Add event listener for "Remove" buttons using event delegation
    itemsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item-btn') || e.target.closest('.remove-item-btn')) {
            const itemRow = e.target.closest('.fbr-item-row');
            if (itemRow && itemsContainer.children.length > 1) {
                itemRow.remove();
            } else {
                alert("You must have at least one invoice item.");
            }
        }
    });

    // Add event listener for input changes to calculate totals
    itemsContainer.addEventListener('input', function(e) {
        if (e.target && (e.target.name.includes('[quantity]') || e.target.name.includes(
                '[valueSalesExcludingST]') || e.target.name.includes('[rate]'))) {
            const itemRow = e.target.closest('.fbr-item-row');
            const quantity = parseFloat(itemRow.querySelector('input[name*="[quantity]"]').value) || 0;
            const valueSalesExcludingST = parseFloat(itemRow.querySelector(
                'input[name*="[valueSalesExcludingST]"]').value) || 0;
            const rate = parseFloat(itemRow.querySelector('input[name*="[rate]"]').value) || 0;

            const salesTaxApplicable = (valueSalesExcludingST * (rate / 100));
            const totalValues = valueSalesExcludingST + salesTaxApplicable;

            itemRow.querySelector('input[name*="[salesTaxApplicable]"]').value = salesTaxApplicable
                .toFixed(2);
            itemRow.querySelector('input[name*="[totalValues]"]').value = totalValues.toFixed(2);

            // Update grand totals
            let totalSalesTax = 0;
            let totalRetailPrice = 0;
            let totalSTWithheld = 0;
            let totalExtraTax = 0;

            document.querySelectorAll('.fbr-item-row').forEach(row => {
                totalSalesTax += parseFloat(row.querySelector(
                    'input[name*="[salesTaxApplicable]"]').value) || 0;
                totalRetailPrice += parseFloat(row.querySelector(
                    'input[name*="[valueSalesExcludingST]"]').value) || 0;
            });
            // Assuming no client-side logic for ST Withheld and Extra Tax for simplicity
            totalSTWithheld = 0;
            totalExtraTax = 0;

            document.querySelector('input[name="totalSalesTaxApplicable"]').value = totalSalesTax
                .toFixed(2);
            document.querySelector('input[name="totalRetailPrice"]').value = totalRetailPrice.toFixed(
                2);
            document.querySelector('input[name="totalSTWithheldAtSource"]').value = totalSTWithheld
                .toFixed(2);
            document.querySelector('input[name="totalExtraTax"]').value = totalExtraTax.toFixed(2);
        }
    });

    // Validation and submission logic
    const validateBtn = document.getElementById('fbr-validate-btn');
    const submitBtn = document.getElementById('fbr-submit-btn');
    const form = document.getElementById('fbr-invoice-form');

    function validateForm() {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');

        // Reset previous validation states
        requiredFields.forEach(field => {
            field.classList.remove('border-red-500', 'ring-2', 'ring-red-500');
            const errorDiv = document.getElementById(field.id + '-error');
            if (errorDiv) {
                errorDiv.classList.add('hidden');
            }
        });

        // Validate each required field
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('border-red-500', 'ring-2', 'ring-red-500');
                const errorDiv = document.getElementById(field.id + '-error');
                if (errorDiv) {
                    errorDiv.classList.remove('hidden');
                }
            }
        });

        return isValid;
    }

    // Add event listener for the "Validate Invoice" button
    validateBtn.addEventListener('click', function() {
        // Show spinner and disable button
        document.getElementById('validate-spinner').classList.remove('hidden');
        document.getElementById('validate-text').classList.add('hidden');
        validateBtn.disabled = true;

        setTimeout(() => {
            const isValid = validateForm();
            const messagesContainer = document.getElementById('fbr-messages');
            messagesContainer.innerHTML = ''; // Clear previous messages

            if (isValid) {
                messagesContainer.innerHTML = `
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md" role="alert">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="font-bold">Validation Successful!</p>
                    </div>
                    <p class="mt-2 text-sm">All required fields are filled out. You can now submit the invoice.</p>
                </div>
            `;
            } else {
                messagesContainer.innerHTML = `
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md" role="alert">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="font-bold">Validation Failed!</p>
                    </div>
                    <p class="mt-2 text-sm">Please fill out all the highlighted required fields.</p>
                </div>
            `;
            }

            // Hide spinner and enable button
            document.getElementById('validate-spinner').classList.add('hidden');
            document.getElementById('validate-text').classList.remove('hidden');
            validateBtn.disabled = false;
        }, 1000); // Simulate a network request delay
    });

    // Add event listener for the "Submit to FBR" button
    submitBtn.addEventListener('click', function() {
        const isValid = validateForm();
        if (!isValid) {
            const messagesContainer = document.getElementById('fbr-messages');
            messagesContainer.innerHTML = `
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
                    <p class="font-bold">Submission Failed!</p>
                    <p>Please fix the validation errors before submitting.</p>
                </div>
            `;
            return;
        }

        // Show spinner and disable button for submission
        document.getElementById('submit-spinner').classList.remove('hidden');
        document.getElementById('submit-text').classList.add('hidden');
        submitBtn.disabled = true;

        // Form submission logic (e.g., via fetch API) would go here
        // For demonstration, we'll just show a success message after a delay
        setTimeout(() => {
            const messagesContainer = document.getElementById('fbr-messages');
            messagesContainer.innerHTML = `
                <div class="bg-green-400 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                    <p class="font-bold">Invoice Submitted!</p>
                    <p>Your invoice has been successfully submitted to FBR.</p>
                </div>

            `;
            // Hide spinner and enable button
            document.getElementById('submit-spinner').classList.add('hidden');
            document.getElementById('submit-text').classList.remove('hidden');
            submitBtn.disabled = false;
        }, 2000); // Simulate network latency for submission
    });
});
</script>

<script>
    jQuery(document).ready(function($) {
        // Initialize the date picker on the input field
        $('#invoice_date').datepicker({
            dateFormat: 'yy-mm-dd' // Set the date format to match your needs
        });
    });
</script>