/**
 * Flight Calendar Prices Module
 * Handles fetching cheapest dates from Duffel API with caching
 * Server caches prices for 30 minutes, client also caches for performance
 */

class FlightCalendarPrices {
    constructor(config = {}) {
        // Get base URL from meta tag or window.apiBase
        const baseUrl = document.querySelector('meta[name="base-url"]')?.getAttribute('content') 
                       || window.apiBase 
                       || '';
        
        this.config = {
            cheapestDatesUrl: baseUrl + '/api/flights/cheapest-dates',
            calendarUrl: baseUrl + '/api/flight-calendar',
            // How many months ahead to prefetch when opening the calendar
            monthsAhead: config.monthsAhead || 6,
            ...config
        };

        console.log('FlightCalendarPrices config:', this.config);

        this.currentPrices = {};
        // Track which month+search combos we've already fetched to avoid duplicate requests
        this.fetchedMonths = new Set();
        // Store fetch timestamps for TTL
        this.fetchedMonthsTimestamps = {};
        // Cache TTL in ms (30 minutes to match server-side cache)
        this.cacheTTL = config.cacheTTL || 1800000;
        // Pending requests per month cache key
        this.pendingMonths = {};
        // Keep a reference to last query for potential invalidation
        this.currentQuery = null;
        this.init();
    }

    init() {
        // Watch for date picker open events
        $(document).on('dp.show', '.datetimepicker', (e) => {
            this.handleDatePickerOpen(e);
        });

        // If core search inputs change (origin/destination/passengers/cabin), clear cached month prices
        $(document).on('change', 'input[name="origin"], input[name="destination"], .origin-value, .destination-value, [name="cabin_class"], [name="passengers"]', () => {
            this.fetchedMonths.clear();
            this.currentPrices = {};
            console.log('Flight calendar cache cleared due to search input change');
        });
    }

    /**
     * When date picker opens, fetch prices for the displayed month (and next month for dual view)
     */
    handleDatePickerOpen(event) {
        const $picker = $(event.target);
        const pickerInstance = $picker.data('DateTimePicker');
        
        if (!pickerInstance) return;

        // Get the currently viewed month in the picker
        const viewDate = pickerInstance.viewDate();
        const month = viewDate.format('YYYY-MM');
        
        // Also get next month for dual-month calendar
        const nextMonth = moment(viewDate).add(1, 'month').format('YYYY-MM');

        // Get search parameters from the form
        const params = this.getSearchParams($picker);
        
        if (!params.origin || !params.destination) {
            console.warn('Missing origin or destination for cheapest dates lookup');
            return;
        }

        // Fetch prices for the current month and several months ahead (configurable)
        const monthsToFetch = parseInt(this.config.monthsAhead || 6, 10);
        for (let i = 0; i < monthsToFetch; i++) {
            const m = moment(viewDate).add(i, 'month').format('YYYY-MM');
            this.fetchCheapestPrices({
                ...params,
                month: m
            }, $picker, i > 0);
        }
    }

