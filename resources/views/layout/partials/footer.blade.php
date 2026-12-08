@if (!Route::is(['index-2', 'index-3', 'index-4', 'index-5', 'index-6', 'index-7', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon']))
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-top">
                <div class="row row-cols-lg-5 row-cols-md-3 row-cols-sm-2 row-cols-1">
                    <div class="col">
                        <div class="footer-widget">
                            <h5>{{ \App\Models\Setting::getValue('footer_col1_title', 'Quick Links') }}</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="{{ route('index') }}">{{ __('messages.home') }}</a>
                                </li>
                                <li>
                                    <a href="{{ url('about-us') }}">{{ __('messages.about_us') }}</a>
                                </li>
                                <li>
                                    <a href="{{ url('contact-us') }}">{{ __('messages.contact_us') }}</a>
                                </li>
                                <li>
                                    <a href="{{ url('faq') }}">{{ __('messages.faq') }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col">
                        <div class="footer-widget">
                            <h5>{{ \App\Models\Setting::getValue('footer_col2_title', 'Travel Services') }}</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="{{ route('flight-grid') }}">{{ __('messages.flights') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('hotel-grid') }}">{{ __('messages.hotels') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('tour-grid') }}">{{ __('messages.tours') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('stays.index') }}">Stays & Villas</a>
                                </li>
                                <li>
                                    <a href="{{ route('car-grid') }}">{{ __('messages.cars') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('cruise-grid') }}">{{ __('messages.cruises') }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col">
                        <div class="footer-widget">
                            <h5>{{ \App\Models\Setting::getValue('footer_col3_title', 'Top Destinations') }}</h5>
                            <ul class="footer-menu">
                                @php
                                    $topDestinations = \App\Models\Setting::getValue('footer_destinations', 'Nairobi,Mombasa,Dubai,Paris,London,New York');
                                    $destinations = is_array($topDestinations) ? $topDestinations : explode(',', $topDestinations);
                                @endphp
                                @foreach(array_slice($destinations, 0, 6) as $destination)
                                <li>
                                    <a href="{{ route('hotel-grid') }}?destination={{ urlencode(trim($destination)) }}">{{ trim($destination) }}</a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col">
                        <div class="footer-widget">
                            <h5>{{ \App\Models\Setting::getValue('footer_col4_title', 'Support') }}</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="{{ url('contact-us') }}">{{ __('messages.contact_us') }}</a>
                                </li>
                                <li>
                                    <a href="{{ url('faq') }}">Help Center</a>
                                </li>
                                <li>
                                    <a href="{{ url('privacy-policy') }}">Privacy Policy</a>
                                </li>
                                <li>
                                    <a href="{{ url('terms-conditions') }}">Terms & Conditions</a>
                                </li>
                                @auth
                                <li>
                                    <a href="{{ url('chat') }}">Live Chat</a>
                                </li>
                                @endauth
                                <li>
                                    <a href="{{ url('become-an-expert') }}">Become a Partner</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col">
                        <div class="footer-widget">
                            <h5>{{ \App\Models\Setting::getValue('footer_col5_title', 'My Account') }}</h5>
                            <ul class="footer-menu">
                                @auth
                                <li>
                                    <a href="{{ url('my-profile') }}">My Profile</a>
                                </li>
                                <li>
                                    <a href="{{ url('customer-flight-booking') }}">My Bookings</a>
                                </li>
                                <li>
                                    <a href="{{ url('wishlist') }}">Wishlist</a>
                                </li>
                                <li>
                                    <a href="{{ url('wallet') }}">Wallet</a>
                                </li>
                                <li>
                                    <a href="{{ url('notification') }}">Notifications</a>
                                </li>
                                <li>
                                    <a href="{{ url('profile-settings') }}">Settings</a>
                                </li>
                                @else
                                <li>
                                    <a href="{{ route('login') }}">Sign In</a>
                                </li>
                                <li>
                                    <a href="{{ route('register') }}">Create Account</a>
                                </li>
                                <li>
                                    <a href="{{ url('become-an-expert') }}">Become an Agent</a>
                                </li>
                                <li>
                                    <a href="{{ url('faq') }}">Help & Support</a>
                                </li>
                                <li>
                                    <a href="{{ url('montego-vacations') }}">Montego Vacations</a>
                                </li>
                                <li>
                                    <a href="{{ url('testimonial') }}">Testimonials</a>
                                </li>
                                @endauth
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="footer-wrap bg-white">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-xl-3 col-xxl-3">
                            <div class="mb-3 text-center text-xl-start">
                                <a href="{{url('index')}}" class="d-block footer-logo-light">
                                    <img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg'))}}" alt="logo">
                                </a>
                                <a href="{{url('index')}}" class="footer-logo-dark">
                                    <img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg'))}}" alt="logo">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-xl-4 col-xxl-4">
                            <div class="d-flex align-items-center justify-content-center flex-wrap">
                                <h6 class="fs-14 fw-medium me-2 mb-2">Available on : </h6>
                                <a href="#" class="d-block mb-3 me-2">
                                    <img src="{{URL::asset('build/img/icons/googleplay.svg')}}" alt="logo">
                                </a>
                                <a href="#" class="d-block mb-3">
                                    <img src="{{URL::asset('build/img/icons/appstore.svg')}}" alt="logo">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-12 col-xl-5 col-xxl-5">
                            <div class="d-sm-flex align-items-center justify-content-center justify-content-xl-end">
                                <div class="d-flex align-items-center justify-content-center justify-content-sm-start me-0 pe-0 me-sm-3 pe-sm-3 border-end mb-3">
                                    <span class="avatar avatar-lg bg-primary rounded-circle flex-shrink-0">
										<i class="ti ti-headphones-filled fs-24"></i>
									</span>
                                    <div class="ms-2">
                                        <p class="mb-1">Customer Support</p>
                                        <a href="tel:{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}" class="fw-medium text-dark">{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</a>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-center justify-content-sm-start mb-3">
                                    <span class="avatar avatar-lg bg-secondary rounded-circle flex-shrink-0">
										<i class="ti ti-message fs-24 text-gray-9"></i>
									</span>
                                    <div class="ms-2">
                                        <p class="mb-1">Drop Us an Email</p>
                                        <a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}" class="fw-medium text-dark">{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-img">
                    <img src="{{ \App\Models\Setting::getValue('footer_image') ? asset('storage/' . \App\Models\Setting::getValue('footer_image')) : URL::asset('build/img/bg/footer.svg') }}" class="img-fluid" alt="img">
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <p class="fs-14">{!! \App\Models\Setting::getValue('copyright_text', 'Copyright &copy; ' . date('Y') . ' ' . config('app.name', 'Milestour') . '. All Rights Reserved.') !!}</p>
                            <div class="d-flex align-items-center">
                                @php
                                    $socialLinks = [
                                        'facebook' => \App\Models\Setting::getValue('social_facebook', ''),
                                        'twitter' => \App\Models\Setting::getValue('social_twitter', ''),
                                        'instagram' => \App\Models\Setting::getValue('social_instagram', ''),
                                        'linkedin' => \App\Models\Setting::getValue('social_linkedin', ''),
                                        'youtube' => \App\Models\Setting::getValue('social_youtube', ''),
                                        'tiktok' => \App\Models\Setting::getValue('social_tiktok', ''),
                                    ];
                                @endphp
                                <ul class="social-icon">
                                    @if(!empty($socialLinks['facebook']))
                                    <li>
                                        <a href="{{ $socialLinks['facebook'] }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook"></i></a>
                                    </li>
                                    @endif
                                    @if(!empty($socialLinks['twitter']))
                                    <li>
                                        <a href="{{ $socialLinks['twitter'] }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-x-twitter"></i></a>
                                    </li>
                                    @endif
                                    @if(!empty($socialLinks['instagram']))
                                    <li>
                                        <a href="{{ $socialLinks['instagram'] }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
                                    </li>
                                    @endif
                                    @if(!empty($socialLinks['linkedin']))
                                    <li>
                                        <a href="{{ $socialLinks['linkedin'] }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin"></i></a>
                                    </li>
                                    @endif
                                    @if(!empty($socialLinks['youtube']))
                                    <li>
                                        <a href="{{ $socialLinks['youtube'] }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-youtube"></i></a>
                                    </li>
                                    @endif
                                    @if(!empty($socialLinks['tiktok']))
                                    <li>
                                        <a href="{{ $socialLinks['tiktok'] }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-tiktok"></i></a>
                                    </li>
                                    @endif
                                    @if(empty($socialLinks['facebook']) && empty($socialLinks['twitter']) && empty($socialLinks['instagram']) && empty($socialLinks['linkedin']))
                                    {{-- Show placeholder icons if no social links configured --}}
                                    <li><a href="{{ url('contact-us') }}"><i class="fa-brands fa-facebook"></i></a></li>
                                    <li><a href="{{ url('contact-us') }}"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="{{ url('contact-us') }}"><i class="fa-brands fa-instagram"></i></a></li>
                                    @endif
                                </ul>
                            </div>
                            <ul class="card-links">
                                <li>
                                    <a href="javascript:void(0);" title="Visa">
                                        <img src="{{URL::asset('build/img/icons/card-01.svg')}}" alt="Visa">
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" title="Mastercard">
                                        <img src="{{URL::asset('build/img/icons/card-02.svg')}}" alt="Mastercard">
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" title="American Express">
                                        <img src="{{URL::asset('build/img/icons/card-03.svg')}}" alt="American Express">
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" title="PayPal">
                                        <img src="{{URL::asset('build/img/icons/card-04.svg')}}" alt="PayPal">
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" title="Stripe">
                                        <img src="{{URL::asset('build/img/icons/card-05.svg')}}" alt="Stripe">
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" title="Discover">
                                        <img src="{{URL::asset('build/img/icons/card-06.svg')}}" alt="Discover">
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Footer Bottom -->

    </footer>
    <!-- /Footer -->
@endif

@if (Route::is(['index-2']))
    <!-- Footer -->
    <footer class="footer-two">
        <div class="container">
            <div class="footer-top">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="footer-widget">
                            <span class="d-block mb-2 footer-logo-light"><img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg'))}}" alt="Img"></span>
                            <span class="mb-2 footer-logo-dark"><img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg'))}}" alt="Img"></span>
                            <p class="mb-3">The experience of booking your flight tickets, hotel stay</p>
                            <span class="d-block mb-2">Available on</span>
                            <div class="d-flex align-items-center row-gap-2 flex-wrap">
                                <a href="#" class="d-block me-2">
                                    <img src="{{URL::asset('build/img/icons/googleplay.svg')}}" alt="logo">
                                </a>
                                <a href="#" class="d-block">
                                    <img src="{{URL::asset('build/img/icons/appstore.svg')}}" alt="logo">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="row">
                            <div class="col-lg-3 col-sm-6">
                                <div class="footer-widget">
                                    <h5>Company</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('about-us')}}">{{ __('messages.about_us') }}</a>
                                        </li>
                                        <li>
                                            <a href="#">Careers</a>
                                        </li>
                                        <li>
                                            <a href="#">Affiliate Program</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="footer-widget">
                                    <h5>Destinations</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="#">Hawai</a>
                                        </li>
                                        <li>
                                            <a href="#">Istanbul</a>
                                        </li>
                                        <li>
                                            <a href="#">San Diego</a>
                                        </li>
                                        <li>
                                            <a href="#">Belgium</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="footer-widget">
                                    <h5>Support</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('contact-us')}}">{{ __('messages.contact_us') }}</a>
                                        </li>
                                        <li>
                                            <a href="#">Legal Notice</a>
                                        </li>
                                        <li>
                                            <a href="{{url('privacy-policy')}}">Privacy Policy</a>
                                        </li>
                                        <li>
                                            <a href="{{url('terms-conditions')}}">Terms and Conditions</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="footer-widget">
                                    <h5>Services</h5>
                                    <div class="customer-info">
                                        <div class="customer-info-icon">
                                            <span><i class="isax isax-headphone5"></i></span>
                                        </div>
                                        <div class="customer-info-content">
                                            <span>Customer Support</span>
                                            <h6><a href="tel:{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}" class="text-dark">{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</a></h6>
                                        </div>
                                    </div>
                                    <div class="customer-info">
                                        <div class="customer-info-icon">
                                            <span><i class="isax isax-sms5"></i></span>
                                        </div>
                                        <div class="customer-info-content">
                                            <span>Drop Us an Email</span>
                                            <h6><a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}" class="text-dark">{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</a></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <p class="fs-14">Copyright &copy; 2025. All Rights Reserved, <a href="#" class="text-primary fw-medium">Miles Montego</a></p>
                            <div class="d-flex align-items-center">
                                <ul class="social-icon social-icon-two">
                                    <li>
                                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Footer Bottom -->

    </footer>
    <!-- /Footer -->
