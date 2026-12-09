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
            ->map(function ($benchmark) {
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
        ]);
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
