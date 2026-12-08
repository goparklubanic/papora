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
     * Store a newly created benchmark.
     */
    public function store(Request $request)
    {
        $data = $this->validateBenchmark($request);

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
