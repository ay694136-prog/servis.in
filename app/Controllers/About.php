<?php

namespace App\Controllers;

class About extends BaseController
{
    public function tentang(): string
    {
        return view('about');
    }  
}