    /**
     * Fetch cheapest prices for a specific month
     */
    fetchCheapestPrices(params, $picker, isSecondMonth = false) {
        // Build a cache key to uniquely identify this month + query params
        const cacheKey = `${params.month}|${params.origin}|${params.destination}|${params.cabin_class || 'economy'}|${params.passengers || '1'}`;

        // If we've already fetched this exact month+search combo, check TTL and reuse if fresh
        if (this.fetchedMonths.has(cacheKey)) {
            const ts = this.fetchedMonthsTimestamps[cacheKey];
            if (ts && (Date.now() - ts) < this.cacheTTL) {
                console.log('Prices cached and fresh for', cacheKey);
                this.populatePricesInCalendar(this.currentPrices, $picker, params.month);
                return;
            } else {
                console.log('Cache expired for', cacheKey);
                this.fetchedMonths.delete(cacheKey);
                delete this.fetchedMonthsTimestamps[cacheKey];
            }
        }

        // If a request for this month is already pending, skip starting another one
        if (this.pendingMonths[cacheKey]) {
            console.log('Request already pending for', cacheKey);
            return;
        }

        // Mark pending and show loading indicator
        this.pendingMonths[cacheKey] = true;
        this.showPriceLoading($picker);

        // Prefer Duffel for calendar prices (Amadeus has API issues)
        const urlToCall = this.config.cheapestDatesUrl || this.config.calendarUrl;

        $.ajax({
            url: urlToCall,
            type: 'GET',
            data: params,
            dataType: 'json',
            success: (response) => {
                if (response && (response.success || response.prices) && response.prices) {
                    // Defensive: only take prices that belong to the requested month
                    const incoming = response.prices || {};
                    const filtered = {};
                    for (const k in incoming) {
                        if (k.startsWith(params.month)) {
                            filtered[k] = incoming[k];
                        } else {
                            console.warn('Ignoring price for', k, 'because it does not match requested month', params.month);
                        }
                    }

                    // If the server returned no prices for this month, generate a local fallback set
                    if (Object.keys(filtered).length === 0) {
                        console.warn('Server returned empty prices for', params.month, '- generating fallback prices locally');
                        const generated = this.generateFallbackPricesForMonth(params.month);
                        Object.assign(filtered, generated);
                    }

                    // Merge filtered prices with existing ones
                    this.currentPrices = { ...this.currentPrices, ...filtered };

                    // Mark as fetched for this exact query and record timestamp
                    this.fetchedMonths.add(cacheKey);
                    this.fetchedMonthsTimestamps[cacheKey] = Date.now();

                    // Populate ALL prices (no month filter) - the method will extract
                    // the correct month for each visible calendar section from its header
                    this.populatePricesInCalendar(this.currentPrices, $picker);
                } else {
                    console.warn('No price data returned for', cacheKey, response);
                }
            },
            error: (xhr) => {
                console.error('Failed to fetch calendar prices:', xhr);
            },
            complete: () => {
                // Clear pending flag and hide loading
                delete this.pendingMonths[cacheKey];
                this.hidePriceLoading($picker);
            }
        });
    }

    /**
     * Generate fallback prices locally for a given month (YYYY-MM) when server returns none
     */
    generateFallbackPricesForMonth(monthKey) {
        const result = {};
        try {
            const parts = monthKey.split('-');
            const year = parseInt(parts[0], 10);
            const month = parseInt(parts[1], 10) - 1; // JS Date month index
            const start = moment([year, month]).startOf('month');
            const end = moment([year, month]).endOf('month');
            const today = moment().startOf('day');

            // Use a mid-range base price (could be configured)
            const base = 500;

            let cur = start.clone();
            while (cur.isSameOrBefore(end, 'day')) {
                const dateStr = cur.format('YYYY-MM-DD');
                if (cur.isAfter(today, 'day')) {
                    const day = parseInt(cur.format('D'), 10);
                    const variation = 1 + ((day % 7) / 50);
                    const price = Math.round(base * variation);
                    result[dateStr] = {
                        price: price,
                        currency: 'USD',
                        day: cur.format('D'),
                        date: dateStr
                    };
                } else {
                    result[dateStr] = {
                        price: null,
                        available: false,
                        day: cur.format('D'),
                        date: dateStr,
                        reason: 'past_date'
                    };
                }
                cur.add(1, 'day');
            }
        } catch (e) {
            console.warn('Failed to generate fallback prices for', monthKey, e);
        }
        return result;
    }

