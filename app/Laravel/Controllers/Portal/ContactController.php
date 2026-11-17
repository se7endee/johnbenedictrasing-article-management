<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

class ContactController extends Controller
{
    public function __construct() {}

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "Contact Us Page";
        return view('portal.dashboard', $this->data);
    }
}
