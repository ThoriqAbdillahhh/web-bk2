<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RevisionLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RevisionLogController extends Controller
{
    private const STATUSES = ['menunggu', 'diproses', 'selesai'];

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('admin.revisions.index', [
            'logs' => RevisionLog::latest()->paginate(10),
            'categories' => RevisionLog::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(RevisionLog::CATEGORIES))],
            'finding' => ['required', 'string', 'max:3000'],
            'revision' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);
        $data['created_by'] = $request->user()->id;

        RevisionLog::create($data);

        return redirect()->route('admin.revisions.index')->with('success', 'Temuan dicatat.');
    }

    public function update(Request $request, RevisionLog $revision): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'revision' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);
        $revision->update($data);

        return redirect()->route('admin.revisions.index')->with('success', 'Log diperbarui.');
    }

    public function destroy(Request $request, RevisionLog $revision): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $revision->delete();

        return redirect()->route('admin.revisions.index')->with('success', 'Log dihapus.');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user() instanceof User && $request->user()->hasRole('admin'), 403);
    }
}
