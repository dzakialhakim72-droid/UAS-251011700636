<?php

namespace App\Http\Controllers;

use App\Models\Sarana;
use Illuminate\Http\Request;

/** Halaman publik (tanpa login). */
class SaranaController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'total' => Sarana::count(),
            'unit' => (int) Sarana::sum('jumlah'),
            'baik' => Sarana::where('kondisi', 'Baik')->count(),
            'perbaikan' => Sarana::where('kondisi', '!=', 'Baik')->count(),
            'jenisList' => Sarana::selectRaw('jenis, count(*) as total')->groupBy('jenis')->orderBy('jenis')->get(),
            'terbaru' => Sarana::latest('id_sarana')->take(6)->get(),
        ]);
    }

    public function index(Request $request)
    {
        $sarana = Sarana::cari($request->q)
            ->when($request->jenis, fn ($q, $v) => $q->where('jenis', $v))
            ->when($request->kondisi, fn ($q, $v) => $q->where('kondisi', $v))
            ->orderBy('nama_sarana')
            ->paginate(9)
            ->withQueryString();

        return view('public.sarana', ['sarana' => $sarana, 'jenisList' => Sarana::JENIS, 'kondisiList' => Sarana::KONDISI]);
    }

    public function show(Sarana $sarana)
    {
        $terkait = Sarana::where('jenis', $sarana->jenis)->where('id_sarana', '!=', $sarana->id_sarana)->take(3)->get();

        return view('public.detail', compact('sarana', 'terkait'));
    }

    public function about()
    {
        return view('public.about');
    }
}
