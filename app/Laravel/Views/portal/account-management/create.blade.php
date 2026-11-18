@extends('portal._layout.main')

@section('content')
    <div class="main-content">


        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Creating Account</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('portal.account_management.create') }}" class="redaction-35-regular">
                    @csrf

                    <div class="form-floating mb-3">
                        @error('email')
                            <div class="text-left">
                                <small class="text-danger">{{ $message }}</small>
                            </div>
                        @enderror
                        <input name="email" type="email" class="form-control" id="floatingInput"
                            placeholder="name@example.com" required>
                        <label for="floatingInput">Email Address</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input name="username" type="text" class="form-control" id="floatingInput" placeholder="John Doe"
                            required>
                        <label for="floatingInput">Username</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input name="password" type="password" class="form-control" id="floatingPassword"
                            placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-12">
                            <button class="btn btn-primary w-100 submit-btn" type="submit">Create
                                Account</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
