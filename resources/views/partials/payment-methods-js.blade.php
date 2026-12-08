{{--
    Reusable Payment Methods JavaScript Partial
    Required variables:
    - $bookingRef: Booking reference number
    - $totalAmount: Total amount to pay (for M-Pesa)
    - $kesAmount: Amount in KES for M-Pesa
--}}

<!-- Stripe.js for card payments -->
<script src="https://js.stripe.com/v3/"></script>

<script>
(function() {
    // Payment Method Switching
    function initPaymentMethods() {
        console.log('Payment Methods: Initializing...');
        
        var cardDetails = document.getElementById('card-details');
        var mpesaDetails = document.getElementById('mpesa-details');
        var paypalDetails = document.getElementById('paypal-details');
        var bankDetails = document.getElementById('bank-details');
        var flutterwaveDetails = document.getElementById('flutterwave-details');
        var submitBtn = document.querySelector('button[type="submit"]');
        
        console.log('Payment Methods: Found elements - card:', !!cardDetails, ', mpesa:', !!mpesaDetails, ', paypal:', !!paypalDetails);
        
        function switchPaymentMethod(value) {
            console.log('Payment Methods: Switching to', value);
            
            // Hide all payment details
            if (cardDetails) cardDetails.style.display = 'none';
            if (mpesaDetails) mpesaDetails.style.display = 'none';
            if (paypalDetails) paypalDetails.style.display = 'none';
            if (bankDetails) bankDetails.style.display = 'none';
            if (flutterwaveDetails) flutterwaveDetails.style.display = 'none';
            
            // Show submit button by default
            if (submitBtn) submitBtn.style.display = 'block';
            
            // Show selected payment method
            if (value === 'card' && cardDetails) {
                cardDetails.style.display = 'block';
            } else if (value === 'mpesa' && mpesaDetails) {
                mpesaDetails.style.display = 'block';
                // Hide submit button for M-Pesa (has its own flow)
                if (submitBtn) submitBtn.style.display = 'none';
            } else if (value === 'paypal' && paypalDetails) {
                paypalDetails.style.display = 'block';
            } else if (value === 'bank' && bankDetails) {
                bankDetails.style.display = 'block';
            } else if (value === 'flutterwave' && flutterwaveDetails) {
                flutterwaveDetails.style.display = 'block';
            }
        }
        
        // Add click handlers to payment method labels
        var paymentLabels = document.querySelectorAll('.payment-method-btn');
        console.log('Payment Methods: Found', paymentLabels.length, 'payment buttons');
        
        paymentLabels.forEach(function(label) {
            label.addEventListener('click', function(e) {
                var radioId = this.getAttribute('for');
                console.log('Payment Methods: Label clicked for', radioId);
                var radio = document.getElementById(radioId);
                if (radio) {
                    radio.checked = true;
                    switchPaymentMethod(radio.value);
                }
            });
        });
        
        // Also listen to radio change events
        var radios = document.querySelectorAll('input[name="payment_method"]');
        console.log('Payment Methods: Found', radios.length, 'radio buttons');
        
        radios.forEach(function(radio) {
            radio.addEventListener('change', function() {
                console.log('Payment Methods: Radio changed to', this.value);
                switchPaymentMethod(this.value);
            });
        });
        
        // Initialize based on first selected payment method
        var initialRadio = document.querySelector('input[name="payment_method"]:checked');
        console.log('Payment Methods: Initial radio:', initialRadio ? initialRadio.value : 'none');
        if (initialRadio) {
            switchPaymentMethod(initialRadio.value);
        }
        
        // Expose function globally for debugging
        window.switchPaymentMethod = switchPaymentMethod;
    }
    
    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPaymentMethods);
    } else {
        initPaymentMethods();
    }
})();
</script>

