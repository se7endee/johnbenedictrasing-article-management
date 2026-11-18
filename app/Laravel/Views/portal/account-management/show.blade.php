@extends('portal._layout.main')

@section('content')
    <div class="main-content">
        <div class="row">
            <div class="col">

                @session('notification-msg')
                    <div class="alert alert-{{ session('notification-status') }}" role="alert">
                        {{ $value }}
                    </div>
                @endsession

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Account Details</h5>
                    </div>
                    <div class="card-body">
                        <label>Username</label>
                        <p> {{ $record->username }} </p>

                        <label>Email Address</label>
                        <p> {{ $record->email }} </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
