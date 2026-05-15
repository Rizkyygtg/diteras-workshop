<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $date = $request->input('date', '');
        $notas = Nota::query()
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            })
            ->when($date, function ($query, $date) {
                return $query->whereDate('date', $date);
            })
            ->orderBy('date', 'asc')
            ->orderBy('daily_number', 'asc')
            ->paginate(10);

        return view('financials.nota.index', compact('notas', 'search', 'date'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title'    => 'required|string|max:255',
            'category' => 'required|string',
            'content'  => 'nullable|string',
            'date'     => 'required|date',
            'total'    => 'required|integer',
            'file'     => 'nullable|file|max:10240',
        ]);

        // Hitung nomor urut hari ini
        $today = $request->input('date');
        $lastNumber = Nota::whereDate('date', $today)->max('daily_number');
        $dailyNumber = $lastNumber ? $lastNumber + 1 : 1;

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $folderPath = 'uploads/nota';
            $file->move(public_path($folderPath), $fileName);
            $filePath = $fileName;
        }

        Nota::create([
            'daily_number' => $dailyNumber,
            'category'     => $request->input('category'),
            'title'        => $request->input('title'),
            'content'      => $request->input('content'),
            'date'         => $request->input('date'),
            'total'        => $request->input('total'),
            'file_path'    => $filePath,
        ]);

        return redirect()->back()->with('success', 'Nota berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title'    => 'required|string|max:255',
            'category' => 'required|string',
            'content'  => 'nullable|string',
            'date'     => 'required|date',
            'total'    => 'required|integer',
            'file'     => 'nullable|file|max:10240',
        ]);

        $nota = Nota::findOrFail($id);

        if ($request->hasFile('file')) {
            if ($nota->file_path) {
                $oldFilePath = public_path('uploads/nota/' . $nota->file_path);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $file = $request->file('file');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $folderPath = 'uploads/nota';
            $file->move(public_path($folderPath), $fileName);
            $nota->file_path = $fileName;
        }

        $nota->title    = $request->input('title');
        $nota->category = $request->input('category');
        $nota->content  = $request->input('content');
        $nota->date     = $request->input('date');
        $nota->total    = $request->input('total');
        $nota->save();

        return redirect()->back()->with('success', 'Nota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nota = Nota::findOrFail($id);

        if ($nota->file_path) {
            $filePath = public_path('uploads/nota/' . $nota->file_path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $nota->delete();

        return redirect()->back()->with('success', 'Nota berhasil dihapus.');
    }
}