@extends('portal._layout.main')

@section('content')
    <div class="main-content">

        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Editing Account Details</h5>
            </div>
            <div class="card-body">


                <form method="POST" action="{{ route('portal.account_management.edit', $record->id) }}"
                    class="redaction-35-regular">
                    @csrf
                    @error('email')
                        <div class="text-left">
                            <small class="text-danger">{{ $message }}</small>
                        </div>
                    @enderror
                    <div class="form-floating mb-3">

                        <input name="email" type="email" class="form-control  @error('email') is-invalid @enderror"
                            id="floatingInput" placeholder="name@example.com" value="{{ old('email', $record->email) }}"
                            required>
                        <label for="floatingInput">Email Address</label>
                    </div>



                    <div class="form-floating mb-3">
                        <input name="username" type="text" class="form-control" id="floatingInput" placeholder="John Doe"
                            value="{{ old('email', $record->username) }}" required>
                        <label for="floatingInput">Username</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input name="password" type="password" class="form-control" id="floatingPassword"
                            placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                    </div>


                    <div class="row align-items-center">
                        <div class="col-12">
                            <button class="btn btn-primary w-100 submit-btn" type="submit">Update
                                Account</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
