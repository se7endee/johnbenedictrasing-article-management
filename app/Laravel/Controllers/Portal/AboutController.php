<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

class AboutController extends Controller
{
    public function __construct() {}

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "About Us Page";
        return view('portal.dashboard', $this->data);
    }
}
