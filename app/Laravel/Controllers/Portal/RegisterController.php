<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

class RegisterController extends Controller
{
    public function __construct() {}

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "Registration Page";
        return view('portal.register', $this->data);
    }
}
