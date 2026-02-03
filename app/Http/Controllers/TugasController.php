<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TugasController extends Controller
{
    public function index(): View
    {
        $tugas = Tugas::latest()->paginate(10);

        $deletedTugas = null;
        if (Auth::check() && Auth::user()->level == 1) {
            $deletedTugas = Tugas::onlyTrashed()
                ->latest()
                ->paginate(10, ['*'], 'deletedPage');
        }

        return view('tugas.index', compact('tugas', 'deletedTugas'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'nama_tugas' => 'required|string|max:255',
            'prioritas' => 'required|string|max:50',
            'tanggal' => 'nullable|date',
        ]);

        $tugas = Tugas::create([
            ...$data,
            'status' => 'belum selesai',
            'created_by' => Auth::id(),
        ]);

       if ($request->expectsJson()) {

            return response()->json(['success' => true, 'tugas' => $tugas]);
        }

        return back();
    }

    public function update(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $tugas = Tugas::findOrFail($id);

        $data = $request->validate([
            'nama_tugas' => 'required|string|max:255',
            'prioritas' => 'required|string|max:50',
            'tanggal' => 'nullable|date',
            'status' => 'required|in:selesai,belum selesai',
        ]);

        $tugas->update($data + ['updated_by' => Auth::id()]);

        if ($request->expectsJson()) {

            return response()->json(['success' => true, 'tugas' => $tugas]);
        }

        return back();
    }

    public function destroy(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->update(['deleted_by' => Auth::id()]);
        $tugas->forceDelete();

       if ($request->expectsJson()) {

            return response()->json(['success' => true]);
        }

        return back();
    }

    public function restore(Request $request, string $id): JsonResponse|RedirectResponse
    {
        Tugas::onlyTrashed()->findOrFail($id)->restore();

       if ($request->expectsJson()) {

            return response()->json(['success' => true]);
        }

        return back();
    }

    public function toggleStatus(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $tugas = Tugas::findOrFail($id);

        $tugas->update([
            'status' => $tugas->status === 'selesai' ? 'belum selesai' : 'selesai',
            'updated_by' => Auth::id(),
        ]);

        if ($request->expectsJson()) {

            return response()->json(['success' => true, 'status' => $tugas->status]);
        }

        return back();
    }
}