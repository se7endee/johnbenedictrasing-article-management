 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Redaction+35:ital,wght@0,400;0,700;1,400&display=swap"
         rel="stylesheet">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
     <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
     <title>{{ $page_title }}</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
         integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


     <style>
         p {
             margin: 0;
             padding: 0;
         }

         body {
             background-color: #f5efe6
         }

         .hover-link {
             text-decoration: none;
         }

         .hover-link:hover {
             text-decoration: underline;
             background-color: yellow
         }

         .articles-subtext {
             font-size: 13px;
         }

         .author-padding {
             padding-right: 10px
         }

         .gap-200 {
             gap: 200px
         }

         .terms-fs {
             font-size: 13px;
             margin-bottom: 2px
         }

         @media (min-width: 992px) {
             .header-articles {
                 font-size: 75px;
                 line-height: 1.1;
             }

             .subhead-articles {
                 font-size: 19px;
             }
         }

         @media (max-width: 991px) {
             .header-articles {
                 font-size: 45px;
                 line-height: 1.2;
             }

             .subhead-articles {
                 font-size: 15px;
             }
         }

         @media (max-width: 575px) {
             .header-articles {
                 font-size: 32px;
             }

             .subhead-articles {
                 font-size: 13px;
             }
         }

         /* Fonts */

         .redaction-35-regular {
             font-family: "Redaction 35", serif;
             font-weight: 400;
             font-style: normal;
         }

         .redaction-35-bold {
             font-family: "Redaction 35", serif;
             font-weight: 700;
             font-style: normal;
         }

         .redaction-35-regular-italic {
             font-family: "Redaction 35", serif;
             font-weight: 400;
             font-style: italic;
         }

         .archivo-black-regular {
             font-family: "Archivo Black", sans-serif;
             font-weight: 400;
             font-style: normal;
         }

         .fjalla-one-regular {
             font-family: "Fjalla One", sans-serif;
             font-weight: 400;
             font-style: normal;
         }

         .anton-regular {
             font-family: "Anton", sans-serif;
             font-weight: 400;
             font-style: normal;
         }
     </style>

     <style>
         .bg-quote {
             background: linear-gradient(160deg, #1e293b, #0f172a)
         }

         .card-width {
             width: 450px
         }

         .subtext {
             opacity: 0.7
         }


         @media (min-width: 456px) {
             .header-text {
                 font-size: 50px;
             }
         }

         @media (max-width: 455px) {
             .header-text {
                 font-size: 30px
             }
         }
     </style>
 </head>

 <body class="min-vh-100 d-flex flex-column gap-4">

     <main class="container-fluid min-vh-100">
         <div class="row min-vh-100">

             <div
                 class="col-lg-6 d-none d-lg-flex flex-column justify-content-between text-white p-5 redaction-35-regular bg-quote">
                 <div class="fs-4 fw-semibold anton-regular">Lorem Ipsum</div>
                 <blockquote class="mb-5">
                     <p class="fs-5">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae praesentium,
                         labore unde, eos voluptate aut quae architecto quasi dolor nesciunt exercitationem iure enim
                         blanditiis ab asperiores neque repudiandae iste modi.”</p>
                     <footer class="text-white-50 small">— Ipsum Dolor</footer>
                 </blockquote>
                 <span class="small text-white-50 fjalla-one-regular">&copy; 2026 Lorem Ipsum</span>
             </div>

             <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                 <div class="card-width">
                     <div class="card shadow-sm">
                         <div class="card-body p-4">
                             <p class="redaction-35-bold mb-2 header-text">
                                 Register, <br> Your Account.
                             </p>
                             <p class="text-body-secondary mb-5 subtext">Fill up the field to start the registration</p>

                             @session('notification-msg')
                                 <div class="alert alert-{{ session('notification-status') }}" role="alert">
                                     {{ $value }}
                                 </div>
                             @endsession

                             <form method="POST" action="{{ route('portal.auth.store') }}"
                                 class="redaction-35-regular">
                                 @csrf

                                 <div class="form-floating mb-3">
                                     <input name="email" type="email" class="form-control" id="floatingInput"
                                         placeholder="name@example.com" required>
                                     <label for="floatingInput">Email Address</label>
                                 </div>

                                 <div class="form-floating mb-3">
                                     <input name="username" type="text" class="form-control" id="floatingInput"
                                         placeholder="John Doe" required>
                                     <label for="floatingInput">Username</label>
                                 </div>

                                 <div class="form-floating mb-3">
                                     <input name="password" type="password" class="form-control" id="floatingPassword"
                                         placeholder="Password" required>
                                     <label for="floatingPassword">Password</label>
                                 </div>

                                 <div class="form-check mb-3"><input class="form-check-input" required
                                         type="checkbox"><label class="form-check-label small">I have read
                                         and agree to the <button type="button" class="btn btn-link p-0 terms-fs"
                                             data-bs-toggle="modal" data-bs-target="#termsAndCondition">Terms
                                             and
                                             Condiotion.</button></label>
                                 </div>

                                 <div class="row align-items-center">
                                     <div class="col-12">
                                         <button class="btn btn-primary w-100 submit-btn" type="submit">Register
                                             Account</button>
                                     </div>
                                 </div>

                             </form>
                         </div>
                     </div>
                     <p class="small text-center mb-0 pt-4 redaction-35-regular">Already have an account? <a
                             href="{{ route('portal.auth.login') }}">Log in here.</a></p>
                 </div>

             </div>

         </div>

         <div class="modal fade" id="termsAndCondition" tabindex="-1" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
             <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                 <div class="modal-content">
                     <div class="modal-header">
                         <h5 class="modal-title" id="exampleModalLabel">Terms and Condition</h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body">
                         <div class="pb-4">
                             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam
                             ipsa
                             numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam
                             non amet
                             reprehenderit quisquam, deserunt velit.
                             <br><br>
                             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam
                             ipsa
                             numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam
                             non amet
                             reprehenderit quisquam, deserunt velit.
                             <br><br>
                             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam
                             ipsa
                             numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam
                             non amet
                             reprehenderit quisquam, deserunt velit.
                             <br><br>
                             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam
                             ipsa
                             numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam
                             non amet
                             reprehenderit quisquam, deserunt velit.
                             <br><br>
                             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam
                             ipsa
                             numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam
                             non amet
                             reprehenderit quisquam, deserunt velit.
                         </div>


                         <div class="form-check pb-4"><input class="form-check-input" type="checkbox"
                                 id="lorem"><label class="form-check-label small" for="lorem">Lorem ipsum dolor
                                 sit amet consectetur</label></div>


                         <div class="modal-footer">
                             <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                         </div>
                     </div>
                 </div>
             </div>
     </main>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
         integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
     </script>

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

 </body>

 </html>
