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
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Features</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-primary">Feature</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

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