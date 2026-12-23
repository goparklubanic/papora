<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Process\Exceptions\ProcessTimedOutException;
use Illuminate\Support\Facades\Process;
use Illuminate\View\View;
use Symfony\Component\Process\PhpExecutableFinder;

class StamplatController extends Controller
{
    public function index(): View
    {
        $this->ensureEnabled();

        return view('stamplat', [
            'commands' => array_keys(config('stamplat.commands')),
        ]);
    }

    public function exec(Request $request): JsonResponse
    {
        $this->ensureEnabled();

        $data = $request->validate([
            'command' => ['required', 'string', 'max:200'],
        ]);

        // Rapikan spasi ganda agar "artisan   about" tetap cocok.
        $command = preg_replace('/\s+/', ' ', trim($data['command']));
        $argv = config('stamplat.commands')[$command] ?? null;

        if ($argv === null) {
            $name = explode(' ', $command)[0];

            return response()->json([
                'output' => "bash: {$name}: command not found\r\n",
                'exit_code' => 127,
            ]);
        }

        if ($argv[0] === 'php') {
            $argv[0] = (new PhpExecutableFinder)->find() ?: 'php';
        }

        try {
            $result = Process::path(base_path())
                ->env(['GIT_TERMINAL_PROMPT' => '0'])
                ->timeout(config('stamplat.timeout'))
                ->run($argv);

            $output = $result->output().$result->errorOutput();
            $exitCode = $result->exitCode();
        } catch (ProcessTimedOutException) {
            $output = "Perintah dihentikan: melebihi batas waktu.\n";
            $exitCode = 124;
        }

        return response()->json([
            // xterm.js butuh CRLF agar kursor kembali ke kolom awal.
            'output' => preg_replace("/\r?\n/", "\r\n", $output),
            'exit_code' => $exitCode,
        ]);
    }

    private function ensureEnabled(): void
    {
        abort_unless(config('stamplat.enabled'), 403, 'Stamplat dinonaktifkan.');
    }
}