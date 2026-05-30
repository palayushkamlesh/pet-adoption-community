<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Product1</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
      <style>
            body {
                background-color: #f19f1f;;
            }

            .footer-bottom {
                  background-color: #ef5030;
                  color: white;
                  text-align: center;
                  padding: 10px 0;
            }
      </style>
</head>

<body>
      <header  style="background-color: #ef5030;" class="text-white p-3">
            <div class="container d-flex justify-content-between align-items-center">
                  <a href="#home" title="Logo" class="logo scroll ">
                        <img src="{{ asset('pets/images/logo.png') }}" alt="logo" height="50" width="150">

                  </a>
                  <ul class="list-unstyled d-flex mb-0">
                        <li class="me-3"><a href="Index.html" class="text-white text-decoration-none">Home</a></li>
                        <li class="me-3"><a href="Menu.html" class="text-white text-decoration-none">Menu</a></li>
                        <li><a href="About.html" class="text-white text-decoration-none">About</a></li>
                  </ul>
            </div>
      </header>

      <main class="container mt-5">
            <section class="row">
                  <div class="col-md-6"><br><br>
                    @if ($pets)
                        <img src="{{ asset('images/' . $pets->photo_url) }}" alt="{{ $pets->name }}" alt="image" class="img-fluid" style="padding-right: 150px;">
                  </div>
                  <div class="col-md-6">
                        <h1 class="h2" style="color:red;">{{ $pets->name }}</h1>
                        <h2 class="h5" style="color:rgb(7, 178, 7); font-style: italic; font-family: cursive;">Breed:{{ $pets->breed }}
                        <p style="color: blue; font-family: cursive;">
                            Size:{{ $pets->size }}
                        </p>
                        <div class="d-flex align-items-center mb-3">
                              <div class="me-2">
                                    <h4 style="color:red; font-family: cursive;">
                                          <span class="h4" style="color: rgb(7, 178, 7);">Description:</strong> {{ $pets->description }}</span>      
                                    </h4>
                              </div>
                              {{-- <span class="badge bg-success">50% off</span> --}}
                        </div>
                        @else
                        <p class="text-danger">Pet not found.</p>
                    @endif
                    
                        <a href="{{ route('adoptionrequests-create',  ['petId' => $pets->id]) }}" class="btn btn-primary mt-3" id="orderBtn">Adoption Request Form</a>
            </section>
      </main><br><br>
      <div class="footer-bottom">
            <div class="container">
                  <div>&copy;
                        <script language="javascript"
                              type="text/javascript">document.write(new Date().getFullYear());</script>
                        Copyright Maruti Nandan. All Rights Reserved.
                  </div>
            </div>
      </div>


</body>
</html>