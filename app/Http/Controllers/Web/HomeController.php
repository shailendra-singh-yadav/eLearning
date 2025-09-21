<?php

namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * @description Homepage of website
     *
     * @param Request $request
     * @return Factory|View|Application
     */
    public function index(Request $request)
    {
        return view('web.home.index');
    }
    public function contactUs(Request $request)
    {
        return view('web.contact.contact_us');
    }
    public function aboutUs(Request $request)
    {
        return view('web.about.about_us');
    }
    public function courseCategories(Request $request)
    {
        return view('web.course.course_categories');
    }
    public function ourTeam(Request $request)
    {
        return view('web.course.course_categories');
    }
    public function ourTestimonial(Request $request)
    {
        return view('web.course.course_categories');
    }
    public function pageNotFound(Request $request)
    {
        return view('web.course.course_categories');
    }

}