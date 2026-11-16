@extends('portal._layout.main')

@section('content')
    <main class="container-fluid min-vh-100">
        <div class="row min-vh-100">


            <div
                class="col-lg-6 d-none d-lg-flex flex-column justify-content-between text-white p-5 redaction-35-regular bg-quote">
                <div class="fs-4 fw-semibold anton-regular">Lorem Ipsum</div>
                <blockquote class="mb-5">
                    <p class="fs-5">“The dashboard our whole team actually opens every morning.”</p>
                    <footer class="text-white-50 small">— Jane Cooper, COO at Example Co</footer>
                </blockquote>
                <span class="small text-white-50 fjalla-one-regular">&copy; 2026 Lorem Ipsum</span>
            </div>


            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                <div class="card-width">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <p class="redaction-35-bold mb-2 header-text">
                                Hello, <br> Welcome Back.
                            </p>
                            <p class="text-body-secondary mb-5 subtext">Fill up the field to start the registration</p>

                            <form class="redaction-35-regular">
                                <div class="input-group mb-3">
                                    <input type="email" class="form-control" placeholder="Email" aria-label="Email"
                                        autocomplete="email" required>
                                </div>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" placeholder="Username" aria-label="Username"
                                        autocomplete="username" required>
                                </div>
                                <div class="input-group mb-3">
                                    <input type="password" class="form-control" placeholder="Password" aria-label="Password"
                                        autocomplete="current-password" required>
                                </div>
                                <div class="row align-items-center pt-3">
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100" type="submit">Register</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <p class="small text-center mb-0 pt-4 redaction-35-regular">Already have an account? <a
                            href="{{ route('portal.login') }}">Log in here.</a></p>
                </div>
            </div>


        </div>
    </main>
@endsection


@section('page-styles')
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
@endsection
