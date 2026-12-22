<?php

namespace App\Http\Controllers;

use App\Models\Ccd_benchmark;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CcdBenchmarkController extends Controller
{
    /**
     * Display a listing of the benchmarks.
     */
    public function index(Request $request)
    {
        $query = Ccd_benchmark::with('indikator');

        if ($request->filled('master_ik')) {
            $query->where('master_ik', $request->input('master_ik'));
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }

        if ($request->filled('triwulan')) {
            $query->where('triwulan', $request->input('triwulan'));
        }

        return response()->json($query->get());
    }

    /**
     * Display benchmarks for the nilai kinerja view based on category,
     * year, and quarter.
     */
    public function nilaiKinerja(Request $request)
    {
        $filters = $request->validate([
            'kategori'  => ['required', 'string', 'in:Sasaran,Program,Kegiatan,Sub Kegiatan'],
            'tahun'     => ['required', 'integer', 'between:2026,2030'],
            'triwulan'  => ['required', 'integer', 'between:1,4'],
        ]);
        $pjk=$this->mapkodepenjab();

        $data = Ccd_benchmark::query()
            ->select([
                'ccd_benchmarks.id',
                'ccd_benchmarks.master_ik',
                'ccd_benchmarks.tahun',
                'ccd_benchmarks.triwulan',
                'ccd_benchmarks.targ_kinerja',
                'ccd_benchmarks.real_kinerja',
                'ccd_benchmarks.capn_kinerja',
                'ccd_benchmarks.targ_finance',
                'ccd_benchmarks.real_finance',
                'ccd_benchmarks.capn_keuangan',
                'ccd_benchmarks.masalah',
                'ccd_benchmarks.solusi',
                'ccd_benchmarks.analisa',
                'ccd_indicators.master_id as desc_master_id',
                'ccd_indicators.indikator',
                'ccd_descs.deskripsi_1 as deskripsi',
                'ccd_descs.deskripsi_2 as deskripsi_2',
            ])
            ->join('ccd_indicators', 'ccd_indicators.master_ik', '=', 'ccd_benchmarks.master_ik')
            ->join('ccd_descs', 'ccd_descs.master_id', '=', 'ccd_indicators.master_id')
            ->where('ccd_benchmarks.tahun', $filters['tahun'])
            ->where('ccd_benchmarks.triwulan', $filters['triwulan'])
            ->whereNull('ccd_descs.deleted_at')
            ->where(function ($query) use ($filters) {
                foreach ($this->kategoriConditions($filters['kategori']) as [$column, $operator, $value]) {
                    $query->where("ccd_descs.{$column}", $operator, $value);
                }
            })
            ->orderBy('ccd_descs.master_id')
            ->orderBy('ccd_indicators.master_ik')
            ->get()
            ->map(function ($benchmark,$pjk) {
                return [
                    'id'            => $benchmark->id,
                    'master_id'     => $benchmark->desc_master_id,
                    'master_ik'     => $benchmark->master_ik,
                    'deskripsi'     => $benchmark->deskripsi,
                    'indikator'     => $benchmark->indikator,
                    'triwulan'      => $benchmark->triwulan,
                    'kinerja'       => [
                        'target'    => $benchmark->targ_kinerja,
                        'realisasi' => $benchmark->real_kinerja,
                        'capaian'   => $benchmark->capn_kinerja,
                    ],
                    'permasalahan'  => $benchmark->masalah,
                    'solusi'        => $benchmark->solusi,
                    'analisis'      => $benchmark->analisa,
                    'keuangan'      => [
                        'target'    => $benchmark->targ_finance,
                        'realisasi' => $benchmark->real_finance,
                        'capaian'   => $benchmark->capn_keuangan,
                    ],
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'filters' => $filters,
            'data'    => $data,
            'pjk'=>$pjk,
        ]);
    }

    // assign penjab
    private function mapkodepenjab(){
        $data = [
            '01-02-03-01-01-01'=>['penjab'=>'PORA','kodepok'=>'2.19.04.2.01.0002'],
            '01-02-03-01-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.04.2.01'],
            '01-02-03-00-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.04'],
            '01-02-01-03-01-01'=>['penjab'=>'PORA','kodepok'=>'2.19.03.2.04.0005'],
            '01-02-01-03-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.03.2.04'],
            '01-02-01-02-01-01'=>['penjab'=>'PORA','kodepok'=>'2.19.03.2.03.0007'],
            '01-02-01-02-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.03.2.03'],
            '01-02-01-01-01-01'=>['penjab'=>'PORA','kodepok'=>'2.19.03.2.02.0006'],
            '01-02-01-01-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.03.2.02'],
            '01-02-01-00-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.03'],
            '01-02-02-02-01-01'=>['penjab'=>'PORA','kodepok'=>'2.19.02.2.02.0003'],
            '01-02-02-02-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.02.2.02'],
            '01-02-02-01-02-01'=>['penjab'=>'PORA','kodepok'=>'2.19.02.2.01.0015'],
            '01-02-02-01-01-01'=>['penjab'=>'PORA','kodepok'=>'2.19.02.2.01.0013'],
            '01-02-02-01-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.02.2.01'],
            '01-02-02-00-00-01'=>['penjab'=>'PORA','kodepok'=>'2.19.02'],
            '01-01-02-01-02-01'=>['penjab'=>'PTK','kodepok'=>'1.01.04.2.01.0002'],
            '01-01-02-01-01-01'=>['penjab'=>'PTK','kodepok'=>'1.01.04.2.01.0001'],
            '01-01-02-01-00-01'=>['penjab'=>'PTK','kodepok'=>'1.01.04.2.01'],
            '01-01-02-01-00-02'=>['penjab'=>'PTK','kodepok'=>'1.01.04.2.01'],
            '01-01-02-00-00-01'=>['penjab'=>'PTK','kodepok'=>'1.01.04'],
            '01-01-01-02-05-01'=>['penjab'=>'DIKMAS','kodepok'=>'1.01.02.2.04.0046'],
            '01-01-01-02-04-01'=>['penjab'=>'DIKMAS','kodepok'=>'1.01.02.2.04.0018'],
            '01-01-01-02-03-01'=>['penjab'=>'DIKMAS','kodepok'=>'1.01.02.2.04.0017'],
            '01-01-01-02-01-01'=>['penjab'=>'DIKMAS','kodepok'=>'1.01.02.2.04.0010'],
            '01-01-01-02-02-01'=>['penjab'=>'DIKMAS','kodepok'=>'1.01.02.2.04.00'],
            '01-01-01-02-00-01'=>['penjab'=>'DIKMAS','kodepok'=>'1.01.02.2.04'],
            '01-01-01-01-08-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.0046'],
            '01-01-01-01-07-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.0045'],
            '01-01-01-01-06-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.0039'],
            '01-01-01-01-05-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.0026'],
            '01-01-01-01-04-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.0018'],
            '01-01-01-01-03-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.0016'],
            '01-01-01-01-01-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.0002'],
            '01-01-01-01-02-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03.00'],
            '01-01-01-01-00-01'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03'],
            '01-01-01-01-00-02'=>['penjab'=>'PAUD','kodepok'=>'1.01.02.2.03'],
            '01-01-01-04-00-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02'],
            '01-01-01-04-00-02'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02'],
            '01-01-01-04-00-03'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02'],
            '01-01-01-03-16-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0055'],
            '01-01-01-03-15-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0054'],
            '01-01-01-03-14-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0051'],
            '01-01-01-03-13-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0050'],
            '01-01-01-03-12-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0049'],
            '01-01-01-03-11-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0048'],
            '01-01-01-03-10-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0047'],
            '01-01-01-03-09-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0039'],
            '01-01-01-03-17-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0038'],
            '01-01-01-03-08-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0029'],
            '01-01-01-03-07-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0028'],
            '01-01-01-03-06-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0025'],
            '01-01-01-03-04-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0014'],
            '01-01-01-03-03-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0011'],
            '01-01-01-03-02-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01.0006'],
            '01-01-01-03-00-01'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01'],
            '01-01-01-03-00-02'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01'],
            '01-01-01-03-00-03'=>['penjab'=>'SEKOLAH DASAR','kodepok'=>'1.01.02.2.01'],
            '01-01-01-00-00-01'=>['penjab'=>'-','kodepok'=>'1.01.02'],
            '01-03-01-04-03-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.09.0010'],
            '01-03-01-04-02-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.09.0009'],
            '01-03-01-04-01-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.09.0002'],
            '01-03-01-04-00-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.09'],
            '01-03-01-03-02-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.08.0004'],
            '01-03-01-03-01-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.08.0002'],
            '01-03-01-03-00-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.08'],
            '01-03-01-05-03-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.07.0010'],
            '01-03-01-05-00-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.07'],
            '01-03-01-02-04-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.06.0004'],
            '01-03-01-02-03-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.06.0003'],
            '01-03-01-02-02-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.06.0002'],
            '01-03-01-02-01-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.06.0001'],
            '01-03-01-02-00-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.06'],
            '01-03-01-01-03-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.02.0007'],
            '01-03-01-01-02-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.02.0003'],
            '01-03-01-01-01-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.02.0001'],
            '01-03-01-01-00-01'=>['penjab'=>'SEKRETARIAT','kodepok'=>'1.01.01.2.02'],
            '01-03-02-01-03-01'=>['penjab'=>'PEP','kodepok'=>'1.01.01.2.01.0007'],
            '01-03-02-01-02-01'=>['penjab'=>'PEP','kodepok'=>'1.01.01.2.01.0006'],
            '01-03-02-01-01-01'=>['penjab'=>'PEP','kodepok'=>'1.01.01.2.01.0001'],
            '01-03-02-01-00-01'=>['penjab'=>'-','kodepok'=>'1.01.01.2.01'],
            '01-03-02-00-00-01'=>['penjab'=>'PEP','kodepok'=>'1.01.01'],
            '01-01-01-04-14-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0067'],
            '01-01-01-04-13-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0060'],
            '01-01-01-04-16-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0059'],
            '01-01-01-04-12-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0058'],
            '01-01-01-04-11-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0052'],
            '01-01-01-04-10-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0042'],
            '01-01-01-04-08-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0038'],
            '01-01-01-04-07-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0032'],
            '01-01-01-04-04-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0024'],
            '01-01-01-04-03-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0014'],
            '01-01-01-04-02-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.0012'],
            '01-01-01-04-01-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.00'],
            '01-01-01-04-05-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.00'],
            '01-01-01-04-06-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.00'],
            '01-01-01-04-09-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.00'],
            '01-01-01-04-15-01'=>['penjab'=>'SEKMEN','kodepok'=>'1.01.02.2.02.00'],
        ];
        // return response()->json($data);
        return $data;
    }

    /**
     * Get the ccd_descs conditions for a category.
     */
    private function kategoriConditions(string $kategori): array
    {
        return match ($kategori) {
            'Sasaran' => [
                ['tj_id', '!=', '00'],
                ['ss_id', '!=', '00'],
                ['pg_id', '=', '00'],
                ['kg_id', '=', '00'],
                ['sk_id', '=', '00'],
            ],
            'Program' => [
                ['tj_id', '!=', '00'],
                ['ss_id', '!=', '00'],
                ['pg_id', '!=', '00'],
                ['kg_id', '=', '00'],
                ['sk_id', '=', '00'],
            ],
            'Kegiatan' => [
                ['tj_id', '!=', '00'],
                ['ss_id', '!=', '00'],
                ['pg_id', '!=', '00'],
                ['kg_id', '!=', '00'],
                ['sk_id', '=', '00'],
            ],
            'Sub Kegiatan' => [
                ['tj_id', '!=', '00'],
                ['ss_id', '!=', '00'],
                ['pg_id', '!=', '00'],
                ['kg_id', '!=', '00'],
                ['sk_id', '!=', '00'],
            ],
        };
    }

    /**
     * Store a newly created benchmark.
     */
    public function store(Request $request)
    {
        $data = $this->validateBenchmark($request);

        $duplicate = Ccd_benchmark::where('master_ik', $data['master_ik'])
            ->where('tahun', $data['tahun'])
            ->where('triwulan', $data['triwulan'])
            ->exists();

        if ($duplicate) {
            return response()->json([
                'message' => 'Benchmark untuk master_ik, tahun, dan triwulan tersebut sudah ada.',
                'errors' => [
                    'master_ik' => ['Kombinasi master_ik, tahun, dan triwulan harus unik.'],
                ],
            ], 422);
        }

        $benchmark = Ccd_benchmark::create([
            'id' => (string) Str::uuid(),
            ...$data,
        ]);

        return response()->json([
            'message' => 'Benchmark created successfully',
            'data' => $benchmark,
        ], 201);
    }

    /**
     * Create or update the benchmark for an indicator, year, and quarter.
     */
    public function save(Request $request)
    {
        $data = $this->validateBenchmark($request);

        $benchmark = Ccd_benchmark::where('master_ik', $data['master_ik'])
            ->where('tahun', $data['tahun'])
            ->where('triwulan', $data['triwulan'])
            ->first();

        if ($benchmark) {
            $benchmark->update($data);
            $message = 'Benchmark updated successfully';
        } else {
            $benchmark = Ccd_benchmark::create([
                'id' => (string) Str::uuid(),
                ...$data,
            ]);
            $message = 'Benchmark created successfully';
        }

        return response()->json([
            'message' => $message,
            'data' => $benchmark->fresh(),
        ]);
    }

    /**
     * Display the specified benchmark.
     */
    public function show(string $id)
    {
        return response()->json(
            Ccd_benchmark::with('indikator')->findOrFail($id)
        );
    }

    /**
     * Update the specified benchmark.
     */
    public function update(Request $request, string $id)
    {
        $benchmark = Ccd_benchmark::findOrFail($id);

        $benchmark->update($this->validateBenchmark($request, true));

        return response()->json([
            'message' => 'Benchmark updated successfully',
            'data' => $benchmark->fresh(),
        ]);
    }

    /**
     * Remove the specified benchmark (soft delete).
     */
    public function destroy(string $id)
    {
        Ccd_benchmark::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Benchmark deleted successfully',
        ]);
    }

    /**
     * Validate benchmark input.
     */
    private function validateBenchmark(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';
        $decimal = [$required, 'numeric', 'between:-9999.99,9999.99'];

        return $request->validate([
            'master_ik'      => [$required, 'string', 'exists:ccd_indicators,master_ik'],
            'tahun'          => [$required, 'integer'],
            'triwulan'       => [$required, 'integer', 'between:1,4'],
            'targ_kinerja'   => $decimal,
            'real_kinerja'   => $decimal,
            'capn_kinerja'   => $decimal,
            'targ_finance'   => [$required, 'integer'],
            'real_finance'   => [$required, 'integer'],
            'capn_keuangan'  => $decimal,
            'masalah'        => [$required, 'string'],
            'solusi'         => [$required, 'string'],
            'analisa'        => [$required, 'string'],
        ]);
    }
}
