<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sarana;
use App\Support\PesanValidasi;
use App\Support\UploadGambar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SaranaController extends Controller
{
    private const ATRIBUT = [
        'nama_sarana' => 'Nama sarana',
        'jenis' => 'Jenis',
        'kondisi' => 'Kondisi',
        'lokasi' => 'Lokasi',
        'jumlah' => 'Jumlah',
        'keterangan' => 'Keterangan',
        'gambar' => 'Gambar',
    ];

    public function index()
    {
        return view('admin.sarana.index', ['daftar' => Sarana::orderBy('id_sarana')->get()]);
    }

    public function create()
    {
        return view('admin.sarana.form', ['sarana' => new Sarana(['kondisi' => 'Baik', 'jumlah' => 1])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), PesanValidasi::umum(), self::ATRIBUT);
        $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'sarana');
        Sarana::create($data);

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil ditambahkan.');
    }

    public function show(Sarana $sarana)
    {
        return view('admin.sarana.show', compact('sarana'));
    }

    public function edit(Sarana $sarana)
    {
        return view('admin.sarana.form', compact('sarana'));
    }

    public function update(Request $request, Sarana $sarana)
    {
        $data = $request->validate($this->rules(false), PesanValidasi::umum(), self::ATRIBUT);

        if ($request->hasFile('gambar')) {
            UploadGambar::hapus($sarana->gambar, 'sarana');
            $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'sarana');
        } else {
            unset($data['gambar']);
        }

        $sarana->update($data);

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil diperbarui.');
    }

    public function destroy(Sarana $sarana)
    {
        UploadGambar::hapus($sarana->gambar, 'sarana');
        $sarana->delete();

        return redirect()->route('admin.sarana.index')->with('success', 'Data sarana berhasil dihapus.');
    }

    /** Export PDF laporan data sarana (DomPDF). */
    public function laporan()
    {
        $daftar = Sarana::orderBy('jenis')->orderBy('id_sarana')->get();
        foreach ($daftar as $s) {
            $s->foto_uri = $this->fotoDataUri($s->gambar);
        }

        return Pdf::loadView('admin.sarana.laporan', [
            'daftar' => $daftar,
            'tanggal' => now()->format('d-m-Y H:i'),
            'ringkasan' => collect(Sarana::KONDISI)->mapWithKeys(fn ($k) => [$k => $daftar->where('kondisi', $k)->count()]),
        ])->setPaper('a4', 'landscape')->stream('laporan-data-sarana.pdf');
    }

    /** Gambar -> JPEG kecil base64 agar pasti tampil di DomPDF (WebP tidak didukung). */
    private function fotoDataUri(?string $nama): ?string
    {
        $path = $nama ? public_path('images/sarana/' . $nama) : null;
        if (! $path || ! is_file($path)) {
            return null;
        }

        $isi = file_get_contents($path);

        if (function_exists('imagecreatefromstring') && ($src = @imagecreatefromstring($isi)) !== false) {
            [$w0, $h0] = [imagesx($src), imagesy($src)];
            $skala = min(1, 140 / max($w0, 1));
            [$w, $h] = [max(1, (int) round($w0 * $skala)), max(1, (int) round($h0 * $skala))];
            $dst = imagecreatetruecolor($w, $h);
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $w0, $h0);
            ob_start();
            imagejpeg($dst, null, 80);

            return 'data:image/jpeg;base64,' . base64_encode(ob_get_clean());
        }

        $mime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'][strtolower(pathinfo($nama, PATHINFO_EXTENSION))] ?? null;

        return $mime ? 'data:' . $mime . ';base64,' . base64_encode($isi) : null;
    }

    private function rules(bool $gambarWajib): array
    {
        return [
            'nama_sarana' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:' . implode(',', Sarana::JENIS)],
            'kondisi' => ['required', 'in:' . implode(',', Sarana::KONDISI)],
            'lokasi' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:9999'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'gambar' => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
