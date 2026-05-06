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
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">About Us</h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-primary">About</li>
            </ol>    
        </div>
    </div>
    <!-- Header End -->
<!-- About Start -->
<div class="container-fluid about pt-5">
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

<!-- Fitness Goal start -->
<div class="container-fluid goal pt-5">
    <div class="container pt-5">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="goal-content">
                    <!-- ✅ DYNAMIC TITLE -->
                    <h4 class="text-primary">
                        {{ App\Models\Setting::getValue('goal_title', 'Fitness Goal') }}
                    </h4>

                    <!-- ✅ DYNAMIC HEADING -->
                    <h1 class="display-4 mb-4">
                        {{ App\Models\Setting::getValue('goal_heading', 'Complete your possibilities, Achieve Your Fitness Goals.') }}
                    </h1>

                    <!-- ✅ DYNAMIC ITEM 1 -->
                    <div class="goal-item d-flex p-4">
                        <div class="d-flex me-4">
                            <div class="bg-primary d-inline p-3" style="width: 80px; height: 80px;">
                                <img src="{{ asset('assets/img/icon-1.png') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                        <div>
                            <h4>
                                {{ App\Models\Setting::getValue('goal_item1_title', 'Free Fitness Training') }}
                            </h4>
                            <p class="text-white mb-0">
                                {{ App\Models\Setting::getValue('goal_item1_desc', 'Lorem ipsum dolor sit amet consectetur...') }}
                            </p>
                        </div>
                    </div>

                    <!-- ✅ DYNAMIC ITEM 2 -->
                    <div class="goal-item d-flex p-4 mb-4">
                        <div class="d-flex me-4">
                            <div class="bg-primary d-inline p-3" style="width: 80px; height: 80px;">
                                <img src="{{ asset('assets/img/icon-6.png') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                        <div>
                            <h4>
                                {{ App\Models\Setting::getValue('goal_item2_title', 'Cardio and Strength') }}
                            </h4>
                            <p class="text-white mb-0">
                                {{ App\Models\Setting::getValue('goal_item2_desc', 'Lorem ipsum dolor sit amet consectetur...') }}
                            </p>
                        </div>
                    </div>

                    <div class="ms-1">
                        <a href="#" class="btn btn-primary py-3 px-5 ms-2">
                            <span>Read Details</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                <div class="h-100">
                    <!-- ✅ DYNAMIC IMAGE -->
                    @php $goalImg = App\Models\Setting::getValue('goal_image'); @endphp
                    <img src="{{ $goalImg ? asset('storage/' . $goalImg) : asset('assets/img/fitness-goal-banner.png') }}"
                        class="img-fluid h-100" style="object-fit: cover;" alt="">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fitness Goal End -->

<!-- Features Start -->
<div class="container-fluid feature bg-light py-5">
    <div class="container py-5">
        @php
        $features = \App\Models\Feature::where('is_active', 1)
        ->orderBy('sort_order')
        ->get();
        @endphp

        @if($features->count() > 0)
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">{{ App\Models\Setting::getValue('features_title', 'Why choose us?') }}</h4>
            <h1 class="display-4 mb-4">{{ App\Models\Setting::getValue('features_heading', 'Out Our Highlights Below') }}</h1>
            <p class="mb-4">{{ App\Models\Setting::getValue('features_description', 'Lorem ipsum dolor...') }}</p>
        </div>

        <div class="feature-carousel owl-carousel">
            @foreach($features as $feature)
            <div class="feature-item wow fadeInUp" data-wow-delay="{{ $loop->iteration * 0.2 }}s">
                <div class="feature-img">
                    <img src="{{ $feature->image ? asset('storage/' . $feature->image) : asset('assets/img/feature-' . $loop->iteration . '.jpg') }}"
                        class="img-fluid w-100" alt="">
                </div>
                <div class="feature-content p-4">
                    <h4 class="mb-3">{{ $feature->title }}</h4>
                    <p class="mb-4">{{ $feature->description }}</p>

                </div>
            </div>
            @endforeach
        </div>
        <div class="feature-shaps"></div>
        @endif
    </div>
</div>

@include('components.footer')