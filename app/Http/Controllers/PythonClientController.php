<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Ccd_benchmark;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PythonClientController extends Controller
{
    public function permisi(Request $request){
        return response()->json($this->basicAuthIsValid($request));
    }

    public function getcsrft()
    {
        return response()->json([
            'csrf_token' => csrf_token(),
        ]);
    }

    private function basicAuthIsValid(Request $request): bool
    {
        // Basic HTTP Authentication: Authorization: Basic base64(email:password)
        $email = $request->getUser();
        $password = $request->getPassword();

        // Fallback: parse header Authorization secara manual bila getUser() kosong.
        if ($email === null || $password === null) {
            $authorization = $request->header('Authorization');

            if (!$authorization || !str_starts_with($authorization, 'Basic ')) {
                return false;
            }

            $decoded = base64_decode(substr($authorization, 6), true);

            if ($decoded === false || !str_contains($decoded, ':')) {
                return false;
            }

            [$email, $password] = explode(':', $decoded, 2);
        }

        $user = User::where('email', $email)->first();

        return $user !== null && Hash::check($password, $user->password);
    }

    public function setornilai(Request $request){
        if (!$this->basicAuthIsValid($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Email atau password tidak valid.',
            ], 401);
        }

        $validated = $request->validate([
            'data' => ['required', 'array', 'min:1'],
            'data.*.ID_indikator' => ['required', 'string', 'regex:/^\d{2}(-\d{2}){5}$/', 'exists:ccd_indicators,master_ik'],
            'data.*.Tahun' => ['required', 'integer', 'between:2026,2030'],
            'data.*.Triwulan' => ['required', 'integer', 'between:1,4'],
            'data.*.Target Kinerja' => ['required', 'numeric', 'between:-9999.99,9999.99'],
            'data.*.Realisasi Kinerja' => ['required', 'numeric', 'between:-9999.99,9999.99'],
            'data.*.Capaian Kinerja' => ['required', 'numeric', 'between:-9999.99,9999.99'],
            'data.*.Permasalahan' => ['nullable', 'string'],
            'data.*.solusi' => ['nullable', 'string'],
            'data.*.Analisa' => ['nullable', 'string'],
            'data.*.Target Keuangan' => ['required', 'numeric'],
            'data.*.Realisasi Keuangan' => ['required', 'numeric'],
            'data.*.Capaian Keuangan' => ['required', 'numeric', 'between:-9999.99,9999.99'],
        ]);

        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($validated, &$created, &$updated) {
            foreach ($validated['data'] as $item) {
                $payload = [
                    'master_ik'     => $item['ID_indikator'],
                    'tahun'         => (int) $item['Tahun'],
                    'triwulan'      => (int) $item['Triwulan'],
                    'targ_kinerja'  => $item['Target Kinerja'],
                    'real_kinerja'  => $item['Realisasi Kinerja'],
                    'capn_kinerja'  => $item['Capaian Kinerja'],
                    'masalah'       => $item['Permasalahan'] ?? '',
                    'solusi'        => $item['solusi'] ?? $item['Solusi'] ?? '',
                    'analisa'       => $item['Analisa'] ?? '',
                    'targ_finance'  => (int) $item['Target Keuangan'],
                    'real_finance'  => (int) $item['Realisasi Keuangan'],
                    'capn_keuangan' => $item['Capaian Keuangan'],
                ];

                $benchmark = Ccd_benchmark::firstOrNew([
                    'master_ik' => $payload['master_ik'],
                    'tahun'     => $payload['tahun'],
                    'triwulan'  => $payload['triwulan'],
                ]);

                if ($benchmark->exists) {
                    $updated++;
                } else {
                    $benchmark->id = (string) Str::uuid();
                    $created++;
                }

                $benchmark->fill($payload);
                $benchmark->save();
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Data benchmark berhasil disimpan.',
            'created' => $created,
            'updated' => $updated,
        ]);
    }
}
