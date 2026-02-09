<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function masuk()
    {
        return "ini adalah function dari controller";
    }

    public function users($param)
    {
        return "ini adalah halaman users" . $param;
    }


}