<!-- Flutterwave Checkout Script -->
<script src="https://checkout.flutterwave.com/v3.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===============================
    // STRIPE CARD PAYMENT INTEGRATION
    // ===============================
    var stripePublicKey = '{{ env("STRIPE_KEY", "") }}';
    var stripe = window.stripeInstance || null;
    var cardElement = window.stripeCardElement || null;
    var cardErrors = document.getElementById('stripe-card-errors');
    
    // Only initialize Stripe if not already initialized
    if (!cardElement && stripePublicKey && typeof Stripe !== 'undefined') {
        try {
            stripe = Stripe(stripePublicKey);
            window.stripeInstance = stripe;
            var elements = stripe.elements();
            
            // Custom styling for the card element
            var style = {
                base: {
                    color: '#32325d',
                    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': {
                        color: '#aab7c4'
                    }
                },
                invalid: {
                    color: '#fa755a',
                    iconColor: '#fa755a'
                }
            };
            
            // Create and mount the card element
            var cardContainer = document.getElementById('stripe-card-element');
            if (cardContainer && !cardContainer.classList.contains('StripeElement')) {
                cardElement = elements.create('card', {style: style});
                cardElement.mount('#stripe-card-element');
                window.stripeCardElement = cardElement;
                
                // Handle real-time validation errors
                cardElement.on('change', function(event) {
                    window.cardComplete = !!event.complete;
                    if (cardErrors) {
                        if (event.error) {
                            cardErrors.textContent = event.error.message;
                        } else {
                            cardErrors.textContent = '';
                        }
                    }
                });
            }
        } catch(e) {
            console.error('Stripe initialization error:', e);
        }
    }
    
    // Intercept form submission for card payments
    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', async function(e) {
            var paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (paymentMethod && paymentMethod.value === 'card' && stripe && cardElement) {
                e.preventDefault();
                
                var submitBtn = document.querySelector('button[type="submit"]');
                var originalBtnText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
                
                try {
                    // Create payment intent
                    var totalAmount = {{ $totalAmount ?? 0 }};
                    var bookingRef = '{{ $bookingRef ?? "" }}';
                    
                    var response = await fetch('{{ route("payment.stripe.create_intent") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            amount: Math.round(totalAmount * 100), // Convert to cents
                            currency: 'usd',
                            booking_id: bookingRef
                        })
                    });
                    
                    var data = await response.json();
                    
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    
                    // Confirm card payment
                    var cardHolderName = document.getElementById('card-holder-name');
                    var result = await stripe.confirmCardPayment(data.client_secret, {
                        payment_method: {
                            card: cardElement,
                            billing_details: {
                                name: cardHolderName ? cardHolderName.value : ''
                            }
                        }
                    });
                    
                    if (result.error) {
                        throw new Error(result.error.message);
                    }
                    
                    if (result.paymentIntent.status === 'succeeded') {
                        // Set payment confirmation in hidden field
                        var confirmInput = document.createElement('input');
                        confirmInput.type = 'hidden';
                        confirmInput.name = 'stripe_payment_intent';
                        confirmInput.value = result.paymentIntent.id;
                        form.appendChild(confirmInput);
                        
                        // Submit the form
                        form.submit();
                    }
                } catch(error) {
                    console.error('Payment error:', error);
                    if (cardErrors) {
                        cardErrors.textContent = error.message || 'Payment failed. Please try again.';
                    }
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            }
            
            // PayPal handling
            if (paymentMethod && paymentMethod.value === 'paypal') {
                e.preventDefault();
                
                var submitBtn = document.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Redirecting to PayPal...';
                
                try {
                    var totalAmount = {{ $totalAmount ?? 0 }};
                    var bookingRef = '{{ $bookingRef ?? "" }}';
                    
                    var response = await fetch('{{ route("payment.paypal.create") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            amount: Math.round(totalAmount * 100), // Convert to cents
                            currency: 'USD',
                            booking_id: bookingRef,
                            success_url: window.location.origin + '/payment/paypal/return?booking_id=' + bookingRef,
                            cancel_url: window.location.href
                        })
                    });
                    
                    var data = await response.json();
                    
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    
                    if (data.approve_link) {
                        window.location.href = data.approve_link;
                    } else {
                        throw new Error('No PayPal approval link received');
                    }
                } catch(error) {
                    console.error('PayPal error:', error);
                    alert('Failed to redirect to PayPal: ' + (error.message || 'Please try again.'));
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="isax isax-card me-2"></i>Confirm & Pay';
                }
            }
            
            // Bank transfer - just submit the form with payment method
            if (paymentMethod && paymentMethod.value === 'bank') {
                // Set a hidden field to indicate bank transfer pending
                var bankInput = document.createElement('input');
                bankInput.type = 'hidden';
                bankInput.name = 'payment_status';
                bankInput.value = 'pending_bank_transfer';
                form.appendChild(bankInput);
            }
        });
    }
    
    // Card number formatting (fallback for non-Stripe)
    var cardNumber = document.getElementById('card-number');
    if (cardNumber) {
        cardNumber.addEventListener('input', function(e) {
            var value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
            var formatted = value.match(/.{1,4}/g);
            e.target.value = formatted ? formatted.join(' ') : value;
        });
    }
    
    // Expiry date formatting
    var expiry = document.getElementById('expiry');
    if (expiry) {
        expiry.addEventListener('input', function(e) {
            var value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }
            e.target.value = value;
        });
    }
    
    // M-Pesa phone formatting
    var mpesaPhone = document.getElementById('mpesa-phone');
    if (mpesaPhone) {
        mpesaPhone.addEventListener('input', function(e) {
            var value = e.target.value.replace(/\D/g, '');
            e.target.value = value.substring(0, 9);
        });
    }
    
    // M-Pesa STK Push
    var mpesaSendBtn = document.getElementById('mpesa-send-stk');
    var mpesaStepPhone = document.getElementById('mpesa-step-phone');
    var mpesaStepWaiting = document.getElementById('mpesa-step-waiting');
    var mpesaStepComplete = document.getElementById('mpesa-step-complete');
    var mpesaStepFailed = document.getElementById('mpesa-step-failed');
    var mpesaDisplayPhone = document.getElementById('mpesa-display-phone');
    var mpesaTimer = document.getElementById('mpesa-timer');
    var mpesaProgress = document.getElementById('mpesa-progress');
    var mpesaRetryBtn = document.getElementById('mpesa-retry');
    var submitBtn = document.querySelector('button[type="submit"]');
    
    var timerInterval = null;
    var pollInterval = null;
    
    if (mpesaSendBtn) {
        mpesaSendBtn.addEventListener('click', function() {
            var phone = mpesaPhone.value.trim();
            
            if (phone.length !== 9) {
                alert('Please enter a valid 9-digit phone number');
                return;
            }
            
            // Format phone for display
            var formattedPhone = '+254 ' + phone.substring(0, 3) + ' ' + phone.substring(3, 6) + ' ' + phone.substring(6);
            mpesaDisplayPhone.textContent = formattedPhone;
            
            // Show loading on button
            mpesaSendBtn.disabled = true;
            mpesaSendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
            
            // Send STK Push request
            fetch('{{ route("mpesa.stk-push") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    phone: '254' + phone,
                    amount: document.getElementById('mpesa-kes-amount').value,
                    booking_reference: '{{ $bookingRef }}',
                    account_reference: '{{ $bookingRef }}'
                })
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    document.getElementById('mpesa-checkout-id').value = data.checkout_request_id;
                    mpesaStepPhone.style.display = 'none';
                    mpesaStepWaiting.style.display = 'block';
                    startTimer(120, data.checkout_request_id);
                } else {
                    showMpesaError('Failed to send STK Push', data.message || 'Please try again');
                    mpesaSendBtn.disabled = false;
                    mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
                showMpesaError('Connection Error', 'Failed to connect. Please try again.');
                mpesaSendBtn.disabled = false;
                mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
            });
        });
    }
    
    function startTimer(seconds, checkoutRequestId) {
        var remaining = seconds;
        mpesaTimer.textContent = remaining;
        mpesaProgress.style.width = '100%';
        
        pollInterval = setInterval(function() {
            checkPaymentStatus(checkoutRequestId);
        }, 5000);
        
        timerInterval = setInterval(function() {
            remaining--;
            mpesaTimer.textContent = remaining;
            mpesaProgress.style.width = ((remaining / seconds) * 100) + '%';
            
            if (remaining <= 0) {
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                checkPaymentStatus(checkoutRequestId, true);
            }
        }, 1000);
    }
    
    function checkPaymentStatus(checkoutRequestId, isFinal) {
        fetch('{{ route("mpesa.query") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ checkout_request_id: checkoutRequestId })
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success && data.status === 'completed') {
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                mpesaStepWaiting.style.display = 'none';
                mpesaStepComplete.style.display = 'block';
                document.getElementById('mpesa-transaction-id').textContent = data.transaction_id || 'Confirmed';
                document.getElementById('mpesa-confirmed').value = '1';
                if (submitBtn) {
                    submitBtn.style.display = 'block';
                    submitBtn.innerHTML = '<i class="isax isax-tick-circle me-2"></i>Confirm Booking';
                }
            } else if (isFinal || data.status === 'failed' || data.status === 'cancelled') {
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                mpesaStepWaiting.style.display = 'none';
                showMpesaError(
                    data.status === 'cancelled' ? 'Payment Cancelled' : 'Payment Timeout',
                    data.message || 'The payment was not completed within the time limit.'
                );
            }
        })
        .catch(function(error) {
            console.error('Error checking status:', error);
            if (isFinal) {
                showMpesaError('Status Check Failed', 'Could not verify payment. Please check your M-Pesa messages.');
            }
        });
    }
    
    function showMpesaError(title, message) {
        document.getElementById('mpesa-error-title').textContent = title;
        document.getElementById('mpesa-error-message').textContent = message;
        mpesaStepFailed.style.display = 'block';
    }
    
    if (mpesaRetryBtn) {
        mpesaRetryBtn.addEventListener('click', function() {
            mpesaStepFailed.style.display = 'none';
            mpesaStepWaiting.style.display = 'none';
            mpesaStepComplete.style.display = 'none';
            mpesaStepPhone.style.display = 'block';
            mpesaSendBtn.disabled = false;
            mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
        });
    }
    
    // ===================================
    // FLUTTERWAVE PAYMENT INTEGRATION
    // ===================================
    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            var paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (paymentMethod && paymentMethod.value === 'flutterwave') {
                e.preventDefault();
                initiateFlutterwavePayment();
            }
        });
    }
    
    function initiateFlutterwavePayment() {
        var submitBtn = document.querySelector('button[type="submit"]');
        var originalBtnText = submitBtn ? submitBtn.innerHTML : '';
        
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Initializing...';
        }
        
        var totalAmount = {{ $totalAmount ?? 0 }};
        var bookingRef = '{{ $bookingRef ?? "" }}';
        var currencyCode = '{{ $currencyCode ?? "USD" }}';
        
        // Get customer email from form
        var emailField = document.querySelector('input[name="email"], input[name="contact_email"], input[type="email"]');
        var customerEmail = emailField ? emailField.value : '';
        
        // Get customer name from form
        var nameField = document.querySelector('input[name="name"], input[name="contact_name"], input[name="first_name"]');
        var customerName = nameField ? nameField.value : '';
        
        // Get phone from form
        var phoneField = document.querySelector('input[name="phone"], input[name="contact_phone"]');
        var customerPhone = phoneField ? phoneField.value : '';
        
        fetch('{{ route("payment.flutterwave.initialize") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                amount: totalAmount,
                currency: currencyCode,
                email: customerEmail,
                name: customerName,
                phone: customerPhone,
                booking_ref: bookingRef
            })
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success && data.link) {
                // Redirect to Flutterwave checkout
                window.location.href = data.link;
            } else if (data.public_key) {
                // Use inline checkout
                FlutterwaveCheckout({
                    public_key: data.public_key,
                    tx_ref: data.tx_ref,
                    amount: totalAmount,
                    currency: currencyCode,
                    payment_options: "card,mobilemoney,ussd,banktransfer",
                    customer: {
                        email: customerEmail,
                        phone_number: customerPhone,
                        name: customerName
                    },
                    customizations: {
                        title: "{{ config('app.name', 'MilesTour') }}",
                        description: "Payment for booking " + bookingRef,
                        logo: "{{ asset('img/logo.png') }}"
                    },
                    callback: function(response) {
                        // Verify payment on server
                        verifyFlutterwavePayment(response.transaction_id, bookingRef);
                    },
                    onclose: function() {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        }
                    }
                });
            } else {
                throw new Error(data.message || 'Failed to initialize payment');
            }
        })
        .catch(function(error) {
            console.error('Flutterwave error:', error);
            alert('Payment initialization failed: ' + error.message);
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    }
    
    function verifyFlutterwavePayment(transactionId, bookingRef) {
        fetch('{{ url("/payment/flutterwave/callback") }}?transaction_id=' + transactionId + '&tx_ref=' + bookingRef, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                // Redirect to success page or submit form
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    // Add hidden field and submit form
                    var form = document.querySelector('form');
                    if (form) {
                        var hiddenField = document.createElement('input');
                        hiddenField.type = 'hidden';
                        hiddenField.name = 'flutterwave_transaction_id';
                        hiddenField.value = transactionId;
                        form.appendChild(hiddenField);
                        
                        var methodField = document.createElement('input');
                        methodField.type = 'hidden';
                        methodField.name = 'payment_verified';
                        methodField.value = '1';
                        form.appendChild(methodField);
                        
                        form.submit();
                    }
                }
            } else {
                alert('Payment verification failed: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(function(error) {
            console.error('Verification error:', error);
            alert('Could not verify payment. Please contact support.');
        });
    }
});
</script>
