/**
 * Flight Search Form JavaScript
 * Handles airport selection, traveler updates, and form submission
 */

document.addEventListener('DOMContentLoaded', function() {
    const flightForm = document.getElementById('flight-search-form');
    
    // Handle trip type changes (radios on other pages and select on index)
    const tripTypeRadios = document.querySelectorAll('.trip-type-radio');
    tripTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('trip-type').value = this.value;
            updateVisibility();
        });
    });

    // Support dropdown on index page
    const tripTypeSelect = document.getElementById('trip-type-select');
    if (tripTypeSelect) {
        // Initialize select to current hidden value
        const current = document.getElementById('trip-type').value;
        tripTypeSelect.value = current || 'oneway';
        tripTypeSelect.addEventListener('change', function() {
            document.getElementById('trip-type').value = this.value;
            updateVisibility();
        });
    }

    // Handle origin airport selection
    const originSearch = document.querySelector('.origin-search');
    const originList = document.querySelector('.origin-list');
    const originInput = document.querySelector('.origin-value');
    const originDisplay = document.querySelector('input[name="origin_display"]');
    const originAirport = document.querySelector('.origin-airport');

    if (originSearch) {
        originSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            if (query.length > 0) {
                // Filter existing airport list
                const items = originList.querySelectorAll('li');
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    item.style.display = text.includes(query) ? 'block' : 'none';
                });
                
                // Also fetch from API if needed
                if (query.length >= 2) {
                    fetchAirports(query, originList, 'origin');
                }
            } else {
                const items = originList.querySelectorAll('li');
                items.forEach(item => item.style.display = 'block');
            }
        });
    }

    // Handle origin airport option selection
    document.addEventListener('click', function(e) {
        if (e.target.closest('.origin-list .airport-option')) {
            e.preventDefault();
            const iata = e.target.closest('[data-iata]').dataset.iata;
            const city = e.target.closest('[data-iata]').dataset.city;
            const country = e.target.closest('[data-iata]').dataset.country;
            
            originInput.value = iata;
            originDisplay.value = city + ' (' + iata + ')';
            originAirport.textContent = country;
        }
    });

    // Handle destination airport selection
    const destinationSearch = document.querySelector('.destination-search');
    const destinationList = document.querySelector('.destination-list');
    const destinationInput = document.querySelector('.destination-value');
    const destinationDisplay = document.querySelector('input[name="destination_display"]');
    const destinationAirport = document.querySelector('.destination-airport');

    if (destinationSearch) {
        destinationSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            if (query.length > 0) {
                const items = destinationList.querySelectorAll('li');
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    item.style.display = text.includes(query) ? 'block' : 'none';
                });
                
                if (query.length >= 2) {
                    fetchAirports(query, destinationList, 'destination');
                }
            } else {
                const items = destinationList.querySelectorAll('li');
                items.forEach(item => item.style.display = 'block');
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (e.target.closest('.destination-list .airport-option')) {
            e.preventDefault();
            const iata = e.target.closest('[data-iata]').dataset.iata;
            const city = e.target.closest('[data-iata]').dataset.city;
            const country = e.target.closest('[data-iata]').dataset.country;
            
            destinationInput.value = iata;
            destinationDisplay.value = city + ' (' + iata + ')';
            destinationAirport.textContent = country;
        }
    });

    // Handle travelers count
    const adultsInput = document.querySelector('.adults-count');
    const childrenInput = document.querySelector('.children-count');
    const infantsInput = document.querySelector('.infants-count');

    const updatePassengersCount = () => {
        const adults = parseInt(adultsInput.value || 0);
        const children = parseInt(childrenInput.value || 0);
        const infants = parseInt(infantsInput.value || 0);
        const total = adults + children + infants;
        
        document.getElementById('passengers').value = total || 1;
        document.querySelector('.total-persons').textContent = total || 1;
        
        let summary = '';
        if (adults > 0) summary += adults + ' Adult' + (adults > 1 ? 's' : '');
        if (children > 0) summary += (summary ? ', ' : '') + children + ' Child' + (children > 1 ? 'ren' : '');
        if (infants > 0) summary += (summary ? ', ' : '') + infants + ' Infant' + (infants > 1 ? 's' : '');
        
        document.querySelector('.traveller-summary').textContent = summary || '1 Adult';
    };

    // Quantity buttons - remove any existing jQuery delegated handlers then attach a single, robust handler
    if (window.jQuery) {
        // Remove previous delegated handlers and direct handlers to avoid duplicates
        $(document).off('click', '.quantity-left-minus');
        $(document).off('click', '.quantity-right-plus');
        $('.quantity-left-minus').off('click');
        $('.quantity-right-plus').off('click');

        $(document).on('click', '.quantity-left-minus', function(e) {
            // No-op; handled by global handler in script.js
            e.preventDefault();
            e.stopImmediatePropagation();
            return;
        });

        $(document).on('click', '.quantity-right-plus', function(e) {
            // No-op; handled by global handler in script.js
            e.preventDefault();
            e.stopImmediatePropagation();
            return;
        });
    } else {
        // Fallback if jQuery not available
        document.querySelectorAll('.quantity-left-minus, .quantity-right-plus').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (e.stopImmediatePropagation) e.stopImmediatePropagation();

                if (this._processing) return;
                this._processing = true;
                setTimeout(() => { this._processing = false; }, 300);

                const field = this.dataset.field;
                let input = document.querySelector('.' + field + '-count') || document.querySelector(`input[name="${field}"]`);
                if (!input) return;

                let value = parseInt(input.value || 0);
                const min = parseInt(input.getAttribute('min')) || 0;
                const max = parseInt(input.getAttribute('max')) || 9;

                if (this.classList.contains('quantity-left-minus')) {
                    value = Math.max(min, value - 1);
                } else {
                    value = Math.min(max, value + 1);
                }

                input.value = value;
                updatePassengersCount();
            });
        });
    }

    // Handle cabin class selection
    document.querySelectorAll('.cabin-class-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('cabin_class').value = this.value;
            document.querySelector('.cabin-summary').textContent = this.value.replace('_', ' ');
        });
    });

    // Apply travelers button
    const applyButton = document.querySelector('.apply-travelers');
    if (applyButton) {
        applyButton.addEventListener('click', function(e) {
            e.preventDefault();
            updatePassengersCount();
            // Close dropdown (Bootstrap)
            const dropdown = this.closest('.dropdown-menu');
            if (dropdown) {
                const toggle = dropdown.previousElementSibling;
                const bsDropdown = bootstrap.Dropdown.getInstance(toggle) || new bootstrap.Dropdown(toggle);
                bsDropdown.hide();
            }
        });
    }

    // Initialize dates
    initializeDatePickers();

    // Form submission
    if (flightForm) {
        flightForm.addEventListener('submit', function(e) {
            e.preventDefault();
            validateAndSubmit(this);
        });
    }

    function initializeDatePickers() {
        const departureInput = document.querySelector('.departure-date');
        const returnInput = document.querySelector('.return-date');

        if (departureInput) {
            departureInput.addEventListener('change', function() {
                const date = new Date(this.value);
                const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                document.querySelector('.departure-day').textContent = days[date.getDay()];
            });
        }

        if (returnInput) {
            returnInput.addEventListener('change', function() {
                const date = new Date(this.value);
                const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                document.querySelector('.return-day').textContent = days[date.getDay()];
            });
        }
    }

    function validateAndSubmit(form) {
        const tripType = document.getElementById('trip-type')?.value || 'oneway';

        if (tripType === 'multiway') {
            // Validate each multi-leg has origin, destination and departure date
            let legs = Array.from(document.querySelectorAll('.multi-leg'));

            // Trim trailing empty legs (but keep at least two legs)
            while (legs.length > 2) {
                const last = legs[legs.length - 1];
                const o = last.querySelector('.multi-origin-value')?.value || '';
                const d = last.querySelector('.multi-destination-value')?.value || '';
                const dt = last.querySelector('.multi-departure-date')?.value || '';
                if (!o && !d && !dt) {
                    // Remove from DOM and the working array
                    try { last.remove(); } catch (e) { /* ignore */ }
                    legs.pop();
                } else {
                    break;
                }
            }

            // Ensure UI button states and numbering are correct after removals
            if (typeof updateMultiLegButtons === 'function') updateMultiLegButtons();

            for (let i = 0; i < legs.length; i++) {
                const leg = legs[i];
                const originVal = leg.querySelector('.multi-origin-value')?.value || '';
                const destVal = leg.querySelector('.multi-destination-value')?.value || '';
                const depDateVal = leg.querySelector('.multi-departure-date')?.value || '';
                if (!originVal || !destVal || !depDateVal) {
                    showFormError(form, `Please fill in origin, destination and departure date for Flight ${i+1}.`);
                    return false;
                }
            }

            // Convert any non-YYYY-MM-DD dates in multi-departure-date fields to YYYY-MM-DD
            document.querySelectorAll('.multi-departure-date').forEach(function(el) {
                if (el.value && !el.value.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    const d = new Date(el.value);
                    if (!isNaN(d)) el.value = d.toISOString().split('T')[0];
                }
            });

            // Submit the form to trigger server-side multiway handling
            form.submit();
            return true;
        }

        // Fallback for oneway/roundtrip
        let origin = (document.querySelector('.origin-value') || {}).value || '';
        let destination = (document.querySelector('.destination-value') || {}).value || '';
        let departureDate = (document.querySelector('.departure-date') || {}).value || '';

        // Fallback: try to extract IATA from display input like "City (IATA)"
        if (!origin) {
            const originDisplay = (document.querySelector('input[name="origin_display"]') || {}).value || '';
            const m = originDisplay.match(/\(([A-Z]{3})\)\s*$/);
            if (m) origin = m[1];
        }
        if (!destination) {
            const destDisplay = (document.querySelector('input[name="destination_display"]') || {}).value || '';
            const m2 = destDisplay.match(/\(([A-Z]{3})\)\s*$/);
            if (m2) destination = m2[1];
        }

        if (!origin || !destination || !departureDate) {
            showFormError(form, 'Please fill in all required fields: origin, destination, and departure date.');
            return false;
        }

        // Ensure departure date is in YYYY-MM-DD format
        const depDateInput = document.querySelector('.departure-date');
        if (depDateInput.value && !depDateInput.value.match(/^\d{4}-\d{2}-\d{2}$/)) {
            const depDateObj = new Date(depDateInput.value);
            depDateInput.value = depDateObj.toISOString().split('T')[0];
            departureDate = depDateInput.value;
        }

        const returnDateInput = document.querySelector('.return-date');
        if (returnDateInput && returnDateInput.value) {
            if (!returnDateInput.value.match(/^\d{4}-\d{2}-\d{2}$/)) {
                const retDateObj = new Date(returnDateInput.value);
                returnDateInput.value = retDateObj.toISOString().split('T')[0];
            }
        }

        // Persist search params so results page can initialize correctly
        const returnDate = returnDateInput?.value || '';
        
        const persisted = {
            origin: origin,
            destination: destination,
            departure_date: departureDate,
            passengers: document.getElementById('passengers')?.value || '1',
            cabin_class: document.getElementById('cabin_class')?.value || 'economy',
            trip_type: tripType
        };
        
        // Include return_date for round trips
        if (tripType === 'roundtrip' && returnDate) {
            persisted.return_date = returnDate;
        }
        
        try { window.localStorage.setItem('flightSearchParams', JSON.stringify(persisted)); } catch (e) { /* ignore */ }

        // Submit via GET to ensure flight-list receives params in querystring (server supports GET)
        try {
            const action = form.getAttribute('action') || window.location.pathname;
            const qs = new URLSearchParams(persisted).toString();
            window.location.href = action + '?' + qs;
        } catch (e) {
            // Fallback to normal submit
            form.submit();
        }
    }

    function showFormError(form, message) {
        // Create or reuse an inline Bootstrap alert at the top of the form
        let alertEl = form.querySelector('.flight-form-error');
        if (!alertEl) {
            alertEl = document.createElement('div');
            alertEl.className = 'flight-form-error alert alert-danger mb-3';
            alertEl.setAttribute('role', 'alert');
            form.insertBefore(alertEl, form.firstChild);
        }
        alertEl.innerHTML = message;
        // smooth scroll into view
        alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        // auto-dismiss after 6s
        clearTimeout(alertEl._dismissTimer);
        alertEl._dismissTimer = setTimeout(() => {
            if (alertEl && alertEl.parentNode) alertEl.parentNode.removeChild(alertEl);
        }, 6000);
    }

    function fetchAirports(query, listElement, type) {
        // Get base URL from meta tag
        const baseUrl = document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '';
        fetch(`${baseUrl}/api/airports/search?q=${encodeURIComponent(query)}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.length > 0) {
                    // Clear the list and add API results
                    listElement.innerHTML = '';
                    data.forEach(airport => {
                        const li = document.createElement('li');
                        li.className = 'border-bottom';
                        li.innerHTML = `
                            <a class="dropdown-item airport-option" href="#" 
                               data-iata="${airport.iata}" 
                               data-city="${airport.city}" 
                               data-country="${airport.country}">
                                <h6 class="fs-16 fw-medium">${airport.city} (${airport.iata})</h6>
                                <p>${airport.name || airport.country}</p>
                            </a>
                        `;
                        listElement.appendChild(li);
                    });
                }
            })
            .catch(error => console.error('Error fetching airports:', error));
    }

    function updateVisibility() {
        const tripType = document.getElementById('trip-type').value;
        const normalTrip = document.querySelector('.normal-trip');
        const multiTrip = document.querySelector('.multi-trip');
        const travellers = document.getElementById('travellers-dropdown');

        if (tripType === 'multiway') {
            // hide the normal single/round-trip fields
            if (normalTrip) normalTrip.style.display = 'none';
            if (multiTrip) multiTrip.style.display = 'block';

            // Move travellers control into the multi-trip header for consistent UX
            if (travellers && multiTrip) {
                const header = multiTrip.querySelector('.d-lg-flex.align-items-start') || multiTrip.querySelector('.d-lg-flex');
                if (header && travellers.parentNode !== header) {
                    header.insertBefore(travellers, header.firstChild);
                }
            }

            // Ensure there are at least two legs for multi-city
            ensureMinimumLegs(2);
        } else {
            if (normalTrip) normalTrip.style.display = 'block';
            if (multiTrip) multiTrip.style.display = 'none';

            // Move travellers back into the main search row
            if (travellers && normalTrip) {
                const mainRow = normalTrip.querySelector('.d-lg-flex');
                if (mainRow && travellers.parentNode !== mainRow) {
                    mainRow.appendChild(travellers);
                }
            }

            // Update return date visibility based on trip type
            const returnField = document.querySelector('.form-item.round-drip');
            if (returnField) {
                returnField.style.display = tripType === 'roundtrip' ? 'block' : 'none';
            }
        }
    }



    // Initialize visibility on page load
    updateVisibility();

    // Multi-leg helpers
    function renumberLegs() {
        const legs = document.querySelectorAll('.multi-leg');
        legs.forEach((leg, idx) => {
            let header = leg.querySelector('.leg-header');
            if (!header) {
                header = document.createElement('div');
                header.className = 'leg-header mb-2';
                leg.insertBefore(header, leg.firstChild);
            }
            header.innerHTML = `<h6 class="leg-title fs-14 mb-1">Flight ${idx+1}</h6>`;
        });
    }

    function ensureMinimumLegs(min = 2) {
        if (!document.querySelector('.multi-legs')) return;
        while (document.querySelectorAll('.multi-leg').length < min) {
            const tpl = document.getElementById('multi-leg-template');
            if (!tpl) break;
            const clone = tpl.content.cloneNode(true);
            document.querySelector('.multi-legs').appendChild(clone);

            // Initialize datetimepicker on new legs if needed
            if (window.jQuery) {
                const $newLeg = $('.multi-legs .multi-leg').last();
                $newLeg.find('.datetimepicker').each(function() {
                    const $el = $(this);
                    if ($.fn && $.fn.datetimepicker && !$el.data('DateTimePicker')) {
                        $el.datetimepicker({ format: 'YYYY-MM-DD', useCurrent: false, showTodayButton: true, showClose: true, widgetPositioning: { horizontal: 'auto', vertical: 'auto' }, extraFormats: ['YYYY-MM-DD','YYYY/MM/DD','DD-MM-YYYY','DD/MM/YYYY','MM-DD-YYYY','MM/DD/YYYY'] });
                    }
                });
            }

            updateMultiLegButtons();
            renumberLegs();
        }
    }

    // Run once in case page loaded with multiway selected
    if (document.getElementById('trip-type') && document.getElementById('trip-type').value === 'multiway') {
        ensureMinimumLegs(2);
    }
});
