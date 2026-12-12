<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        $positions = Position::withCount('employees')->get();

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
        ]);
    }

    // Data grafik doughnut dalam format JSON (Pengayaan), diambil dengan fetch()
    function chartData()
    {
        $ageGroups = [
            '20–29 tahun' => Employee::whereBetween('age', [20, 29])->count(),
            '30–39 tahun' => Employee::whereBetween('age', [30, 39])->count(),
            '40–50 tahun' => Employee::whereBetween('age', [40, 50])->count(),
        ];

        return response()->json([
            'labels' => array_keys($ageGroups),
            'counts' => array_values($ageGroups),
        ]);
    }
}
