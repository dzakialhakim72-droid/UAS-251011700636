<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sarana;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total' => Sarana::count(),
            'perKondisi' => collect(Sarana::KONDISI)->mapWithKeys(fn ($k) => [$k => Sarana::where('kondisi', $k)->count()]),
            'perJenis' => Sarana::selectRaw('jenis, count(*) as total')->groupBy('jenis')->orderByDesc('total')->get(),
            'terbaru' => Sarana::latest('id_sarana')->take(5)->get(),
        ]);
    }
}
