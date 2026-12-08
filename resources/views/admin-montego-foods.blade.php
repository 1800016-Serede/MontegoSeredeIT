<?php $page="admin-montego-foods";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">

                    <!-- Header -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span style="font-size:28px">🍽️</span>
                                    <h4 class="mb-0">Montego Foods</h4>
                                </div>
                                <button class="btn btn-sm btn-primary" onclick="showAddMeal()">
                                    <i class="isax isax-add me-2"></i>Add Meal
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Stats bar -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-success mb-2">
                                        <i class="isax isax-box-2 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Total Meals</p>
                                    <h5 class="mb-0" id="statMeals">-</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-info mb-2">
                                        <i class="isax isax-tick-square5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Available</p>
                                    <h5 class="mb-0" id="statAvailable">-</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-orange mb-2">
                                        <i class="isax isax-bag-tick5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Orders Today</p>
                                    <h5 class="mb-0" id="statOrders">-</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-warning mb-2">
                                        <i class="isax isax-star5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Featured</p>
                                    <h5 class="mb-0" id="statFeatured">-</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Meals management -->
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">
                                <i class="isax isax-box me-2"></i>Meals Management
                            </h5>
                            <button class="btn btn-sm btn-outline-primary" onclick="refreshMeals()">
                                <i class="isax isax-refresh me-1"></i>Refresh
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price (KSh)</th>
                                            <th>Status</th>
                                            <th>Featured</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="mealsBody">
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <div class="spinner-border spinner-border-sm" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                                Loading meals...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="prevMealsBtn" onclick="window.prevMealsPage()" disabled>Previous</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="nextMealsBtn" onclick="window.nextMealsPage()">Next</button>
                            </div>
                            <div class="input-group input-group-sm" style="width: 220px;">
                                <input type="number" min="1" id="mealsJumpInput" class="form-control" value="1" placeholder="Page" />
                                <button type="button" class="btn btn-outline-secondary" onclick="window.jumpMealsPage()">Go</button>
                            </div>
                            <small class="text-muted" id="mealsPageInfo">Page 1 of 1</small>
                        </div>
                    </div>

                    <!-- App Notifications -->
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">
                                <i class="isax isax-notification me-2"></i>App Notifications
                            </h5>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="window.retryNotifications()">
                                    <i class="isax isax-refresh me-1"></i>Refresh
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="showAddNotification()">
                                    <i class="isax isax-add me-2"></i>Push Notification
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                            <th>Sent</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="notificationsTableBody">
                                        <tr><td colspan="5" class="text-center py-4 text-muted">Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Restaurant Config -->
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">
                                <i class="isax isax-location me-2"></i>Restaurant Config
                            </h5>
                            <button class="btn btn-sm btn-primary" onclick="window.saveRestaurantConfig()">
                                <i class="isax isax-tick me-1"></i>Save
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Restaurant Name</label>
                                    <input type="text" class="form-control" id="rName" placeholder="Montego Foods">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pickup Address</label>
                                    <input type="text" class="form-control" id="rAddress" placeholder="e.g., 45 Market Street, Mombasa">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Latitude <small class="text-muted">restaurant location</small></label>
                                    <input type="number" class="form-control" id="rLat" placeholder="-4.0435" step="0.000001">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Longitude <small class="text-muted">restaurant location</small></label>
                                    <input type="number" class="form-control" id="rLng" placeholder="39.6682" step="0.000001">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Google Places API Key <small class="text-muted">for geocoding</small></label>
                                    <input type="text" class="form-control font-monospace" id="rGoogleKey" placeholder="AIza...">
                                    <small class="text-muted">Used to convert customer addresses to lat/lng for delivery fee calculation.</small>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted">
                                        💡 To get your restaurant coordinates: open <a href="https://maps.google.com" target="_blank">Google Maps</a>, right-click your restaurant location, and copy the coordinates.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rider Earnings Config -->
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">
                                <i class="isax isax-setting me-2"></i>Rider Earnings Config
                            </h5>
                            <button class="btn btn-sm btn-primary" onclick="window.saveRiderConfig()">
                                <i class="isax isax-tick me-1"></i>Save
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Base Fee (KSh) <small class="text-muted">flat per delivery</small></label>
                                    <input type="number" class="form-control" id="cfgBaseFee" value="30" min="0" step="1">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Rate per km (KSh) <small class="text-muted">beyond base radius</small></label>
                                    <input type="number" class="form-control" id="cfgRatePerKm" value="0" min="0" step="1">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Base Radius (km) <small class="text-muted">free zone</small></label>
                                    <input type="number" class="form-control" id="cfgBaseRadius" value="2" min="0" step="0.5">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Rider Cut (%) <small class="text-muted">100 = rider keeps all</small></label>
                                    <input type="number" class="form-control" id="cfgRiderCut" value="100" min="0" max="100" step="1">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Surge Multiplier <small class="text-muted">1.0 = normal</small></label>
                                    <input type="number" class="form-control" id="cfgSurge" value="1.0" min="1" step="0.1">
                                </div>
                                <div class="col-12">
                                    <small class="text-muted">
                                        <strong>Formula:</strong> Rider earning = (Base Fee + max(0, distKm &minus; Base Radius) &times; Rate/km) &times; Surge &times; (Rider Cut / 100)
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Riders Management -->
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">
                                <i class="isax isax-driving me-2"></i>Riders
                                <span class="badge bg-warning-light text-warning ms-2" id="pendingRidersBadge" style="display:none"></span>
                            </h5>
                            <button class="btn btn-sm btn-outline-primary" onclick="refreshRiders()">
                                <i class="isax isax-refresh me-1"></i>Refresh
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>ID Number</th>
                                            <th>Documents</th>
                                            <th>Status</th>
                                            <th>Online</th>
                                            <th>Deliveries</th>
                                            <th>Pending (KSh)</th>
                                            <th>Joined</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ridersBody">
                                        <tr><td colspan="10" class="text-center py-4 text-muted">Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">
                                <i class="isax isax-receipt me-2"></i>Recent Orders
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Items</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Driver/Rider</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ordersBody">
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <div class="spinner-border spinner-border-sm" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                                Loading orders...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="prevOrdersBtn" onclick="window.prevOrdersPage()" disabled>Previous</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="nextOrdersBtn" onclick="window.nextOrdersPage()">Next</button>
                            </div>
                            <div class="input-group input-group-sm" style="width: 220px;">
                                <input type="number" min="1" id="ordersJumpInput" class="form-control" value="1" placeholder="Page" />
                                <button type="button" class="btn btn-outline-secondary" onclick="window.jumpOrdersPage()">Go</button>
                            </div>
                            <small class="text-muted" id="ordersPageInfo">Page 1 of 1</small>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Payout Modal -->
    <div class="modal fade" id="payoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">💸 Pay Out Rider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1">Rider: <strong id="payoutRiderName"></strong></p>
                    <p class="mb-3">Pending earnings: <strong id="payoutAmount" class="text-success"></strong></p>
                    <p class="text-muted small mb-0">This will initiate an M-Pesa B2C transfer to the rider's registered phone number. If B2C is not configured, it will be marked as manually paid.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="markPaidBtn" onclick="window.markRiderPaid()">Mark as Paid (Manual)</button>
                    <button type="button" class="btn btn-success" id="payoutBtn" onclick="window.confirmPayout()">Pay via M-Pesa</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Delete Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:400px">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <span style="font-size:48px">🗑️</span>
                    </div>
                    <h5 class="mb-2" id="confirmDeleteTitle">Delete Rider</h5>
                    <p class="text-muted mb-4" id="confirmDeleteMessage"></p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Suspend Modal -->
    <div class="modal fade" id="confirmSuspendModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:400px">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3"><span style="font-size:48px">⚠️</span></div>
                    <h5 class="mb-2" id="confirmSuspendTitle">Suspend Rider</h5>
                    <p class="text-muted mb-4" id="confirmSuspendMessage"></p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-warning px-4" id="confirmSuspendBtn">Suspend</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Notification Modal -->
    <div class="modal fade" id="notifModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Push Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-control" id="nTitle" placeholder="e.g., New menu available!">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message *</label>
                        <textarea class="form-control" id="nBody" rows="3" placeholder="Write your message to all app users..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveNotification()">Send to App</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Meal Modal -->
    <div class="modal fade" id="mealModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title" id="modalTitle">Add Meal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="mealId">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Meal Name *</label>
                            <input type="text" class="form-control" id="fName" placeholder="e.g., Roasted Tilapia">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select class="form-control" id="fCategory">
                                <option>Burgers</option>
                                <option>Pizza</option>
                                <option>Greens</option>
                                <option>Chicken</option>
                                <option>Drinks</option>
                                <option>Desserts</option>
                                <option>Mains</option>
                                <option>Appetizers</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Price (KSh) *</label>
                            <input type="number" class="form-control" id="fPrice" placeholder="850" step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Delivery Price</label>
                            <input type="text" class="form-control" id="fDeliveryPrice" placeholder="KSh 150">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Delivery Time (minutes)</label>
                            <input type="number" class="form-control" id="fDeliveryMins" placeholder="30">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Restaurant</label>
                            <input type="text" class="form-control" id="fRestaurant" placeholder="Montego Foods">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="fDesc" rows="3" placeholder="Describe this meal..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="url" class="form-control" id="fImage" placeholder="https://... (paste direct image link)">
                        <small class="form-text text-muted">Paste a direct link to an image</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cuisine Tag</label>
                        <input type="text" class="form-control" id="fCuisine" placeholder="e.g., African cuisine">
                    </div>

                    <div class="card border mb-3">
                        <div class="card-header d-flex align-items-center justify-content-between py-2">
                            <div>
                                <strong>Meal Customizations</strong>
                                <div class="text-muted small">Add dynamic sections like size, sides, sauces, drinks, and extras.</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addCustomizationGroup()">
                                <i class="isax isax-add me-1"></i>Add Section
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="customizationGroups" class="d-flex flex-column gap-3"></div>
                            <small class="text-muted d-block mt-2">
                                Leave this empty if the meal does not need customization.
                            </small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="fAvailable" checked>
                                <label class="form-check-label" for="fAvailable">Available in app</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="fFeatured">
                                <label class="form-check-label" for="fFeatured">Featured (home screen)</label>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <small class="text-muted fw-semibold d-block mb-1">Home screen sections (below Categories):</small>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="fMostLoved">
                                <label class="form-check-label" for="fMostLoved">🔥 Most Loved Deals</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="fTodayOffer">
                                <label class="form-check-label" for="fTodayOffer">Today's Offers</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="fIsNew">
                                <label class="form-check-label" for="fIsNew">✨ What's New</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveMeal()">Save Meal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Management Scripts with Firebase Firestore -->
    <script type="module">
        // ── FIREBASE SDK IMPORTS ─────────────────────────────────────────────────
        import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js';
        import { getFirestore, collection, getDocs, addDoc, updateDoc, deleteDoc,
                 doc, getCountFromServer, onSnapshot, query, orderBy, limit, startAfter, serverTimestamp, where
               } from 'https://www.gstatic.com/firebasejs/10.12.0/firebase-firestore.js';
        import { getFirestore as getFirestoreLite, collection as collectionLite, getDocs as getDocsLite,
                 query as queryLite, orderBy as orderByLite, addDoc as addDocLite, updateDoc as updateDocLite,
                 deleteDoc as deleteDocLite, doc as docLite, serverTimestamp as serverTimestampLite, setDoc as setDocLite
               } from 'https://www.gstatic.com/firebasejs/10.12.0/firebase-firestore-lite.js';
        import { getAuth, signInWithEmailAndPassword, onAuthStateChanged
               } from 'https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js';

        // ── FIREBASE CONFIG ──────────────────────────────────────────────────
        const firebaseConfig = {
            apiKey: "AIzaSyDgndB5gCVaQCcU88KUtOYU0MZa4dyfyI0",
            authDomain: "montego-foods.firebaseapp.com",
            databaseURL: "https://montego-foods-default-rtdb.europe-west1.firebasedatabase.app",
            projectId: "montego-foods",
            storageBucket: "montego-foods.firebasestorage.app",
            messagingSenderId: "1051887050655",
            appId: "1:1051887050655:web:1f1016168bdd06bc76e7aa",
            measurementId: "G-E86NW5RFBB"
        };

        const app    = initializeApp(firebaseConfig);
        const db     = getFirestore(app);
        const dbLite = getFirestoreLite(app);
        const auth   = getAuth(app);

        // ── ADMIN AUTH GATE ──────────────────────────────────────────────────
        onAuthStateChanged(auth, async (user) => {
            if (user) {
                // Force refresh to get latest custom claims
                const token = await user.getIdTokenResult(true);
                if (token.claims.admin) {
                    initBootstrapModals();
                    setupRealtimeListeners();
                } else {
                    document.body.innerHTML = '<div class="d-flex align-items-center justify-content-center vh-100"><div class="text-center"><h4 class="text-danger">Access Denied</h4><p>Your account does not have admin privileges.</p></div></div>';
                }
            } else {
                showLoginOverlay();
            }
        });

        function showLoginOverlay() {
            const overlay = document.createElement('div');
            overlay.id = 'authOverlay';
            overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:99999;display:flex;align-items:center;justify-content:center';
            overlay.innerHTML = `
                <div class="card shadow" style="width:360px">
                    <div class="card-body p-4">
                        <h5 class="mb-1">🍽️ Montego Foods Admin</h5>
                        <p class="text-muted small mb-3">Sign in to continue</p>
                        <div class="mb-3">
                            <input type="email" id="adminEmail" class="form-control" placeholder="Email" value="macleansmatanyi@gmail.com">
                        </div>
                        <div class="mb-3">
                            <input type="password" id="adminPassword" class="form-control" placeholder="Password">
                        </div>
                        <div id="authError" class="text-danger small mb-2" style="display:none"></div>
                        <button class="btn btn-primary w-100" id="adminSignInBtn" onclick="adminSignIn()">Sign In</button>
                    </div>
                </div>`;
            document.body.appendChild(overlay);
            setTimeout(() => document.getElementById('adminPassword')?.focus(), 100);
        }

        window.adminSignIn = async function() {
            const email    = document.getElementById('adminEmail').value.trim();
            const password = document.getElementById('adminPassword').value;
            const btn      = document.getElementById('adminSignInBtn');
            const errEl    = document.getElementById('authError');
            btn.disabled    = true;
            btn.textContent = 'Signing in...';
            errEl.style.display = 'none';
            try {
                await signInWithEmailAndPassword(auth, email, password);
                document.getElementById('authOverlay')?.remove();
            } catch (e) {
                errEl.textContent    = e.message;
                errEl.style.display  = '';
                btn.disabled         = false;
                btn.textContent      = 'Sign In';
            }
        };

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && document.getElementById('authOverlay')) window.adminSignIn();
        });

        // ── GLOBAL VARIABLES ────────────────────────────────────────────────
        let mealsCache = {};
        let ordersCache = {};
        let mealModal = null;
        let notifModal = null;
        let mealsUnsubscribe = null;
        let ordersUnsubscribe = null;
        let notificationsPollInterval = null;
        const mealsPageSize = 10;
        let mealsPage = 0;
        let mealsHasMore = true;
        let mealsTotalCount = 0;
        let mealsTotalPages = 1;
        const mealsPageCursors = [];
        const ordersPageSize = 10;
        let ordersPage = 0;
        let ordersHasMore = true;
        let ordersTotalCount = 0;
        let ordersTotalPages = 1;
        const ordersPageCursors = [];
        let customizationGroupSeed = 0;

        // ── INITIALIZE ON PAGE LOAD ────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', function() {
            initBootstrapModals();
            setupRealtimeListeners();
        });

        function initBootstrapModals() {
            if (window.bootstrap?.Modal) {
                mealModal   = new window.bootstrap.Modal(document.getElementById('mealModal'));
                notifModal  = new window.bootstrap.Modal(document.getElementById('notifModal'));
                window._confirmDeleteModal  = new window.bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                window._confirmSuspendModal = new window.bootstrap.Modal(document.getElementById('confirmSuspendModal'));
            }
        }

        // ── SETUP REAL-TIME LISTENERS ──────────────────────────────────────
        async function setupRealtimeListeners() {
            listenNotifications();
            listenRiders();
            await Promise.allSettled([loadMealsData(), fetchOrdersTotalCount()]);
            renderMealsPage();
            listenOrdersPage();
        }

        let mealsAllData = [];

        function getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.content : '';
        }

        async function apiFetch(url, options = {}) {
            const headers = Object.assign({
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            }, options.headers || {});
            const response = await fetch(url, { ...options, headers });
            if (!response.ok) {
                const body = await response.json().catch(() => ({}));
                throw new Error(body.message || `Request failed (${response.status})`);
            }
            return response.json();
        }

        function mapMealFromApi(row) {
            return {
                id: String(row.id),
                name: row.name || '',
                category: row.category || 'Mains',
                price: row.price,
                deliveryPrice: row.delivery_price || '',
                deliveryMinutes: row.delivery_minutes,
                restaurant: row.restaurant || '',
                description: row.description || '',
                imageUrl: row.image_url || '',
                cuisineTag: row.cuisine_tag || '',
                customizationGroups: Array.isArray(row.customization_groups) ? row.customization_groups : [],
                available: !!row.available,
                featured: !!row.featured,
                mostLoved: !!row.most_loved,
                todayOffer: !!row.today_offer,
                isNew: !!row.is_new,
            };
        }

        function mapMealToApi(meal) {
            return {
                name: meal.name,
                category: meal.category,
                price: meal.price,
                delivery_price: meal.deliveryPrice,
                delivery_minutes: meal.deliveryMinutes,
                restaurant: meal.restaurant,
                description: meal.description,
                image_url: meal.imageUrl,
                cuisine_tag: meal.cuisineTag,
                customization_groups: meal.customizationGroups,
                available: meal.available,
                featured: meal.featured,
                most_loved: meal.mostLoved,
                today_offer: meal.todayOffer,
                is_new: meal.isNew,
            };
        }

        async function loadMealsData() {
            try {
                const result = await apiFetch('/admin-montego-foods/meals');
                mealsAllData = Array.isArray(result.data) ? result.data.map(mapMealFromApi) : [];
                mealsTotalCount = result.count ?? mealsAllData.length;
                mealsTotalPages = Math.max(1, Math.ceil(mealsTotalCount / mealsPageSize));
            } catch (error) {
                console.error('Error fetching meals:', error);
                mealsAllData = [];
                mealsTotalCount = 0;
                mealsTotalPages = 1;
                document.getElementById('mealsBody').innerHTML = '<tr><td colspan="6" class="text-center text-danger py-3">Error loading meals</td></tr>';
            }
        }

        function renderMealsPage() {
            const start = mealsPage * mealsPageSize;
            const pageItems = mealsAllData.slice(start, start + mealsPageSize);
            mealsHasMore = start + mealsPageSize < mealsTotalCount;

            mealsCache = {};
            pageItems.forEach(meal => { mealsCache[meal.id] = meal; });

            updateMealsTable(pageItems);
            updateMealsPageControls();
        }

        async function refreshMealsData() {
            await loadMealsData();
            renderMealsPage();
        }

        async function fetchOrdersTotalCount() {
            try {
                const countSnapshot = await getCountFromServer(query(collection(db, 'orders')));
                ordersTotalCount = countSnapshot.data().count || 0;
                ordersTotalPages = Math.max(1, Math.ceil(ordersTotalCount / ordersPageSize));
            } catch (error) {
                console.error('Error fetching orders total count:', error);
                ordersTotalPages = 1;
            }
        }

        function listenOrdersPage() {
            if (ordersUnsubscribe) ordersUnsubscribe();

            let ordersQuery = query(
                collection(db, 'orders'),
                orderBy('createdAt', 'desc'),
                limit(ordersPageSize)
            );
            if (ordersPage > 0 && ordersPageCursors[ordersPage]) {
                ordersQuery = query(
                    collection(db, 'orders'),
                    orderBy('createdAt', 'desc'),
                    startAfter(ordersPageCursors[ordersPage]),
                    limit(ordersPageSize)
                );
            }

            ordersUnsubscribe = onSnapshot(ordersQuery, (snapshot) => {
                ordersCache = {};
                ordersHasMore = snapshot.size === ordersPageSize;
                if (snapshot.docs.length) {
                    ordersPageCursors[ordersPage + 1] = snapshot.docs[snapshot.docs.length - 1];
                }
                updateOrdersTable(snapshot);
                updateOrdersPageControls();
            }, (error) => {
                console.error('Error listening to orders:', error);
                document.getElementById('ordersBody').innerHTML = '<tr><td colspan="6" class="text-center text-danger py-3">Error loading orders</td></tr>';
            });
        }

        // ── MEALS MANAGEMENT ─────────────────────────────────────────────
        function updateMealsTable(meals) {
            try {
                const tbody = document.getElementById('mealsBody');
                tbody.innerHTML = '';

                if (!meals.length) {
                    tbody.innerHTML = `<tr><td colspan="6" class="text-center py-5 text-muted">No meals found on page ${mealsPage + 1}</td></tr>`;
                    if (mealsPage === 0) {
                        document.getElementById('statMeals').textContent = '0';
                        document.getElementById('statAvailable').textContent = '0';
                        document.getElementById('statFeatured').textContent = '0';
                    }
                    return;
                }

                let available = 0;
                let featured = 0;

                meals.forEach(meal => {
                    if (meal.available) available++;
                    if (meal.featured) featured++;

                    const statusBadge = meal.available
                        ? '<span class="badge bg-success-light text-success">Available</span>'
                        : '<span class="badge bg-danger-light text-danger">Hidden</span>';

                    tbody.innerHTML += `
                        <tr>
                            <td><strong>${escapeHtml(meal.name || '-')}</strong></td>
                            <td>${escapeHtml(meal.category || '-')}</td>
                            <td>KSh ${parseFloat(meal.price || 0).toFixed(2)}</td>
                            <td>${statusBadge}</td>
                            <td>${meal.featured ? '<i class="isax isax-star5 text-warning"></i> Yes' : 'No'}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-primary" onclick="window.editMeal('${meal.id}')" title="Edit">
                                        <i class="isax isax-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="window.deleteMeal('${meal.id}', '${escapeHtml(meal.name)}')" title="Delete">
                                        <i class="isax isax-trash me-1"></i>Delete
                                    </button>
                                </div>
                            </td>
                        </tr>`;
                });

                document.getElementById('statMeals').textContent = meals.length;
                document.getElementById('statAvailable').textContent = available;
                document.getElementById('statFeatured').textContent = featured;
            } catch (error) {
                console.error('Error updating meals table:', error);
            }
        }

        async function updateOrderStatus(orderId, status, driverName) {
            try {
                await updateDoc(doc(db, 'orders', orderId), {
                    status,
                    driverName: driverName || 'Not Assigned',
                    updatedAt: serverTimestamp()
                });
            } catch (error) {
                console.error('Error updating order status:', error);
                alert('Could not update order status. Please try again.');
            }
        }

        function updateOrdersTable(snapshot) {
            try {
                const tbody = document.getElementById('ordersBody');
                tbody.innerHTML = '';

                if (snapshot.empty) {
                    tbody.innerHTML = `<tr><td colspan="7" class="text-center py-5 text-muted">No orders found on page ${ordersPage + 1}</td></tr>`;
                    if (ordersPage === 0) {
                        document.getElementById('statOrders').textContent = '0';
                    }
                    updateOrdersPageControls();
                    return;
                }

                let todayCount = 0;
                const today = new Date().toDateString();

                snapshot.forEach(docSnapshot => {
                    const order = docSnapshot.data();
                    const date = order.createdAt?.toDate ? order.createdAt.toDate() : new Date();

                    if (date.toDateString() === today) todayCount++;

                    const statusValue = (order.status || 'preparing').toLowerCase();
                    const normalizedStatus = statusValue === 'completed' ? 'done' : statusValue;
                    const statusBadge = `<span class="badge bg-${normalizedStatus === 'done' ? 'success' : normalizedStatus === 'cancelled' ? 'danger' : normalizedStatus === 'packing' || normalizedStatus === 'delivering' ? 'warning' : 'info'}-light text-${normalizedStatus === 'done' ? 'success' : normalizedStatus === 'cancelled' ? 'danger' : normalizedStatus === 'packing' || normalizedStatus === 'delivering' ? 'warning' : 'info'}">${capitalizeStatus(normalizedStatus)}</span>`;
                    const itemNames = Array.isArray(order.items) ? order.items : [];
                    const itemCount = itemNames.length || order.itemCount || 0;
                    const customerName = order.customer_name || order.customerName || 'Guest';
                    const orderNumber = order.number || `#${docSnapshot.id.slice(0, 8).toUpperCase()}`;
                    const totalValue = order.total ?? 0;
                    const driverName = order.driverName || 'Not Assigned';
                    const riderId    = order.riderId    || '';

                    tbody.innerHTML += `
                        <tr>
                            <td><code>${escapeHtml(orderNumber)}</code></td>
                            <td>${escapeHtml(customerName)}</td>
                            <td>${itemCount} item(s)</td>
                            <td>KSh ${parseFloat(totalValue).toFixed(2)}</td>
                            <td>${statusBadge}<br><select class="form-select form-select-sm mt-2" data-order-id="${docSnapshot.id}" onchange="window.changeOrderStatus(this)">
                                <option value="preparing" ${normalizedStatus === 'preparing' ? 'selected' : ''}>Preparing</option>
                                <option value="packing" ${normalizedStatus === 'packing' ? 'selected' : ''}>Packing</option>
                                <option value="delivering" ${normalizedStatus === 'delivering' ? 'selected' : ''}>Delivering</option>
                                <option value="done" ${normalizedStatus === 'done' ? 'selected' : ''}>Done</option>
                                <option value="cancelled" ${normalizedStatus === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                            </select></td>
                            <td><select class="form-select form-select-sm" data-order-id="${docSnapshot.id}" onchange="window.changeDriverSelect(this)">${buildRiderOptions(driverName, riderId)}</select></td>
                            <td><small class="text-muted">${date.toLocaleString()}</small></td>
                        </tr>`;
                });

                document.getElementById('statOrders').textContent = todayCount;
            } catch (error) {
                console.error('Error updating orders table:', error);
            }
        }

        function updateMealsPageControls() {
            document.getElementById('prevMealsBtn').disabled = mealsPage === 0;
            document.getElementById('nextMealsBtn').disabled = !mealsHasMore;
            document.getElementById('mealsJumpInput').max = mealsTotalPages;
            document.getElementById('mealsJumpInput').value = mealsPage + 1;
            document.getElementById('mealsPageInfo').textContent = `Page ${mealsPage + 1} of ${mealsTotalPages}`;
        }

        function updateOrdersPageControls() {
            document.getElementById('prevOrdersBtn').disabled = ordersPage === 0;
            document.getElementById('nextOrdersBtn').disabled = !ordersHasMore;
            document.getElementById('ordersJumpInput').max = ordersTotalPages;
            document.getElementById('ordersJumpInput').value = ordersPage + 1;
            document.getElementById('ordersPageInfo').textContent = `Page ${ordersPage + 1} of ${ordersTotalPages}`;
        }

        async function prepareOrdersPageCursor(targetPage) {
            if (targetPage === 0) return;
            if (ordersPageCursors[targetPage]) return;
            let currentCursor = ordersPageCursors[0] || null;
            for (let i = 1; i <= targetPage; i += 1) {
                if (ordersPageCursors[i]) {
                    currentCursor = ordersPageCursors[i];
                    continue;
                }
                let queryRef = query(
                    collection(db, 'orders'),
                    orderBy('createdAt', 'desc'),
                    limit(ordersPageSize)
                );
                if (currentCursor) {
                    queryRef = query(
                        collection(db, 'orders'),
                        orderBy('createdAt', 'desc'),
                        startAfter(currentCursor),
                        limit(ordersPageSize)
                    );
                }
                const snapshot = await getDocs(queryRef);
                if (!snapshot.docs.length) break;
                ordersPageCursors[i] = snapshot.docs[snapshot.docs.length - 1];
                currentCursor = ordersPageCursors[i];
            }
        }

        window.nextMealsPage = function() {
            if (!mealsHasMore) return;
            mealsPage++;
            renderMealsPage();
        };

        window.prevMealsPage = function() {
            if (mealsPage === 0) return;
            mealsPage--;
            renderMealsPage();
        };

        window.jumpMealsPage = function() {
            const target = parseInt(document.getElementById('mealsJumpInput').value, 10) - 1;
            if (isNaN(target) || target < 0 || target >= mealsTotalPages) return;
            mealsPage = target;
            renderMealsPage();
        };

        window.nextOrdersPage = function() {
            if (!ordersHasMore) return;
            ordersPage++;
            listenOrdersPage();
        };

        window.prevOrdersPage = function() {
            if (ordersPage === 0) return;
            ordersPage--;
            listenOrdersPage();
        };

        window.jumpOrdersPage = async function() {
            const target = parseInt(document.getElementById('ordersJumpInput').value, 10) - 1;
            if (isNaN(target) || target < 0 || target >= ordersTotalPages) return;
            await prepareOrdersPageCursor(target);
            ordersPage = target;
            listenOrdersPage();
        };

        window.refreshMeals = async function() {
            const btn = event.target.closest('button');
            btn.disabled = true;
            btn.innerHTML = '<i class="isax isax-refresh me-1"></i>Refreshing...';

            await refreshMealsData();

            btn.disabled = false;
            btn.innerHTML = '<i class="isax isax-refresh me-1"></i>Refresh';
        };

        window.showAddMeal = function() {
            document.getElementById('modalTitle').textContent = 'Add New Meal';
            document.getElementById('mealId').value = '';
            document.getElementById('fName').value = '';
            document.getElementById('fCategory').value = 'Mains';
            document.getElementById('fPrice').value = '';
            document.getElementById('fDeliveryPrice').value = 'KSh 150';
            document.getElementById('fDeliveryMins').value = '30';
            document.getElementById('fRestaurant').value = 'Montego Foods';
            document.getElementById('fDesc').value = '';
            document.getElementById('fImage').value = '';
            document.getElementById('fCuisine').value = '';
            document.getElementById('fAvailable').checked = true;
            document.getElementById('fFeatured').checked = false;
            document.getElementById('fMostLoved').checked = false;
            document.getElementById('fTodayOffer').checked = false;
            document.getElementById('fIsNew').checked = false;
            renderCustomizationGroups([]);

            if (mealModal) {
                mealModal.show();
            } else {
                alert('The meal modal is unavailable right now.');
            }
        };

        window.editMeal = function(id) {
            const meal = mealsCache[id];
            if (!meal) return;

            document.getElementById('modalTitle').textContent = 'Edit Meal';
            document.getElementById('mealId').value = id;
            document.getElementById('fName').value = meal.name || '';
            document.getElementById('fCategory').value = meal.category || 'Mains';
            document.getElementById('fPrice').value = meal.price || '';
            document.getElementById('fDeliveryPrice').value = meal.deliveryPrice || 'KSh 150';
            document.getElementById('fDeliveryMins').value = meal.deliveryMinutes || '30';
            document.getElementById('fRestaurant').value = meal.restaurant || 'Montego Foods';
            document.getElementById('fDesc').value = meal.description || '';
            document.getElementById('fImage').value = meal.imageUrl || '';
            document.getElementById('fCuisine').value = meal.cuisineTag || '';
            document.getElementById('fAvailable').checked = meal.available !== false;
            document.getElementById('fFeatured').checked = meal.featured === true;
            document.getElementById('fMostLoved').checked = meal.mostLoved === true;
            document.getElementById('fTodayOffer').checked = meal.todayOffer === true;
            document.getElementById('fIsNew').checked = meal.isNew === true;
            renderCustomizationGroups(Array.isArray(meal.customizationGroups) ? meal.customizationGroups : []);

            if (mealModal) {
                mealModal.show();
            } else {
                alert('The meal modal is unavailable right now.');
            }
        };

        window.addCustomizationGroup = function(group = {}) {
            const container = document.getElementById('customizationGroups');
            const groupId = `customization-group-${Date.now()}-${++customizationGroupSeed}`;
            const groupTitle = group.title || '';
            const isRequired = group.required === true;
            const isMultiSelect = group.multiSelect === true;
            const options = Array.isArray(group.options) && group.options.length
                ? group.options
                : [{ label: '', priceDelta: '', isDefault: false }];

            const groupEl = document.createElement('div');
            groupEl.className = 'border rounded-3 p-3 customization-group';
            groupEl.dataset.groupId = groupId;
            groupEl.innerHTML = `
                <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                    <div class="flex-grow-1">
                        <label class="form-label fw-semibold">Section title</label>
                        <input type="text" class="form-control customization-title" placeholder="e.g., Choose your size" value="${escapeHtml(groupTitle)}">
                    </div>
                    <div class="d-flex gap-2 pt-4">
                        <div class="form-check">
                            <input class="form-check-input customization-required" type="checkbox" ${isRequired ? 'checked' : ''}>
                            <label class="form-check-label">Required</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input customization-multiselect" type="checkbox" ${isMultiSelect ? 'checked' : ''}>
                            <label class="form-check-label">Multi-select</label>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger mt-4" onclick="removeCustomizationGroup(this)">
                        Remove
                    </button>
                </div>
                <div class="customization-options d-flex flex-column gap-2" data-group-id="${groupId}"></div>
                <div class="mt-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addCustomizationOption(this)">
                        <i class="isax isax-add me-1"></i>Add Option
                    </button>
                </div>
            `;
            container.appendChild(groupEl);

            const optionsContainer = groupEl.querySelector('.customization-options');
            options.forEach(option => {
                addCustomizationOptionToContainer(optionsContainer, option);
            });
        };

        window.removeCustomizationGroup = function(button) {
            const group = button.closest('.customization-group');
            if (group) group.remove();
        };

        window.addCustomizationOption = function(button) {
            const group = button.closest('.customization-group');
            const optionsContainer = group.querySelector('.customization-options');
            addCustomizationOptionToContainer(optionsContainer, { label: '', priceDelta: '', isDefault: false });
        };

        window.removeCustomizationOption = function(button) {
            const row = button.closest('.customization-option-row');
            if (row) row.remove();
        };

        function renderCustomizationGroups(groups) {
            const container = document.getElementById('customizationGroups');
            container.innerHTML = '';

            if (!Array.isArray(groups) || groups.length === 0) {
                return;
            }

            groups.forEach(group => addCustomizationGroup(group));
        }

        function addCustomizationOptionToContainer(container, option = {}) {
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center customization-option-row';
            row.innerHTML = `
                <div class="col-md-5">
                    <input type="text" class="form-control customization-option-label" placeholder="Option label" value="${escapeHtml(option.label || '')}">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control customization-option-price" placeholder="0" step="0.01" value="${option.priceDelta ?? ''}">
                </div>
                <div class="col-md-2 d-flex align-items-center gap-2">
                    <input class="form-check-input customization-option-default" type="checkbox" ${option.isDefault ? 'checked' : ''}>
                    <label class="form-check-label small">Default</label>
                </div>
                <div class="col-md-2 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeCustomizationOption(this)">Remove</button>
                </div>
            `;
            container.appendChild(row);
        }

        function collectCustomizationGroups() {
            const groups = [];
            document.querySelectorAll('.customization-group').forEach(groupEl => {
                const title = groupEl.querySelector('.customization-title')?.value.trim() || '';
                const required = groupEl.querySelector('.customization-required')?.checked || false;
                const multiSelect = groupEl.querySelector('.customization-multiselect')?.checked || false;
                const options = [];

                groupEl.querySelectorAll('.customization-option-row').forEach(optionEl => {
                    const label = optionEl.querySelector('.customization-option-label')?.value.trim() || '';
                    const priceDeltaRaw = optionEl.querySelector('.customization-option-price')?.value;
                    const priceDelta = priceDeltaRaw === '' || priceDeltaRaw === null ? 0 : parseFloat(priceDeltaRaw);
                    const isDefault = optionEl.querySelector('.customization-option-default')?.checked || false;

                    if (label) {
                        options.push({
                            label,
                            priceDelta: Number.isFinite(priceDelta) ? priceDelta : 0,
                            isDefault,
                        });
                    }
                });

                if (title || options.length) {
                    groups.push({
                        title,
                        required,
                        multiSelect,
                        options,
                    });
                }
            });

            return groups;
        }

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#39;');
        }

        // Parses Firestore REST API field values (documents.list format) into
        // plain JS values. Used only by the notifications reader below, which
        // deliberately bypasses the Firestore SDK's streaming query endpoint.
        function parseFirestoreValue(value) {
            if (!value || typeof value !== 'object') return null;
            if (value.stringValue !== undefined) return value.stringValue;
            if (value.booleanValue !== undefined) return value.booleanValue;
            if (value.integerValue !== undefined) return parseInt(value.integerValue, 10);
            if (value.doubleValue !== undefined) return value.doubleValue;
            if (value.nullValue !== undefined) return null;
            if (value.timestampValue !== undefined) {
                const ts = value.timestampValue;
                return { toDate: () => new Date(ts), _iso: ts };
            }
            if (value.mapValue !== undefined) return parseFirestoreFields(value.mapValue.fields || {});
            if (value.arrayValue !== undefined) return (value.arrayValue.values || []).map(parseFirestoreValue);
            return null;
        }

        function parseFirestoreFields(fields) {
            const result = {};
            for (const key in fields) result[key] = parseFirestoreValue(fields[key]);
            return result;
        }

        // Human-friendly status label helper (exposed globally)
        function capitalizeStatus(status) {
            if (!status) return '';
            const s = String(status).toLowerCase();
            const map = {
                done: 'Completed',
                cancelled: 'Cancelled',
                packing: 'Packing',
                delivering: 'Delivering',
                preparing: 'Preparing'
            };
            return map[s] || (s.charAt(0).toUpperCase() + s.slice(1));
        }
        try { window.capitalizeStatus = capitalizeStatus; } catch (e) { /* ignore in strict contexts */ }

        window.saveMeal = async function() {
            const name = document.getElementById('fName').value.trim();
            const price = parseFloat(document.getElementById('fPrice').value);
            const customizationGroups = collectCustomizationGroups();

            if (!name || !price) {
                alert('Please fill in Name and Price fields');
                return;
            }

            for (const group of customizationGroups) {
                if (!group.title) {
                    alert('Please enter a section title for each customization group.');
                    return;
                }
                if (!group.options.length) {
                    alert(`Please add at least one option for "${group.title}".`);
                    return;
                }
            }

            const meal = {
                name: name,
                category: document.getElementById('fCategory').value,
                price: price,
                deliveryPrice: document.getElementById('fDeliveryPrice').value.trim(),
                deliveryMinutes: parseInt(document.getElementById('fDeliveryMins').value) || 30,
                restaurant: document.getElementById('fRestaurant').value.trim(),
                description: document.getElementById('fDesc').value.trim(),
                imageUrl: document.getElementById('fImage').value.trim(),
                cuisineTag: document.getElementById('fCuisine').value.trim(),
                customizationGroups: customizationGroups,
                available: document.getElementById('fAvailable').checked,
                featured: document.getElementById('fFeatured').checked,
                mostLoved: document.getElementById('fMostLoved').checked,
                todayOffer: document.getElementById('fTodayOffer').checked,
                isNew: document.getElementById('fIsNew').checked,
            };

            const mealId = document.getElementById('mealId').value;
            const payload = mapMealToApi(meal);

            try {
                if (mealId) {
                    await apiFetch(`/admin-montego-foods/meals/${mealId}`, {
                        method: 'PUT',
                        body: JSON.stringify(payload),
                    });
                } else {
                    await apiFetch('/admin-montego-foods/meals', {
                        method: 'POST',
                        body: JSON.stringify(payload),
                    });
                }

                showSuccessAlert(`Meal ${mealId ? 'updated' : 'added'} successfully!`);
                mealModal.hide();
                await refreshMealsData();
            } catch (error) {
                console.error('Error saving meal:', error);
                alert('Error saving meal: ' + error.message);
            }
        };

        window.deleteMeal = async function(id, name) {
            if (!confirm(`Delete "${name}"? This action cannot be undone.`)) return;

            try {
                await apiFetch(`/admin-montego-foods/meals/${id}`, { method: 'DELETE' });
                showSuccessAlert(`Meal "${name}" deleted successfully!`);
                await refreshMealsData();
            } catch (error) {
                console.error('Error deleting meal:', error);
                alert('Error deleting meal: ' + error.message);
            }
        };

        // ── UTILITY FUNCTIONS ──────────────────────────────────────────────
        function showSuccessAlert(message) {
            const successAlert = document.createElement('div');
            successAlert.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
            successAlert.style.zIndex = '9999';
            successAlert.innerHTML = `
                <i class="isax isax-tick-square me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(successAlert);

            setTimeout(() => successAlert.remove(), 3000);
        }

        // ── APP NOTIFICATIONS ────────────────────────────────────────────────
        // NOTE: uses Firestore LITE (dbLite / *Lite functions) rather than the
        // regular SDK. The regular Firestore Web SDK routes ALL reads/writes —
        // even one-time getDocs() calls — through its persistent "Listen"
        // WebChannel. On networks where that long-polling channel struggles to
        // stay connected (proxies/firewalls that don't like long-lived
        // streaming HTTP), reads made through the regular SDK can hang
        // indefinitely waiting for the channel, even though the query itself
        // is fine. Firestore Lite instead makes plain one-shot HTTPS REST
        // calls with no persistent channel, so it can't get stuck this way.
        async function listenNotifications() {
            const tbody = document.getElementById('notificationsTableBody');
            tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Loading...</td></tr>';
            try {
                const q = queryLite(collectionLite(dbLite, 'app_notifications'), orderByLite('createdAt', 'desc'));
                const snapshot = await getDocsLite(q);
                if (snapshot.empty) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">No notifications sent yet</td></tr>';
                } else {
                    let html = '';
                    snapshot.forEach(d => {
                        const n = d.data();
                        const date = n.createdAt?.toDate ? n.createdAt.toDate().toLocaleString() : 'Just now';
                        const active = n.active !== false;
                        html += `<tr>
                            <td><strong>${escapeHtml(n.title || '')}</strong></td>
                            <td>${escapeHtml(n.body || '')}</td>
                            <td><span class="badge bg-${active ? 'success' : 'secondary'}-light text-${active ? 'success' : 'secondary'}">${active ? 'Active' : 'Dismissed'}</span></td>
                            <td><small class="text-muted">${date}</small></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm ${active ? 'btn-outline-warning' : 'btn-outline-success'}" onclick="window.${active ? 'dismissNotification' : 'reactivateNotification'}('${d.id}')">${active ? 'Dismiss' : 'Re-send'}</button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="window.deleteNotification('${d.id}')">Delete</button>
                                </div>
                            </td>
                        </tr>`;
                    });
                    tbody.innerHTML = html;
                }
                if (notificationsPollInterval) clearInterval(notificationsPollInterval);
                notificationsPollInterval = setInterval(listenNotifications, 15000);
            } catch (e) {
                console.error('[notifications] error:', e);
                tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-danger">Error loading notifications. <button class="btn btn-sm btn-outline-danger ms-2" onclick="window.retryNotifications()">Retry</button></td></tr>`;
            }
        }

        async function fetchAndRenderNotifications() {
            await listenNotifications();
        }

        window.retryNotifications = function() {
            fetchAndRenderNotifications(1);
        };

        window.showAddNotification = function() {
            document.getElementById('nTitle').value = '';
            document.getElementById('nBody').value = '';
            if (notifModal) {
                notifModal.show();
            } else {
                alert('The notification modal is unavailable right now.');
            }
        };

        window.saveNotification = async function() {
            const title = document.getElementById('nTitle').value.trim();
            const body  = document.getElementById('nBody').value.trim();
            if (!title || !body) { alert('Please fill in both title and message.'); return; }
            try {
                await addDocLite(collectionLite(dbLite, 'app_notifications'), {
                    title, body, type: 'popup', active: true, createdAt: serverTimestampLite()
                });
                if (notifModal) {
                    notifModal.hide();
                }
                showSuccessAlert('Notification sent to all app users!');
                fetchAndRenderNotifications();
            } catch (e) {
                console.error('[notifications] save error:', e.code, e.message, e);
                alert('Error: ' + e.message);
            }
        };

        window.dismissNotification = async function(id) {
            try {
                await updateDocLite(docLite(dbLite, 'app_notifications', id), { active: false });
                fetchAndRenderNotifications();
            } catch (e) {
                console.error('[notifications] dismiss error:', e);
                alert('Error: ' + e.message);
            }
        };

        window.reactivateNotification = async function(id) {
            try {
                await updateDocLite(docLite(dbLite, 'app_notifications', id), { active: true, createdAt: serverTimestampLite() });
                fetchAndRenderNotifications();
            } catch (e) {
                console.error('[notifications] reactivate error:', e);
                alert('Error: ' + e.message);
            }
        };

        window.deleteNotification = async function(id) {
            if (!confirm('Delete this notification?')) return;
            try {
                await deleteDocLite(docLite(dbLite, 'app_notifications', id));
                fetchAndRenderNotifications();
            } catch (e) {
                console.error('[notifications] delete error:', e);
                alert('Error: ' + e.message);
            }
        };

        window.changeOrderStatus = async function(select) {
            const orderId = select.dataset.orderId;
            const status = select.value;
            try {
                await updateDoc(doc(db, 'orders', orderId), { status, updatedAt: serverTimestamp() });
            } catch (e) { alert('Could not update status: ' + e.message); }
        };

        function buildRiderOptions(currentDriverName, currentRiderId) {
            const riders = window._ridersMap || {};
            const approved = Object.entries(riders).filter(([, r]) => r.status === 'approved');
            const noneSelected = !currentRiderId && (!currentDriverName || currentDriverName === 'Not Assigned');
            let opts = `<option value="" data-rider-id="" ${noneSelected ? 'selected' : ''}>— Unassigned —</option>`;
            approved.forEach(([id, r]) => {
                const name = escapeHtml(r.name || '');
                const sel = currentRiderId === id ? 'selected' : '';
                opts += `<option value="${name}" data-rider-id="${id}" ${sel}>${name}${r.isOnline ? ' 🟢' : ''}</option>`;
            });
            // Preserve a previously assigned rider not in the approved list
            if (!noneSelected && currentRiderId && approved.every(([id]) => id !== currentRiderId)) {
                opts += `<option value="${escapeHtml(currentDriverName)}" data-rider-id="${escapeHtml(currentRiderId)}" selected>${escapeHtml(currentDriverName)}</option>`;
            }
            return opts;
        }

        window.changeDriverSelect = async function(select) {
            const orderId  = select.dataset.orderId;
            const selected = select.options[select.selectedIndex];
            const driverName = selected.value || 'Not Assigned';
            const riderId    = selected.dataset.riderId || '';
            try {
                await updateDoc(doc(db, 'orders', orderId), {
                    driverName,
                    riderId,
                    updatedAt: serverTimestamp()
                });
                // Notify the rider via backend if a real rider was selected
                if (riderId) {
                    const rider = (window._ridersMap || {})[riderId];
                    if (rider?.fcmToken) {
                        const user  = auth.currentUser;
                        const token = await user.getIdToken();
                        fetch('https://milesmontego.com/api/montego/orders/notify-rider', {
                            method: 'POST',
                            headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                            body: JSON.stringify({ orderId, riderId }),
                        }).catch(e => console.warn('Rider notify failed:', e));
                    }
                }
            } catch (e) { alert('Could not assign rider: ' + e.message); }
        };

        // ── RIDERS MANAGEMENT ────────────────────────────────────────────────
        function listenRiders() {
            const ridersQuery = collection(db, 'riders');
            onSnapshot(ridersQuery, (snapshot) => {
                const tbody = document.getElementById('ridersBody');
                if (snapshot.empty) {
                    tbody.innerHTML = '<tr><td colspan="10" class="text-center py-4 text-muted">No riders registered yet</td></tr>';
                    document.getElementById('pendingRidersBadge').style.display = 'none';
                    return;
                }
                let ridersMap = {};
                let pendingCount = 0;
                let html = '';
                snapshot.forEach(d => {
                    const r = d.data();
                    ridersMap[d.id] = r;
                    const status = r.status || 'pending';
                    if (status === 'pending') pendingCount++;
                    const statusBadge = status === 'approved'
                        ? '<span class="badge bg-success-light text-success">Approved</span>'
                        : status === 'suspended'
                        ? '<span class="badge bg-danger-light text-danger">Suspended</span>'
                        : '<span class="badge bg-warning-light text-warning">Pending</span>';
                    const onlineBadge = r.isOnline
                        ? '<span class="badge bg-success-light text-success">Online</span>'
                        : '<span class="badge bg-secondary-light text-secondary">Offline</span>';
                    const joined = r.createdAt?.toDate ? r.createdAt.toDate().toLocaleDateString() : '-';
                    const idNumber = r.idNumber ? escapeHtml(r.idNumber) : '<span class="text-muted">-</span>';
                    const docLinks = [
                        r.idPhotoUrl ? `<a href="${r.idPhotoUrl}" target="_blank" class="btn btn-xs btn-outline-primary btn-sm me-1"><i class="isax isax-document me-1"></i>ID</a>` : '<span class="text-muted small">No ID</span>',
                        r.selfieUrl  ? `<a href="${r.selfieUrl}" target="_blank" class="btn btn-xs btn-outline-secondary btn-sm"><i class="isax isax-camera me-1"></i>Selfie</a>` : '<span class="text-muted small ms-1">No selfie</span>',
                    ].join(' ');
                    html += `<tr>
                        <td><strong>${escapeHtml(r.name || '-')}</strong></td>
                        <td>${escapeHtml(r.phone || '-')}</td>
                        <td>${idNumber}</td>
                        <td>${docLinks}</td>
                        <td>${statusBadge}</td>
                        <td>${onlineBadge}</td>
                        <td>${r.totalDeliveries || 0}</td>
                        <td>KSh ${parseFloat(r.pendingEarnings || 0).toFixed(2)}</td>
                        <td><small class="text-muted">${joined}</small></td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">
                                ${status !== 'approved' ? `<button class="btn btn-sm btn-outline-success" onclick="window.approveRider('${d.id}')">Approve</button>` : ''}
                                ${status !== 'suspended' ? `<button class="btn btn-sm btn-outline-danger" onclick="window.suspendRider('${d.id}')">Suspend</button>` : ''}
                                ${(r.pendingEarnings || 0) > 0 ? `<button class="btn btn-sm btn-success" onclick="window.payoutRider('${d.id}', '${escapeHtml(r.name || '')}', ${parseFloat(r.pendingEarnings || 0).toFixed(2)})"><i class="isax isax-money-send me-1"></i>Pay Out</button>` : ''}
                                <button class="btn btn-sm btn-danger" onclick="window.deleteRider('${d.id}')">Delete</button>
                            </div>
                        </td>
                    </tr>`;
                });
                tbody.innerHTML = html;
                window._ridersMap = ridersMap;
                const badge = document.getElementById('pendingRidersBadge');
                if (pendingCount > 0) {
                    badge.textContent = `${pendingCount} pending`;
                    badge.style.display = '';
                } else {
                    badge.style.display = 'none';
                }
            }, (error) => {
                console.error('Error listening to riders:', error);
                document.getElementById('ridersBody').innerHTML = '<tr><td colspan="10" class="text-center text-danger py-3">Error loading riders</td></tr>';
            });
        }

        window.approveRider = async function(id) {
            try {
                await updateDoc(doc(db, 'riders', id), { status: 'approved', updatedAt: serverTimestamp() });
                showSuccessAlert('Rider approved!');
            } catch (e) { alert('Error: ' + e.message); }
        };

        window.suspendRider = function(id) {
            const name = (window._ridersMap && window._ridersMap[id]?.name) || 'this rider';
            document.getElementById('confirmSuspendTitle').textContent = `Suspend ${name}`;
            document.getElementById('confirmSuspendMessage').textContent = `${name} will not receive new orders until re-approved.`;
            const btn = document.getElementById('confirmSuspendBtn');
            const newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);
            newBtn.addEventListener('click', async () => {
                newBtn.disabled = true;
                newBtn.textContent = 'Suspending...';
                window._confirmSuspendModal?.hide();
                try {
                    await updateDoc(doc(db, 'riders', id), { status: 'suspended', updatedAt: serverTimestamp() });
                    showSuccessAlert('Rider suspended.');
                } catch (e) {
                    alert('Error: ' + e.message);
                } finally {
                    newBtn.disabled = false;
                    newBtn.textContent = 'Suspend';
                }
            });
            window._confirmSuspendModal?.show();
        };

        window.deleteRider = async function(id) {
            const name = (window._ridersMap && window._ridersMap[id]?.name) || 'this rider';
            document.getElementById('confirmDeleteTitle').textContent = `Delete ${name}`;
            document.getElementById('confirmDeleteMessage').textContent =
                `This will permanently remove ${name}'s account, documents, and all data. This cannot be undone.`;
            const btn = document.getElementById('confirmDeleteBtn');
            // Remove any previous listener
            const newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);
            newBtn.addEventListener('click', async () => {
                newBtn.disabled = true;
                newBtn.textContent = 'Deleting...';
                window._confirmDeleteModal?.hide();
                try {
                    const res = await fetch(`https://milesmontego.com/api/montego/riders/${id}/delete`, {
                        method: 'POST',
                        headers: { 'Authorization': 'Bearer montego_secret_2024_xK9pL3mN', 'Content-Type': 'application/json' },
                    });
                    let data;
                    try { data = await res.json(); } catch (_) { data = {}; }
                    if (!res.ok || !data.success) throw new Error(data.message || `Server error ${res.status}`);
                    showSuccessAlert(`Rider "${name}" deleted.`);
                } catch (e) {
                    alert('Error deleting rider: ' + e.message);
                } finally {
                    newBtn.disabled = false;
                    newBtn.textContent = 'Delete';
                }
            });
            window._confirmDeleteModal?.show();
        };

        window.refreshRiders = function() { listenRiders(); };

        // ── RESTAURANT CONFIG ─────────────────────────────────────────────────────
        async function loadRestaurantConfig() {
            try {
                const snap = await getDocsLite(queryLite(collectionLite(dbLite, 'config')));
                snap.forEach(d => {
                    if (d.id !== 'restaurant') return;
                    const c = d.data();
                    if (c.name)             document.getElementById('rName').value      = c.name;
                    if (c.pickupAddress)    document.getElementById('rAddress').value   = c.pickupAddress;
                    if (c.lat != null)      document.getElementById('rLat').value       = c.lat;
                    if (c.lng != null)      document.getElementById('rLng').value       = c.lng;
                    if (c.googlePlacesApiKey) document.getElementById('rGoogleKey').value = c.googlePlacesApiKey;
                });
            } catch (e) {
                console.warn('Could not load restaurant config:', e);
            }
        }
        loadRestaurantConfig();

        window.saveRestaurantConfig = async function() {
            const btn = document.querySelector('[onclick="window.saveRestaurantConfig()"]');
            const lat = parseFloat(document.getElementById('rLat').value);
            const lng = parseFloat(document.getElementById('rLng').value);
            if (!isNaN(lat) && (lat < -90 || lat > 90)) { alert('Latitude must be between -90 and 90'); return; }
            if (!isNaN(lng) && (lng < -180 || lng > 180)) { alert('Longitude must be between -180 and 180'); return; }
            btn.disabled = true;
            try {
                const data = { updatedAt: serverTimestampLite() };
                const name    = document.getElementById('rName').value.trim();
                const address = document.getElementById('rAddress').value.trim();
                const key     = document.getElementById('rGoogleKey').value.trim();
                if (name)    data.name             = name;
                if (address) data.pickupAddress     = address;
                if (!isNaN(lat)) data.lat           = lat;
                if (!isNaN(lng)) data.lng           = lng;
                if (key)     data.googlePlacesApiKey = key;
                await setDocLite(docLite(dbLite, 'config', 'restaurant'), data, { merge: true });
                showSuccessAlert('Restaurant config saved!');
            } catch (e) {
                alert('Error saving restaurant config: ' + e.message);
            } finally {
                btn.disabled = false;
            }
        };

        // ── RIDER EARNINGS CONFIG ──────────────────────────────────────────────────
        async function loadRiderConfig() {
            try {
                const snap = await getDocsLite(queryLite(collectionLite(dbLite, 'config')));
                snap.forEach(d => {
                    if (d.id !== 'rider_config') return;
                    const c = d.data();
                    if (c.deliveryBaseFee   != null) document.getElementById('cfgBaseFee').value    = c.deliveryBaseFee;
                    if (c.deliveryRatePerKm != null) document.getElementById('cfgRatePerKm').value  = c.deliveryRatePerKm;
                    if (c.baseRadiusKm      != null) document.getElementById('cfgBaseRadius').value = c.baseRadiusKm;
                    if (c.riderCutPercent   != null) document.getElementById('cfgRiderCut').value   = c.riderCutPercent;
                    if (c.surgeMultiplier   != null) document.getElementById('cfgSurge').value      = c.surgeMultiplier;
                });
            } catch (e) {
                console.warn('Could not load rider config:', e);
            }
        }
        loadRiderConfig();

        window.saveRiderConfig = async function() {
            const btn = document.querySelector('[onclick="window.saveRiderConfig()"]');
            btn.disabled = true;
            try {
                await setDocLite(docLite(dbLite, 'config', 'rider_config'), {
                    deliveryBaseFee:   parseFloat(document.getElementById('cfgBaseFee').value)   || 30,
                    deliveryRatePerKm: parseFloat(document.getElementById('cfgRatePerKm').value) || 0,
                    baseRadiusKm:      parseFloat(document.getElementById('cfgBaseRadius').value) || 2,
                    riderCutPercent:   parseFloat(document.getElementById('cfgRiderCut').value)  || 100,
                    surgeMultiplier:   parseFloat(document.getElementById('cfgSurge').value)     || 1.0,
                    updatedAt:         serverTimestampLite(),
                }, { merge: true });
                showSuccessAlert('Rider earnings config saved!');
            } catch (e) {
                alert('Error saving config: ' + e.message);
            } finally {
                btn.disabled = false;
            }
        };

        // ── RIDER PAYOUT ─────────────────────────────────────────────────────
        let _payoutRiderId = null;
        let _payoutModal = null;

        function getPayoutModal() {
            if (!_payoutModal && window.bootstrap?.Modal) {
                _payoutModal = new window.bootstrap.Modal(document.getElementById('payoutModal'));
            }
            return _payoutModal;
        }

        window.payoutRider = function(id, name, amount) {
            _payoutRiderId = id;
            document.getElementById('payoutRiderName').textContent = name;
            document.getElementById('payoutAmount').textContent = `KSh ${parseFloat(amount).toFixed(2)}`;
            getPayoutModal()?.show();
        };

        async function doRiderPayout(endpoint) {
            const id = _payoutRiderId;
            if (!id) return;
            const payoutBtn = document.getElementById('payoutBtn');
            const markBtn   = document.getElementById('markPaidBtn');
            payoutBtn.disabled = true; markBtn.disabled = true;
            try {
                const user  = auth.currentUser;
                const token = await user.getIdToken();
                const res   = await fetch(`https://milesmontego.com/api/montego/riders/${id}/${endpoint}`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                });
                const data = await res.json();
                getPayoutModal()?.hide();
                if (data.success) {
                    showSuccessAlert(data.message || 'Payout processed!');
                } else {
                    alert('Payout error: ' + (data.message || 'Unknown error'));
                }
            } catch (e) {
                alert('Error: ' + e.message);
            } finally {
                payoutBtn.disabled = false; markBtn.disabled = false;
            }
        }

        window.confirmPayout   = () => doRiderPayout('payout');
        window.markRiderPaid   = () => doRiderPayout('payout/manual');

window.addEventListener('beforeunload', () => {
            if (mealsUnsubscribe) mealsUnsubscribe();
            if (ordersUnsubscribe) ordersUnsubscribe();
            if (notificationsPollInterval) clearInterval(notificationsPollInterval);
        });
    </script>

@endsection