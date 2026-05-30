<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content ="width=device-width, initial-social=1">
    <!-- Author -->
    <meta name="author" content="Themes Industry">
    <!-- Description -->
    <meta name="description" content="MegaOne is a highly creative, modern, visually stunning and Bootstrap responsive multipurpose studio and portfolio HTML5 template with ready home page demos.">
    <!-- Page Title -->
    <title>Pets | MegaOne HTML5 Template</title>
    <!-- Bundle -->
    <link href="vendor/css/bundle.min.css" rel="stylesheet">
    <!-- Plugin Css -->
    <link rel="stylesheet" href="vendor/css/owl.carousel.min.css">
    <link rel="stylesheet" href="vendor/css/wow.css">
    <link rel="stylesheet" href="vendor/css/cubeportfolio.min.css">
    <link rel="stylesheet" href="vendor/css/LineIcons.min.css">
    <!-- Style Sheet -->
    <link href="pets/css/style.css" rel="stylesheet">
    {{-- <link href="pets/css/line-awesome.min.css" rel="stylesheet"> --}}
    <!-- Example CSS Link -->
<link href="{{ asset('assets/vendor/css/your-styles.css') }}" rel="stylesheet">

    <!-- Include CSS -->

    <style>
    
    /* Sidebar Styling */
.sidebar {
    background-color: #f8f9fa;
    padding: 20px;
    height: 100%;
    border-right: 1px solid #dee2e6;
}
.menu-header {
    font-size: 14px;
    margin-bottom: 20px;
    font-weight: bold;
    color: #333;
}
.menu-header a {
    text-decoration: none;
    color: #007bff;
}
.menu-header span {
    color: #6c757d;
}
.list-group-item {
    display: flex;
    align-items: center;
    border: none;
    padding: 15px 20px;
    font-size: 16px;
    color: #333;
}
.list-group-item.active {
    background-color: #e74c3c;
    color: white;
    font-weight: bold;
}
.list-group-item a {
    text-decoration: none;
    color: inherit;
}
.list-group-item .emoji {
    margin-right: 10px;
    font-size: 20px;
}
.list-group-item:hover {
    background-color: #f0f0f0;
    cursor: pointer;
}

/* Make the profile image circular */
.profile-image {
    width: 150px; /* Adjust size as needed */
    height: 150px;
    object-fit: cover;
    border-radius: 50%; /* Makes it circular */
    border: 4px solid #e74c3c; /* Add border for a professional look */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Optional: Add shadow */
}

    
    </style>

</head>
<body data-spy="scroll" data-target="#navbar" data-offset="90">

<!--  PRELOADER  -->
<div class="loader-area">
    <div class="loader">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>
<!--  End PRELOADER  -->


<section class="profile-update">
    <div class="container-fluid">


  <!-- Profile Section -->
<div class="profile text-center">
    <img 
        src="{{ asset('images/' . $user->profile_image) }}" 
        alt="Profile Image" 
        class="profile-image img-circle shadow">
    <h2 class="profile-name mt-3">{{ $user->name }}</h2>
</div>



        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <!-- Home / My Account -->
                    <div class="menu-header">
                        <a href="{{ route('ui-index') }}" style="text-decoration: none; color: inherit;">
                            Home
                        </a>
                        /
                        <span>My Account</span>
                    </div>
                    <ul class="list-group">
                        <li class="list-group-item active">
                            <span class="emoji">👤</span> Account Details
                        </li>
                        <li class="list-group-item">
                            <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" style="border: none; background: none; color: inherit; text-decoration: none; padding: 0;">
                                    <span class="emoji">🚪</span> Logout
                                </button>
                            </form>
                        </li>
                        
                    </ul>
                </div>
            </div>
            <!-- Content Area -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-body">
                        <h2>Account Details</h2>
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('ui-account.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Name</label>
                                        <input type="text" id="name" name="name" value="{{ $user->name }}" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" id="email" name="email" value="{{ $user->email }}" class="form-control" readonly>
                                    </div>
                                </div>
                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <textarea id="address" name="address" class="form-control">{{ old('address', $user->address) }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="profile_image">Profile Picture</label>
                                        <input type="file" id="profile_image" name="profile_image" class="form-control">
                                    </div>
                                </div>
                            </div>



                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                                </div>
                    
                                <div class="form-group">
                                    <label for="password">New Password (Optional)</label>
                                    <input type="password" id="password" name="password" class="form-control">
                                </div>
                            </div>



                            <div class="form-group">
                                <button type="submit" class="btn btn-danger">Update Account</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif




<script>
    // Profile Picture Preview
    document.getElementById('profile_picture').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            document.getElementById('preview-img').src = URL.createObjectURL(file);
        }
    });
</script>




<!--Footer Start-->
<footer class="footer-style-1">
    <div class="container">
        <div class="row align-items-center">
            <!--Social-->
            <div class="col-lg-6">
                <div class="footer-social text-center text-lg-left ">
                    <ul class="list-unstyled">
                        <li><a class="wow fadeInUp" href="javascript:void(0);"><i aria-hidden="true" class="fab fa-facebook-f"></i></a></li>
                        <li><a class="wow fadeInDown" href="javascript:void(0);"><i aria-hidden="true" class="fab fa-twitter"></i></a></li>
                        <li><a class="wow fadeInUp" href="javascript:void(0);"><i aria-hidden="true" class="fab fa-google-plus-g"></i></a></li>
                        <li><a class="wow fadeInDown" href="javascript:void(0);"><i aria-hidden="true" class="fab fa-linkedin-in"></i></a></li>
                        <li><a class="wow fadeInUp" href="javascript:void(0);"><i aria-hidden="true" class="fab fa-instagram"></i></a></li>
                        <li><a class="wow fadeInDown" href="javascript:void(0);"><i aria-hidden="true" class="far fa-envelope"></i></a></li>
                    </ul>
                </div>
            </div>
            <!--Text-->
            <div class="col-lg-6 text-center">
                <p class="company-about fadeIn">&copy; 2023 MegaOne. Made With Love By <a href="javascript:void(0);">themesindustry</a>
                </p>
            </div>
        </div>
    </div>
</footer>
<!--End Footer-->

<!--START SCROLL TOP-->
<div class="go-top"><i class="fas fa-angle-up"></i><i class="fas fa-angle-up"></i></div>
<!--END SCROLL TOP-->

<!-- JavaScript -->
<script src="vendor/js/bundle.min.js"></script>
<!-- Plugin Js -->
<script src="vendor/js/jquery.appear.js"></script>
<script src="vendor/js/wow.min.js"></script>
<script src="vendor/js/owl.carousel.min.js"></script>
<script src="vendor/js/jquery.cubeportfolio.min.js"></script>
<!-- custom script -->
{{-- <script src="vendor/js/contact_us.js"></script> --}}
<script src="pets/js/script.js"></script>

{{-- script for pop pop --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>