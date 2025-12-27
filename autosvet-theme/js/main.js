/**
 * Main JavaScript file for Autosvet theme
 */

(function($) {
    'use strict';
    
    // Document ready
    $(document).ready(function() {
        
        // Mobile menu toggle
        $('#menu-toggle').on('click', function() {
            const nav = $('#main-nav');
            const overlay = $('#nav-overlay');
            const icon = $(this).find('i');
            
            nav.toggleClass('active');
            overlay.toggleClass('active');
            
            if (nav.hasClass('active')) {
                icon.removeClass('fa-bars').addClass('fa-times');
            } else {
                icon.removeClass('fa-times').addClass('fa-bars');
            }
        });
        
        // Close menu when clicking overlay
        $('#nav-overlay').on('click', function() {
            $('#menu-toggle').trigger('click');
        });
        
        // Close menu when clicking a link (mobile)
        $('#main-nav .nav-link').on('click', function() {
            if ($(window).width() < 992) {
                $('#menu-toggle').trigger('click');
            }
        });
        
        // Contact form submission
        $('#main-contact-form').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const submitBtn = form.find('.submit-btn');
            const originalText = submitBtn.find('.submit-btn-text').text();
            
            // Get form data
            const formData = {
                action: 'autosvet_contact_form',
                nonce: autosvetAjax.nonce,
                name: form.find('input[name="name"]').val(),
                phone: form.find('input[name="phone"]').val(),
                message: form.find('input[name="message"]').val()
            };
            
            // Validate
            if (!formData.name || !formData.phone) {
                showNotification('Пожалуйста, заполните все обязательные поля.', 'error');
                return;
            }
            
            // Disable button and show loading
            submitBtn.prop('disabled', true);
            submitBtn.find('.submit-btn-text').text('Отправка...');
            
            // Submit via AJAX
            $.ajax({
                url: autosvetAjax.ajaxurl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        showNotification(response.data.message, 'success');
                        form[0].reset();
                    } else {
                        showNotification(response.data.message || 'Ошибка отправки', 'error');
                    }
                },
                error: function() {
                    showNotification('Ошибка сети. Попробуйте позже.', 'error');
                },
                complete: function() {
                    submitBtn.prop('disabled', false);
                    submitBtn.find('.submit-btn-text').text(originalText);
                }
            });
        });
        
        // Smooth scroll to section
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 600);
            }
        });
        
        // Slider dots interaction
        $('.slider-dot').on('click', function() {
            $('.slider-dot').removeClass('active');
            $(this).addClass('active');
        });
        
        // Update cart count (if WooCommerce is active)
        if (typeof wc_add_to_cart_params !== 'undefined') {
            $(document.body).on('added_to_cart', function() {
                updateCartCount();
            });
        }
        
        // Search form enhancement
        $('.search-input').on('focus', function() {
            $(this).closest('.search-container').addClass('focused');
        }).on('blur', function() {
            $(this).closest('.search-container').removeClass('focused');
        });
        
    });
    
    /**
     * Show notification
     */
    function showNotification(message, type) {
        type = type || 'info';
        
        // Remove existing notifications
        $('.notification').remove();
        
        // Create notification element
        const notification = $('<div>')
            .addClass('notification notification-' + type)
            .text(message)
            .css({
                'position': 'fixed',
                'top': '20px',
                'right': '20px',
                'padding': '15px 20px',
                'background': type === 'success' ? '#00A81F' : type === 'error' ? '#FF3B3B' : '#2457FF',
                'color': 'white',
                'border-radius': '12px',
                'z-index': '10000',
                'box-shadow': '0 4px 15px rgba(0,0,0,0.2)',
                'font-weight': '500',
                'animation': 'slideInRight 0.3s ease'
            });
        
        $('body').append(notification);
        
        // Auto hide after 3 seconds
        setTimeout(function() {
            notification.css('animation', 'slideOutRight 0.3s ease');
            setTimeout(function() {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    /**
     * Update cart count
     */
    function updateCartCount() {
        if (typeof wc_add_to_cart_params !== 'undefined') {
            $.ajax({
                url: wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'get_refreshed_fragments'),
                type: 'POST',
                success: function(data) {
                    if (data && data.fragments) {
                        $.each(data.fragments, function(key, value) {
                            $(key).replaceWith(value);
                        });
                    }
                }
            });
        } else {
            // Fallback: simple counter update
            const count = parseInt($('#cart-count').text()) || 0;
            $('#cart-count').text(count);
            if (count > 0) {
                $('#cart-count').show();
            } else {
                $('#cart-count').hide();
            }
        }
    }
    
    /**
     * Scroll to section (global function)
     */
    window.scrollToSection = function(selector) {
        const element = $(selector);
        if (element.length) {
            $('html, body').animate({
                scrollTop: element.offset().top - 100
            }, 600);
        }
    };
    
    /**
     * Show contact form (global function)
     */
    window.showContactForm = function() {
        window.scrollToSection('.contact-form-section');
        setTimeout(function() {
            $('.form-input[name="name"]').focus();
        }, 600);
    };
    
    // Add CSS animations if not already added
    if (!$('#notification-styles').length) {
        $('<style id="notification-styles">')
            .text(`
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOutRight {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `)
            .appendTo('head');
    }
    
})(jQuery);


