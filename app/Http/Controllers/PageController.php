<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function show(string $page): View
    {
        return view('welcome', [
            'page' => $page,
            'activities' => Extracurricular::all(),
        ]);
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function extracurricular(string $slug): View
    {
        $activity = Extracurricular::findBySlug($slug);

        abort_if($activity === null, 404);

        return view('welcome', [
            'page' => 'detail',
            'slug' => $slug,
            'currentActivity' => $activity,
            'activities' => Extracurricular::all(),
        ]);
    }
}