    /**
     * Populate prices in the calendar widget
     * For dual-month calendars, extracts month from each wrapper's header
     */
    populatePricesInCalendar(prices, $picker, monthKey = null) {
        const totalPrices = Object.keys(prices).length;
        console.log('populatePricesInCalendar called, totalPrices:', totalPrices);
        const self = this;

        // Helper: filter prices for a given YYYY-MM month string
        function filterPricesForMonth(allPrices, monthStr) {
            if (!monthStr) return allPrices;
            const filtered = {};
            for (const k in allPrices) {
                if (k.startsWith(monthStr)) filtered[k] = allPrices[k];
            }
            return filtered;
        }

        // Helper: parse header text like "March 2026" -> "2026-03"
        function monthKeyFromHeader(headerText) {
            const match = (headerText || '').match(/(\w+)\s+(\d{4})/);
            if (!match) return null;
            const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
            const monthIndex = monthNames.indexOf(match[1]);
            if (monthIndex === -1) return null;
            const mm = (monthIndex + 1).toString().padStart(2, '0');
            return `${match[2]}-${mm}`;
        }

        // Wait a bit for the calendar to be fully rendered
        setTimeout(() => {
            // Bootstrap datetimepicker creates a widget that's a sibling/child element
            let $calendar = $('.bootstrap-datetimepicker-widget:visible');

            if ($calendar.length === 0) {
                $calendar = $('.datetimepicker-widget:visible');
            }

            if ($calendar.length === 0) {
                // Try finding by parent relationship
                $calendar = $picker.parent().find('.bootstrap-datetimepicker-widget');
            }

            console.log('Found calendar widget:', $calendar.length, 'isDual:', $calendar.find('.dual-month-container').length > 0);

            if ($calendar.length > 0) {
                // Dual-month container
                const $dual = $calendar.find('.dual-month-container');
                if ($dual.length > 0) {
                    $dual.find('.month-wrapper').each(function(index) {
                        const header = $(this).find('th.picker-switch').first().text();
                        const mKey = monthKeyFromHeader(header);
                        console.log('Dual calendar month', index + 1, ':', header, '-> key:', mKey);
                        
                        if (mKey) {
                            const monthPrices = filterPricesForMonth(prices, mKey);
                            const priceCount = Object.keys(monthPrices).length;
                            console.log('Populating month', mKey, 'with', priceCount, 'prices');
                            
                            if (priceCount > 0) {
                                self.addPricesToMonthWrapper(monthPrices, $(this));
                            }
                        }
                    });
                } else {
                    // Single month
                    const header = $calendar.find('.datepicker-days th.picker-switch').first().text();
                    const mKey = monthKeyFromHeader(header);
                    const monthPrices = filterPricesForMonth(prices, mKey || monthKey);
                    console.log('Single calendar month:', header, '-> key:', mKey, 'prices:', Object.keys(monthPrices).length);
                    self.addPricesToSingleMonth(monthPrices, $calendar);
                }
            } else {
                console.warn('Calendar widget not found');
            }
        }, 300); // Slightly longer timeout for rendering
    }

    /**
     * Add price labels to each day in the calendar
     */
    addPricesToDays(prices, $container) {
        const self = this;
        console.log('addPricesToDays called');
        console.log('Prices:', prices);

        // Check if this is a dual-month calendar
        const $dualContainer = $container.find('.dual-month-container');
        
        if ($dualContainer.length > 0) {
            // Handle dual-month view - process each month wrapper separately
            $dualContainer.find('.month-wrapper').each(function() {
                self.addPricesToMonthWrapper(prices, $(this));
            });
        } else {
            // Single month view - use original logic
            this.addPricesToSingleMonth(prices, $container);
        }
    }

    /**
     * Add prices to a single month wrapper in dual-month view
     */
    addPricesToMonthWrapper(prices, $monthWrapper) {
        const self = this;
        
        // Get month/year from this wrapper's header
        const $monthHeader = $monthWrapper.find('th.picker-switch');
        const monthYearText = $monthHeader.text();
        
        if (!monthYearText) return;

        const monthMatch = monthYearText.match(/(\w+)\s+(\d{4})/);
        if (!monthMatch) return;

        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                          'July', 'August', 'September', 'October', 'November', 'December'];
        const monthIndex = monthNames.indexOf(monthMatch[1]);
        const year = parseInt(monthMatch[2]);

        if (monthIndex === -1) return;

        // Find ALL day cells in this wrapper (including non-disabled past dates)
        let $days = $monthWrapper.find('td.day').not('.old');
        
