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

</head>
<style>
  
  .pet-photo {
  width: 200px; /* Default size */
  height: 200px; /* Default size */
  object-fit: cover; /* Keeps the image proportions consistent */
  margin: 10px; /* Spacing between images */
  border-radius: 8px; /* Optional: rounded corners */
  transition: transform 0.3s ease; /* Smooth animation */
}

.pet-photo:hover {
  transform: scale(1.2); /* Increases size by 20% */
}



.pet-list {
    display: flex;
    flex-wrap: wrap; /* Allows items to wrap to the next row if they overflow */
    justify-content: space-between; /* Distributes space evenly */
    align-items: center; /* Aligns items vertically in the center */
    gap: 10px; /* Adds consistent spacing between items */
}

.product-title {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: red;
    font-weight: bold;
    font-family: cursive;
  }

  .product-price {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 10px;
    color: blue;
  }

 .bg-review {
    background-color: #f19f1f;
    position: relative;
    z-index: 1;
}

  .buttons {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .order {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 16px;
    background-color: orangered;
    color: #fff;
    text-decoration: none;
    border-radius: 20px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

  .adopt-a-pet img {
    width: 100%; /* Make the image take the full width of its container */
    height: auto; /* Maintain the image's aspect ratio */
    object-fit: contain; /* Ensures the image fits within the container without cropping */
}


.comment-icon {
    font-size: 24px;
    color: #333;
    cursor: pointer; /* Makes the icon clickable */
    margin-top: 10px;
    display: inline-block;
}

.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: none; /* Initially hidden */
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.popup-content {
    width: 90%;
    height: 80%;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    position: relative;
    padding: 20px;
}

.close-popup {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 24px;
    font-weight: bold;
    color: #333;
    cursor: pointer;
}

.comment-section {
    margin-top: 20px;
    overflow-y: auto;
    max-height: 90%;
}




</style>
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

<!-- Start Header -->
<header class="top-header bg-color cursor-light" id="home">
    <!--Navigation-->
    <nav class="navbar navbar-top-default navbar-expand-lg nav-box-round navbar-simple nav-line">
        <div class="container-fluid">
            <a href="#home" title="Logo" class="logo scroll">
                <!--Logo Default-->
                <img src="pets/images/logo.png" alt="logo" class="m-0">
            </a>
            <!--Nav Links-->
            <div class="collapse navbar-collapse" id="navbar">
                <div class="navbar-nav mx-auto">
                    <a class="nav-link scroll line" href="#home">Home<span></span></a>
                    <a class="nav-link scroll line" href="#aboutus">Pet Services<span></span></a>
                    <a class="nav-link scroll line" href="#portfolio-heading">Gallery<span></span></a>
                    <a class="nav-link scroll line" href="#Pricing">Our Rates<span></span></a>
                    <a class="nav-link scroll line" href="#reviews">Reviews<span></span></a>
                    <a class="nav-link scroll line" href="#contact">Contact<span></span></a>
                    <a class="nav-link scroll line" href="ui-show">Adopt<span></span></a>
                </div>
            </div>
            <a href="#contact" class="btn  btn-rounded white-btn btn-hvr-orange d-none d-lg-block">Get Started</a>
        </div>

        <!--Side Menu Button-->
        <div class="navigation-toggle">
            <ul class="slider-social toggle-btn my-0">
                <li>
                    <a href="javascript:void(0);" class="sidemenu_btn d-block d-lg-none " id="sidemenu_toggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!--Side Nav-->
    <div class="side-menu hidden">
        <span id="btn_sideNavClose">
          <i class="las la-times btn-close"></i>
        </span>
        <div class="inner-wrapper">
            <nav class="side-nav w-100">
                <a href="#home" title="Logo" class="logo scroll ">
                    <img src="pets/images/logo.png" alt="logo">
                </a>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link scroll" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link scroll" href="#aboutus">Pet Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link scroll" href="#portfolio-heading">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link scroll" href="#Pricing">Our Rates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link scroll" href="#reviews">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link scroll" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link scroll" href="{{route('ui-show')}}">Adopt</a>
                    </li>
                    <li class="get-started-btn">
                        <a href="#contact" class="btn  btn-rounded white-btn btn-hvr-orange-nav  d-lg-none" data-animation-duration="500" data-fancybox data-src="#animatedModal">Get Started</a>
                    </li>
                </ul>
            </nav>

            <div class="side-footer w-100">
                <ul class="social-icons-simple">
                    <li><a class="social-icon wow fadeInLeft" href="javascript:void(0)" data-wow-delay="300ms"><i class="fab fa-facebook-f "></i> </a> </li>
                    <li><a class="social-icon wow fadeInUp" href="javascript:void(0)" data-wow-delay="500ms"><i class="fab fa-instagram "></i> </a> </li>
                    <li><a class="social-icon wow fadeInRight" href="javascript:void(0)" data-wow-delay="300ms"><i class="fab fa-twitter"></i> </a> </li>
                    <li><a class="social-icon wow fadeInRight" href="javascript:void(0)" data-wow-delay="300ms"><i class="fab fa-linkedin-in"></i> </a> </li>
                </ul>
                <p>&copy; 2023 MegaOne. Made With Love By themesindustry</p>
            </div>
        </div>
    </div>
    <a id="close_side_menu" href="javascript:void(0);"></a>
    <!-- End side menu -->
</header>
<!-- End Header -->

<!-- Start banner -->
<div class="banner-sec " id="banner">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="main-banner">
                    <h1 class="banner-heading">
                        Pet Care & <span class="d-block">Veterinary Services </span>
                    </h1>
                    <div class="banner-text">
                        <p>
                            Donec quis nunc mollis, tincidunt mi ve tincidunt mi vel.
                        </p>
                    </div>
                    <div class="pink-img">
                        <img src="pets/images/adopt-a-pet.jpg" alt="pink-img">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container End -->
</div>
<!-- End Banner -->

<!-- About start -->





{{-- <section id="aboutus" class="about-sec bg-light-gray3 bg-review">
  <div class="container">
      <div class="row">
          <div class="container pet-list">
              @forelse($pets as $pet)
              <div class="pet-item">
                  <img class="pet-photo" src="{{ asset('images/' . $pet->photo_url) }}" alt="{{ $pet->name }}">
                  <div class="pet-info">
                      <p class="pet-name product-title">{{ $pet->name }}</p>
                      <p class="pet-breed product-price">Breed:{{ $pet->breed }}</p>
                      <p class="pet-size product-price">Size:{{ $pet->size }}</p>
                     <a href="{{ route('ui-view', $pet->id) }}" class="order">Adopt Now</a>
                  </div>
              </div>
              @empty
              <p class="text-center text-white">No pets available for adoption at the moment.</p>
              @endforelse
          </div>
      </div>
  </div>
</section> --}}



<section id="aboutus" class="about-sec bg-light-gray3 bg-review">
    <div class="container">
        <div class="row">
            <div class="container pet-list">
                @forelse($pets as $pet)
                <div class="pet-item">
                    <img class="pet-photo" src="{{ asset('images/' . $pet->photo_url) }}" alt="{{ $pet->name }}">
                    <div class="pet-info">
                        <p class="pet-name product-title">{{ $pet->name }}</p>
                        <p class="pet-breed product-price">Breed: {{ $pet->breed }}</p>
                        <p class="pet-size product-price">Size: {{ $pet->size }}</p>
                        <a href="{{ route('ui-view', $pet->id) }}" class="order">Adopt Now</a>
                        <!-- Comment Icon -->
                        <i class="fas fa-comment-alt comment-icon" data-pet-id="{{ $pet->id }}"></i>
                    </div>
                </div>
                @empty
                <p class="text-center text-white">No pets available for adoption at the moment.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Comment Pop-up -->
<div id="comment-popup" class="popup-overlay" style="display: none;">
    <div class="popup-content">
        <span id="close-comment-popup" class="close-popup">&times;</span>
        <div class="comment-section">
            <h4>Comments</h4>
            <!-- Placeholder for blank comments -->
            

            @forelse($comments as $comment)
            <div class="pet-item">
                
                <div class="pet-info">
                    <p class="pet-name product-title">{{ $comment->comment }}</p>
                    
                </div>
            </div>
            @empty
            <p class="text-center text-white">No comment.</p>
            @endforelse


            <div>
                {{-- Add New Comment Form --}}
                <form method="POST" action="{{ route('comments-store') }}">
                    @csrf
                    
                    <div>
                        <label for="comment">Add a Comment:</label>
                        <textarea name="comments" id="comments" name="comments" rows="3" required></textarea>
                    </div>
        
                    <button type="submit">Post Comment</button>
                </form>
            </div>


        </div>
    </div>
</div>





<!-- Cube Portfolio heading -->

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
<script src="vendor/js/contact_us.js"></script>
<script src="pets/js/script.js"></script>


<script>
    // Get elements
    const commentIcons = document.querySelectorAll('.comment-icon');
    const commentPopup = document.getElementById('comment-popup');
    const closeCommentPopup = document.getElementById('close-comment-popup');

    // Show the comment pop-up
    commentIcons.forEach(icon => {
        icon.addEventListener('click', () => {
            commentPopup.style.display = 'flex'; // Make the pop-up visible
        });
    });

    // Close the comment pop-up
    closeCommentPopup.addEventListener('click', () => {
        commentPopup.style.display = 'none'; // Hide the pop-up
    });
</script>



</body>
</html>