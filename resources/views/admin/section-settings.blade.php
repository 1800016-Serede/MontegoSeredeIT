<?php
$page="admin-section-settings";
use App\Models\SectionSetting;
?>
@extends('layout.mainlayout')
@section('content')

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Section Management Tabs -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manage Section Content</h5>
                        </div>
                        <div class="card-body">
                            <!-- Page Selection -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Select Page</label>
                                    <select id="page-select" class="form-select">
                                        <option value="">-- Select a Page --</option>
                                        @foreach($pages as $pageKey => $pageName)
                                            <option value="{{ $pageKey }}">{{ $pageName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Select Section</label>
                                    <select id="section-select" class="form-select" disabled>
                                        <option value="">-- First Select a Page --</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Page Sections Data (Hidden) - Used by JavaScript -->
                            <script id="page-sections-data" type="application/json">@json($pageSections)</script>

                            <!-- Section Form -->
                            <div id="section-form-container" style="display: none;">
                                <form id="section-form" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" id="form-page" name="page">
                                    <input type="hidden" id="form-section" name="section">

                                    <div class="row" id="form-fields">
                                        <!-- Dynamic form fields will be loaded here -->
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="isax isax-tick-circle me-2"></i>Save Changes
                                                </button>
                                                <button type="button" id="reset-btn" class="btn btn-warning">
                                                    <i class="isax isax-refresh-2 me-2"></i>Reset to Defaults
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Preview Section -->
                            <div id="preview-container" class="mt-4" style="display: none;">
                                <h6>Preview:</h6>
                                <div id="preview-content" class="border p-3 bg-light">
                                    <!-- Preview content will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Settings Overview -->
                    <div class="card mt-4" id="overview-card" style="display: none;">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Current Settings Overview</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($pages as $pageKey => $pageName)
                                    <div class="col-md-6 mb-4">
                                        <div class="card border">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0">{{ $pageName }}</h6>
                                            </div>
                                            <div class="card-body">
                                                @if(isset($settings[$pageKey]) && !empty($settings[$pageKey]))
                                                    @foreach($settings[$pageKey] as $sectionKey => $sectionSettings)
                                                        <div class="mb-3">
                                                            <h6 class="text-primary">{{ $pageSections[$pageKey][$sectionKey] ?? $sectionKey }}</h6>
                                                            <ul class="list-unstyled">
                                                                @foreach($sectionSettings as $key => $value)
                                                                    <li>
                                                                        <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }}:</small>
                                                                        <div class="ms-2">
                                                                            @if($key === 'image' || $key === 'bg_image')
                                                                                <img src="{{ asset('storage/section-settings/' . $value) }}" alt="Image" style="max-height: 50px;">
                                                                            @else
                                                                                <span class="badge bg-secondary">{{ Str::limit($value, 50) }}</span>
                                                                            @endif
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                            <hr>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <p class="text-muted">No settings configured for this page.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('scripts')
<style>
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
}
.toast-message {
    padding: 15px 25px;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    margin-bottom: 10px;
    animation: slideIn 0.3s ease, fadeOut 0.3s ease 2.7s forwards;
    display: flex;
    align-items: center;
    gap: 10px;
}
.toast-message.success {
    background: linear-gradient(135deg, #28a745, #20c997);
}
.toast-message.error {
    background: linear-gradient(135deg, #dc3545, #e74c3c);
}
.toast-message i {
    font-size: 18px;
}
@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}
</style>
<div id="toast-container" class="toast-container"></div>
<script>
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = 'toast-message ' + type;
    const icon = type === 'success' ? '<i class="isax isax-tick-circle"></i>' : '<i class="isax isax-close-circle"></i>';
    toast.innerHTML = icon + '<span>' + message + '</span>';
    container.appendChild(toast);
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('section-settings.js: Script loaded');
    const pageSelect = document.getElementById('page-select');
    const sectionSelect = document.getElementById('section-select');
    const formContainer = document.getElementById('section-form-container');
    const formFields = document.getElementById('form-fields');
    const previewContainer = document.getElementById('preview-container');
    const previewContent = document.getElementById('preview-content');
    const form = document.getElementById('section-form');
    const resetBtn = document.getElementById('reset-btn');

    console.log('section-settings.js: Elements found - pageSelect:', pageSelect, 'sectionSelect:', sectionSelect);

    // Asset and route variables
    const sectionSettingsAsset = "{{ asset('storage/section-settings/') }}";
    const updateRoute = "{{ route('admin.section-settings.update') }}";
    const getSettingsRoute = "{{ route('admin.section-settings.get-settings') }}";
    const resetRoute = "{{ route('admin.section-settings.reset') }}";

    // Enable section select when page is chosen
    pageSelect.addEventListener('change', function() {
        console.log('section-settings.js: pageSelect change event fired, value:', this.value);
        console.log('Page selected:', this.value);
        
        // Test if data is available
        const scriptElement = document.getElementById('page-sections-data');
        if (scriptElement) {
            console.log('Script element found, content:', scriptElement.textContent);
        } else {
            console.error('Script element not found!');
        }
        
        if (this.value) {
            loadPageSections(this.value);
            sectionSelect.value = '';
            formContainer.style.display = 'none';
            previewContainer.style.display = 'none';
            // Show overview when a page is selected
            document.getElementById('overview-card').style.display = 'block';
        } else {
            sectionSelect.disabled = true;
            sectionSelect.innerHTML = '<option value="">-- First Select a Page --</option>';
            sectionSelect.value = '';
            formContainer.style.display = 'none';
            previewContainer.style.display = 'none';
            // Hide overview when no page is selected
            document.getElementById('overview-card').style.display = 'none';
        }
    });

    // Load page-specific sections
    function loadPageSections(page) {
        console.log('loadPageSections called with page:', page);
        
        try {
            console.log('Loading sections for page:', page);
            
            // Get the script element containing page sections data
            const scriptElement = document.getElementById('page-sections-data');
            console.log('Script element found:', scriptElement);
            
            if (!scriptElement) {
                console.error('Page sections data script element not found');
                sectionSelect.innerHTML = '<option value="">-- Data not found --</option>';
                sectionSelect.disabled = true;
                return;
            }
            
            // Get the text content
            const textContent = scriptElement.textContent;
            console.log('Raw text content:', textContent);
            
            if (!textContent) {
                console.error('No content in page sections data script');
                sectionSelect.innerHTML = '<option value="">-- No data --</option>';
                sectionSelect.disabled = true;
                return;
            }
            
            // Parse JSON
            const pageSectionsData = JSON.parse(textContent);
            console.log('Parsed page sections data:', pageSectionsData);
            
            // Check if data is an object
            if (typeof pageSectionsData !== 'object' || pageSectionsData === null) {
                console.error('Invalid page sections data format');
                sectionSelect.innerHTML = '<option value="">-- Invalid data --</option>';
                sectionSelect.disabled = true;
                return;
            }
            
            // Get sections for the selected page
            const sections = pageSectionsData[page] || {};
            console.log('Sections for page:', page, sections);
            
            // Check if sections is an object
            if (typeof sections !== 'object' || sections === null) {
                console.error('Invalid sections format for page:', page);
                sectionSelect.innerHTML = '<option value="">-- Invalid sections --</option>';
                sectionSelect.disabled = true;
                return;
            }
            
            // Clear existing options and add default
            sectionSelect.innerHTML = '<option value="">-- Select a Section --</option>';
            
            // Add sections to dropdown
            const sectionKeys = Object.keys(sections);
            console.log('Section keys:', sectionKeys);
            
            if (sectionKeys.length === 0) {
                console.log('No sections found for page:', page);
                sectionSelect.innerHTML = '<option value="">-- No sections available --</option>';
                sectionSelect.disabled = true;
                return;
            }

            sectionKeys.forEach(sectionKey => {
                console.log('Adding section:', sectionKey, sections[sectionKey]);
                const option = document.createElement('option');
                option.value = sectionKey;
                option.textContent = sections[sectionKey];
                sectionSelect.appendChild(option);
            });

            console.log('Total sections loaded:', sectionKeys.length);

            // Enable the section select
            sectionSelect.disabled = false;
            
        } catch (error) {
            console.error('Error loading page sections:', error);
            console.error('Error details:', error.message, error.stack);
            sectionSelect.innerHTML = '<option value="">-- Error loading sections --</option>';
            sectionSelect.disabled = true;
        }
    }

    // Load form when section is selected
    sectionSelect.addEventListener('change', function() {
        if (this.value && pageSelect.value) {
            loadSectionForm(pageSelect.value, this.value);
        }
    });

    // Load section form
    function loadSectionForm(page, section) {
        fetch(getSettingsRoute, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                page: page,
                section: section
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Server response:', text);
                    throw new Error('Server returned ' + response.status);
                });
            }
            return response.json();
        })
        .then(data => {
            renderFormFields(page, section, data);
            formContainer.style.display = 'block';
            previewContainer.style.display = 'block';
            updatePreview(page, section, data);
        })
        .catch(error => {
            console.error('Error loading section form:', error);
            showToast('Error loading section settings. Check console for details.', 'error');
        });
    }

    // Render form fields
    function renderFormFields(page, section, settings) {
        formFields.innerHTML = '';
        document.getElementById('form-page').value = page;
        document.getElementById('form-section').value = section;

        const config = getSectionConfig(section);

        config.fields.forEach(field => {
            const fieldDiv = document.createElement('div');
            fieldDiv.className = 'col-md-6 mb-3';

            let fieldHtml = `<label class="form-label">${field.label}</label>`;

            if (field.type === 'text' || field.type === 'textarea') {
                const inputType = field.type === 'textarea' ? 'textarea' : 'input';
                const rows = field.type === 'textarea' ? 'rows="3"' : '';
                const value = settings[field.key] || field.default || '';
                const htmlNote = field.supportsHtml ? '<small class="text-info d-block mb-1"><i class="isax isax-info-circle me-1"></i>Use &lt;span class="text-primary"&gt;word&lt;/span&gt; for colored text</small>' : '';

                fieldHtml += htmlNote + `
                    <${inputType} name="settings[${field.key}]" class="form-control" ${rows} placeholder="${field.placeholder}">${value}</${inputType}>
                `;
            } else if (field.type === 'image') {
                const value = settings[field.key] || '';
                fieldHtml += `<input type="file" name="settings[${field.key}]" class="form-control" accept="image/*">`;
                fieldHtml += value ? `<img src="${sectionSettingsAsset}/${value}" alt="Current Image" style="max-height: 100px; margin-top: 5px;">` : '<small class="text-muted">No image uploaded</small>';
            }

            fieldDiv.innerHTML = fieldHtml;
            formFields.appendChild(fieldDiv);
        });
    }

    // Get section configuration
    function getSectionConfig(section) {
        const configs = {
            // ====== HOME PAGE SECTIONS ======
            'hero': {
                fields: [
                    { key: 'title', type: 'text', label: 'Hero Title', placeholder: 'Welcome to MilesTour', default: 'Welcome to MilesTour' },
                    { key: 'subtitle', type: 'text', label: 'Hero Subtitle', placeholder: 'Explore Beyond the Horizon', default: 'Explore Beyond the Horizon' },
                    { key: 'description', type: 'textarea', label: 'Hero Description', placeholder: 'Discover amazing destinations and create unforgettable memories with our expert travel services.', default: 'Discover amazing destinations and create unforgettable memories with our expert travel services.' },
                    { key: 'cta_text', type: 'text', label: 'CTA Button Text', placeholder: 'Book Now', default: 'Book Now' },
                    { key: 'cta_url', type: 'text', label: 'CTA Button URL', placeholder: '/book', default: '/book' },
                    { key: 'bg_image', type: 'image', label: 'Hero Background Image', placeholder: 'Upload hero background image' }
                ]
            },
            'destinations': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title (HTML supported)', placeholder: 'Search by Destinations Around the World', default: 'Search by <span class="text-primary text-decoration-underline">Destinations</span> Around the World', supportsHtml: true },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'MilesTour Marketplace is a platform designed to connect fans with exclusive experiences related to a specific tour', default: 'MilesTour Marketplace is a platform designed to connect fans with exclusive experiences related to a specific tour' }
                ]
            },
            'deals_carousel': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Popular Destinations', default: 'Popular Destinations' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Explore the most popular travel destinations chosen by our travelers.', default: 'Explore the most popular travel destinations chosen by our travelers.' }
                ]
            },
            'trending': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title (HTML supported)', placeholder: 'Our Trending Places', default: 'Our <span class="text-primary text-decoration-underline">Trending</span> Places', supportsHtml: true },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Discover amazing deals and recommendations for Flights, Hotels, and Tours from our integrated APIs', default: 'Discover amazing deals and recommendations for Flights, Hotels, and Tours from our integrated APIs' }
                ]
            },
            'trending_hotels': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Trending Hotels', default: 'Trending Hotels' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Discover amazing hotel deals and recommendations from our integrated APIs', default: 'Discover amazing hotel deals and recommendations from our integrated APIs' }
                ]
            },
            'villas': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Handpicked Villas & Airbnbs', default: 'Handpicked Villas & Airbnbs' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Explore our curated selection of premium villas and Airbnb properties.', default: 'Explore our curated selection of premium villas and Airbnb properties.' }
                ]
            },
            'video': {
                fields: [
                    { key: 'title', type: 'text', label: 'Video Section Title', placeholder: 'Watch Our Story', default: 'Watch Our Story' },
                    { key: 'video_url', type: 'text', label: 'Video URL (YouTube/Vimeo)', placeholder: 'https://www.youtube.com/embed/...', default: '' },
                    { key: 'bg_image', type: 'image', label: 'Video Poster/Background Image', placeholder: 'Upload video background image' }
                ]
            },
            'partners': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Our Trusted Partners', default: 'Our Trusted Partners' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'We partner with the best airlines and travel providers.', default: 'We partner with the best airlines and travel providers.' }
                ]
            },
            'marketing_banner': {
                fields: [
                    { key: 'title', type: 'text', label: 'Banner Title', placeholder: 'Special Offer', default: 'Special Offer' },
                    { key: 'subtitle', type: 'text', label: 'Banner Subtitle', placeholder: 'Book now and save!', default: 'Book now and save!' },
                    { key: 'cta_text', type: 'text', label: 'CTA Button Text', placeholder: 'Learn More', default: 'Learn More' },
                    { key: 'cta_url', type: 'text', label: 'CTA Button URL', placeholder: '/offers', default: '/offers' },
                    { key: 'bg_image', type: 'image', label: 'Banner Background Image', placeholder: 'Upload banner background image' }
                ]
            },
            'newsletter': {
                fields: [
                    { key: 'title', type: 'text', label: 'Newsletter Title', placeholder: 'Subscribe to Our Newsletter', default: 'Subscribe to Our Newsletter' },
                    { key: 'description', type: 'textarea', label: 'Newsletter Description', placeholder: 'Get the latest travel deals and updates delivered to your inbox.', default: 'Get the latest travel deals and updates delivered to your inbox.' }
                ]
            },
            'faq': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title (HTML supported)', placeholder: 'Frequently Asked Questions', default: 'Frequently Asked <span class="text-primary text-decoration-underline">Questions</span>', supportsHtml: true },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Find answers to common questions about our services.', default: 'Find answers to common questions about our services.' }
                ]
            },
            
            // ====== ABOUT US PAGE SECTIONS ======
            'breadcrumb': {
                fields: [
                    { key: 'title', type: 'text', label: 'Page Title', placeholder: 'About Us', default: 'About Us' },
                    { key: 'bg_image', type: 'image', label: 'Breadcrumb Background Image', placeholder: 'Upload breadcrumb background image' }
                ]
            },
            'about_content': {
                fields: [
                    { key: 'title', type: 'text', label: 'About Us Title', placeholder: 'About MilesTour', default: 'About MilesTour' },
                    { key: 'description', type: 'textarea', label: 'About Us Description', placeholder: 'Explore Beyond the Horizon: Discover the World\'s Wonders', default: 'Explore Beyond the Horizon: Discover the World\'s Wonders' },
                    { key: 'image', type: 'image', label: 'About Section Image', placeholder: 'Upload about section image' }
                ]
            },
            'why_choose_us': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Why Choose Us', default: 'Why Choose Us' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'We provide the best travel experiences with unmatched service.', default: 'We provide the best travel experiences with unmatched service.' }
                ]
            },
            'team': {
                fields: [
                    { key: 'title', type: 'text', label: 'Team Section Title', placeholder: 'Meet Our Team', default: 'Meet Our Team' },
                    { key: 'description', type: 'textarea', label: 'Team Description', placeholder: 'Our dedicated team of travel experts is here to make your journey unforgettable.', default: 'Our dedicated team of travel experts is here to make your journey unforgettable.' }
                ]
            },
            'testimonials': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'What Our Users Say', default: 'What Our Users Say' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'MilesTour offers a variety of benefits for travelers.', default: 'MilesTour offers a variety of benefits for travelers.' },
                    { key: 'bg_image', type: 'image', label: 'Background Image', placeholder: 'Upload background image' }
                ]
            },
            
            // ====== CONTACT PAGE SECTIONS ======
            'contact_info': {
                fields: [
                    { key: 'title', type: 'text', label: 'Contact Information Title', placeholder: 'Get In Touch', default: 'Get In Touch' },
                    { key: 'description', type: 'textarea', label: 'Contact Information Description', placeholder: 'We\'re here to help you plan your perfect trip. Contact us today!', default: 'We\'re here to help you plan your perfect trip. Contact us today!' },
                    { key: 'address', type: 'textarea', label: 'Office Address', placeholder: '123 Travel Street, City, Country', default: '123 Travel Street, City, Country' },
                    { key: 'phone', type: 'text', label: 'Phone Number', placeholder: '+1 (555) 123-4567', default: '+1 (555) 123-4567' },
                    { key: 'email', type: 'text', label: 'Email Address', placeholder: 'info@milestour.com', default: 'info@milestour.com' },
                    { key: 'hours', type: 'textarea', label: 'Business Hours', placeholder: 'Monday - Friday: 9:00 AM - 6:00 PM', default: 'Monday - Friday: 9:00 AM - 6:00 PM' }
                ]
            },
            'contact_form': {
                fields: [
                    { key: 'title', type: 'text', label: 'Contact Form Title', placeholder: 'Send Us a Message', default: 'Send Us a Message' },
                    { key: 'description', type: 'textarea', label: 'Contact Form Description', placeholder: 'Fill out the form below and we\'ll get back to you as soon as possible.', default: 'Fill out the form below and we\'ll get back to you as soon as possible.' }
                ]
            },
            'map': {
                fields: [
                    { key: 'title', type: 'text', label: 'Location Map Title', placeholder: 'Find Us', default: 'Find Us' },
                    { key: 'description', type: 'textarea', label: 'Location Map Description', placeholder: 'Visit our office or find us on the map.', default: 'Visit our office or find us on the map.' },
                    { key: 'map_embed', type: 'textarea', label: 'Map Embed Code', placeholder: '<iframe>...</iframe>', default: '' }
                ]
            },
            
            // ====== LISTING PAGES (Destination, Tour, Hotel, Flight, Car, Cruise, Bus) ======
            'search': {
                fields: [
                    { key: 'title', type: 'text', label: 'Search Section Title', placeholder: 'Find Your Next Adventure', default: 'Find Your Next Adventure' },
                    { key: 'description', type: 'textarea', label: 'Search Section Description', placeholder: 'Use our advanced search to find exactly what you\'re looking for.', default: 'Use our advanced search to find exactly what you\'re looking for.' }
                ]
            },
            'listing': {
                fields: [
                    { key: 'title', type: 'text', label: 'Listing Title', placeholder: 'Browse Our Selection', default: 'Browse Our Selection' },
                    { key: 'description', type: 'textarea', label: 'Listing Description', placeholder: 'Explore our curated collection of travel options.', default: 'Explore our curated collection of travel options.' },
                    { key: 'items_per_page', type: 'text', label: 'Items Per Page', placeholder: '12', default: '12' }
                ]
            },
            
            // ====== MONTEGO VACATIONS PAGE SECTIONS ======
            'feature_pills': {
                fields: [
                    { key: 'pill1_text', type: 'text', label: 'First Pill Text', placeholder: 'Beach Resorts', default: 'Beach Resorts' },
                    { key: 'pill2_text', type: 'text', label: 'Second Pill Text', placeholder: 'All Inclusive', default: 'All Inclusive' },
                    { key: 'pill3_text', type: 'text', label: 'Third Pill Text', placeholder: 'Family Friendly', default: 'Family Friendly' }
                ]
            },
            'buses': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Featured Buses', default: 'Featured Buses' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Travel comfortably with our featured bus routes and operators.', default: 'Travel comfortably with our featured bus routes and operators.' }
                ]
            },
            'deals': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Popular Deals', default: 'Popular Deals' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Discover amazing travel deals and discounts.', default: 'Discover amazing travel deals and discounts.' }
                ]
            },
            'family': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Family Friendly Stays', default: 'Family Friendly Stays' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Perfect accommodations for the whole family.', default: 'Perfect accommodations for the whole family.' }
                ]
            },
            'all_inclusive': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'All-Inclusive Resorts', default: 'All-Inclusive Resorts' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Experience worry-free vacations with everything included.', default: 'Experience worry-free vacations with everything included.' }
                ]
            },
            'cta': {
                fields: [
                    { key: 'title', type: 'text', label: 'CTA Title', placeholder: 'Ready to Book Your Trip?', default: 'Ready to Book Your Trip?' },
                    { key: 'description', type: 'textarea', label: 'CTA Description', placeholder: 'Contact our travel experts today to start planning your dream vacation.', default: 'Contact our travel experts today to start planning your dream vacation.' },
                    { key: 'cta_text', type: 'text', label: 'Button Text', placeholder: 'Get Started', default: 'Get Started' },
                    { key: 'cta_url', type: 'text', label: 'Button URL', placeholder: '/contact', default: '/contact' },
                    { key: 'bg_image', type: 'image', label: 'CTA Background Image', placeholder: 'Upload CTA background image' }
                ]
            },
            
            // ====== FAQ PAGE SECTIONS ======
            'faq_content': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Frequently Asked Questions', default: 'Frequently Asked Questions' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Find answers to common questions about our services.', default: 'Find answers to common questions about our services.' }
                ]
            },
            
            // ====== BLOG PAGE SECTIONS ======
            'blog_listing': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Our Blog', default: 'Our Blog' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Read our latest travel articles, tips, and destination guides.', default: 'Read our latest travel articles, tips, and destination guides.' }
                ]
            },
            
            // ====== TEAM PAGE SECTIONS ======
            'team_members': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Our Team Members', default: 'Our Team Members' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Meet the dedicated professionals behind MilesTour.', default: 'Meet the dedicated professionals behind MilesTour.' }
                ]
            },
            
            // ====== GALLERY PAGE SECTIONS ======
            'gallery_content': {
                fields: [
                    { key: 'title', type: 'text', label: 'Section Title', placeholder: 'Photo Gallery', default: 'Photo Gallery' },
                    { key: 'description', type: 'textarea', label: 'Section Description', placeholder: 'Browse stunning photos from our travelers\' adventures.', default: 'Browse stunning photos from our travelers\' adventures.' }
                ]
            },
            
            // ====== PRIVACY & TERMS PAGES ======
            'content': {
                fields: [
                    { key: 'title', type: 'text', label: 'Page Title', placeholder: 'Page Title', default: 'Page Title' },
                    { key: 'content', type: 'textarea', label: 'Page Content', placeholder: 'Enter the page content here...', default: '' },
                    { key: 'last_updated', type: 'text', label: 'Last Updated Date', placeholder: 'January 1, 2025', default: '' }
                ]
            }
        };

        return configs[section] || { fields: [] };
    }

    // Update preview
    function updatePreview(page, section, settings) {
        const config = getSectionConfig(section);
        let previewHtml = '<div class="row">';
        
        config.fields.forEach(field => {
            if (field.type === 'text' || field.type === 'textarea') {
                const value = settings[field.key] || field.default || '';
                previewHtml += '<div class="col-md-6 mb-3">' +
                    '<strong>' + field.label + ':</strong>' +
                    '<p class="ms-2">' + (value || '<span class="text-muted">Not set</span>') + '</p>' +
                    '</div>';
            } else if (field.type === 'image') {
                const value = settings[field.key] || '';
                const imageHtml = value ? 
                    '<img src="' + sectionSettingsAsset + '/' + value + '" alt="Preview" style="max-height: 100px; margin-left: 10px;">' : 
                    '<span class="text-muted ms-2">No image</span>';
                previewHtml += '<div class="col-md-6 mb-3"><strong>' + field.label + ':</strong>' + imageHtml + '</div>';
            }
        });

        previewHtml += '</div>';
        previewContent.innerHTML = previewHtml;
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(updateRoute, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Server response:', text);
                    throw new Error('Server returned ' + response.status);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showToast('Settings updated successfully!', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message || 'Error updating settings.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error updating settings. Check console for details.', 'error');
        });
    });

    // Reset to defaults
    resetBtn.addEventListener('click', function() {
        if (confirm('Are you sure you want to reset these settings to defaults?')) {
            fetch(resetRoute, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    page: document.getElementById('form-page').value,
                    section: document.getElementById('form-section').value
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        console.error('Server response:', text);
                        throw new Error('Server returned ' + response.status);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast('Settings reset to defaults successfully!', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || 'Error resetting settings.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error resetting settings. Check console for details.', 'error');
            });
        }
    });
});
</script>
@endpush