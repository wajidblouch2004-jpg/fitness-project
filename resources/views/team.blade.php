@include('components.header')

<!-- Modal Search Start -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content rounded-0">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex align-items-center bg-primary">
                <div class="input-group w-75 mx-auto d-flex">
                    <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="btn bg-light border nput-group-text p-3"><i class="fa fa-search"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Search End -->

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Team</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-primary">Team</li>
        </ol>    
    </div>
</div>
<!-- Header End -->
<!-- Team Start -->
<div class="container-fluid team py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Our Trainer</h4>
            <h1 class="display-4 mb-4">Meet Our Amazing Team</h1>
            <p class="mb-0">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Tenetur adipisci facilis cupiditate recusandae aperiam temporibus corporis itaque quis facere, numquam, ad culpa deserunt sint dolorem autem obcaecati, ipsam mollitia hic.
            </p>
        </div>
        <div class="row gy-5 gy-lg-4 gx-4">
            @php
            $teamMembers = \App\Models\Team::active()
            ->ordered()
            ->get();
            @endphp

            @forelse($teamMembers as $member)
            <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="{{ $loop->iteration * 0.2 }}s">
                <div class="team-item">
                    <div class="team-img">
                        @if($member->image)
                        <img src="{{ asset('storage/' . $member->image) }}" class="img-fluid w-100" style="height: 300px; object-fit: cover;" alt="{{ $member->name }}">
                        @else
                        <img src="{{ asset('assets/img/team-' . (($loop->index % 4) + 1) . '.jpg') }}" class="img-fluid w-100" style="height: 300px; object-fit: cover;" alt="{{ $member->name }}">
                        @endif
                        <div class="team-icon">
                            @if($member->facebook_url)
                            <a href="{{ $member->facebook_url }}" target="_blank" class="btn btn-primary btn-sm-square"><i class="fab fa-facebook-f"></i></a>
                            @else
                            <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if($member->twitter_url)
                            <a href="{{ $member->twitter_url }}" target="_blank" class="btn btn-primary btn-sm-square"><i class="fab fa-twitter"></i></a>
                            @else
                            <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-twitter"></i></a>
                            @endif
                            @if($member->instagram_url)
                            <a href="{{ $member->instagram_url }}" target="_blank" class="btn btn-primary btn-sm-square"><i class="fab fa-instagram"></i></a>
                            @else
                            <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if($member->linkedin_url)
                            <a href="{{ $member->linkedin_url }}" target="_blank" class="btn btn-primary btn-sm-square"><i class="fab fa-linkedin-in"></i></a>
                            @else
                            <a href="#" class="btn btn-primary btn-sm-square"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                        </div>
                    </div>
                    <div class="team-content">
                        <h4>{{ $member->name }}</h4>
                        <p class="mb-0">{{ $member->profession ?? 'Professional' }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3 d-block"></i>
                <h5 class="text-muted">No team members available yet.</h5>
            </div>
            @endforelse
        </div>
    </div>
</div>
<!-- Team End -->

<!-- About Start -->
<div class="container-fluid mb-5 about pt-5">
    <div class="container pt-5">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-content h-100">
                    <h4 class="text-primary">{{ App\Models\Setting::getValue('about_title', 'About Fitness Center') }}</h4>
                    <h1 class="display-4 text-white mb-4">{{ App\Models\Setting::getValue('about_heading', 'We are the best...') }}</h1>
                    <p class="mb-4">{{ App\Models\Setting::getValue('about_description', '') }}</p>

                    <div class="tab-class pb-4">
                        <ul class="nav d-flex mb-2">
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2 active" data-bs-toggle="pill" href="#tab-1">
                                    <span style="width: 150px;">Our Mission</span>
                                </a>
                            </li>
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2 mx-3" data-bs-toggle="pill" href="#tab-2">
                                    <span style="width: 150px;">Our Vision</span>
                                </a>
                            </li>
                            <li class="nav-item mb-3">
                                <a class="d-flex py-2" data-bs-toggle="pill" href="#tab-3">
                                    <span style="width: 150px;">Our Goal</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div id="tab-1" class="tab-pane fade show p-0 active">
                                <div class="d-flex align-items-center border-top border-bottom py-4">
                                    <span class="fas fa-rocket text-white fa-4x me-4"></span>
                                    <p class="mb-0">{{ App\Models\Setting::getValue('about_mission', '') }}</p>
                                </div>
                            </div>
                            <div id="tab-2" class="tab-pane fade show p-0">
                                <div class="d-flex align-items-center border-top border-bottom py-4">
                                    <span class="fas fa-rocket text-white fa-4x me-4"></span>
                                    <p class="mb-0">{{ App\Models\Setting::getValue('about_vision', '') }}</p>
                                </div>
                            </div>
                            <div id="tab-3" class="tab-pane fade show p-0">
                                <div class="d-flex align-items-center border-top border-bottom py-4">
                                    <span class="fas fa-rocket text-white fa-4x me-4"></span>
                                    <p class="mb-0">{{ App\Models\Setting::getValue('about_goal', '') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 align-items-center">
                        <div class="col-sm-6">
                            <a href="#" class="btn btn-primary py-3 px-5"><span>Make Appointment</span></a>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex flex-shrink-0 ps-4">
                                <a href="#" class="btn btn-light btn-lg-square position-relative wow tada" data-wow-delay=".9s">
                                    <i class="fa fa-phone-alt fa-2x"></i>
                                </a>
                                <div class="d-flex flex-column ms-3">
                                    <span>Call to Our Experts</span>
                                    <a href="tel:{{ App\Models\Setting::getValue('about_phone', '') }}">
                                        <span class="text-white">Free: {{ App\Models\Setting::getValue('about_phone', '+01234567890') }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="about-img h-100">
                    <div class="about-img-inner d-flex h-100">
                        @php $aboutImg = App\Models\Setting::getValue('about_image'); @endphp
                        <img src="{{ $aboutImg ? asset('storage/' . $aboutImg) : asset('assets/img/about-2.png') }}"
                            class="img-fluid w-100" style="object-fit: cover;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

@include('components.footer')