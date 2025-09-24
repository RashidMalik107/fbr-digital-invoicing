jQuery(document).ready(function($) {
    // Handle form submission
    $('#fbr-submit-btn').on('click', function() {
        submitInvoice('post');
    });
    
    // Handle validation
    $('#fbr-validate-btn').on('click', function() {
        submitInvoice('validate');
    });
    
    function submitInvoice(action) {
        var formData = $('#fbr-invoice-form').serialize();
        formData += '&ajax_action=' + action;
        
        $('#fbr-messages').html('<div class="notice notice-info"><p>Processing...</p></div>');
        
        $.ajax({
            url: fbr_ajax.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                displayResponse(response, action);
            },
            error: function(xhr, status, error) {
                $('#fbr-messages').html(
                    '<div class="notice notice-error"><p>Error: ' + error + '</p></div>'
                );
            }
        });
    }
    
    function displayResponse(response, action) {
        var messagesDiv = $('#fbr-messages');
        messagesDiv.html(''); // Clear previous messages
        
        if (response.success && response.data && response.data.validationResponse.status === 'Valid') {
    const invoiceNumber = response.data.invoiceNumber || 'N/A';
    const messageText = (action === 'post' ? 'Invoice submitted and recorded successfully with FBR!' : 'Invoice validated successfully!');
    messagesDiv.html(`
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative shadow-md" role="alert">
            <div class="flex items-center">
                <svg class="h-6 w-6 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <strong class="font-bold">Success!</strong>
            </div>
            <p class="mt-2 text-sm">${messageText} Invoice Number: ${invoiceNumber}</p>
        </div>
    `);
        } else {
            const error = response.data.validationResponse.error || 'An unknown error occurred.';
            messagesDiv.html(`
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative shadow-md" role="alert">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <strong class="font-bold">Error:</strong>
                    </div>
                    <p class="mt-2 text-sm">${error}</p>
                </div>
            `);
        }
    
        if (response.success) {
            $('#fbr-response').show();
            $('#fbr-response-content').text(JSON.stringify(response.data, null, 2));
        }
    }
    
    // Auto-calculate sales tax
    $('#value_excluding_st, #quantity').on('change', function() {
        var value = parseFloat($('#value_excluding_st').val()) || 0;
        var quantity = parseFloat($('#quantity').val()) || 1;
        var salesTax = (value * 0.18).toFixed(2);
        var totalValue = (value + parseFloat(salesTax)).toFixed(2);
        
        $('#sales_tax').val(salesTax);
        $('#total_value').val(totalValue);
    });
});