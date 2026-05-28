<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function index()
    {
        return view('dashboard');
    }
}
