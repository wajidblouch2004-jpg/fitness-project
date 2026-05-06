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


<!-- resources/views/index.blade.php mein carousel wala hissa -->

<!-- Carousel Start -->
<div class="header-carousel owl-carousel overflow-hidden bg-dark">
    @php
    $slides = \App\Models\HeroSlide::where('is_active', 1)
    ->orderBy('sort_order', 'asc')
    ->get();
    @endphp

    @forelse($slides as $slide)
    <div class="header-carousel-item hero-section"
        style="background-image: url('{{ asset('storage/' . $slide->image) }}'); 
                background-size: cover; 
                background-position: center;
                min-height: 100vh;">
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-4 align-items-center" style="min-height: 100vh;">
                    <div class="col-lg-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-start">
                            @if($slide->subtitle)
                            <h4 class="text-primary text-uppercase fw-bold mb-4">{{ $slide->subtitle }}</h4>
                            @else
                            <h4 class="text-primary text-uppercase fw-bold mb-4">Welcome to our fitness Center</h4>
                            @endif
                            <h1 class="display-1 text-white mb-4">{{ $slide->title }}</h1>
                            @if($slide->description)
                            <p class="mb-5 fs-5">{{ $slide->description }}</p>
                            @endif
                            <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                @if($slide->btn1_text)
                                <a class="btn btn-dark py-3 px-4 px-md-5 me-2" href="{{ $slide->btn1_url ?? '#' }}">
                                    <i class="fas fa-play-circle me-2"></i><span>{{ $slide->btn1_text }}</span>
                                </a>
                                @else
                                <a class="btn btn-dark py-3 px-4 px-md-5 me-2" href="#">
                                    <i class="fas fa-play-circle me-2"></i><span>Watch Video</span>
                                </a>
                                @endif
                                @if($slide->btn2_text)
                                <a class="btn btn-primary py-3 px-4 px-md-5 ms-2" href="{{ $slide->btn2_url ?? '#' }}">
                                    <span>{{ $slide->btn2_text }}</span>
                                </a>
                                @else
                                <a class="btn btn-primary py-3 px-4 px-md-5 ms-2" href="#">
                                    <span>Learn More</span>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="header-carousel-item hero-section" style="min-height: 100vh;">
        <div class="hero-bg-half-1"></div>
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-4 align-items-center" style="min-height: 100vh;">
                    <div class="col-lg-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-start">
                            <h4 class="text-primary text-uppercase fw-bold mb-4">Welcome to our fitness Center</h4>
                            <h1 class="display-1 text-white mb-4">The best gym center is now in your city</h1>
                            <p class="mb-5 fs-5">Lorem Ipsum is simply dummy text...</p>
                            <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                <a class="btn btn-dark py-3 px-4 px-md-5 me-2" href="#"><i class="fas fa-play-circle me-2"></i><span>Watch Video</span></a>
                                <a class="btn btn-primary py-3 px-4 px-md-5 ms-2" href="#"><span>Learn More</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>
<!-- Carousel End -->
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
<!-- Features End -->
<!-- Courses Start -->
<div class="container-fluid courses overflow-hidden py-5">
    <div class="container py-5">
        @php
        $courses = \App\Models\Course::where('is_active', 1)
        ->orderBy('sort_order')
        ->get();
        @endphp

        @if($courses->count() > 0)
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary"> Our Courses</h4>
            <h1 class="display-4 text-white mb-4">Out Our Highlights Below</h1>
            <p class="text-white mb-0">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Tenetur adipisci facilis cupiditate recusandae aperiam temporibus corporis itaque quis facere, numquam, ad culpa deserunt sint dolorem autem obcaecati, ipsam mollitia hic.</p>
        </div>
        <div class="row gy-4 gx-0 justify-content-center">
            @foreach($courses as $course)
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="{{ ($loop->iteration % 3 == 0) ? '0.6s' : (($loop->iteration % 3 == 2) ? '0.4s' : '0.2s') }}">
                <div class="courses-item">
                    <div class="courses-item-inner p-4">
                        <div class="d-flex justify-content-between mb-4">
                            <div class="courses-icon-img p-3">
                                <img src="{{ asset('assets/img/icon-' . (($loop->iteration % 6) + 1) . '.png') }}" class="img-fluid" alt="{{ $course->title }}">
                            </div>
                            <div class="data-info d-flex flex-column">
                                <div class="courses-trainer d-flex align-items-center mb-1">
                                    <i class="fas fa-user me-2 text-white"></i>
                                    <p class="mb-0">{{ $course->trainer_name }}</p>
                                </div>
                                <div class="courses-date">
                                    <p class="mb-1">Date: {{ $course->day }}</p>
                                    <p class="mb-0">Time: {{ $course->time }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Title & Read More Button now triggers the Modal directly via Bootstrap -->
                        <a href="#" class="d-inline-block h4 mb-3" data-bs-toggle="modal" data-bs-target="#courseModal{{ $course->id }}">{{ $course->title }}</a>
                        <p class="mb-4">{{ Str::limit($course->short_description, 80) }}</p>
                        <a href="#" class="btn btn-primary py-2 px-4" data-bs-toggle="modal" data-bs-target="#courseModal{{ $course->id }}"> <span>Read More</span></a>
                    </div>
                </div>
            </div>

            <!-- --- COURSE DETAIL MODAL (PHP LOOP VERSION) --- -->
            <!-- Har course ka alag modal bana rahe hain, data direct DB se yahan aa raha hai -->
            <div class="modal fade" id="courseModal{{ $course->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
                        <div class="modal-header" style="background: #D4145A; color: white; border: none;">
                            <!-- Course Title yahan aa raha hai -->
                            <h5 class="modal-title fw-bold">{{ $course->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1);"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div>
                                    <p class="mb-0 text-muted" style="font-size: 13px;">Trainer</p>
                                    <!-- Trainer Name yahan aa raha hai -->
                                    <h6 class="mb-0 fw-bold">{{ $course->trainer_name }}</h6>
                                </div>
                                <div class="ms-auto text-end">
                                    <div class="d-flex gap-3 text-muted" style="font-size: 14px;">
                                        <!-- Day & Time yahan aa rahe hain -->
                                        <span><i class="fas fa-calendar-day me-1 text-primary"></i> {{ $course->day }}</span>
                                        <span><i class="fas fa-clock me-1 text-primary"></i> {{ $course->time }}</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Full Description yahan aa raha hai, newlines ko <br> mein convert kar rahe hain -->
                            <div class="text-muted" style="line-height: 1.8;">
                                {!! nl2br($course->full_description) !!}
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- --- END MODAL --- -->

            @endforeach
        </div>
        @endif
    </div>
</div>
<!-- Courses End -->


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

@include('components.footer')