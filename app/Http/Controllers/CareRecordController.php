<?php

namespace App\Http\Controllers;

use App\Models\Mother;
use App\Services\CareRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareRecordController extends Controller
{
    public function __construct(private CareRecordService $records) {}

    public function index(Request $request, string $type): View
    {
        return view('records.index', ['type' => $type, 'definition' => $this->records->definition($type), 'records' => $this->records->list($type, $request->string('q')->toString()), 'search' => $request->string('q')->toString()]);
    }

    public function create(Request $request, string $type): View
    {
        return view('records.form', ['type' => $type, 'definition' => $this->records->definition($type), 'record' => null, 'mothers' => Mother::orderBy('name')->get(), 'selectedMother' => $request->integer('mother_id')]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $record = $this->records->create($type, $request->validate($this->records->rules($type)));
        return redirect()->route('records.show', [$type, $record->id])->with('success', 'Catatan pelayanan berhasil ditambahkan.');
    }

    public function show(string $type, int $record): View
    {
        return view('records.show', ['type' => $type, 'definition' => $this->records->definition($type), 'record' => $this->records->find($type, $record)]);
    }

    public function edit(string $type, int $record): View
    {
        return view('records.form', ['type' => $type, 'definition' => $this->records->definition($type), 'record' => $this->records->find($type, $record), 'mothers' => Mother::orderBy('name')->get(), 'selectedMother' => null]);
    }

    public function update(Request $request, string $type, int $record): RedirectResponse
    {
        $saved = $this->records->update($type, $this->records->find($type, $record), $request->validate($this->records->rules($type)));
        return redirect()->route('records.show', [$type, $saved->id])->with('success', 'Catatan pelayanan berhasil diperbarui.');
    }

    public function destroy(string $type, int $record): RedirectResponse
    {
        $this->records->delete($type, $this->records->find($type, $record));
        return redirect()->route('records.index', $type)->with('success', 'Catatan pelayanan berhasil dihapus.');
    }
}
