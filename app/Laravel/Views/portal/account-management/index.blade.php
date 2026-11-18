@extends('portal._layout.main')

@section('content')
    <div class="main-content">

        <div class="card">
            <div class="card-header ">

                <h5 class="card-title float-start">List of Account</h5>
                <a class="btn btn-primary float-end" href="{{ route('portal.account_management.create') }}">+ Create
                    Account</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $index => $record)
                        <tr>
                            {{-- <th scope="row">1</th> --}}
                            <td>{{ $record->id }}</td>
                            <td>{{ $record->username }}</td>
                            <td>{{ $record->email }}</td>
                            <td>
                                <a href="{{ route('portal.account_management.edit', $record->id) }}"
                                    class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{ route('portal.account_management.show', $record->id) }}"
                                    class="btn btn-sm btn-info">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-cener">No records found.</td>
                        </tr>
                    @endforelse


                </tbody>
            </table>
        </div>


    </div>
@endsection
