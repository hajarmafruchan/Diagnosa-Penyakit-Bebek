<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade as PDF;
use App\Models\{Gejala, Penyakit, Rule, Riwayat};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:diagnosa', ['only' => ['index']]);
         $this->middleware('permission:diagnosa-create', ['only' => ['diagnosa']]);
    }

    public function index()
    {
        $gejala = \App\Models\Gejala::orderBy('kode')->get();
        return view('admin.diagnosa', compact('gejala'));
    }

    public function tingkat_keyakinan($keyakinan)
    {
        switch ($keyakinan) {
            case 1:
                return 'Ya';
            case 0.6:
                return 'Ragu ragu';
            case 0:
                return 'Tidak';
        }
    }

    public function kalkulasi_cf($data)
    {
        $data_penyakit = [];
        $gejala_terpilih = [];
        foreach($data['diagnosa'] as $input) {
            if(!empty($input)) {
                $opts = explode('+', $input);
                $gejala = Gejala::with('penyakits')->find($opts[0]);
                
                foreach($gejala->penyakits as $penyakit) {
                    if(empty($data_penyakit[$penyakit->id])){
                        $data_penyakit[$penyakit->id] = [$penyakit, [$gejala, $opts[1], $penyakit->pivot->value_cf]];
                    } else {
                        array_push($data_penyakit[$penyakit->id], [$gejala, $opts[1], $penyakit->pivot->value_cf]);
                    }

                    if(empty($gejala_terpilih[$gejala->id])) {
                        $gejala_terpilih[$gejala->id] = [
                            'nama' => $gejala->nama,
                            'kode' => $gejala->kode,
                            'cf_user' => $opts[1],
                            'keyakinan' => $this->tingkat_keyakinan($opts[1])
                        ];
                    }
                }
            }
        }

        $hasil_diagnosa = [];
        $cf_max = null;
        foreach($data_penyakit as $final) {
            if(count($final) < 2) {
                continue; // Minimal harus ada 1 gejala
            }

            $cf_combine = 0;
            $hasil_cf = 0;
            
            foreach($final as $key => $value) {
                if($key == 0) {
                    continue; // Skip data penyakit
                }

                $cf_current = $final[$key][2] * $final[$key][1]; // CF_Pakar * CF_User
                
                if($key == 1) {
                    // Gejala pertama
                    $cf_combine = $cf_current;
                } else {
                    // Gejala berikutnya - gunakan rumus CFcombine
                    if($cf_combine >= 0 && $cf_current >= 0) {
                        $cf_combine = $cf_combine + ($cf_current * (1 - $cf_combine));
                    } else {
                        $cf_combine = ($cf_combine + $cf_current) / (1 - min(abs($cf_combine), abs($cf_current)));
                    }
                }
                
                $hasil_cf = $cf_combine;
            }

            // Simpan hasil CF untuk penyakit ini
            if($cf_max == null) {
                $cf_max = [$hasil_cf, "{$final[0]->nama} ({$final[0]->kode})"];
            } else {
                $cf_max = ($hasil_cf > $cf_max[0]) 
                    ? [$hasil_cf, "{$final[0]->nama} ({$final[0]->kode})"] 
                    : $cf_max;
            }

            $hasil_diagnosa[$final[0]->id]['hasil_cf'] = $hasil_cf;

            // Simpan detail gejala untuk penyakit ini
            if(empty($hasil_diagnosa[$final[0]->id])) {
                $hasil_diagnosa[$final[0]->id] = [
                    'nama_penyakit' => $final[0]->nama,
                    'kode_penyakit' => $final[0]->kode,
                    'gejala' => []
                ];
            }
            
            // Debug: tampilkan urutan dan nilai CF yang diproses
            $debug_gejala = [];
            foreach($final as $key => $value) {
                if($key == 0) continue;
                $debug_gejala[] = [
                    'nama_gejala' => $final[$key][0]->nama,
                    'kode_gejala' => $final[$key][0]->kode,
                    'cf_user' => $final[$key][1],
                    'cf_pakar' => $final[$key][2],
                    'hasil_perkalian' => $final[$key][2] * $final[$key][1]
                ];
                if (!isset($hasil_diagnosa[$final[0]->id]['nama_penyakit'])) {
                    $hasil_diagnosa[$final[0]->id]['nama_penyakit'] = $final[0]->nama;
                    $hasil_diagnosa[$final[0]->id]['kode_penyakit'] = $final[0]->kode;
                }
                if (!isset($hasil_diagnosa[$final[0]->id]['gejala']) || !is_array($hasil_diagnosa[$final[0]->id]['gejala'])) {
                    $hasil_diagnosa[$final[0]->id]['gejala'] = [];
                }
                array_push($hasil_diagnosa[$final[0]->id]['gejala'], [
                    'nama' => $final[$key][0]->nama,
                    'kode' => $final[$key][0]->kode,
                    'cf_user' => $final[$key][1],
                    'cf_role' => $final[$key][2],
                    'hasil_perkalian' => $final[$key][2] * $final[$key][1]
                ]);
            }
            \Log::info('Diagnosa Debug - Penyakit: ' . $final[0]->nama . ' (' . $final[0]->kode . ')', $debug_gejala);
        }

        return [
            'hasil_diagnosa' => $hasil_diagnosa,
            'gejala_terpilih' => $gejala_terpilih,
            'cf_max' => $cf_max
        ];
    }

    public function diagnosa(Request $request)
    {
        $name = auth()->user()->name;
         
        if(auth()->user()->hasRole('Admin')) {
            $request->validate(['nama' => 'required|string|max:100']);
            $name = $request->nama;
        }

        $data = $request->all();

        $result = $this->kalkulasi_cf($data);

        if($result['cf_max'] == null) {
            return back()->withErrors(['Terjadi sebuah kesalahan']);
        }

        $riwayat = Riwayat::create([
            'nama' => $name,
            'hasil_diagnosa' => serialize($result['hasil_diagnosa']),
            'cf_max' => serialize($result['cf_max']),
            'gejala_terpilih' => serialize($result['gejala_terpilih']),
            'user_id' => auth()->id()
        ]);

        $path = public_path('storage/downloads');

        if(!File::isDirectory($path)){
            File::makeDirectory($path, 0777, true, true);
        }

        $file_pdf = 'Diagnosa-'.$name.'-'.time().'.pdf';

        PDF::loadView('pdf.riwayat', ['id' => $riwayat->id])
            ->save($path."/".$file_pdf);

        $riwayat->update(['file_pdf' => $file_pdf]);

        return redirect()->to(route('admin.riwayat', $riwayat->id));
    }
}
