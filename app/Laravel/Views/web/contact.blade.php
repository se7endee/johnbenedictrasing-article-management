@extends('web._layout.main')

@section('content')
    <main class="align-items-center justify-content-center d-grid mx-5" style="margin-top: 50px">

        <div class="row align-items-center justify-content-between g-4">
            <div class="d-grid gap-3">
                <p class="header-articles redaction-35-bold text-center">
                    Contact Us.
                </p>
                <div class="bg-dark text-white p-4 p-lg-5  rounded subhead-articles">
                    <form class="row g-3">
                        <div class="col-md-6">
                            <label for="inputEmail4" class="form-label">Email</label>
                            <input type="email" class="form-control" id="inputEmail4">
                        </div>
                        <div class="col-md-6">
                            <label for="loremIpsum" class="form-label">Lorem Ipsum</label>
                            <input type="text" class="form-control" id="loremIpsum">
                        </div>
                        <div class="col-12">
                            <label for="inputAddress" class="form-label">Address</label>
                            <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St">
                        </div>
                        <div class="col-md-6">
                            <label for="inputCity" class="form-label">City</label>
                            <input type="text" class="form-control" id="inputCity">
                        </div>
                        <div class="col-md-6">
                            <label for="inputState" class="form-label">State</label>
                            <select id="inputState" class="form-select">
                                <option selected>Choose...</option>
                                <option>...</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="loremIpsum" class="form-label">Lorem Ipsum</label>
                            <input type="text" class="form-control" id="loremIpsum" placeholder="Lorem Ipsum">
                        </div>
                        <div class="col-md-6">
                            <label for="loremIpsum" class="form-label">Lorem Ipsum</label>
                            <input type="text" class="form-control" id="loremIpsum">
                        </div>
                        <div class="col-md-6">
                            <label for="loremIpsum" class="form-label">Lorem Ipsum</label>
                            <select id="loremIpsum" class="form-select">
                                <option selected>Choose...</option>
                                <option>...</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="loremIpsum">
                                <label class="form-check-label" for="loremIpsum">
                                    Lorem Ipsum
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="loremIpsum" class="btn btn-primary">Lorem Ipsum</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
