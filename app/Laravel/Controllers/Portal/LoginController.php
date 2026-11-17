<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

class LoginController extends Controller
{
    public function __construct() {}

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "Log In Page";
        return view('portal.login', $this->data);
    }
}
