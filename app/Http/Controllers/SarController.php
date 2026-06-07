<?php

namespace App\Http\Controllers;

use App\Models\Rute;
use Illuminate\Http\Request;

class SarController extends Controller
{
    public function toggleAkses(Request $request)
    {
        $request->validate(['id_rute' => 'required|exists:rute,id_rute']);
        
        $rute = Rute::findOrFail($request->id_rute);
        // Toggle boolean
        $rute->status_akses_terbuka = !$rute->status_akses_terbuka;
        $rute->save();

        // TODO (Future): Trigger Event (RabbitMQ/Redis) untuk memberi tahu algoritma optimasi rute bahwa graf topologi berubah.

        return response()->json(['success' => true, 'new_status' => $rute->status_akses_terbuka]);
    }
}