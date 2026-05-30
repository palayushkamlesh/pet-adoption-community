<!-- Inside resources/views/admin/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <!-- Use Laravel's asset helper for CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <!-- Boxicons CDN -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <div class="wrapper">
        <!-- Your existing HTML for the login/register form goes here -->
        <span class="rotate-bg"></span>
        <span class="rotate-bg2"></span>
        
        <!-- Continue with the rest of the HTML structure -->
        <div class="form-box login">
            <h2 class="title animation">Login</h2>
            <form action="{{ route('admin.login') }}" method="POST"> <!-- Laravel route for login -->
                @csrf <!-- Add CSRF token for form security -->
                <div class="input-box animation">
                    <input type="text" name="email" required>
                    <label for="">Username</label>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box animation">
                    <input type="password" name="password" required>
                    <label for="">Password</label>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <button type="submit" class="btn animation">Login</button>
                <div class="linkTxt animation">
                    <p>Don't have an account? <a href="#" class="register-link">Sign Up</a></p>
                </div>
            </form>
        </div>
        <div class="info-text login">
            
        </div>







        <div class="form-box register">

            <h2 class="title animation" style="--i:17; --j:0">Sign Up</h2>

            <form action="{{ route('users-store') }}" method="POST">
                @csrf <!-- Add CSRF token -->
                <div class="input-box animation" style="--i:18; --j:1">
                    <input type="text" name="name" id="name" required >
                    <label for="">Username</label>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box animation" style="--i:19; --j:2">
                    <input type="email" name="email"  id="email" required>
                    <label for="">Email</label>
                    <i class='bx bxs-envelope'></i>
                </div>
                <div class="input-box animation" style="--i:20; --j:3">
                    <input type="password" name="password" id="password" required>
                    <label for="">Password</label>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                
                <button type="submit" class="btn animation" style="--i:21;--j:4">Sign Up</button>
            </form>
            

                <div class="linkTxt animation" style="--i:22; --j:5">
                    <p>Already have an account? <a href="#" class="login-link">Login</a></p>
                </div>
    </div>

    <!-- Include the JavaScript file using Laravel's asset helper -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>