@endif

@if (Route::is(['index-3']))
    <!-- Footer -->
    <footer class="footer-three">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5">
                        <div class="footer-widget">
                            <div class="footer-about">
                                <div class="mb-4">
                                    <a href="{{url('index')}}" class="d-inline-block mb-1">
                                        <img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg'))}}" alt="logo">
                                    </a>
                                    <p>Our mission is to offer you a seamless and enjoyable car rental experience. Whether you’re planning a road trip</p>
                                </div>
                                <h5 class="mb-1">Subscribe to Our Newsletter</h5>
                                <p class="mb-3">Just sign up and we'll send you a notification by email.</p>
                                <div class="footer-input">
                                    <div class="input-group align-items-center justify-content-center">
                                        <span class="input-group-text px-1"><i class="isax isax-message-favorite5"></i></span>
                                        <input type="email" class="form-control" placeholder="Enter Email Address">
                                        <button type="submit" class="btn btn-primary btn-md">Subscribe</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="row row-cols-md-3 row-cols-sm-2 row-cols-1">
                            <div class="col">
                                <div class="footer-widget">
                                    <h5>Pages</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('team')}}">Our Team</a>
                                        </li>
                                        <li>
                                            <a href="{{url('montego-vacations')}}">Montego Vacations</a>
                                        </li>
                                        <li>
                                            <a href="{{url('profile-settings')}}">Settings</a>
                                        </li>
                                        <li>
                                            <a href="{{url('my-profile')}}">Profile</a>
                                        </li>
                                        <li>
                                            <a href="{{url('agent-listings')}}">Listings</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col">
                                <div class="footer-widget">
                                    <h5>Company</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('about-us')}}">{{ __('messages.about_us') }}</a>
                                        </li>
                                        <li>
                                            <a href="#">Careers</a>
                                        </li>
                                        <li>
                                            <a href="#">Affiliate Program</a>
                                        </li>
                                        <li>
                                            <a href="{{url('add-flight')}}">Add Your Listing</a>
                                        </li>
                                        <li>
                                            <a href="#">Our Partners</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col">
                                <div class="footer-widget">
                                    <h5>Destinations</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="#">Hawai</a>
                                        </li>
                                        <li>
                                            <a href="#">Istanbul</a>
                                        </li>
                                        <li>
                                            <a href="#">San Diego</a>
                                        </li>
                                        <li>
                                            <a href="#">Belgium</a>
                                        </li>
                                        <li>
                                            <a href="#">Newyork</a>
                                        </li>
                                        <li>
                                            <a href="#">Los Angeles</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-contact">
                    <div class="row align-items-center">
                        <div class="col-xl-5">
                            <ul class="social-icon">
                                <li>
                                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-xl-7">
                            <div class="row row-cols-md-3 row-cols-sm-2 row-cols-1 g-4">
                                <div class="col">
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-lg bg-primary rounded-circle flex-shrink-0">
											<i class="ti ti-headphones-filled fs-24"></i>
										</span>
                                        <div class="ms-2">
                                            <p class="fs-14 mb-1">Customer Support</p>
                                            <h6 class="fw-medium text-light">
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::getValue('header_phone', '+254 7927 24009')) }}" class="text-light text-decoration-none hover-primary">
                                                    {{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-lg bg-secondary rounded-circle flex-shrink-0">
											<i class="ti ti-message-2 fs-24"></i>
										</span>
                                        <div class="ms-2">
                                            <p class="fs-14 mb-1">Drop Us an Email</p>
                                            <h6 class="fw-medium text-light">
                                                <a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}" class="text-light text-decoration-none hover-primary">
                                                    {{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-lg bg-teal rounded-circle flex-shrink-0">
											<i class="ti ti-message-2 fs-24"></i>
										</span>
                                        <div class="ms-2">
                                            <p class="fs-14 mb-1">Toll Free</p>
                                            <h6 class="fw-medium text-light">{{ \App\Models\Setting::getValue('header_phone', '+1 56569 54698') }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <p>Copyright &copy; 2025. All Rights Reserved, <a href="#" class="text-primary fw-medium">Miles Montego</a></p>
                    </div>
                    <div class="col-lg-7">
                        <ul class="policy-links justify-content-xl-end">
                            <li class="me-4">
                                <a href="#">Legal Notice</a>
                            </li>
                            <li class="me-4">
                                <a href="{{url('privacy-policy')}}">Privacy Policy</a>
                            </li>
                            <li class="me-4">
                                <a href="{{url('terms-conditions')}}">Terms and Conditions</a>
                            </li>
                            <li class="me-4">
                                <a href="#">Refund Policy</a>
                            </li>
                            <li>
                                <a href="{{url('chat')}}">Chat Support</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Footer Bottom -->

    </footer>
    <!-- /Footer -->
@endif

@if (Route::is(['index-4']))
    <!-- Footer -->
    <footer class="footer-four">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7">
                        <div class="row row-cols-md-4 row-cols-sm-2 row-cols-1">
                            <div class="col">
                                <div class="footer-widget">
                                    <h5>Pages</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('team')}}">Our Team</a>
                                        </li>
                                        <li>
                                            <a href="{{url('montego-vacations')}}">Montego Vacations</a>
                                        </li>
                                        <li>
                                            <a href="{{url('profile-settings')}}">Settings</a>
                                        </li>
                                        <li>
                                            <a href="{{url('my-profile')}}">Profile</a>
                                        </li>
                                        <li>
                                            <a href="{{url('agent-listings')}}">Listings</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col">
                                <div class="footer-widget">
                                    <h5>Company</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('about-us')}}">{{ __('messages.about_us') }}</a>
                                        </li>
                                        <li>
                                            <a href="#">Careers</a>
                                        </li>
                                        <li>
                                            <a href="#">Affiliate Program</a>
                                        </li>
                                        <li>
                                            <a href="{{url('add-flight')}}">Add Your Listing</a>
                                        </li>
                                        <li>
                                            <a href="#">Our Partners</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col">
                                <div class="footer-widget">
                                    <h5>Destinations</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="#">Hawai</a>
                                        </li>
                                        <li>
                                            <a href="#">Istanbul</a>
                                        </li>
                                        <li>
                                            <a href="#">San Diego</a>
                                        </li>
                                        <li>
                                            <a href="#">Belgium</a>
                                        </li>
                                        <li>
                                            <a href="#">Newyork</a>
                                        </li>
                                        <li>
                                            <a href="#">Los Angeles</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col">
                                <div class="footer-widget">
                                    <h5>Quick Links</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('contact-us')}}">{{ __('messages.contact_us') }}</a>
                                        </li>
                                        <li>
                                            <a href="#">Legal Notice</a>
                                        </li>
                                        <li>
                                            <a href="{{url('privacy-policy')}}">Privacy Policy</a>
                                        </li>
                                        <li>
                                            <a href="{{url('terms-conditions')}}">Terms and Conditions</a>
                                        </li>
                                        <li>
                                            <a href="{{url('chat')}}">Chat Support</a>
                                        </li>
                                        <li>
                                            <a href="#">Refund Policy</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="footer-widget">
                            <div class="mb-4">
                                <h5 class="mb-1">Subscribe to Our Newsletter</h5>
                                <p class="mb-3">Just sign up and we'll send you a notification by email.</p>
                                <div class="footer-input">
                                    <div class="input-group align-items-center justify-content-center">
                                        <span class="input-group-text px-1"><i class="isax isax-message-favorite5"></i></span>
                                        <input type="email" class="form-control" placeholder="Enter Email Address">
                                        <button type="submit" class="btn btn-primary btn-md">Subscribe</button>
                                    </div>
                                </div>
                            </div>
                            <h5 class="mb-0">Contact Info</h5>
                            <div class="d-sm-flex align-items-center justify-content-center justify-content-between">
                                <div class="d-flex align-items-center justify-content-center justify-content-sm-start me-3 mt-2">
                                    <span class="avatar avatar-lg bg-light rounded-circle flex-shrink-0">
										<i class="ti ti-headphones-filled fs-24 text-gray-9"></i>
									</span>
                                    <div class="ms-2">
                                        <p class="fs-14 mb-1">Customer Support</p>
                                        <h6 class="fw-medium"><a href="tel:{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}" class="text-dark">{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</a></h6>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-center justify-content-sm-start mt-2">
                                    <span class="avatar avatar-lg bg-light rounded-circle flex-shrink-0">
										<i class="ti ti-message-2 fs-24 text-gray-9"></i>
									</span>
                                    <div class="ms-2">
                                        <p class="fs-14 mb-1">Drop Us an Email</p>
                                        <h6 class="fw-medium text-dark"><a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}" class="text-dark">{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</a></h6>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-center justify-content-sm-start mt-2">
                                    <span class="avatar avatar-lg bg-light rounded-circle flex-shrink-0">
										<i class="ti ti-message-2 fs-24 text-gray-9"></i>
									</span>
                                    <div class="ms-2">
                                        <p class="fs-14 mb-1">Drop Us an Email</p>
                                        <h6 class="fw-medium text-dark">{{ \App\Models\Setting::getValue('contact_email', 'info@example.com') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <p>Copyright &copy; 2025. All Rights Reserved, <a href="#" class="text-primary fw-medium">Miles Montego</a></p>
                            <div class="d-flex align-items-center">
                                <ul class="social-icon">
                                    <li>
                                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <ul class="policy-links">
                                <li>
                                    <a href="#">Legal Notice</a>
                                </li>
                                <li>
                                    <a href="#">Refund Policy</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Footer Bottom -->

    </footer>
    <!-- /Footer -->
@endif

@if (Route::is(['index-5']))
    <!-- Footer -->
    <footer class="footer-five">
        <div class="container">
            <div class="footer-top">
                <div class="row row-cols-lg-5 row-cols-md-3 row-cols-sm-2 row-cols-1">
                    <div class="col-lg-5">
                        <div class="footer-about">
                            <span class="d-block mb-2 footer-logo-light"><img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg'))}}" alt="Img"></span>
                            <span class="mb-2 footer-logo-dark"><img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg'))}}" alt="Img"></span>
                            <p>At Deams Tour, we are committed to delivering a seamless and unforgettable cruise experience. </p>
                            <h5>Subscribe to Our Newsletter</h5>
                            <p>Just sign up and we'll send you a notification by email.</p>
                            <div class="footer-input">
                                <div class="input-group align-items-center justify-content-center">
                                    <span class="input-group-text px-1"><i class="isax isax-message-favorite5"></i></span>
                                    <input type="email" class="form-control" placeholder="Enter Email Address">
                                    <button type="submit" class="btn btn-primary">Subscribe</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="footer-widget">
                            <h5>Pages</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="{{url('team')}}">Our Team</a>
                                </li>
                                <li>
                                    <a href="{{url('montego-vacations')}}">Montego Vacations</a>
                                </li>
                                <li>
                                    <a href="{{url('profile-settings')}}">Settings</a>
                                </li>
                                <li>
                                    <a href="{{url('my-profile')}}">Profile</a>
                                </li>
                                <li>
                                    <a href="{{url('agent-listings')}}">Listings</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="footer-widget">
                            <h5>Company</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="{{url('about-us')}}">{{ __('messages.about_us') }}</a>
                                </li>
                                <li>
                                    <a href="#">Careers</a>
                                </li>
                                <li>
                                    <a href="#">Affiliate Program</a>
                                </li>
                                <li>
                                    <a href="{{url('add-flight')}}">Add Your Listing</a>
                                </li>
                                <li>
                                    <a href="#">Our Partners</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="footer-widget">
                            <h5>Contact Info</h5>
                            <div class="customer-info">
                                <div class="customer-info-icon">
                                    <span><i class="isax isax-headphone5"></i></span>
                                </div>
                                <div class="customer-info-content">
                                    <span>Customer Support</span>
                                    <h6><a href="tel:{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}" class="text-dark">{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</a></h6>
                                </div>
                            </div>
                            <div class="customer-info">
                                <div class="customer-info-icon">
                                    <span><i class="isax isax-sms5"></i></span>
                                </div>
                                <div class="customer-info-content">
                                    <span>Drop Us an Email</span>
                                    <h6><a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}" class="text-dark">{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</a></h6>
                                </div>
                            </div>
                            <div class="customer-info">
                                <div class="customer-info-icon">
                                    <span><i class="isax isax-call5"></i></span>
                                </div>
                                <div class="customer-info-content">
                                    <span>Toll Free</span>
                                    <h6>{{ \App\Models\Setting::getValue('header_phone', '+1 56569 54698') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <p class="fs-14">Copyright &copy; 2025. All Rights Reserved, <a href="#" class="text-primary fw-medium">Miles Montego</a></p>
                            <div class="d-flex align-items-center">
                                <ul class="social-icon">
                                    <li>
                                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Footer Bottom -->

    </footer>
    <!-- /Footer -->
@endif

@if (Route::is(['index-6']))
    <!-- Footer -->
    <footer class="footer-three footer-six">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="footer-widget">
                            <div class="footer-about">
                                <div class="mb-4">
                                    <a href="{{url('index')}}" class="d-inline-block mb-1">
                                        <img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg'))}}" alt="logo">
                                    </a>
                                    <p>Our mission is to offer you a seamless and enjoyable car rental experience. Whether you’re planning a road trip</p>
                                </div>
                            </div>
                            <ul class="social-icon">
                                <li>
                                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div>
                            <h5 class="mb-2 text-white">Subscribe to Keep Updated</h5>
                            <div class="footer-input">
                                <div class="input-group align-items-center justify-content-center">
                                    <span class="input-group-text px-1"><i class="isax isax-message-favorite5"></i></span>
                                    <input type="email" class="form-control" placeholder="Enter Email Address">
                                    <button type="submit" class="btn btn-primary btn-md">Subscribe</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h5>Pages</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="{{url('team')}}">Our Team</a>
                                </li>
                                <li>
                                    <a href="{{url('montego-vacations')}}">Montego Vacations</a>
                                </li>
                                <li>
                                    <a href="{{url('profile-settings')}}">Settings</a>
                                </li>
                                <li>
                                    <a href="{{url('my-profile')}}">Profile</a>
                                </li>
                                <li>
                                    <a href="{{url('agent-listings')}}">Listings</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h5>Company</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="{{url('about-us')}}">{{ __('messages.about_us') }}</a>
                                </li>
                                <li>
                                    <a href="#">Careers</a>
                                </li>
                                <li>
                                    <a href="#">Affiliate Program</a>
                                </li>
                                <li>
                                    <a href="{{url('add-tour')}}">Add Your Listing</a>
                                </li>
                                <li>
                                    <a href="#">Our Partners</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h5>Destinations</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="#">Hawai</a>
                                </li>
                                <li>
                                    <a href="#">Istanbul</a>
                                </li>
                                <li>
                                    <a href="#">San Diego</a>
                                </li>
                                <li>
                                    <a href="#">Belgium</a>
                                </li>
                                <li>
                                    <a href="#">Newyork</a>
                                </li>
                                <li>
                                    <a href="#">Los Angeles</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h5>Quick Links</h5>
                            <ul class="footer-menu">
                                <li>
                                    <a href="#">Legal Notice</a>
                                </li>
                                <li>
                                    <a href="{{url('privacy-policy')}}">Privacy Policy</a>
                                </li>
                                <li>
                                    <a href="{{url('terms-conditions')}}">Terms and Conditions</a>
                                </li>
                                <li>
                                    <a href="#">Refund Policy</a>
                                </li>
                                <li>
                                    <a href="{{url('chat')}}">Chat Support</a>
                                </li>
                                <li>
                                    <a href="#">Tickets</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 mx-auto">
                        <p class="text-center">Copyright &copy; 2025. All Rights Reserved, <a href="#" class="text-primary fw-medium">Miles Montego</a></p>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Footer Bottom -->

    </footer>
    <!-- /Footer -->
@endif

@if (Route::is(['index-7']))
    <!-- Footer -->
    <footer class="footer-three footer-seven">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-6">
                        <div class="footer-widget">
                            <div class="footer-about">
                                <div class="mb-4">
                                    <a href="{{url('index')}}" class="d-inline-block mb-3">
                                        <img src="{{URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg'))}}" alt="logo">
                                    </a>
                                    <p>Our mission is to offer you a seamless and enjoyable car rental experience. Whether you’re planning a road trip</p>
                                    <ul class="social-icon mt-3">
                                        <li>
                                            <a href="#"><i class="fa-brands fa-facebook"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="row row-cols-md-2 row-cols-sm-2 row-cols-1 row-gap-3">
                            <div class="col">
                                <div class="footer-widget mb-0">
                                    <h5>Company</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="{{url('about-us')}}">{{ __('messages.about_us') }}</a>
                                        </li>
                                        <li>
                                            <a href="#">Careers</a>
                                        </li>
                                        <li>
                                            <a href="#">Affiliate Program</a>
                                        </li>
                                        <li>
                                            <a href="{{url('add-flight')}}">Add Your Listing</a>
                                        </li>
                                        <li>
                                            <a href="#">Our Partners</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col">
                                <div class="footer-widget mb-0">
                                    <h5>Destinations</h5>
                                    <ul class="footer-menu">
                                        <li>
                                            <a href="#">Hawai</a>
                                        </li>
                                        <li>
                                            <a href="#">Istanbul</a>
                                        </li>
                                        <li>
                                            <a href="#">San Diego</a>
                                        </li>
                                        <li>
                                            <a href="#">Belgium</a>
                                        </li>
                                        <li>
                                            <a href="#">Newyork</a>
                                        </li>
                                        <li>
                                            <a href="#">Los Angeles</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-7 ">
                        <p class="text-lg-start text-center">Copyright &copy; 2025. All Rights Reserved, <a href="#" class="text-white fw-medium">Miles Montego</a></p>
                    </div>
                    <div class="col-md-5">
                        <ul class="policy-links justify-content-xl-end gap-2">
                            <li>
                                <a href="{{url('privacy-policy')}}">Privacy Policy</a>
                            </li>
                            <li>
                                <a href="{{url('terms-conditions')}}">Terms and Conditions</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Footer Bottom -->

    </footer>
    <!-- /Footer -->
@endif