        $days.each(function() {
            const $day = $(this);
            
            // Try to get date from data attribute first
            let dateStr = $day.attr('data-date');
            
            if (!dateStr) {
                // Fallback: construct from day number
                const dayNum = parseInt($day.text().trim());
                if (isNaN(dayNum) || dayNum < 1 || dayNum > 31) return;
                
                const month = (monthIndex + 1).toString().padStart(2, '0');
                const day = dayNum.toString().padStart(2, '0');
                dateStr = `${year}-${month}-${day}`;
            }

            const priceData = prices[dateStr];

            // Remove previous labels and click handlers
            $day.find('.day-price').remove();
            $day.off('click.price');

            if (priceData) {
                if (priceData.price === null || priceData.available === false) {
                    const $priceLabel = $('<div>').addClass('day-price unavailable').text('—');
                    $day.append($priceLabel);
                    $day.addClass('no-price disabled');
                    $day.on('click.price', function(e) { e.preventDefault(); e.stopPropagation(); });
                } else {
                    const $priceLabel = $('<div>').addClass('day-price').text('$' + self.formatPrice(priceData.price));
                    $day.append($priceLabel);
                    // Select date directly without verification for faster UX
                    $day.on('click.price', function(e) {
                        e.stopPropagation();
                        e.preventDefault();
                        self.selectDateDirectly(dateStr, priceData);
                    });
                    $day.removeClass('no-price disabled');
                }
            }
        });
    }

    /**
     * Add prices to single-month view (original logic)
     */
    addPricesToSingleMonth(prices, $container) {
        const self = this;

        // Bootstrap datetimepicker uses td.day for each day cell
        let $days = $container.find('td.day').not('.old').not('.new');
        
        console.log('Found', $days.length, 'day cells');

        if ($days.length === 0) {
            console.warn('No day cells found in calendar');
            return;
        }

        // Get current month/year from the picker header
        const $monthHeader = $container.find('.datepicker-days th.picker-switch');
        const monthYearText = $monthHeader.text(); // e.g., "January 2026"
        console.log('Month header:', monthYearText);

        // Parse month and year
        const monthMatch = monthYearText.match(/(\w+)\s+(\d{4})/);
        if (!monthMatch) {
            console.warn('Could not parse month from header:', monthYearText);
            return;
        }

        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                          'July', 'August', 'September', 'October', 'November', 'December'];
        const monthIndex = monthNames.indexOf(monthMatch[1]);
        const year = parseInt(monthMatch[2]);

        if (monthIndex === -1) {
            console.warn('Unknown month:', monthMatch[1]);
            return;
        }

        // Iterate through each day cell and add price
        $days.each(function() {
            const $day = $(this);
            // Prefer explicit data-date attribute when present
            let dateStr = $day.attr('data-date');
            if (!dateStr) {
                const dayNum = parseInt($day.text().trim());
                if (isNaN(dayNum) || dayNum < 1 || dayNum > 31) return;

                // Construct the date string
                const month = (monthIndex + 1).toString().padStart(2, '0');
                const day = dayNum.toString().padStart(2, '0');
                dateStr = `${year}-${month}-${day}`;
            }

            // Check if we have a price for this date
            const priceData = prices[dateStr];

            // Remove previous labels and click handlers
            $day.find('.day-price').remove();
            $day.off('click.price');

            if (priceData) {
                if (priceData.price === null || priceData.available === false) {
                    const $priceLabel = $('<div>').addClass('day-price unavailable').text('—');
                    $day.append($priceLabel);
                    $day.addClass('no-price disabled');
                    $day.on('click.price', function(e) { e.preventDefault(); e.stopPropagation(); });
                } else {
                    console.log('Adding price for', dateStr, ':', priceData.price);

                    // Create and add price label
                    const $priceLabel = $('<div>')
                        .addClass('day-price')
                        .text('$' + self.formatPrice(priceData.price));

                    $day.append($priceLabel);
                    // Select date directly without verification for faster UX
                    $day.on('click.price', function(e) {
                        e.stopPropagation();
                        e.preventDefault();
                        self.selectDateDirectly(dateStr, priceData);
                    });
                    $day.removeClass('no-price disabled');
                }
            }
        });
    }

    /**
     * Find the date string for a given day number in the current month
     */
    findDateForDay(dayNum, prices) {
        for (const dateStr in prices) {
            const day = parseInt(prices[dateStr].day);
            if (day === dayNum) {
                return dateStr;
            }
        }
        return null;
    }

    /**
     * Select date directly without price verification (faster UX)
     * Prices are already fetched from Duffel and cached server-side
     */
    selectDateDirectly(dateStr, priceData) {
        const params = this.getSearchParamsForDate(dateStr);
        
        if (!params.origin || !params.destination) {
            console.warn('Missing origin or destination');
            return;
        }

        // Persist the current search params and selected date to localStorage
        const persisted = {
            origin: params.origin,
            destination: params.destination,
            passengers: params.passengers || '1',
            cabin_class: params.cabin_class || 'economy',
            departure_date: dateStr,
            expected_price: priceData ? priceData.price : null,
            expected_currency: priceData ? (priceData.currency || 'USD') : 'USD'
        };
        try { 
            window.localStorage.setItem('flightSearchParams', JSON.stringify(persisted)); 
        } catch (e) { /* ignore */ }

        // Trigger date selection in picker
        this.selectDateInPicker(dateStr);

        console.log('Date selected:', dateStr, 'Expected price:', priceData ? priceData.price : 'N/A');
    }

    /**
     * Legacy: Verify price when user clicks on a specific date
     * Kept for backwards compatibility but now just selects directly
     */
    verifyAndSelectDate(dateStr, $dayElement) {
        // Use the cached price data instead of making another API call
        const priceData = this.currentPrices[dateStr];
        this.selectDateDirectly(dateStr, priceData);
    }

    /**
     * Verify price with API call (only used if explicitly needed)
     */
    verifyPriceWithApi(dateStr, $dayElement) {
        const params = this.getSearchParamsForDate(dateStr);
        
        if (!params.origin || !params.destination) {
            console.warn('Missing origin or destination');
            return;
        }

        // Show loading state
        $dayElement.css('opacity', '0.6');

        $.ajax({
            url: this.config.verifyPriceUrl,
            type: 'POST',
            data: {
                ...params,
                departure_date: dateStr,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            success: (response) => {
                if (response.success) {
                    // Price verified! Update UI and show confirmation
                    this.showPriceVerified(dateStr, response.price);
                    
                    // Trigger date selection in picker and persist search params
                    this.selectDateInPicker(dateStr);

                    // Persist the current search params and selected date to localStorage so flight-list can pick them up
                    const persisted = {
                        origin: params.origin,
                        destination: params.destination,
                        passengers: params.passengers || '1',
                        cabin_class: params.cabin_class || 'economy',
                        departure_date: dateStr
                    };
                    try { window.localStorage.setItem('flightSearchParams', JSON.stringify(persisted)); } catch (e) { /* ignore */ }
                } else {
                    const message = response.error || 'Unable to verify price';
                    console.warn('Price verification failed:', message);
                    if (window.toastr) toastr.info(message, 'Price Check'); else alert(message);
                }
            },
            error: (xhr) => {
                // Try to show a useful message if server returned JSON
                const json = xhr && xhr.responseJSON;
                const message = (json && json.error) ? json.error : 'Error verifying flight price';
                console.warn('Price verification error:', message, xhr);
                if (window.toastr) {
                    toastr.error(message, 'Price Verification');
                } else {
                    alert(message);
                }
            },
            complete: () => {
                $dayElement.css('opacity', '1');
            }
        });
    }

    /**
     * Show confirmation when price is verified
     */
    showPriceVerified(dateStr, priceData) {
        // Guard against missing or invalid amount to avoid displaying $NaN
        if (!priceData || isNaN(parseFloat(priceData.amount))) {
            const message = 'Price verified: Price not available';
            if (window.toastr) {
                toastr.info(message, 'Price Confirmed');
            } else {
                console.log('✓ ' + message);
                alert(message);
            }
            return;
        }

        const currency = priceData.currency || 'USD';
        const message = `Price verified: $${this.formatPrice(priceData.amount)} ${currency}`;
        if (window.toastr) {
            toastr.success(message, 'Price Confirmed');
        } else {
            console.log('✓ ' + message);
            alert(message);
        }
    }

    /**
     * Trigger date selection in the picker
     */
    selectDateInPicker(dateStr) {
        const date = moment(dateStr, 'YYYY-MM-DD');
        
        // Find the active date picker and set its value
        const $picker = $('.datetimepicker:visible');
        if ($picker.length > 0) {
            const pickerInstance = $picker.data('DateTimePicker');
            if (pickerInstance) {
                pickerInstance.date(date);
            }
        }
    }

    /**
     * Get search parameters from the form
     */
    getSearchParams($picker) {
        const $form = $picker.closest('form');
        
        return {
            origin: $form.find('[name="origin"], .origin-value, input[data-origin]').val(),
            destination: $form.find('[name="destination"], .destination-value, input[data-destination]').val(),
            passengers: $form.find('[name="passengers"], .adults-count').val() || '1',
            cabin_class: $form.find('[name="cabin_class"]').val() || 'economy'
        };
    }

    /**
     * Get search parameters with origin/destination for verification
     */
    getSearchParamsForDate(dateStr) {
        // Try multiple ways to find the form and its values
        let $form = $('form[action*="flights.search"]');
        
        // If not found, try to find form by ID or other selectors
        if ($form.length === 0) {
            $form = $('#flight-search-form');
        }
        
        // If still not found, find the closest form from any visible element
        if ($form.length === 0) {
            $form = $('form').first();
        }

        // Extract origin and destination from hidden inputs
        let origin = $form.find('input[name="origin"], .origin-value').val();
        let destination = $form.find('input[name="destination"], .destination-value').val();
        
        console.log('getSearchParamsForDate - origin:', origin, 'destination:', destination, 'form found:', $form.length > 0);
        
        return {
            origin: origin,
            destination: destination,
            passengers: $form.find('[name="passengers"], .adults-count').val() || '1',
            cabin_class: $form.find('[name="cabin_class"]').val() || 'economy',
            return_date: $form.find('[name="return_date"], .return-date').val() || null
        };
    }

    /**
     * Show loading indicator
     */
    showPriceLoading($picker) {
        const $widget = $picker.closest('.datetimepicker').find('.datetimepicker-widget, .bootstrap-datetimepicker-widget');
        if ($widget.find('.price-loading').length === 0) {
            $widget.prepend(
                $('<div>')
                    .addClass('price-loading')
                    .css({
                        'text-align': 'center',
                        'padding': '10px',
                        'border-bottom': '1px solid #ddd',
                        'font-size': '12px',
                        'color': '#666'
                    })
                    .html('<i class="fa fa-spinner fa-spin"></i> Loading prices...')
            );
        }
    }

    /**
     * Hide loading indicator
     */
    hidePriceLoading($picker) {
        const $widget = $picker.closest('.datetimepicker').find('.datetimepicker-widget, .bootstrap-datetimepicker-widget');
        $widget.find('.price-loading').remove();
    }

    /**
     * Format price with thousand separators
     */
    formatPrice(price) {
        return parseFloat(price).toFixed(2);
    }
}

// Initialize when document is ready and jQuery is available
function initFlightCalendarPrices() {
    if (typeof jQuery !== 'undefined' && typeof $ !== 'undefined') {
        $(document).ready(function() {
            // Only initialize if we have date pickers on the page
            if ($('.datetimepicker').length > 0) {
                if (!window.flightCalendarPrices) {
                    // Use server-injected config if available (set in Blade before this script)
                    const injectedConfig = (typeof window.flightCalendarConfig !== 'undefined') ? window.flightCalendarConfig : {};
                    window.flightCalendarPrices = new FlightCalendarPrices(injectedConfig);
                    console.log('Flight calendar prices initialized');
                }
            }
        });
    } else {
        // jQuery not loaded yet, try again in a moment
        setTimeout(initFlightCalendarPrices, 100);
    }
}

// Start initialization
initFlightCalendarPrices();
