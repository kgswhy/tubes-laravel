<?php

namespace App\Http\Controllers;

use App\Models\TindakLanjut;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\Request;

class TindakLanjutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tindakLanjut = TindakLanjut::with(['complaint', 'petugas'])->latest()->paginate(15);
        return view('tindak-lanjut.index', compact('tindakLanjut'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $complaintId = $request->complaint_id;
        $complaint = $complaintId ? Complaint::findOrFail($complaintId) : null;
        $petugas = User::where('role', 'Admin')->orWhere('role', 'Dosen')->get();
        
        return view('tindak-lanjut.create', compact('complaint', 'petugas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'complaint_id' => 'required|exists:complaints,id',
            'petugas_id' => 'required|exists:users,id',
            'catatan_penanganan' => 'required|string',
            'status_akhir' => 'required|in:Pending,In Progress,Completed,Rejected',
        ]);

        $tindakLanjut = TindakLanjut::create($validated);

        // Update complaint status
        $complaint = Complaint::findOrFail($validated['complaint_id']);
        $complaint->update(['status' => $validated['status_akhir']]);

        return redirect()->route('monitoring.show', $complaint->id)
            ->with('success', 'Tindak lanjut berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tindakLanjut = TindakLanjut::with(['complaint', 'petugas'])->findOrFail($id);
        return view('tindak-lanjut.show', compact('tindakLanjut'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);
        $petugas = User::where('role', 'Admin')->orWhere('role', 'Dosen')->get();
        
        return view('tindak-lanjut.edit', compact('tindakLanjut', 'petugas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);

        $validated = $request->validate([
            'petugas_id' => 'required|exists:users,id',
            'catatan_penanganan' => 'required|string',
            'status_akhir' => 'required|in:Pending,In Progress,Completed,Rejected',
        ]);

        $tindakLanjut->update($validated);

        // Update complaint status
        $complaint = $tindakLanjut->complaint;
        $complaint->update(['status' => $validated['status_akhir']]);

        return redirect()->route('monitoring.show', $complaint->id)
            ->with('success', 'Tindak lanjut berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);
        $complaintId = $tindakLanjut->complaint_id;
        $tindakLanjut->delete();

        return redirect()->route('monitoring.show', $complaintId)
            ->with('success', 'Tindak lanjut berhasil dihapus.');
    }
}
