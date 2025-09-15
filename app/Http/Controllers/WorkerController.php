<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class WorkerController extends Controller
{
    public function index()
    {
        return view('worker.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|unique:workers',
            'domisili' => 'required',
        ]);

        $qrData = $request->nama . ', ' . $request->nik . ', ' . $request->domisili;
        $qrCode = 'qr_codes/' . time() . '.png';
        QrCode::format('png')->size(200)->generate($qrData, public_path($qrCode));

        $worker = Worker::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'domisili' => $request->domisili,
            'qr_code' => $qrCode,
        ]);

        return redirect()->route('workers.show', $worker->id);
    }

    public function show($id)
    {
        $worker = Worker::findOrFail($id);
        return view('worker.show', compact('worker'));
    }
}
