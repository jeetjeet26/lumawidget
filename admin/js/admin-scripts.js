/**
 * LumaLeasing Admin Scripts
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/admin/js
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        /**
         * Toggle API key visibility
         */
        $('.lumaleasing-toggle-key').on('click', function() {
            const $input = $('#lumaleasing_api_key');
            const $icon = $(this).find('.dashicons');
            
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('dashicons-visibility').addClass('dashicons-hidden');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('dashicons-hidden').addClass('dashicons-visibility');
            }
        });

        /**
         * Test API connection
         */
        $('#lumaleasing-test-connection').on('click', function(e) {
            e.preventDefault();
            
            const $button = $(this);
            const $status = $('#lumaleasing-status');
            const apiKey = $('#lumaleasing_api_key').val();
            const apiUrl = $('#lumaleasing_api_url').val();

            if (!apiKey || !apiUrl) {
                updateStatus('error', lumaleasingAdmin.strings.error + ': API key and URL required');
                return;
            }

            // Update UI to testing state
            $button.prop('disabled', true).text(lumaleasingAdmin.strings.testing);
            updateStatus('testing', 'Testing connection...');

            // Make AJAX request
            $.ajax({
                url: lumaleasingAdmin.ajaxUrl,
                method: 'POST',
                data: {
                    action: 'lumaleasing_test_connection',
                    nonce: lumaleasingAdmin.nonce,
                    api_key: apiKey,
                    api_url: apiUrl
                },
                timeout: 15000,
                success: function(response) {
                    if (response.success) {
                        const propertyName = response.data.property_name 
                            ? ' - ' + response.data.property_name 
                            : '';
                        updateStatus('success', response.data.message + propertyName);
                    } else {
                        updateStatus('error', response.data.message);
                    }
                },
                error: function(xhr, status, error) {
                    let message = 'Connection failed';
                    if (status === 'timeout') {
                        message = 'Request timed out. Please check your API URL.';
                    } else if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                        message = xhr.responseJSON.data.message;
                    }
                    updateStatus('error', message);
                },
                complete: function() {
                    $button.prop('disabled', false).text('Test Connection');
                }
            });
        });

        /**
         * Copy embed code to clipboard
         */
        $('.lumaleasing-copy-button').on('click', function() {
            const $button = $(this);
            const targetId = $button.data('clipboard-target');
            const $target = $(targetId);
            
            if (!$target.length) return;

            // Create temporary textarea
            const $temp = $('<textarea>');
            $('body').append($temp);
            $temp.val($target.text()).select();
            document.execCommand('copy');
            $temp.remove();

            // Visual feedback
            const originalIcon = $button.find('.dashicons').attr('class');
            $button
                .addClass('copied')
                .find('.dashicons')
                .removeClass('dashicons-clipboard')
                .addClass('dashicons-yes-alt');

            setTimeout(function() {
                $button
                    .removeClass('copied')
                    .find('.dashicons')
                    .attr('class', originalIcon);
            }, 2000);

            // Show notification
            showNotice(lumaleasingAdmin.strings.copied);
        });

        /**
         * Update connection status UI
         */
        function updateStatus(status, message) {
            const $status = $('#lumaleasing-status');
            const $icon = $status.find('.lumaleasing-status-icon');
            const $text = $status.find('.lumaleasing-status-text');

            $status
                .removeClass('lumaleasing-status-unknown lumaleasing-status-success lumaleasing-status-error lumaleasing-status-testing')
                .addClass('lumaleasing-status-' + status);

            $text.text(message);

            // Remove old property name if status is not success
            if (status !== 'success') {
                $status.find('.lumaleasing-property-name').remove();
            }
        }

        /**
         * Show temporary notice
         */
        function showNotice(message) {
            const $notice = $('<div class="notice notice-success is-dismissible"><p>' + message + '</p></div>');
            $('.lumaleasing-admin > h1').after($notice);
            
            setTimeout(function() {
                $notice.fadeOut(function() {
                    $(this).remove();
                });
            }, 3000);
        }

        /**
         * Auto-test connection on page load if API key exists
         */
        const apiKey = $('#lumaleasing_api_key').val();
        if (apiKey && apiKey.length > 10) {
            // Wait a moment for page to settle
            setTimeout(function() {
                $('#lumaleasing-test-connection').trigger('click');
            }, 500);
        }
    });

})(jQuery);




