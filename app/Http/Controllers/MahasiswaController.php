<?php

namespace App\Http\Controllers;

use App\Exports\GenericTableExport;
use App\Models\JadwalKuliah;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use App\Services\ImageUploadService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class MahasiswaController extends Controller
{
    private const EXPORT_HEADINGS = ['No', 'NIM', 'Nama', 'Jurusan', 'Angkatan', 'Email', 'Kelas'];

    public function __construct(private ImageUploadService $imageUpload) {}

    public function index(): View
    {
        $mahasiswa = Mahasiswa::with('kelas')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        // dd($mahasiswa);
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function exportPdf(): Response
    {
        $mahasiswa = Mahasiswa::with('kelas')->orderBy('id')->get();

        return Pdf::loadView('exports.table', [
            'title' => 'Data Mahasiswa',
            'subtitle' => $mahasiswa->count().' mahasiswa',
            'headings' => self::EXPORT_HEADINGS,
            'rows' => $this->mahasiswaRows($mahasiswa),
            'printedBy' => auth()->user()->name,
        ])->setPaper('a4', 'landscape')->download('data-mahasiswa.pdf');
    }

    public function exportExcel(): Response
    {
        $mahasiswa = Mahasiswa::with('kelas')->orderBy('id')->get();

        return Excel::download(
            new GenericTableExport(self::EXPORT_HEADINGS, $this->mahasiswaRows($mahasiswa)),
            'data-mahasiswa.xlsx'
        );
    }

    public function kartu(Mahasiswa $mahasiswa): Response
    {
        $mahasiswa->load('kelas');

        return Pdf::loadView('exports.kartu-mahasiswa', [
            'mahasiswa' => $mahasiswa,
            'fotoDataUri' => $this->fotoDataUri($mahasiswa->foto),
        ])->setPaper([0, 0, 242.65, 153.07], 'portrait')
            ->download('kartu-mahasiswa-'.$mahasiswa->nim.'.pdf');
    }

    public function mahasiswaJadwal(Mahasiswa $mahasiswa): Response
    {
        $mahasiswa->load('kelas');

        $jadwal = JadwalKuliah::with(['mataKuliah', 'dosen', 'ruangan'])
            ->where('kelas_id', $mahasiswa->kelas_id)
            ->get()
            ->sortBy(fn (JadwalKuliah $item) => [
                array_search($item->hari, JadwalKuliah::HARI, true),
                substr($item->jam_mulai, 0, 5),
            ])
            ->values();

        return Pdf::loadView('exports.mahasiswa-jadwal', compact('mahasiswa', 'jadwal'))
            ->setPaper('a4', 'portrait')
            ->download('jadwal-mahasiswa-'.$mahasiswa->nim.'.pdf');
    }

    public function create(): View
    {
        $kelas = Kelas::all();

        return view('mahasiswa.create', compact('kelas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMahasiswa($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->imageUpload->store($request->file('foto'));
        }

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        $kelas = Kelas::all();

        return view('mahasiswa.edit', compact('mahasiswa', 'kelas'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $this->validateMahasiswa($request, $mahasiswa);
        $fotoLama = $mahasiswa->foto;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->imageUpload->store($request->file('foto'));
        }

        $mahasiswa->update($validated);

        if ($request->hasFile('foto')) {
            $this->imageUpload->delete($fotoLama);
        }

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diubah.');
    }

    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $this->imageUpload->delete($mahasiswa->foto);
        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function validateMahasiswa(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        return $request->validate([
            'nim' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'jurusan' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'min:1900', 'max:2200'],
            'email' => ['nullable', 'email', 'max:100'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah digunakan.',
            'nama.required' => 'Nama wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    private function mahasiswaRows(Collection $mahasiswa): array
    {
        return $mahasiswa->values()
            ->map(fn (Mahasiswa $item, int $index) => [
                $index + 1,
                $item->nim,
                $item->nama,
                $item->jurusan,
                $item->angkatan,
                $item->email ?? '-',
                $item->kelas->nama_kelas ?? '-',
            ])
            ->all();
    }

    private function fotoDataUri(?string $foto): ?string
    {
        if (! $foto || ! Storage::disk('public')->exists($foto)) {
            return null;
        }

        $mime = Storage::disk('public')->mimeType($foto) ?: 'image/webp';

        return 'data:'.$mime.';base64,'.base64_encode(Storage::disk('public')->get($foto));
    }
}
