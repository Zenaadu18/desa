<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduks;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = Penduduks::query()->orderBy('nama');

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', '%' . $search . '%')
                    ->orWhere('no_kk', 'like', '%' . $search . '%')
                    ->orWhere('nama', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status_dasar')) {
            $query->where('status_dasar', $request->string('status_dasar')->toString());
        }

        if ($request->filled('dusun')) {
            $query->where('dusun', $request->string('dusun')->toString());
        }

        if ($request->filled('bantuan')) {
            match ($request->string('bantuan')->toString()) {
                'miskin'   => $query->where('is_miskin', 1),
                'pkh'      => $query->where('penerima_pkh', 1),
                'bpnt'     => $query->where('penerima_bpnt', 1),
                'blt_dd'   => $query->where('penerima_blt_dd', 1),
                'stunting' => $query->where('is_stunting', 1),
                'bpjs'     => $query->where('punya_bpjs', 1),
                default    => null,
            };
        }

        $penduduks = $query->paginate(15)->withQueryString();

        $summary = Penduduks::selectRaw("
            SUM(CASE WHEN status_dasar = 'hidup' THEN 1 ELSE 0 END) as hidup,
            SUM(CASE WHEN status_dasar = 'meninggal' THEN 1 ELSE 0 END) as meninggal,
            SUM(CASE WHEN status_dasar = 'pindah' THEN 1 ELSE 0 END) as pindah,
            SUM(CASE WHEN status_dasar = 'hidup' AND (penerima_pkh = 1 OR penerima_bpnt = 1 OR penerima_blt_dd = 1) THEN 1 ELSE 0 END) as bansos
        ")->first();

        $dusunList = ['Dusun I', 'Dusun II', 'Dusun III', 'Dusun IV', 'Dusun V', 'Dusun VI'];

        return view('admin.penduduk.index', [
            'penduduks'      => $penduduks,
            'totalHidup'     => (int) ($summary->hidup ?? 0),
            'totalMeninggal' => (int) ($summary->meninggal ?? 0),
            'totalPindah'    => (int) ($summary->pindah ?? 0),
            'totalBansos'    => (int) ($summary->bansos ?? 0),
            'dusunList'      => $dusunList,
        ]);
    }

    public function create()
    {
        $dusunList = ['Dusun I', 'Dusun II', 'Dusun III', 'Dusun IV', 'Dusun V', 'Dusun VI'];
        return view('admin.penduduk.create', compact('dusunList'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePenduduk($request);
        Penduduks::create($data);
        Cache::forget('beranda_data');

        return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penduduk = Penduduks::findOrFail($id);
        $dusunList = ['Dusun I', 'Dusun II', 'Dusun III', 'Dusun IV', 'Dusun V', 'Dusun VI'];

        return view('admin.penduduk.edit', compact('penduduk', 'dusunList'));
    }

    public function update(Request $request, $id)
    {
        $penduduk = Penduduks::findOrFail($id);
        $oldNik = $penduduk->nik;
        $data = $this->validatePenduduk($request, $penduduk->id);

        $penduduk->update($data);
        $this->syncLinkedUser($oldNik, $penduduk);
        Cache::forget('beranda_data');

        return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function updateStatus(Request $request, $id)
    {
        $penduduk = Penduduks::findOrFail($id);

        $validated = $request->validate([
            'status_dasar'      => 'required|in:hidup,meninggal,pindah',
            'tanggal_peristiwa' => 'nullable|date',
            'keterangan'        => 'nullable|string|max:500',
        ]);

        $penduduk->update([
            'status_dasar'      => $validated['status_dasar'],
            'tanggal_peristiwa' => $validated['status_dasar'] === 'hidup' ? null : ($validated['tanggal_peristiwa'] ?? now()->toDateString()),
            'keterangan'        => $validated['keterangan'] ?? null,
        ]);

        $this->syncLinkedUser($penduduk->nik, $penduduk);
        Cache::forget('beranda_data');

        return back()->with('success', 'Status kependudukan ' . $penduduk->nama . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penduduk = Penduduks::findOrFail($id);
        $penduduk->delete();
        Cache::forget('beranda_data');

        return back()->with('success', 'Data penduduk berhasil dihapus.');
    }

    private function validatePenduduk(Request $request, ?int $ignoreId = null): array
    {
        $uniqueNik = 'required|digits:16|unique:penduduks,nik' . ($ignoreId ? ',' . $ignoreId : '');

        $validated = $request->validate([
            'nik'               => $uniqueNik,
            'no_kk'             => 'nullable|digits:16',
            'nama'              => 'required|string|max:255',
            'tempat_lahir'      => 'nullable|string|max:120',
            'tanggal_lahir'     => 'nullable|date',
            'jenis_kelamin'     => 'required|in:L,P',
            'dusun'             => 'nullable|string|max:50',
            'rw'                => 'nullable|string|max:10',
            'rt'                => 'nullable|string|max:10',
            'agama'             => 'nullable|string|max:50',
            'pendidikan'        => 'nullable|string|max:100',
            'etnis'             => 'nullable|string|max:100',
            'pekerjaan'         => 'nullable|string|max:100',
            'status_dasar'      => 'required|in:hidup,meninggal,pindah',
            'tanggal_peristiwa' => 'nullable|date',
            'keterangan'        => 'nullable|string|max:500',
        ]);

        foreach (['is_miskin', 'is_stunting', 'is_gizi_buruk', 'punya_bpjs', 'penerima_pkh', 'penerima_bpnt', 'penerima_blt_dd'] as $flag) {
            $validated[$flag] = $request->boolean($flag);
        }

        if ($validated['status_dasar'] === 'hidup') {
            $validated['tanggal_peristiwa'] = null;
        }

        return $validated;
    }

    private function syncLinkedUser(?string $oldNik, Penduduks $penduduk): void
    {
        $user = User::withTrashed()
            ->where('role', 'warga')
            ->where(function ($q) use ($oldNik, $penduduk) {
                if ($oldNik) {
                    $q->where('nik', $oldNik);
                }
                $q->orWhere('nik', $penduduk->nik);
            })
            ->first();

        if (!$user) {
            return;
        }

        $user->nik = $penduduk->nik;
        $user->name = $penduduk->nama;
        $user->save();

        if ($penduduk->status_dasar !== 'hidup' && !$user->trashed()) {
            $user->delete();
        } elseif ($penduduk->status_dasar === 'hidup' && $user->trashed()) {
            $user->restore();
        }
    }
}

