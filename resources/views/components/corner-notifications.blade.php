{{-- Corner Notification Widget --}}
{{-- Flash Deals, Social Proof, Promo Notifications --}}
{{-- Updated: 2026-02-04 - All colors now use Primary Red #CF3425 --}}

@php
    use App\Models\CornerNotificationSetting;
    
    // Get settings from database (with fallbacks)
    try {
        $notificationSettings = CornerNotificationSetting::getAllSettings();
    } catch (\Exception $e) {
        $notificationSettings = [
            'enabled' => true,
            'display_interval' => 45000,
            'initial_delay' => 5000,
            'max_visible' => 2,
            'social_proof_enabled' => true,
            'social_proof_names' => ['John', 'Sarah', 'Mike', 'Emma', 'David'],
            'social_proof_locations' => ['Nairobi', 'Mombasa', 'Dar es Salaam', 'Kampala'],
            'social_proof_actions' => ['just booked', 'is viewing', 'just purchased'],
        ];
    }
    
    // Check if notifications are enabled
    $notificationsEnabled = $notificationSettings['enabled'] ?? true;
    
    // Prepare arrays for JSON output (ensure they are arrays)
    $socialProofNames = $notificationSettings['social_proof_names'] ?? ['John', 'Sarah', 'Mike', 'Emma', 'David'];
    $socialProofLocations = $notificationSettings['social_proof_locations'] ?? ['Nairobi', 'Mombasa', 'Dar es Salaam', 'Kampala'];
    $socialProofActions = $notificationSettings['social_proof_actions'] ?? ['just booked', 'is viewing', 'just purchased'];
    
    // Ensure arrays (in case they're strings)
    if (is_string($socialProofNames)) $socialProofNames = json_decode($socialProofNames, true) ?: ['John', 'Sarah'];
    if (is_string($socialProofLocations)) $socialProofLocations = json_decode($socialProofLocations, true) ?: ['Nairobi'];
    if (is_string($socialProofActions)) $socialProofActions = json_decode($socialProofActions, true) ?: ['just booked'];
@endphp

@if($notificationsEnabled)
<div id="corner-notifications" class="corner-notifications-container">
    {{-- Notification will be dynamically inserted here --}}
</div>

<style>
    /* Corner Notifications Container */
    .corner-notifications-container {
        position: fixed;
        bottom: 20px;
        left: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 380px;
        pointer-events: none;
    }

    /* Individual Notification */
    .corner-notification {
        background: #fff;
        border-radius: 0;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transform: translateX(-120%);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        pointer-events: auto;
        position: relative;
        overflow: hidden;
        border-left: 4px solid var(--notification-color, #6c5ce7);
    }

    .corner-notification.show {
        transform: translateX(0);
        opacity: 1;
    }

    .corner-notification.hide {
        transform: translateX(-120%);
        opacity: 0;
    }

    /* Notification Types - Using Theme Colors */
    .corner-notification.flash-deal {
        --notification-color: #CF3425; /* Primary color */
        background: linear-gradient(135deg, #fff 0%, #FEF2F1 100%);
    }

    .corner-notification.social-proof {
        --notification-color: #CF3425; /* Primary color */
        background: linear-gradient(135deg, #fff 0%, #FEF2F1 100%);
    }

    .corner-notification.promo {
        --notification-color: #CF3425; /* Primary color */
        background: linear-gradient(135deg, #fff 0%, #FEF2F1 100%);
    }

    .corner-notification.info {
        --notification-color: #CF3425; /* Primary color */
        background: linear-gradient(135deg, #fff 0%, #FEF2F1 100%);
    }

    /* Icon Container */
    .notification-icon {
        width: 50px;
        height: 50px;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 22px;
    }

    .flash-deal .notification-icon {
        background: linear-gradient(135deg, #CF3425, #B02D20);
        color: #fff;
    }

    .social-proof .notification-icon {
        background: linear-gradient(135deg, #CF3425, #B02D20);
        color: #fff;
    }

    .promo .notification-icon {
        background: linear-gradient(135deg, #CF3425, #B02D20);
        color: #fff;
    }

    .info .notification-icon {
        background: linear-gradient(135deg, #CF3425, #B02D20);
        color: #fff;
    }

    /* Image for social proof */
    .notification-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 0;
    }

    /* Content */
    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title {
        font-size: 15px;
        font-weight: 600;
        color: #2d3436;
        margin: 0 0 4px 0;
        line-height: 1.3;
    }

    .notification-text {
        font-size: 14px;
        color: #636e72;
        margin: 0 0 8px 0;
        line-height: 1.4;
    }

    .notification-meta {
        font-size: 11px;
        color: #b2bec3;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .notification-meta i {
        font-size: 10px;
    }

    /* CTA Button */
    .notification-cta {
        display: inline-block;
        padding: 8px 16px;
        background: var(--notification-color, #6c5ce7);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        border-radius: 0;
        text-decoration: none;
        transition: all 0.2s ease;
        margin-top: 4px;
    }

    .notification-cta:hover {
        filter: brightness(1.1);
        color: #fff;
        transform: translateY(-1px);
    }

    /* Close Button */
    .notification-close {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 20px;
        height: 20px;
        border: none;
        background: rgba(0, 0, 0, 0.05);
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #b2bec3;
        transition: all 0.2s ease;
    }

    .notification-close:hover {
        background: rgba(0, 0, 0, 0.1);
        color: #636e72;
    }

    /* Progress bar for auto-dismiss */
    .notification-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        background: var(--notification-color, #6c5ce7);
        opacity: 0.6;
        transition: width linear;
    }

    /* Badge */
    .notification-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        background: #CF3425;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 10px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    /* Responsive */
    @media (max-width: 480px) {
        .corner-notifications-container {
            left: 10px;
            right: 10px;
            max-width: none;
            bottom: 70px;
        }

        .corner-notification {
            padding: 16px;
        }

        .notification-icon {
            width: 46px;
            height: 46px;
        }
    }
</style>

<script>
    // Corner Notifications System
    window.CornerNotifications = (function() {
        const container = document.getElementById('corner-notifications');
        let queue = [];
        let isShowing = false;
        let notificationTimeout = null;
        let dbNotifications = [];
        let dbNotificationIndex = 0;

        // Configuration from database
        const config = {
            displayDuration: {{ $notificationSettings['display_duration'] ?? 6000 }},
            animationDuration: 400,
            delayBetween: 1000,
            maxVisible: {{ $notificationSettings['max_visible'] ?? 2 }},
            displayInterval: {{ $notificationSettings['display_interval'] ?? 45000 }},
            initialDelay: {{ $notificationSettings['initial_delay'] ?? 5000 }},
            socialProofEnabled: {{ ($notificationSettings['social_proof_enabled'] ?? true) ? 'true' : 'false' }},
            socialProofNames: {!! json_encode($socialProofNames) !!},
            socialProofLocations: {!! json_encode($socialProofLocations) !!},
            socialProofActions: {!! json_encode($socialProofActions) !!}
        };

        // Notification templates
        const templates = {
            flashDeal: (data) => `
                <div class="corner-notification flash-deal" data-id="${data.id || Date.now()}">
                    <div class="notification-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="notification-content">
                        <p class="notification-title">🔥 ${data.title || 'Flash Deal!'}</p>
                        <p class="notification-text">${data.text}</p>
                        ${data.discount ? `<span class="notification-badge">${data.discount}</span>` : ''}
                        ${data.link ? `<a href="${data.link}" class="notification-cta">${data.cta || 'View Deal'}</a>` : ''}
                    </div>
                    <button class="notification-close" onclick="CornerNotifications.dismiss(this.parentElement)">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="notification-progress"></div>
                </div>
            `,
            socialProof: (data) => `
                <div class="corner-notification social-proof" data-id="${data.id || Date.now()}">
                    <div class="notification-icon">
                        ${data.avatar ? `<img src="${data.avatar}" alt="">` : `<i class="fas fa-user-check"></i>`}
                    </div>
                    <div class="notification-content">
                        <p class="notification-title">${data.name || 'Someone'} ${data.action || 'just booked'}</p>
                        <p class="notification-text">${data.item}</p>
                        <p class="notification-meta">
                            <i class="fas fa-map-marker-alt"></i> ${data.location || 'Unknown'} • ${data.time || 'Just now'}
                        </p>
                    </div>
                    <button class="notification-close" onclick="CornerNotifications.dismiss(this.parentElement)">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="notification-progress"></div>
                </div>
            `,
            promo: (data) => `
                <div class="corner-notification promo" data-id="${data.id || Date.now()}">
                    <div class="notification-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <div class="notification-content">
                        <p class="notification-title">🎁 ${data.title || 'Special Offer!'}</p>
                        <p class="notification-text">${data.text}</p>
                        ${data.code ? `<p class="notification-meta"><i class="fas fa-tag"></i> Code: <strong>${data.code}</strong></p>` : ''}
                        ${data.link ? `<a href="${data.link}" class="notification-cta">${data.cta || 'Claim Now'}</a>` : ''}
                    </div>
                    <button class="notification-close" onclick="CornerNotifications.dismiss(this.parentElement)">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="notification-progress"></div>
                </div>
            `,
            info: (data) => `
                <div class="corner-notification info" data-id="${data.id || Date.now()}">
                    <div class="notification-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="notification-content">
                        <p class="notification-title">${data.title || 'Did you know?'}</p>
                        <p class="notification-text">${data.text}</p>
                        ${data.link ? `<a href="${data.link}" class="notification-cta">${data.cta || 'Learn More'}</a>` : ''}
                    </div>
                    <button class="notification-close" onclick="CornerNotifications.dismiss(this.parentElement)">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="notification-progress"></div>
                </div>
            `
        };

        // Show notification
        function show(type, data, duration = config.displayDuration) {
            if (!templates[type]) {
                console.error('Unknown notification type:', type);
                return;
            }

            const notification = {
                type,
                data,
                duration
            };

            queue.push(notification);
            processQueue();
        }

        // Process notification queue
        function processQueue() {
            if (queue.length === 0 || isShowing) return;

            const visibleCount = container.querySelectorAll('.corner-notification.show').length;
            if (visibleCount >= config.maxVisible) return;

            isShowing = true;
            const notification = queue.shift();

            // Create element
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = templates[notification.type](notification.data).trim();
            const element = tempDiv.firstChild;

            // Add to container
            container.appendChild(element);

            // Trigger animation
            setTimeout(() => {
                element.classList.add('show');

                // Animate progress bar
                const progressBar = element.querySelector('.notification-progress');
                if (progressBar) {
                    progressBar.style.width = '100%';
                    progressBar.style.transitionDuration = notification.duration + 'ms';
                    setTimeout(() => {
                        progressBar.style.width = '0%';
                    }, 50);
                }
            }, 50);

            // Auto dismiss
            setTimeout(() => {
                dismiss(element);
            }, notification.duration);

            // Allow next notification
            setTimeout(() => {
                isShowing = false;
                processQueue();
            }, config.delayBetween);
        }

        // Dismiss notification
        function dismiss(element) {
            if (!element || element.classList.contains('hide')) return;

            element.classList.remove('show');
            element.classList.add('hide');

            setTimeout(() => {
                element.remove();
                processQueue();
            }, config.animationDuration);
        }

        // Flash Deal shorthand
        function flashDeal(title, text, discount, link, cta) {
            show('flashDeal', { title, text, discount, link, cta });
        }

        // Social Proof shorthand
        function socialProof(name, action, item, location, time, avatar) {
            show('socialProof', { name, action, item, location, time, avatar });
        }

        // Promo shorthand
        function promo(title, text, code, link, cta) {
            show('promo', { title, text, code, link, cta });
        }

        // Info shorthand
        function info(title, text, link, cta) {
            show('info', { title, text, link, cta });
        }

        // Simulate social proof (for demo)
        function simulateSocialProof() {
            const names = config.socialProofNames;
            const actions = config.socialProofActions;
            const items = [
                'Nairobi Safari Adventure',
                'Zanzibar Beach Resort',
                'Masai Mara Wildlife Tour',
                'Mount Kenya Expedition',
                'Mombasa Coastal Trip',
                'Victoria Falls Safari',
                'Serengeti Migration Tour',
                'Diani Beach Getaway'
            ];
            const locations = config.socialProofLocations;
            const times = ['Just now', '2 mins ago', '5 mins ago', '10 mins ago'];

            const randomName = names[Math.floor(Math.random() * names.length)];
            const randomAction = actions[Math.floor(Math.random() * actions.length)];
            const randomItem = items[Math.floor(Math.random() * items.length)];
            const randomLocation = locations[Math.floor(Math.random() * locations.length)];
            const randomTime = times[Math.floor(Math.random() * times.length)];

            socialProof(randomName, randomAction, randomItem, randomLocation, randomTime);
        }

        // Load notifications from database
        async function loadDbNotifications() {
            try {
                const response = await fetch('{{ route("api.corner-notifications") }}?page=' + encodeURIComponent(window.location.pathname));
                const data = await response.json();
                dbNotifications = data.notifications || [];
            } catch (e) {
                console.log('Could not load DB notifications');
                dbNotifications = [];
            }
        }

        // Show next DB notification
        function showNextDbNotification() {
            if (dbNotifications.length === 0) return false;
            
            const notification = dbNotifications[dbNotificationIndex % dbNotifications.length];
            dbNotificationIndex++;
            
            // Track display
            fetch('{{ route("api.corner-notifications.track-display") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ id: notification.id })
            }).catch(() => {});
            
            // Map DB type to template type
            const typeMap = {
                'FlashDeal': 'flashDeal',
                'flash_deal': 'flashDeal',
                'SocialProof': 'socialProof',
                'social_proof': 'socialProof',
                'Promo': 'promo',
                'promo': 'promo',
                'Info': 'info',
                'info': 'info'
            };
            
            const type = typeMap[notification.type] || 'info';
            
            show(type, {
                id: notification.id,
                title: notification.title,
                text: notification.text,
                discount: notification.discount,
                code: notification.code,
                cta: notification.cta,
                link: notification.link,
                avatar: notification.image
            }, notification.duration || config.displayDuration);
            
            return true;
        }

        // Start automatic notifications
        function startAutoNotifications(interval = config.displayInterval) {
            // Load DB notifications first
            loadDbNotifications();
            
            // Show initial notification after delay
            setTimeout(() => {
                if (!showNextDbNotification() && config.socialProofEnabled) {
                    simulateSocialProof();
                }
            }, config.initialDelay);

            // Continue with interval
            setInterval(() => {
                // Try to show DB notification first
                if (showNextDbNotification()) {
                    return;
                }
                
                // Fall back to auto-generated notifications
                const random = Math.random();
                if (random < 0.7 && config.socialProofEnabled) {
                    simulateSocialProof();
                } else if (random < 0.85) {
                    const deals = [
                        { title: 'Safari Flash Sale!', text: 'Book within 2 hours and save big on selected tours', discount: '-25%', link: '/tours', cta: 'View Tours' },
                        { title: 'Last Minute Deal!', text: 'Zanzibar beach package - limited availability', discount: '-30%', link: '/tours', cta: 'Book Now' },
                        { title: 'Weekend Special!', text: 'Nairobi city tour with free airport transfer', discount: '-15%', link: '/tours', cta: 'Explore' }
                    ];
                    const deal = deals[Math.floor(Math.random() * deals.length)];
                    flashDeal(deal.title, deal.text, deal.discount, deal.link, deal.cta);
                } else if (config.socialProofEnabled) {
                    const promos = [
                        { title: 'First Booking Discount', text: 'Use code for 10% off your first adventure', code: 'WELCOME10', link: '/tours' },
                        { title: 'Refer a Friend', text: 'Get $50 credit when friends book with your link', link: '/referral', cta: 'Share Now' }
                    ];
                    const p = promos[Math.floor(Math.random() * promos.length)];
                    promo(p.title, p.text, p.code, p.link, p.cta);
                }
            }, interval);
        }

        // Public API
        return {
            show,
            dismiss,
            flashDeal,
            socialProof,
            promo,
            info,
            simulateSocialProof,
            startAutoNotifications,
            loadDbNotifications,
            config
        };
    })();

    // Auto-start on page load (optional - can be controlled)
    document.addEventListener('DOMContentLoaded', function() {
        // Check if user hasn't disabled notifications
        if (localStorage.getItem('corner_notifications_disabled') !== 'true') {
            // Start automatic social proof & deal notifications
            CornerNotifications.startAutoNotifications();
        }
    });
</script>
@endif
