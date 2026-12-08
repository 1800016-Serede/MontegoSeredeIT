<?php $page="agent-listings";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'listings'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8"> 
                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <div class="place-nav listing-nav">
                            <ul class="nav mb-2">
                                <li class="me-2">
                                    <a href="#" class="nav-link active" data-bs-toggle="tab" data-bs-target="#Hotels-list">
                                        Hotels
                                    </a>
                                </li>
                                <li class="me-2">
                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Cars-list">
                                        Cars
                                    </a>
                                </li>
                                <li class="me-2">
                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Cruise-list">
                                        Cruise
                                    </a>
                                </li>
                                <li class="me-2">
                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Tour-list">
                                        Tour
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#flight-list">
                                        Flights
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#bus-list">
                                        Bus 
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#airbnb-list">
                                        Airbnb/Rentals 
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="dropdown mb-4">
                            <a href="#" class="dropdown-toggle text-gray-6 btn  rounded border d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                All Listing
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                <li>
                                    <a href="#" class="dropdown-item rounded-1">Active</a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item rounded-1">Inactive</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content">

                        <!-- Hotels List -->
                                                <div class="tab-pane fade active show" id="Hotels-list">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <div>
                                        <h5 class="mb-1">Listings</h5>
                                        <p>No of Listings : {{ $hotels->total() }}</p>
                                    </div>
                                   <div>
                                    <a href="{{ route('agent.add-hotel') }}" class="btn btn-primary d-inline-flex align-items-center me-0"><i class="isax isax-add me-1 fs-16"></i>Add Listing</a>
                                   </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">

                                @forelse($hotels as $hotel)
                                <!-- Hotel Grid -->
                                <div class="col-xl-4 col-md-6 d-flex">
                                    <div class="place-item mb-4 flex-fill">
                                        <div class="place-img">
                                            <a href="{{url('hotel-details/' . $hotel->id)}}">
                                                <img src="{{ $hotel->image ? asset('storage/' . $hotel->image) : URL::asset('build/img/hotels/hotel-01.jpg') }}" class="img-fluid" alt="img">
                                            </a>
                                            <div class="edit-delete-item d-flex align-items-center">
                                                <a href="{{url('edit-hotel/' . $hotel->id)}}" class="me-2 d-inline-flex align-items-center justify-content-center"><i class="isax isax-edit"></i></a>
                                                <a href="#" class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#delete-hotel-{{ $hotel->id }}"><i class="isax isax-trash"></i></a>
                                            </div>
                                        </div>
                                        <div class="place-content">
                                            <h5 class="mb-1 text-truncate"><a href="{{url('hotel-details/' . $hotel->id)}}">{{ $hotel->name }}</a></h5>
                                            <p class="d-flex align-items-center mb-2"><i class="isax isax-location5 me-2"></i>{{ $hotel->location ?? $hotel->city_name }}</p>
                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <h5 class="text-primary text-nowrap me-2">${{ number_format($hotel->price_per_night ?? $hotel->price, 0) }} <span class="fs-14 fw-normal text-default">/ Night</span></h5>
                                                <div class="d-flex align-items-center lh-1">
                                                    <span class="badge {{ $hotel->is_active ?? true ? 'bg-success' : 'bg-secondary' }}">{{ $hotel->is_active ?? true ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Hotel Grid -->
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No hotels found. <a href="{{ route('agent.add-hotel') }}">Add your first hotel</a></div>
                                </div>
                                @endforelse

                                @if($hotels->hasPages())
                                <div class="col-md-12">
                                    <nav class="pagination-nav">
                                        {{ $hotels->links() }}
                                    </nav>
                                </div>
                                @endif
        
                            </div>
                        </div>
                        <!-- /Hotels List -->
        
                        <!-- Cars List -->
                        <div class="tab-pane fade" id="Cars-list">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <div>
                                        <h5 class="mb-1">Listings</h5>
                                        <p>No of Listings : {{ $cars->total() }}</p>
                                    </div>
                                   <div>
                                    <a href="{{ route('agent.add-car') }}" class="btn btn-primary d-inline-flex align-items-center me-0"><i class="isax isax-add me-1 fs-16"></i>Add Listing</a>
                                   </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">

                                @forelse($cars as $car)
                                <!-- Car Grid -->
                                <div class="col-xl-4 col-md-6 d-flex">
                                    <div class="place-item mb-4 flex-fill">
                                        <div class="place-img">
                                            <a href="{{url('car-details/' . $car->id)}}">
                                                <img src="{{ $car->image ? asset('storage/' . $car->image) : URL::asset('build/img/cars/car-01.jpg') }}" class="img-fluid" alt="img">
                                            </a>
                                            <div class="edit-delete-item d-flex align-items-center">
                                                <a href="{{url('edit-car/' . $car->id)}}" class="me-2 d-inline-flex align-items-center justify-content-center"><i class="isax isax-edit"></i></a>
                                                <a href="#" class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#delete-car-{{ $car->id }}"><i class="isax isax-trash"></i></a>
                                            </div>
                                        </div>
                                        <div class="place-content">
                                            <h5 class="mb-1 text-truncate"><a href="{{url('car-details/' . $car->id)}}">{{ $car->name ?? ($car->make . ' ' . $car->model) }}</a></h5>
                                            <p class="d-flex align-items-center mb-2"><i class="isax isax-location5 me-2"></i>{{ $car->location }}</p>
                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <h5 class="text-primary text-nowrap me-2">${{ number_format($car->price_per_day ?? $car->daily_rate, 0) }} <span class="fs-14 fw-normal text-default">/ Day</span></h5>
                                                <div class="d-flex align-items-center lh-1">
                                                    <span class="badge {{ $car->is_active ?? true ? 'bg-success' : 'bg-secondary' }}">{{ $car->is_active ?? true ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Car Grid -->
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No cars found. <a href="{{ route('agent.add-car') }}">Add your first car</a></div>
                                </div>
                                @endforelse

                                @if($cars->hasPages())
                                <div class="col-md-12">
                                    <nav class="pagination-nav">
                                        {{ $cars->links() }}
                                    </nav>
                                </div>
                                @endif
        
                            </div>
                        </div>
                        <!-- /Cars List -->
        
                        <!-- Cruise List -->
                        <div class="tab-pane fade" id="Cruise-list">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <div>
                                        <h5 class="mb-1">Listings</h5>
                                        <p>No of Listings : {{ $cruises->total() }}</p>
                                    </div>
                                   <div>
                                    <a href="{{ route('agent.add-cruise') }}" class="btn btn-primary d-inline-flex align-items-center me-0"><i class="isax isax-add me-1 fs-16"></i>Add Listing</a>
                                   </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">

                                @forelse($cruises as $cruise)
                                <!-- Cruise Grid -->
                                <div class="col-xl-4 col-md-6 d-flex">
                                    <div class="place-item mb-4 flex-fill">
                                        <div class="place-img">
                                            <a href="{{url('cruise-details/' . $cruise->id)}}">
                                                <img src="{{ $cruise->image ? asset('storage/' . $cruise->image) : URL::asset('build/img/cruises/cruise-01.jpg') }}" class="img-fluid" alt="img">
                                            </a>
                                            <div class="edit-delete-item d-flex align-items-center">
                                                <a href="{{url('edit-cruise/' . $cruise->id)}}" class="me-2 d-inline-flex align-items-center justify-content-center"><i class="isax isax-edit"></i></a>
                                                <a href="#" class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#delete-cruise-{{ $cruise->id }}"><i class="isax isax-trash"></i></a>
                                            </div>
                                        </div>
                                        <div class="place-content">
                                            <h5 class="mb-1 text-truncate"><a href="{{url('cruise-details/' . $cruise->id)}}">{{ $cruise->name }}</a></h5>
                                            <p class="d-flex align-items-center mb-2"><i class="isax isax-ship me-2"></i>{{ $cruise->departure_port }} → {{ $cruise->destination_port }}</p>
                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <h5 class="text-primary text-nowrap me-2">${{ number_format($cruise->price, 0) }} <span class="fs-14 fw-normal text-default">/ Person</span></h5>
                                                <div class="d-flex align-items-center lh-1">
                                                    <span class="badge {{ $cruise->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $cruise->is_active ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Cruise Grid -->
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No cruises found. <a href="{{ route('agent.add-cruise') }}">Add your first cruise</a></div>
                                </div>
                                @endforelse

                                @if($cruises->hasPages())
                                <div class="col-md-12">
                                    <nav class="pagination-nav">
                                        {{ $cruises->links() }}
                                    </nav>
                                </div>
                                @endif
        
                            </div>
                        </div>
                        <!-- /Cruise List -->
        
                        <!-- Tour List -->
                        <div class="tab-pane fade" id="Tour-list">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <div>
                                        <h5 class="mb-1">Listings</h5>
                                        <p>No of Listings : {{ $tours->total() }}</p>
                                    </div>
                                   <div>
                                    <a href="{{ route('agent.add-tour') }}" class="btn btn-primary d-inline-flex align-items-center me-0"><i class="isax isax-add me-1 fs-16"></i>Add Listing</a>
                                   </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">

                                @forelse($tours as $tour)
                                <!-- Tour Grid -->
                                <div class="col-xl-4 col-md-6 d-flex">
                                    <div class="place-item mb-4 flex-fill">
                                        <div class="place-img">
                                            <a href="{{url('tour-details/' . $tour->id)}}">
                                                <img src="{{ $tour->image ? asset('storage/' . $tour->image) : URL::asset('build/img/tours/tour-01.jpg') }}" class="img-fluid" alt="img">
                                            </a>
                                            <div class="edit-delete-item d-flex align-items-center">
                                                <a href="{{url('edit-tour/' . $tour->id)}}" class="me-2 d-inline-flex align-items-center justify-content-center"><i class="isax isax-edit"></i></a>
                                                <a href="#" class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#delete-tour-{{ $tour->id }}"><i class="isax isax-trash"></i></a>
                                            </div>
                                        </div>
                                        <div class="place-content">
                                            <h5 class="mb-1 text-truncate"><a href="{{url('tour-details/' . $tour->id)}}">{{ $tour->name ?? $tour->title }}</a></h5>
                                            <p class="d-flex align-items-center mb-2"><i class="isax isax-location5 me-2"></i>{{ $tour->location ?? $tour->destination }}</p>
                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <h5 class="text-primary text-nowrap me-2">${{ number_format($tour->price, 0) }} <span class="fs-14 fw-normal text-default">/ Person</span></h5>
                                                <div class="d-flex align-items-center lh-1">
                                                    <span class="badge {{ $tour->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $tour->is_active ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Tour Grid -->
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No tours found. <a href="{{ route('agent.add-tour') }}">Add your first tour</a></div>
                                </div>
                                @endforelse

                                @if($tours->hasPages())
                                <div class="col-md-12">
                                    <nav class="pagination-nav">
                                        {{ $tours->links() }}
                                    </nav>
                                </div>
                                @endif
        
                            </div>
                        </div>
                        <!-- /Tour List -->

                        <!-- Flight List -->
                        <div class="tab-pane fade" id="flight-list">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <div>
                                        <h5 class="mb-1">Listings</h5>
                                        <p>No of Listings : {{ $flights->total() }}</p>
                                    </div>
                                   <div>
                                    <a href="{{ route('agent.add-flight') }}" class="btn btn-primary d-inline-flex align-items-center me-0"><i class="isax isax-add me-1 fs-16"></i>Add Listing</a>
                                   </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">

                                @forelse($flights as $flight)
                                <!-- Flight Grid -->
                                <div class="col-xxl-4 col-md-6 d-flex">
                                    <div class="place-item mb-4 flex-fill">
                                        <div class="place-img">
                                            <a href="{{url('flight-details/' . $flight->id)}}">
                                                <img src="{{ URL::asset('build/img/flight/flight-09.jpg') }}" class="img-fluid" alt="img">
                                            </a>
                                            <div class="edit-delete-item d-flex align-items-center">
                                                <a href="{{url('edit-flight/' . $flight->id)}}" class="me-2 d-inline-flex align-items-center justify-content-center"><i class="isax isax-edit"></i></a>
                                                <a href="#" class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#delete-flight-{{ $flight->id }}"><i class="isax isax-trash"></i></a>
                                            </div>
                                        </div>
                                        <div class="place-content">
                                            <h5 class="text-truncate mb-1"><a href="{{url('flight-details/' . $flight->id)}}">{{ $flight->airline_name }}</a></h5>
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="avatar avatar-sm me-2">
                                                    <img src="{{URL::asset('build/img/icons/airindia.svg')}}" class="rounded-circle" alt="icon">
                                                </span>
                                                <p class="fs-14 mb-0 me-2">{{ $flight->airline_code }}</p>
                                                <p class="fs-14 mb-0"><i class="ti ti-point-filled text-primary me-2"></i>{{ $flight->origin_code }} → {{ $flight->destination_code }}</p>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <div class="d-flex flex-wrap align-items-center me-2">
                                                    <h5 class="text-primary">${{ number_format($flight->price, 0) }} <span class="fs-14 text-gray-6 fw-normal">/ ticket</span></h5>
                                                </div>
                                                <div class="d-flex align-items-center lh-1">
                                                    <span class="badge {{ $flight->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $flight->is_active ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Flight Grid -->
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No flights found. <a href="{{ route('agent.add-flight') }}">Add your first flight</a></div>
                                </div>
                                @endforelse

                                @if($flights->hasPages())
                                <div class="col-md-12">
                                    <nav class="pagination-nav">
                                        {{ $flights->links() }}
                                    </nav>
                                </div>
                                @endif
                            </div>
                        </div>
                        <!-- /Flight List -->

                        <!-- Bus list -->
                        <div class="tab-pane fade" id="bus-list">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <div>
                                        <h5 class="mb-1">Listings</h5>
                                        <p>No of Listings : {{ $buses->total() }}</p>
                                    </div>
                                   <div>
                                    <a href="{{ route('agent.add-bus') }}" class="btn btn-primary d-inline-flex align-items-center me-0"><i class="isax isax-add me-1 fs-16"></i>Add Listing</a>
                                   </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">

                                @forelse($buses as $bus)
                                <!-- Bus Grid -->
                                <div class="col-xxl-4 col-md-6 d-flex">
                                    <div class="place-item mb-4 flex-fill">
                                        <div class="place-img">
                                            <a href="{{url('bus-details/' . $bus->id)}}">
                                                <img src="{{ $bus->image ? asset('storage/' . $bus->image) : URL::asset('build/img/bus/bus-01.jpg') }}" class="img-fluid" alt="img">
                                            </a>
                                            <div class="edit-delete-item d-flex align-items-center">
                                                <a href="{{url('edit-bus/' . $bus->id)}}" class="me-2 d-inline-flex align-items-center justify-content-center"><i class="isax isax-edit"></i></a>
                                                <a href="#" class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#delete-bus-{{ $bus->id }}"><i class="isax isax-trash"></i></a>
                                            </div>
                                        </div>
                                        <div class="place-content">
                                            <h5 class="text-truncate mb-1"><a href="{{url('bus-details/' . $bus->id)}}">{{ $bus->name ?? $bus->operator }}</a></h5>
                                            <div class="d-flex align-items-center mb-2">
                                                <p class="fs-14 mb-0 me-2">{{ $bus->operator }}</p>
                                                <p class="fs-14 mb-0"><i class="ti ti-point-filled text-primary me-2"></i>{{ $bus->route_from }} → {{ $bus->route_to }}</p>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <div class="d-flex flex-wrap align-items-center me-2">
                                                    <h5 class="text-primary">${{ number_format($bus->price, 0) }} <span class="fs-14 text-gray-6 fw-normal">/ seat</span></h5>
                                                </div>
                                                <div class="d-flex align-items-center lh-1">
                                                    <span class="badge {{ $bus->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $bus->is_active ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Bus Grid -->
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No buses found. <a href="{{ route('agent.add-bus') }}">Add your first bus</a></div>
                                </div>
                                @endforelse

                                @if($buses->hasPages())
                                <div class="col-md-12">
                                    <nav class="pagination-nav">
                                        {{ $buses->links() }}
                                    </nav>
                                </div>
                                @endif
                            </div>
                        </div>
                        <!-- /Bus list -->

                        <!-- Airbnb/Rentals list -->
                        <div class="tab-pane fade" id="airbnb-list">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <div>
                                        <h5 class="mb-1">Airbnb / Vacation Rentals</h5>
                                        <p>No of Listings : {{ $airbnbs->total() }}</p>
                                    </div>
                                   <div>
                                    <a href="{{ route('agent.add-airbnb') }}" class="btn btn-primary d-inline-flex align-items-center me-0"><i class="isax isax-add me-1 fs-16"></i>Add Listing</a>
                                   </div>
                                </div>
                            </div>
                            <div class="row justify-content-center">

                                @forelse($airbnbs as $airbnb)
                                <!-- Airbnb Grid -->
                                <div class="col-xxl-4 col-md-6 d-flex">
                                    <div class="place-item mb-4 flex-fill">
                                        <div class="place-img">
                                            <a href="{{url('villa-details/' . $airbnb->id)}}">
                                                <img src="{{ $airbnb->featured_image ? asset('storage/' . $airbnb->featured_image) : ($airbnb->image ? asset('storage/' . $airbnb->image) : URL::asset('build/img/hotels/hotel-02.jpg')) }}" class="img-fluid" alt="img">
                                            </a>
                                            <div class="fav-icon">
                                                <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $airbnb->property_type ?? 'airbnb')) }}</span>
                                            </div>
                                            <div class="edit-delete-item d-flex align-items-center">
                                                <a href="{{ route('agent.airbnb.edit', $airbnb->id) }}" class="me-2 d-inline-flex align-items-center justify-content-center"><i class="isax isax-edit"></i></a>
                                                <a href="#" class="d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#delete-airbnb-{{ $airbnb->id }}"><i class="isax isax-trash"></i></a>
                                            </div>
                                        </div>
                                        <div class="place-content">
                                            <h5 class="text-truncate mb-1"><a href="{{url('villa-details/' . $airbnb->id)}}">{{ $airbnb->name }}</a></h5>
                                            <p class="d-flex align-items-center mb-2"><i class="isax isax-location5 me-2"></i>{{ $airbnb->city }}</p>
                                            <div class="d-flex align-items-center mb-2 text-muted">
                                                <span class="me-3"><i class="isax isax-user me-1"></i>{{ $airbnb->max_guests ?? 2 }} guests</span>
                                                <span class="me-3"><i class="isax isax-home me-1"></i>{{ $airbnb->bedrooms ?? 1 }} bed</span>
                                                <span><i class="ti ti-bath me-1"></i>{{ $airbnb->bathrooms ?? 1 }} bath</span>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <div class="d-flex flex-wrap align-items-center me-2">
                                                    <h5 class="text-primary">${{ number_format($airbnb->price, 0) }} <span class="fs-14 text-gray-6 fw-normal">/ night</span></h5>
                                                </div>
                                                <div class="d-flex align-items-center lh-1">
                                                    <span class="badge {{ ($airbnb->is_active ?? true) ? 'bg-success' : 'bg-secondary' }}">{{ ($airbnb->is_active ?? true) ? 'Active' : 'Inactive' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Airbnb Grid -->

                                <!-- Delete Modal for Airbnb -->
                                <div class="modal fade" id="delete-airbnb-{{ $airbnb->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header border-0">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center pb-4">
                                                <div class="mb-4">
                                                    <i class="isax isax-trash text-danger" style="font-size: 48px;"></i>
                                                </div>
                                                <h4>Delete Listing?</h4>
                                                <p class="text-muted">Are you sure you want to delete "{{ $airbnb->name }}"? This action cannot be undone.</p>
                                                <form action="{{ route('agent.airbnb.destroy', $airbnb->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No vacation rentals found. <a href="{{ route('agent.add-airbnb') }}">Add your first Airbnb listing</a></div>
                                </div>
                                @endforelse

                                @if($airbnbs->hasPages())
                                <div class="col-md-12">
                                    <nav class="pagination-nav">
                                        {{ $airbnbs->links() }}
                                    </nav>
                                </div>
                                @endif
                            </div>
                        </div>
                        <!-- /Airbnb list -->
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
