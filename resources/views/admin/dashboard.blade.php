@include('components.header')

<input type="hidden" id="csrf_token" value="{{ csrf_token() }}">

<style>
    :root {
        --admin-primary: #D4145A;
        --admin-dark: #1a1a2e;
        --admin-text: #a0a0b8;
    }

    .admin-wrapper {
        display: flex;
        min-height: 80vh;
        background: #f4f6f9;
        margin: 0 auto;
        max-width: 1400px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .admin-sidebar {
        width: 280px;
        background: var(--admin-dark);
        color: #fff;
        padding: 30px 0;
        flex-shrink: 0;
    }

    .admin-sidebar h4 {
        color: var(--admin-primary);
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .admin-nav-link {
        display: flex;
        align-items: center;
        padding: 15px 25px;
        color: var(--admin-text);
        text-decoration: none;
        font-size: 15px;
        border-left: 4px solid transparent;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .admin-nav-link:hover,
    .admin-nav-link.active {
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        border-left-color: var(--admin-primary);
    }

    .admin-nav-link i {
        width: 30px;
        margin-right: 15px;
        font-size: 16px;
    }

    .admin-content-area {
        flex-grow: 1;
        padding: 40px;
        background: #fff;
        overflow-y: auto;
    }

    .admin-tab-pane {
        display: none;
        animation: fadeIn 0.3s ease-in-out;
    }

    .admin-tab-pane.active {
        display: block;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .admin-form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s;
        background: #f9f9f9;
    }

    .admin-form-control:focus {
        outline: none;
        border-color: var(--admin-primary);
        box-shadow: 0 0 0 3px rgba(212, 20, 90, 0.1);
        background: #fff;
    }

    .admin-label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        color: #333;
        font-size: 14px;
    }

    .admin-btn {
        background: var(--admin-primary);
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .admin-btn:hover {
        background: #b8103f;
    }

    .slide-list-item {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
        background: #fff;
    }

    .slide-list-item:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-color: var(--admin-primary);
    }

    .slide-list-item.inactive {
        background: #f8f9fa;
        opacity: 0.6;
    }

    .slide-number-badge {
        background: var(--admin-primary);
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    .modal {
        z-index: 1060 !important;
    }

    .modal-backdrop {
        z-index: 1055 !important;
    }

    .modal-dialog {
        max-width: 750px;
        margin: 1.75rem auto;
    }

    .modal-body {
        max-height: 60vh;
        overflow-y: auto !important;
        padding: 20px !important;
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
        padding: 12px 20px !important;
        background: #fff;
    }

    .img-upload-box {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 25px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #fafafa;
        position: relative;
    }

    .img-upload-box:hover {
        border-color: var(--admin-primary);
        background: #fff0f5;
    }

    .img-upload-box input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 10;
    }

    .img-upload-box.has-file {
        border-color: #198754;
        background: #f0fff4;
    }

    @media (max-width: 991px) {
        .admin-wrapper {
            flex-direction: column;
        }

        .admin-sidebar {
            width: 100%;
            padding: 15px 0;
        }

        .admin-nav-link {
            padding: 10px 20px;
            font-size: 14px;
            border-left: none;
            border-bottom: 2px solid transparent;
        }

        .admin-nav-link.active {
            border-bottom-color: var(--admin-primary);
            border-left-color: transparent;
        }

        .admin-content-area {
            padding: 20px;
            max-height: none;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="admin-wrapper">

        <!-- Sidebar -->
        <div class="admin-sidebar">
            <h4><i class="fas fa-cogs me-2"></i>WEB EDITOR</h4>
            <a class="admin-nav-link active" data-tab="home"><i class="fas fa-home"></i> Home Page</a>
            <a class="admin-nav-link" data-tab="about"><i class="fas fa-info-circle"></i> About Page</a>
            <a class="admin-nav-link" data-tab="goal"><i class="fas fa-bullseye"></i> Fitness Goal</a>

            <a class="admin-nav-link" data-tab="features"><i class="fas fa-star"></i> Features</a>
            <a class="admin-nav-link" data-tab="courses"><i class="fas fa-graduation-cap"></i> Courses</a>
            <a class="admin-nav-link" data-tab="team"><i class="fas fa-users"></i> Team Page</a>

            <a class="admin-nav-link" data-tab="contact"><i class="fas fa-envelope"></i> Contact Page</a>
            <div style="border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 25px;"></div>
            <a class="admin-nav-link" data-tab="footer"><i class="fas fa-shoe-prints"></i> Footer Settings</a>
            <a class="admin-nav-link" data-tab="profile"><i class="fas fa-user-circle"></i> My Profile</a>
            <li class="nav-item mt-2">
                <a class="nav-link text-danger px-3" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            </li>
        </div>

        <!-- Content Area -->
        <div class="admin-content-area">

            @if(session('success'))
            <div class="alert alert-success" style="font-size:14px;">
                <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-sm float-end" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger" style="font-size:13px; padding:10px;">
                <ul class="mb-0" style="padding-left:15px;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close btn-close-sm float-end" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- ========== HOME TAB ========== -->
            <div class="admin-tab-pane active" id="tab-home">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold"><i class="fas fa-images me-2" style="color:var(--admin-primary)"></i>Home Carousel</h4>
                        <small class="text-muted">Manage your homepage hero slides</small>
                    </div>
                    <button type="button" class="admin-btn" data-bs-toggle="modal" data-bs-target="#addSlideModal"><i class="fas fa-plus me-2"></i>Add New Slide</button>
                </div>
                <div id="slidesList">
                    @forelse($slides as $slide)
                    <div class="slide-list-item {{ !$slide->is_active ? 'inactive' : '' }}" data-id="{{ $slide->id }}">
                        <div class="d-flex align-items-start gap-3">
                            <div class="slide-number-badge">{{ $loop->iteration }}</div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        @if($slide->subtitle)<small class="text-primary fw-bold text-uppercase">{{ $slide->subtitle }}</small>@endif
                                        <h6 class="mb-0 fw-bold text-dark">{{ $slide->title }}</h6>
                                    </div>
                                    <span class="badge {{ $slide->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor:pointer;" onclick="toggleSlide({{ $slide->id }})">{{ $slide->is_active ? 'Active' : 'Inactive' }}</span>
                                </div>
                                @if($slide->description)<p class="text-muted mb-2" style="font-size:13px;">{{ Str::limit($slide->description, 100) }}</p>@endif
                                <div class="d-flex gap-2 flex-wrap">
                                    @if($slide->btn1_text)<span class="badge bg-dark">{{ $slide->btn1_text }}</span>@endif
                                    @if($slide->btn2_text)<span class="badge bg-primary">{{ $slide->btn2_text }}</span>@endif
                                    @if($slide->image)<span class="badge bg-light text-dark"><i class="fas fa-image me-1"></i>Image uploaded</span>@else<span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i>No image</span>@endif
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="editSlide({{ $slide->id }})"><i class="fas fa-pen me-1"></i>Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSlide({{ $slide->id }}, '{{ Str::limit($slide->title, 25) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5"><i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No slides yet</h5>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- ========== ABOUT TAB ========== -->
            <div class="admin-tab-pane" id="tab-about">
                <h4 class="mb-4 text-dark"><i class="fas fa-info-circle me-2" style="color:var(--admin-primary)"></i>Edit About Page</h4>
                <form action="{{ route('settings.about.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3"><label class="admin-label">Title</label><input type="text" name="about_title" class="admin-form-control" value="{{ App\Models\Setting::getValue('about_title', 'About Fitness Center') }}"></div>
                    <div class="mb-3"><label class="admin-label">Heading</label><input type="text" name="about_heading" class="admin-form-control" value="{{ App\Models\Setting::getValue('about_heading', 'We are the best...') }}"></div>
                    <div class="mb-3"><label class="admin-label">Mission</label><textarea name="about_mission" class="admin-form-control" rows="2">{{ App\Models\Setting::getValue('about_mission') }}</textarea></div>
                    <div class="mb-3"><label class="admin-label">Vision</label><textarea name="about_vision" class="admin-form-control" rows="2">{{ App\Models\Setting::getValue('about_vision') }}</textarea></div>
                    <div class="mb-3"><label class="admin-label">Goal</label><textarea name="about_goal" class="admin-form-control" rows="2">{{ App\Models\Setting::getValue('about_goal') }}</textarea></div>
                    <div class="mb-3"><label class="admin-label">Phone</label><input type="text" name="about_phone" class="admin-form-control" value="{{ App\Models\Setting::getValue('about_phone', '+01234567890') }}"></div>
                    <div class="mb-3">
                        <label class="admin-label">Image</label>
                        @php $img = App\Models\Setting::getValue('about_image'); @endphp
                        @if($img)<div class="mb-2"><img src="{{ asset('storage/' . $img) }}" style="height:80px;"></div>@endif
                        <input type="file" name="about_image" class="admin-form-control">
                    </div>
                    <button type="submit" class="admin-btn w-100"><i class="fas fa-save me-2"></i>Save About Page</button>
                </form>
            </div>

            <!-- ========== GOAL TAB ========== -->
            <div class="admin-tab-pane" id="tab-goal">
                <h4 class="mb-4 text-dark"><i class="fas fa-bullseye me-2" style="color:var(--admin-primary)"></i>Edit Fitness Goal</h4>
                <form action="{{ route('settings.goal.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="admin-label">Section Title</label><input type="text" name="goal_title" class="admin-form-control" value="{{ App\Models\Setting::getValue('goal_title', 'Fitness Goal') }}"></div>
                        <div class="col-md-6"><label class="admin-label">Main Heading</label><input type="text" name="goal_heading" class="admin-form-control" value="{{ App\Models\Setting::getValue('goal_heading', 'Complete your possibilities, Achieve Your Fitness Goals.') }}"></div>
                    </div>
                    <hr class="my-3">
                    <h6 class="text-muted mb-3">Goal Items</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="admin-label">Item 1 Title</label><input type="text" name="goal_item1_title" class="admin-form-control" value="{{ App\Models\Setting::getValue('goal_item1_title', 'Free Fitness Training') }}"></div>
                        <div class="col-md-6"><label class="admin-label">Item 1 Description</label><input type="text" name="goal_item1_desc" class="admin-form-control" value="{{ App\Models\Setting::getValue('goal_item1_desc', 'Lorem ipsum dolor sit amet consectetur...') }}"></div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="admin-label">Item 2 Title</label><input type="text" name="goal_item2_title" class="admin-form-control" value="{{ App\Models\Setting::getValue('goal_item2_title', 'Cardio and Strength') }}"></div>
                        <div class="col-md-6"><label class="admin-label">Item 2 Description</label><input type="text" name="goal_item2_desc" class="admin-form-control" value="{{ App\Models\Setting::getValue('goal_item2_desc', 'Lorem ipsum dolor sit amet consectetur...') }}"></div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="admin-label">Goal Image</label>
                            @php $goalImg = App\Models\Setting::getValue('goal_image'); @endphp
                            @if($goalImg)<div class="mb-2"><img src="{{ asset('storage/' . $goalImg) }}" style="max-height:80px;" class="img-thumbnail"></div>@endif
                            <input type="file" name="goal_image" class="admin-form-control" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" class="admin-btn w-100"><i class="fas fa-save me-2"></i>Save Fitness Goal</button>
                </form>
            </div>
            <!-- ========== COURSES TAB ========== -->
            <div class="admin-tab-pane" id="tab-courses">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold"><i class="fas fa-graduation-cap me-2" style="color:var(--admin-primary)"></i>Courses</h4>
                        <small class="text-muted">Manage your courses dynamically</small>
                    </div>
                    <button type="button" class="admin-btn" data-bs-toggle="modal" data-bs-target="#addCourseModal"><i class="fas fa-plus me-2"></i>Add New Course</button>
                </div>
                <div id="coursesList">
                    @php $courses = \App\Models\Course::orderBy('sort_order')->get(); @endphp
                    @forelse($courses as $course)
                    <div class="slide-list-item {{ !$course->is_active ? 'inactive' : '' }}" data-id="{{ $course->id }}">
                        <div class="d-flex align-items-start gap-3">
                            <div class="slide-number-badge">{{ $loop->iteration }}</div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $course->title }}</h6>
                                    </div>
                                    <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor:pointer;" onclick="toggleCourse({{ $course->id }})">{{ $course->is_active ? 'Active' : 'Inactive' }}</span>
                                </div>
                                <div class="d-flex gap-2 flex-wrap mb-2">
                                    <span class="badge bg-light text-dark"><i class="fas fa-user me-1"></i>{{ $course->trainer_name }}</span>
                                    <span class="badge bg-light text-dark"><i class="fas fa-calendar me-1"></i>{{ $course->day }}</span>
                                    <span class="badge bg-light text-dark"><i class="fas fa-clock me-1"></i>{{ $course->time }}</span>
                                </div>
                                @if($course->short_description)<p class="text-muted mb-0" style="font-size:13px;">{{ Str::limit($course->short_description, 100) }}</p>@endif
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="editCourse({{ $course->id }})"><i class="fas fa-pen me-1"></i>Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCourse({{ $course->id }}, '{{ Str::limit(addslashes($course->title), 25) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5"><i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No courses yet</h5>
                    </div>
                    @endforelse
                </div>
            </div>
            <!-- ADD COURSE MODAL -->
            <div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2" style="color:var(--admin-primary)"></i>Add New Course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">@csrf
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12"><label class="admin-label">Course Title <span class="text-danger">*</span></label><input type="text" name="title" class="admin-form-control" required></div>
                                    <div class="col-12"><label class="admin-label">Short Description <span class="text-danger">*</span></label><textarea name="short_description" class="admin-form-control" rows="2" required></textarea></div>
                                    <div class="col-12"><label class="admin-label">Full Description <span class="text-danger">*</span></label><textarea name="full_description" class="admin-form-control" rows="4" required></textarea></div>
                                    <div class="col-md-6"><label class="admin-label">Trainer Name <span class="text-danger">*</span></label><input type="text" name="trainer_name" class="admin-form-control" required></div>
                                    <div class="col-md-6">
                                        <label class="admin-label">Trainer Image</label>
                                        <div class="img-upload-box" id="addCourseTrainerImgBox">
                                            <input type="file" name="trainer_image" id="addCourseTrainerImage" accept="image/*" onchange="addCourseTrainerFileName(this)">
                                            <div id="addCourseTrainerImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                                <p class="text-muted mb-1" style="font-size:14px;">Upload trainer photo</p>
                                            </div>
                                            <div id="addCourseTrainerImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                                <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="addCourseTrainerImgText"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6"><label class="admin-label">Day <span class="text-danger">*</span></label>
                                        <select name="day" class="admin-form-control" required>
                                            <option value="">Select Day</option>
                                            <option value="Monday">Monday</option>
                                            <option value="Tuesday">Tuesday</option>
                                            <option value="Wednesday">Wednesday</option>
                                            <option value="Thursday">Thursday</option>
                                            <option value="Friday">Friday</option>
                                            <option value="Saturday">Saturday</option>
                                            <option value="Sunday">Sunday</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6"><label class="admin-label">Time <span class="text-danger">*</span></label><input type="text" name="time" class="admin-form-control" placeholder="e.g., 06.00 - 07.00" required></div>
                                    <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" class="admin-form-control" value="0" min="0"></div>
                                    <div class="col-6"><label class="admin-label">Status</label>
                                        <div class="form-check form-switch mt-2"><input type="checkbox" name="is_active" class="form-check-input" value="1" checked><label class="form-check-label">Active</label></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn"><i class="fas fa-save me-2"></i>Save Course</button></div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- EDIT COURSE MODAL -->
            <div class="modal fade" id="editCourseModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class="fas fa-pen-to-square me-2" style="color:var(--admin-primary)"></i>Edit Course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="editCourseForm" method="POST" enctype="multipart/form-data">@csrf @method('PUT')<input type="hidden" name="course_id" id="editCourseId">
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12"><label class="admin-label">Course Title <span class="text-danger">*</span></label><input type="text" name="title" id="eCourseTitle" class="admin-form-control" required></div>
                                    <div class="col-12"><label class="admin-label">Short Description <span class="text-danger">*</span></label><textarea name="short_description" id="eCourseShortDesc" class="admin-form-control" rows="2" required></textarea></div>
                                    <div class="col-12"><label class="admin-label">Full Description <span class="text-danger">*</span></label><textarea name="full_description" id="eCourseFullDesc" class="admin-form-control" rows="4" required></textarea></div>
                                    <div class="col-md-6"><label class="admin-label">Trainer Name <span class="text-danger">*</span></label><input type="text" name="trainer_name" id="eCourseTrainerName" class="admin-form-control" required></div>
                                    <div class="col-md-6">
                                        <label class="admin-label">Current Trainer Image</label>
                                        <div id="currentCourseTrainerImage" class="mb-2 d-none"><img src="" id="currentCourseTrainerImgSrc" style="max-height:80px;" class="img-thumbnail rounded-circle"></div>
                                        <div id="noCourseTrainerImage" class="mb-2 text-muted small"><i class="fas fa-times-circle me-1"></i>No image</div>
                                        <label class="admin-label mt-2">Change Trainer Image</label>
                                        <div class="img-upload-box" id="editCourseTrainerImgBox">
                                            <input type="file" name="trainer_image" id="editCourseTrainerImage" accept="image/*" onchange="editCourseTrainerFileName(this)">
                                            <div id="editCourseTrainerImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                                <p class="text-muted mb-1" style="font-size:14px;">Click to change</p>
                                            </div>
                                            <div id="editCourseTrainerImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                                <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="editCourseTrainerImgText"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6"><label class="admin-label">Day <span class="text-danger">*</span></label>
                                        <select name="day" id="eCourseDay" class="admin-form-control" required>
                                            <option value="">Select Day</option>
                                            <option value="Monday">Monday</option>
                                            <option value="Tuesday">Tuesday</option>
                                            <option value="Wednesday">Wednesday</option>
                                            <option value="Thursday">Thursday</option>
                                            <option value="Friday">Friday</option>
                                            <option value="Saturday">Saturday</option>
                                            <option value="Sunday">Sunday</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6"><label class="admin-label">Time <span class="text-danger">*</span></label><input type="text" name="time" id="eCourseTime" class="admin-form-control" placeholder="e.g., 06.00 - 07.00" required></div>
                                    <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" id="eCourseSort" class="admin-form-control" min="0"></div>
                                    <div class="col-6"><label class="admin-label">Status</label>
                                        <div class="form-check form-switch mt-2"><input type="checkbox" name="is_active" id="eCourseActive" class="form-check-input" value="1"><label class="form-check-label">Active</label></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn"><i class="fas fa-save me-2"></i>Update Course</button></div>
                        </form>
                    </div>
                </div>
            </div>


            <!-- ========== FEATURES TAB ========== -->
            <div class="admin-tab-pane" id="tab-features">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold"><i class="fas fa-star me-2" style="color:var(--admin-primary)"></i>Features</h4>
                        <small class="text-muted">Manage your features carousel</small>
                    </div>
                    <button type="button" class="admin-btn" data-bs-toggle="modal" data-bs-target="#addFeatureModal"><i class="fas fa-plus me-2"></i>Add New Feature</button>
                </div>
                <div id="featuresList">
                    @php $features = \App\Models\Feature::orderBy('sort_order')->get(); @endphp
                    @forelse($features as $feature)
                    <div class="slide-list-item {{ !$feature->is_active ? 'inactive' : '' }}" data-id="{{ $feature->id }}">
                        <div class="d-flex align-items-start gap-3">
                            <div class="slide-number-badge">{{ $loop->iteration }}</div>
                            @if($feature->image)
                            <img src="{{ asset('storage/' . $feature->image) }}" alt="{{ $feature->title }}" style="height:70px; width:70px; object-fit:cover; border-radius:10px; flex-shrink:0; border:2px solid #e0e0e0;">
                            @else
                            <div style="height:70px; width:70px; background:#f0f0f0; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; border:2px solid #e0e0e0;"><i class="fas fa-image text-muted"></i></div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $feature->title }}</h6>
                                    </div>
                                    <span class="badge {{ $feature->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor:pointer;" onclick="toggleFeature({{ $feature->id }})">{{ $feature->is_active ? 'Active' : 'Inactive' }}</span>
                                </div>
                                @if($feature->description)<p class="text-muted mb-2" style="font-size:13px;">{{ Str::limit($feature->description, 100) }}</p>@endif
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="editFeature({{ $feature->id }})"><i class="fas fa-pen me-1"></i>Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteFeature({{ $feature->id }}, '{{ Str::limit($feature->title, 25) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5"><i class="fas fa-star fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No features yet</h5>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="admin-tab-pane" id="tab-team">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold"><i class="fas fa-users me-2" style="color:var(--admin-primary)"></i>Team Members</h4>
                        <small class="text-muted">Manage your team members with images and social links</small>
                    </div>
                    <button type="button" class="admin-btn" data-bs-toggle="modal" data-bs-target="#addTeamModal"><i class="fas fa-plus me-2"></i>Add New Member</button>
                </div>
                <div id="teamList">
                    @php $teamMembers = \App\Models\Team::orderBy('sort_order')->get(); @endphp
                    @forelse($teamMembers as $member)
                    <div class="slide-list-item {{ !$member->is_active ? 'inactive' : '' }}" data-id="{{ $member->id }}">
                        <div class="d-flex align-items-start gap-3">
                            <div class="slide-number-badge">{{ $loop->iteration }}</div>
                            <!-- Image Preview in List -->
                            @if($member->image)
                            <div style="width: 50px; height: 50px; flex-shrink: 0;">
                                <img src="{{ asset('storage/' . $member->image) }}" class="img-fluid rounded-circle" alt="{{ $member->name }}">
                            </div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $member->name }}</h6>
                                    </div>
                                    <span class="badge {{ $member->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor:pointer;" onclick="toggleTeam({{ $member->id }})">{{ $member->is_active ? 'Active' : 'Inactive' }}</span>
                                </div>
                                <div class="d-flex gap-2 flex-wrap mb-2">
                                    @if($member->profession)<span class="badge bg-light text-dark"><i class="fas fa-briefcase me-1"></i>{{ $member->profession }}</span>@endif
                                    @if($member->image)<span class="badge bg-light text-dark"><i class="fas fa-image me-1"></i>Image</span>@endif
                                </div>
                                <div class="d-flex gap-1 flex-wrap">
                                    @if($member->facebook_url)<a href="{{ $member->facebook_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-facebook me-1"></i>Facebook</a>@endif
                                    @if($member->twitter_url)<a href="{{ $member->twitter_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-twitter me-1"></i>Twitter</a>@endif
                                    @if($member->instagram_url)<a href="{{ $member->instagram_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-instagram me-1"></i>Instagram</a>@endif
                                    @if($member->linkedin_url)<a href="{{ $member->linkedin_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-linkedin me-1"></i>LinkedIn</a>@endif
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="editTeam({{ $member->id }})"><i class="fas fa-pen me-1"></i>Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteTeam({{ $member->id }}, '{{ Str::limit($member->name, 25) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5"><i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No team members yet</h5>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- ============================================ -->
            <!-- TEAM MODALS -->
            <!-- ============================================ -->

            <!-- ========== TEAM TAB ========== -->
            <div class="admin-tab-pane" id="tab-team">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 text-dark fw-bold"><i class="fas fa-users me-2" style="color:var(--admin-primary)"></i>Team Members</h4>
                        <small class="text-muted">Manage your team members with images and social links</small>
                    </div>
                    <button type="button" class="admin-btn" data-bs-toggle="modal" data-bs-target="#addTeamModal"><i class="fas fa-plus me-2"></i>Add New Member</button>
                </div>
                <div id="teamList">
                    @php $teamMembers = \App\Models\Team::orderBy('sort_order')->get(); @endphp
                    @forelse($teamMembers as $member)
                    <div class="slide-list-item {{ !$member->is_active ? 'inactive' : '' }}" data-id="{{ $member->id }}">
                        <div class="d-flex align-items-start gap-3">
                            <div class="slide-number-badge">{{ $loop->iteration }}</div>
                            <!-- Image Preview in List -->
                            @if($member->image)
                            <div style="width: 50px; height: 50px; flex-shrink: 0;">
                                <img src="{{ asset('storage/' . $member->image) }}" class="img-fluid rounded-circle" alt="{{ $member->name }}">
                            </div>
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $member->name }}</h6>
                                    </div>
                                    <span class="badge {{ $member->is_active ? 'bg-success' : 'bg-secondary' }}" style="cursor:pointer;" onclick="toggleTeam({{ $member->id }})">{{ $member->is_active ? 'Active' : 'Inactive' }}</span>
                                </div>
                                <div class="d-flex gap-2 flex-wrap mb-2">
                                    @if($member->profession)<span class="badge bg-light text-dark"><i class="fas fa-briefcase me-1"></i>{{ $member->profession }}</span>@endif
                                    @if($member->image)<span class="badge bg-light text-dark"><i class="fas fa-image me-1"></i>Image</span>@endif
                                </div>
                                <div class="d-flex gap-1 flex-wrap">
                                    @if($member->facebook_url)<a href="{{ $member->facebook_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-facebook me-1"></i>Facebook</a>@endif
                                    @if($member->twitter_url)<a href="{{ $member->twitter_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-twitter me-1"></i>Twitter</a>@endif
                                    @if($member->instagram_url)<a href="{{ $member->instagram_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-instagram me-1"></i>Instagram</a>@endif
                                    @if($member->linkedin_url)<a href="{{ $member->linkedin_url }}" target="_blank" class="badge bg-info text-white"><i class="fab fa-linkedin me-1"></i>LinkedIn</a>@endif
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="editTeam({{ $member->id }})"><i class="fas fa-pen me-1"></i>Edit</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteTeam({{ $member->id }}, '{{ Str::limit($member->name, 25) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5"><i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No team members yet</h5>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- ============================================ -->
            <!-- TEAM MODALS -->
            <!-- ============================================ -->

            <!-- ADD TEAM MODAL -->
            <div class="modal fade" id="addTeamModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Add New Team Member</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">@csrf
                            <div class="modal-body">
                                <div class="mb-3"><label class="admin-label">Name <span class="text-danger">*</span></label><input type="text" name="name" class="admin-form-control" required></div>
                                <div class="mb-3"><label class="admin-label">Profession</label><input type="text" name="profession" class="admin-form-control"></div>
                                <div class="mb-3">
                                    <label class="admin-label">Image</label>
                                    <div class="img-upload-box" id="addTeamImgBox">
                                        <input type="file" name="image" id="addTeamImage" accept="image/*" onchange="addTeamFileName(this)">
                                        <div id="addTeamImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                            <p class="text-muted mb-1" style="font-size:14px;">Click to upload</p>
                                        </div>
                                        <div id="addTeamImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                            <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="addTeamImgText"></p>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-3">
                                <h6 class="text-muted mb-3">Social Links</h6>

                                <!-- Facebook Input with Note -->
                                <div class="mb-2">
                                    <label class="admin-label">Facebook URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small>
                                    <input type="text" name="facebook_url" class="admin-form-control" placeholder="https://facebook.com/...">
                                </div>

                                <div class="mb-2"><label class="admin-label">Twitter URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small><input type="url" name="twitter_url" class="admin-form-control" placeholder="https://twitter.com/..."></div>
                                <div class="mb-2"><label class="admin-label">Instagram URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small><input type="url" name="instagram_url" class="admin-form-control" placeholder="https://instagram.com/..."></div>

                                <!-- LinkedIn Input with Note -->
                                <div class="mb-3">
                                    <label class="admin-label">LinkedIn URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small>
                                    <input type="text" name="linkedin_url" class="admin-form-control" placeholder="https://linkedin.com/...">
                                </div>

                                <div class="row g-2">
                                    <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" class="admin-form-control" value="0" min="0"></div>
                                    <div class="col-6"><label class="admin-label">Status</label>
                                        <div class="form-check form-switch mt-2"><input type="checkbox" name="is_active" class="form-check-input" value="1" checked><label class="form-check-label">Active</label></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn">Save Member</button></div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- EDIT TEAM MODAL -->
            <div class="modal fade" id="editTeamModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Edit Team Member</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="editTeamForm" method="POST" enctype="multipart/form-data">@csrf @method('PUT')<input type="hidden" name="team_id" id="editTeamId">
                            <div class="modal-body">
                                <div class="mb-3"><label class="admin-label">Name <span class="text-danger">*</span></label><input type="text" name="name" id="eTeamName" class="admin-form-control" required></div>
                                <div class="mb-3"><label class="admin-label">Profession</label><input type="text" name="profession" id="eTeamProfession" class="admin-form-control"></div>
                                <div class="mb-3">
                                    <label class="admin-label">Current Image</label>
                                    <div id="currentTeamImage" class="mb-2 d-none"><img src="" id="currentTeamImgSrc" style="max-height:80px;" class="img-thumbnail rounded-circle"></div>
                                    <div id="noTeamImage" class="mb-2 text-muted small"><i class="fas fa-times-circle me-1"></i>No image</div>
                                    <label class="admin-label mt-2">Change Image</label>
                                    <div class="img-upload-box" id="editTeamImgBox">
                                        <input type="file" name="image" id="editTeamImage" accept="image/*" onchange="editTeamFileName(this)">
                                        <div id="editTeamImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                            <p class="text-muted mb-1" style="font-size:14px;">Click to change</p>
                                        </div>
                                        <div id="editTeamImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                            <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="editTeamImgText"></p>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-3">
                                <h6 class="text-muted mb-3">Social Links</h6>

                                <!-- Facebook Input with Note -->
                                <div class="mb-2">
                                    <label class="admin-label">Facebook URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small>
                                    <input type="text" name="facebook_url" id="eFacebook" class="admin-form-control">
                                </div>

                                <div class="mb-2"><label class="admin-label">Twitter URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small><input type="url" name="twitter_url" id="eTwitter" class="admin-form-control"></div>
                                <div class="mb-2"><label class="admin-label">Instagram URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small><input type="url" name="instagram_url" id="eInstagram" class="admin-form-control"></div>

                                <!-- LinkedIn Input with Note -->
                                <div class="mb-3">
                                    <label class="admin-label">LinkedIn URL</label>
                                    <small class="text-muted small ms-2" style="font-size: 11px;">(Enter '#' if not available)</small>
                                    <input type="text" name="linkedin_url" id="eLinkedin" class="admin-form-control">
                                </div>

                                <div class="row g-2">
                                    <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" id="eTeamSort" class="admin-form-control" min="0"></div>
                                    <div class="col-6"><label class="admin-label">Status</label>
                                        <div class="form-check form-switch mt-2"><input type="checkbox" name="is_active" id="eTeamActive" class="form-check-input" value="1"><label class="form-check-label">Active</label></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn">Update Member</button></div>
                        </form>
                    </div>
                </div>
            </div>
            <script>
                // --- TEAM FUNCTIONS ---
                function addTeamFileName(input) {
                    if (input.files && input.files[0]) {
                        document.getElementById('addTeamImgText').textContent = input.files[0].name;
                        document.getElementById('addTeamImgIcon').classList.add('d-none');
                        document.getElementById('addTeamImgName').classList.remove('d-none');
                        document.getElementById('addTeamImgBox').classList.add('has-file');
                    }
                }

                function editTeamFileName(input) {
                    if (input.files && input.files[0]) {
                        document.getElementById('editTeamImgText').textContent = input.files[0].name;
                        document.getElementById('editTeamImgIcon').classList.add('d-none');
                        document.getElementById('editTeamImgName').classList.remove('d-none');
                        document.getElementById('editTeamImgBox').classList.add('has-file');
                    }
                }

                function editTeam(id) {
                    fetch(`/teams/${id}/edit-data`, {
                        headers: {
                            'X-CSRF-TOKEN': getToken(),
                            'Accept': 'application/json'
                        }
                    }).then(res => res.json()).then(data => {
                        document.getElementById('editTeamId').value = data.id;
                        document.getElementById('eTeamName').value = data.name;
                        document.getElementById('eTeamProfession').value = data.profession || '';
                        document.getElementById('eFacebook').value = data.facebook_url || '';
                        document.getElementById('eTwitter').value = data.twitter_url || '';
                        document.getElementById('eInstagram').value = data.instagram_url || '';
                        document.getElementById('eLinkedin').value = data.linkedin_url || '';
                        document.getElementById('eTeamSort').value = data.sort_order;
                        document.getElementById('eTeamActive').checked = data.is_active;

                        if (data.image) {
                            document.getElementById('currentTeamImgSrc').src = '/storage/' + data.image;
                            document.getElementById('currentTeamImage').classList.remove('d-none');
                            document.getElementById('noTeamImage').classList.add('d-none');
                        } else {
                            document.getElementById('currentTeamImage').classList.add('d-none');
                            document.getElementById('noTeamImage').classList.remove('d-none');
                        }

                        document.getElementById('editTeamImgIcon').classList.remove('d-none');
                        document.getElementById('editTeamImgName').classList.add('d-none');
                        document.getElementById('editTeamImgBox').classList.remove('has-file');
                        document.getElementById('editTeamImage').value = '';

                        document.getElementById('editTeamForm').action = `/teams/${data.id}`;
                        new bootstrap.Modal(document.getElementById('editTeamModal')).show();
                    });
                }

                function deleteTeam(id, title) {
                    if (!confirm('Delete team member "' + title + '"?')) return;
                    const el = document.querySelector(`#teamList [data-id="${id}"]`);
                    fetch(`/teams/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': getToken(),
                            'Accept': 'application/json'
                        }
                    }).then(res => res.json()).then(data => {
                        if (data.success) el.remove();
                    });
                }

                function toggleTeam(id) {
                    fetch(`/teams/${id}/toggle`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': getToken(),
                            'Accept': 'application/json'
                        }
                    }).then(res => res.json()).then(data => {
                        if (data.success) location.reload();
                    });
                }
            </script>


            <!-- ========== CONTACT TAB ========== -->
            <div class="admin-tab-pane" id="tab-contact">
                <h4 class="mb-4 text-dark"><i class="fas fa-envelope me-2" style="color:var(--admin-primary)"></i>Edit Contact Page</h4>
                <div class="row g-3">
                    <div class="col-md-6"><label class="admin-label">Page Heading</label><input type="text" class="admin-form-control" value="Contact With Team Of Experts"></div>
                    <div class="col-md-6"><label class="admin-label">Phone Number</label><input type="text" class="admin-form-control" value="(+012) 3456 7890 123"></div>
                    <div class="col-md-6"><label class="admin-label">Email Address</label><input type="email" class="admin-form-control" value="info@example.com"></div>
                    <div class="col-md-6"><label class="admin-label">Physical Address</label><input type="text" class="admin-form-control" value="123 street New York"></div>
                    <div class="col-md-12 mt-3"><button class="admin-btn"><i class="fas fa-save me-2"></i>Update Contact Info</button></div>
                </div>
            </div>

            <!-- ========== FOOTER TAB ========== -->
            <div class="admin-tab-pane" id="tab-footer">
                <h4 class="mb-4 text-dark"><i class="fas fa-shoe-prints me-2" style="color:var(--admin-primary)"></i>Edit Footer Settings</h4>
                <div class="row g-3">
                    <div class="col-md-12"><label class="admin-label">Footer Description</label><textarea class="admin-form-control" rows="3">Dolor amet sit justo amet elitr clita ipsum elitr est...</textarea></div>
                    <div class="col-md-6"><label class="admin-label">Copyright Text</label><input type="text" class="admin-form-control" value="Your Site Name, All right reserved."></div>
                    <div class="col-md-6"><label class="admin-label">Facebook Link</label><input type="url" class="admin-form-control"></div>
                    <div class="col-md-6"><label class="admin-label">Instagram Link</label><input type="url" class="admin-form-control"></div>
                    <div class="col-md-6"><label class="admin-label">Twitter Link</label><input type="url" class="admin-form-control"></div>
                    <div class="col-md-12 mt-3"><button class="admin-btn"><i class="fas fa-save me-2"></i>Save Footer Settings</button></div>
                </div>
            </div>

            <!-- ========== PROFILE TAB ========== -->
            <div class="admin-tab-pane" id="tab-profile">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="text-dark mb-4 text-center"><i class="fas fa-user-cog me-2" style="color:var(--admin-primary)"></i>Edit Profile</h5>
                                <form action="{{ route('update.profile') }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <h6 class="text-muted mb-3" style="font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:1px;"><i class="fas fa-envelope me-1"></i>Email Settings</h6>
                                        <label class="admin-label">Email Address</label>
                                        <input type="email" name="email" class="admin-form-control @error('email') is-invalid @enderror" value="{{ old('email', Auth::user()->email) }}" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <hr class="my-4">
                                    <div class="mb-4">
                                        <h6 class="text-muted mb-3" style="font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:1px;"><i class="fas fa-lock me-1"></i>Password Settings</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="admin-label">New Password <span class="text-danger">*</span></label>
                                                <input type="password" name="password" class="admin-form-control @error('password') is-invalid @enderror" placeholder="Min 6 characters" required>
                                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="admin-label">Confirm Password <span class="text-danger">*</span></label>
                                                <input type="password" name="confirm_password" class="admin-form-control @error('confirm_password') is-invalid @enderror" placeholder="Re-enter password" required>
                                                @error('confirm_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-4"><button type="submit" class="admin-btn px-5"><i class="fas fa-save me-2"></i>Update Profile</button></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- Content Area End -->
    </div><!-- Wrapper End -->
</div>

<!-- ============================================ -->
<!-- ALL MODALS -->
<!-- ============================================ -->

<!-- ADD SLIDE MODAL -->
<div class="modal fade" id="addSlideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2" style="color:var(--admin-primary)"></i>Add New Slide</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hero-slides.store') }}" method="POST" enctype="multipart/form-data">@csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="admin-label">Sub Title</label><input type="text" name="subtitle" class="admin-form-control"></div>
                        <div class="col-12"><label class="admin-label">Main Title <span class="text-danger">*</span></label><input type="text" name="title" class="admin-form-control" required></div>
                        <div class="col-12"><label class="admin-label">Description</label><textarea name="description" class="admin-form-control" rows="2"></textarea></div>
                        <div class="col-6"><label class="admin-label">Button 1 Text</label><input type="text" name="btn1_text" class="admin-form-control" value="Watch Video"></div>
                        <div class="col-6"><label class="admin-label">Button 1 URL</label><input type="text" name="btn1_url" class="admin-form-control" value="#"></div>
                        <div class="col-6"><label class="admin-label">Button 2 Text</label><input type="text" name="btn2_text" class="admin-form-control" value="Learn More"></div>
                        <div class="col-6"><label class="admin-label">Button 2 URL</label><input type="text" name="btn2_url" class="admin-form-control" value="#"></div>
                        <div class="col-12">
                            <label class="admin-label">Background Image <span class="text-danger">*</span></label>
                            <div class="img-upload-box" id="addImgBox">
                                <input type="file" name="image" accept="image/*" onchange="addFileName(this)">
                                <div id="addImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-1" style="font-size:14px;">Click here to upload image</p>
                                </div>
                                <div id="addImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="addImgText"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" class="admin-form-control" value="0" min="0"></div>
                        <div class="col-6"><label class="admin-label">Status</label>
                            <div class="d-flex align-items-center" style="height:46px;">
                                <div class="form-check form-switch mb-0"><input type="checkbox" name="is_active" class="form-check-input" value="1" checked><label class="form-check-label ms-2 fw-semibold">Active</label></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn"><i class="fas fa-save me-2"></i>Save Slide</button></div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT SLIDE MODAL -->
<div class="modal fade" id="editSlideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-pen-to-square me-2" style="color:var(--admin-primary)"></i>Edit Slide</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">@csrf @method('PUT')<input type="hidden" name="slide_id" id="editSlideId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="admin-label">Sub Title</label><input type="text" name="subtitle" id="eSubtitle" class="admin-form-control"></div>
                        <div class="col-12"><label class="admin-label">Main Title</label><input type="text" name="title" id="eTitle" class="admin-form-control" required></div>
                        <div class="col-12"><label class="admin-label">Description</label><textarea name="description" id="eDesc" class="admin-form-control" rows="2"></textarea></div>
                        <div class="col-6"><label class="admin-label">Button 1 Text</label><input type="text" name="btn1_text" id="eBtn1Text" class="admin-form-control"></div>
                        <div class="col-6"><label class="admin-label">Button 1 URL</label><input type="text" name="btn1_url" id="eBtn1Url" class="admin-form-control"></div>
                        <div class="col-6"><label class="admin-label">Button 2 Text</label><input type="text" name="btn2_text" id="eBtn2Text" class="admin-form-control"></div>
                        <div class="col-6"><label class="admin-label">Button 2 URL</label><input type="text" name="btn2_url" id="eBtn2Url" class="admin-form-control"></div>
                        <div class="col-12">
                            <label class="admin-label">Background Image</label>
                            <div class="img-upload-box" id="editImgBox">
                                <input type="file" name="image" id="eImage" accept="image/*" onchange="editFileName(this)">
                                <div id="editImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-1" style="font-size:14px;">Click to change image</p>
                                </div>
                                <div id="editImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="editImgText"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" id="eSortOrder" class="admin-form-control" min="0"></div>
                        <div class="col-6"><label class="admin-label">Status</label>
                            <div class="d-flex align-items-center" style="height:46px;">
                                <div class="form-check form-switch mb-0"><input type="checkbox" name="is_active" id="eIsActive" class="form-check-input" value="1"><label class="form-check-label ms-2 fw-semibold">Active</label></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn"><i class="fas fa-save me-2"></i>Update Slide</button></div>
            </form>
        </div>
    </div>
</div>



<!-- ADD FEATURE MODAL -->
<div class="modal fade" id="addFeatureModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2" style="color:var(--admin-primary)"></i>Add New Feature</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('features.store') }}" method="POST" enctype="multipart/form-data">@csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="admin-label">Title <span class="text-danger">*</span></label><input type="text" name="title" class="admin-form-control" required></div>
                        <div class="col-12"><label class="admin-label">Description</label><textarea name="description" class="admin-form-control" rows="3"></textarea></div>
                        <div class="col-12">
                            <label class="admin-label">Image <span class="text-danger">*</span></label>
                            <div class="img-upload-box" id="addFeatureImgBox">
                                <input type="file" name="image" id="addFeatureImage" accept="image/*" onchange="addFeatureFileName(this)" required>
                                <div id="addFeatureImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-1" style="font-size:14px;">Click to upload</p>
                                </div>
                                <div id="addFeatureImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="addFeatureImgText"></p>
                                </div>
                            </div>
                            @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" class="admin-form-control" value="0" min="0"></div>
                        <div class="col-6"><label class="admin-label">Status</label>
                            <div class="form-check form-switch mt-2"><input type="checkbox" name="is_active" class="form-check-input" value="1" checked><label class="form-check-label">Active</label></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn"><i class="fas fa-save me-2"></i>Save Feature</button></div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT FEATURE MODAL -->
<div class="modal fade" id="editFeatureModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-pen-to-square me-2" style="color:var(--admin-primary)"></i>Edit Feature</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editFeatureForm" method="POST" enctype="multipart/form-data">@csrf @method('PUT')<input type="hidden" name="feature_id" id="editFeatureId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="admin-label">Title <span class="text-danger">*</span></label><input type="text" name="title" id="eFeatureTitle" class="admin-form-control" required></div>
                        <div class="col-12"><label class="admin-label">Description</label><textarea name="description" id="eFeatureDesc" class="admin-form-control" rows="3"></textarea></div>
                        <div class="col-12">
                            <label class="admin-label">Current Image</label>
                            <div id="currentFeatureImage" class="mb-2 d-none"><img src="" id="currentFeatureImgSrc" style="max-height:100px;" class="img-thumbnail"></div>
                            <div id="noFeatureImage" class="mb-2 text-muted small"><i class="fas fa-times-circle me-1"></i>No image</div>
                            <label class="admin-label mt-2">Change Image</label>
                            <div class="img-upload-box" id="editFeatureImgBox">
                                <input type="file" name="image" id="editFeatureImage" accept="image/*" onchange="editFeatureFileName(this)">
                                <div id="editFeatureImgIcon"><i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-1" style="font-size:14px;">Click to change</p>
                                </div>
                                <div id="editFeatureImgName" class="d-none"><i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <p class="text-success fw-semibold mb-0" style="font-size:14px;" id="editFeatureImgText"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6"><label class="admin-label">Sort Order</label><input type="number" name="sort_order" id="eFeatureSort" class="admin-form-control" min="0"></div>
                        <div class="col-6"><label class="admin-label">Status</label>
                            <div class="form-check form-switch mt-2"><input type="checkbox" name="is_active" id="eFeatureActive" class="form-check-input" value="1"><label class="form-check-label">Active</label></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-btn"><i class="fas fa-save me-2"></i>Update Feature</button></div>
            </form>
        </div>
    </div>
</div>

<script>
    function getToken() {
        return document.getElementById('csrf_token').value;
    }

    // Tab Switching
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.admin-nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.admin-nav-link').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                document.querySelectorAll('.admin-tab-pane').forEach(p => p.classList.remove('active'));
                document.getElementById('tab-' + this.dataset.tab).classList.add('active');
            });
        });
    });

    // --- SLIDES FUNCTIONS ---
    function addFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('addImgText').textContent = input.files[0].name;
            document.getElementById('addImgIcon').classList.add('d-none');
            document.getElementById('addImgName').classList.remove('d-none');
            document.getElementById('addImgBox').classList.add('has-file');
        }
    }

    function editFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('editImgText').textContent = input.files[0].name;
            document.getElementById('editImgIcon').classList.add('d-none');
            document.getElementById('editImgName').classList.remove('d-none');
            document.getElementById('editImgBox').classList.add('has-file');
        }
    }

    function editSlide(id) {
        fetch(`/hero-slides/${id}/edit-data`, {
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            document.getElementById('editSlideId').value = data.id;
            document.getElementById('eSubtitle').value = data.subtitle || '';
            document.getElementById('eTitle').value = data.title;
            document.getElementById('eDesc').value = data.description || '';
            document.getElementById('eBtn1Text').value = data.btn1_text || '';
            document.getElementById('eBtn1Url').value = data.btn1_url || '#';
            document.getElementById('eBtn2Text').value = data.btn2_text || '';
            document.getElementById('eBtn2Url').value = data.btn2_url || '#';
            document.getElementById('eSortOrder').value = data.sort_order;
            document.getElementById('eIsActive').checked = data.is_active;
            document.getElementById('editImgIcon').classList.remove('d-none');
            document.getElementById('editImgName').classList.add('d-none');
            document.getElementById('editImgBox').classList.remove('has-file');
            document.getElementById('eImage').value = '';
            document.getElementById('editForm').action = `/hero-slides/${data.id}`;
            new bootstrap.Modal(document.getElementById('editSlideModal')).show();
        });
    }

    function deleteSlide(id, title) {
        if (!confirm('Delete slide "' + title + '"?')) return;
        const el = document.querySelector(`#slidesList [data-id="${id}"]`);
        fetch(`/hero-slides/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) el.remove();
        });
    }

    function toggleSlide(id) {
        fetch(`/hero-slides/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) location.reload();
        });
    }

    // --- FEATURES FUNCTIONS ---
    function addFeatureFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('addFeatureImgText').textContent = input.files[0].name;
            document.getElementById('addFeatureImgIcon').classList.add('d-none');
            document.getElementById('addFeatureImgName').classList.remove('d-none');
            document.getElementById('addFeatureImgBox').classList.add('has-file');
        }
    }

    function editFeatureFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('editFeatureImgText').textContent = input.files[0].name;
            document.getElementById('editFeatureImgIcon').classList.add('d-none');
            document.getElementById('editFeatureImgName').classList.remove('d-none');
            document.getElementById('editFeatureImgBox').classList.add('has-file');
        }
    }

    function editFeature(id) {
        fetch(`/features/${id}/edit-data`, {
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            document.getElementById('editFeatureId').value = data.id;
            document.getElementById('eFeatureTitle').value = data.title;
            document.getElementById('eFeatureDesc').value = data.description || '';
            document.getElementById('eFeatureSort').value = data.sort_order;
            document.getElementById('eFeatureActive').checked = data.is_active;
            if (data.image) {
                document.getElementById('currentFeatureImgSrc').src = '/storage/' + data.image;
                document.getElementById('currentFeatureImage').classList.remove('d-none');
                document.getElementById('noFeatureImage').classList.add('d-none');
            } else {
                document.getElementById('currentFeatureImage').classList.add('d-none');
                document.getElementById('noFeatureImage').classList.remove('d-none');
            }
            document.getElementById('editFeatureImgIcon').classList.remove('d-none');
            document.getElementById('editFeatureImgName').classList.add('d-none');
            document.getElementById('editFeatureImgBox').classList.remove('has-file');
            document.getElementById('editFeatureImage').value = '';
            document.getElementById('editFeatureForm').action = `/features/${data.id}`;
            new bootstrap.Modal(document.getElementById('editFeatureModal')).show();
        });
    }

    function deleteFeature(id, title) {
        if (!confirm('Delete feature "' + title + '"?')) return;
        const el = document.querySelector(`#featuresList [data-id="${id}"]`);
        fetch(`/features/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) el.remove();
        });
    }

    function toggleFeature(id) {
        fetch(`/features/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) location.reload();
        });
    }

    // --- BLOG FUNCTIONS ---
    function addBlogFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('addBlogImgText').textContent = input.files[0].name;
            document.getElementById('addBlogImgIcon').classList.add('d-none');
            document.getElementById('addBlogImgName').classList.remove('d-none');
            document.getElementById('addBlogImgBox').classList.add('has-file');
        }
    }

    function editBlogFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('editBlogImgText').textContent = input.files[0].name;
            document.getElementById('editBlogImgIcon').classList.add('d-none');
            document.getElementById('editBlogImgName').classList.remove('d-none');
            document.getElementById('editBlogImgBox').classList.add('has-file');
        }
    }

    function editBlog(id) {
        fetch(`/blogs/${id}/edit-data`, {
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            document.getElementById('editBlogId').value = data.id;
            document.getElementById('eBlogTitle').value = data.title;
            document.getElementById('eBlogDesc').value = data.description || '';
            document.getElementById('eBlogContent').value = data.content || '';
            document.getElementById('eBlogAuthor').value = data.author;
            document.getElementById('eBlogDate').value = data.published_date;
            document.getElementById('eBlogSort').value = data.sort_order || 0;
            document.getElementById('eBlogStatus').checked = data.status == 1;

            if (data.image) {
                document.getElementById('currentBlogImgSrc').src = '/storage/' + data.image;
                document.getElementById('currentBlogImage').classList.remove('d-none');
                document.getElementById('noBlogImage').classList.add('d-none');
            } else {
                document.getElementById('currentBlogImage').classList.add('d-none');
                document.getElementById('noBlogImage').classList.remove('d-none');
            }

            document.getElementById('editBlogImgIcon').classList.remove('d-none');
            document.getElementById('editBlogImgName').classList.add('d-none');
            document.getElementById('editBlogImgBox').classList.remove('has-file');
            document.getElementById('editBlogImage').value = '';

            document.getElementById('editBlogForm').action = `/blogs/${data.id}`;
            new bootstrap.Modal(document.getElementById('editBlogModal')).show();
        });
    }

    function deleteBlog(id, title) {
        if (!confirm('Delete blog "' + title + '"?')) return;
        const el = document.querySelector(`#blogsList [data-id="${id}"]`);
        fetch(`/blogs/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) el.remove();
        });
    }

    function toggleBlog(id) {
        fetch(`/blogs/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) location.reload();
        });
    }
    // --- COURSES ADMIN FUNCTIONS ---
    function addCourseTrainerFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('addCourseTrainerImgText').textContent = input.files[0].name;
            document.getElementById('addCourseTrainerImgIcon').classList.add('d-none');
            document.getElementById('addCourseTrainerImgName').classList.remove('d-none');
            document.getElementById('addCourseTrainerImgBox').classList.add('has-file');
        }
    }

    function editCourseTrainerFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('editCourseTrainerImgText').textContent = input.files[0].name;
            document.getElementById('editCourseTrainerImgIcon').classList.add('d-none');
            document.getElementById('editCourseTrainerImgName').classList.remove('d-none');
            document.getElementById('editCourseTrainerImgBox').classList.add('has-file');
        }
    }

    function editCourse(id) {
        fetch(`/courses/${id}/edit-data`, {
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            document.getElementById('editCourseId').value = data.id;
            document.getElementById('eCourseTitle').value = data.title;
            document.getElementById('eCourseShortDesc').value = data.short_description || '';
            document.getElementById('eCourseFullDesc').value = data.full_description || '';
            document.getElementById('eCourseTrainerName').value = data.trainer_name;
            document.getElementById('eCourseDay').value = data.day;
            document.getElementById('eCourseTime').value = data.time;
            document.getElementById('eCourseSort').value = data.sort_order;
            document.getElementById('eCourseActive').checked = data.is_active;

            if (data.trainer_image) {
                document.getElementById('currentCourseTrainerImgSrc').src = '/storage/' + data.trainer_image;
                document.getElementById('currentCourseTrainerImage').classList.remove('d-none');
                document.getElementById('noCourseTrainerImage').classList.add('d-none');
            } else {
                document.getElementById('currentCourseTrainerImage').classList.add('d-none');
                document.getElementById('noCourseTrainerImage').classList.remove('d-none');
            }

            document.getElementById('editCourseTrainerImgIcon').classList.remove('d-none');
            document.getElementById('editCourseTrainerImgName').classList.add('d-none');
            document.getElementById('editCourseTrainerImgBox').classList.remove('has-file');
            document.getElementById('editCourseTrainerImage').value = '';

            document.getElementById('editCourseForm').action = `/courses/${data.id}`;
            new bootstrap.Modal(document.getElementById('editCourseModal')).show();
        });
    }

    function deleteCourse(id, title) {
        if (!confirm('Delete course "' + title + '"?')) return;
        const el = document.querySelector(`#coursesList [data-id="${id}"]`);
        fetch(`/courses/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) el.remove();
        });
    }

    function toggleCourse(id) {
        fetch(`/courses/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getToken(),
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if (data.success) location.reload();
        });
    }
</script>
@include('components.footer')