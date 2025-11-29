<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use App\Models\Package;
use App\Models\Question;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. Dashboard Admin (List Paket)
    public function index()
    {
        $packages = Package::withCount('questions')->get();
        return view('admin.dashboard', compact('packages'));
    }

    // 2. Form Buat Paket
    public function createPackage()
    {
        return view('admin.package.create');
    }

    // 3. Simpan Paket
    public function storePackage(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required|integer',
        ]);

        Package::create($request->all());

        return redirect()->route('admin.dashboard')->with('success', 'Paket berhasil dibuat!');
    }

    // 4. Form Buat Soal
    public function createQuestion(Package $package)
    {
        return view('admin.question.create', compact('package'));
    }

    // 5. Simpan Soal (LOGIKA PENTING DISINI)
    public function storeQuestion(Request $request, Package $package)
{
    // 1. Validasi Array
    // Kita pastikan 'questions' adalah array, dan setiap isinya valid
    $request->validate([
        'questions' => 'required|array',
        'questions.*.type' => 'required',
        'questions.*.question_text' => 'required',
        'questions.*.correct_answer' => 'required',
    ]);

    // 2. Looping data yang dikirim
    foreach ($request->questions as $qData) {

        // Siapkan data dasar
        $insertData = [
            'package_id' => $package->id,
            'type' => $qData['type'],
            'question_text' => $qData['question_text'],
            'correct_answer' => $qData['correct_answer'],
        ];

        // Logika Opsi (PG atau Essay)
        if ($qData['type'] === 'multiple_choice') {
            $insertData['options'] = [
                'A' => $qData['option_a'] ?? '',
                'B' => $qData['option_b'] ?? '',
                'C' => $qData['option_c'] ?? '',
                'D' => $qData['option_d'] ?? '',
            ];
        } else {
            $insertData['options'] = null;
        }

        // Simpan ke Database
        Question::create($insertData);
    }

    // 3. Redirect setelah semua tersimpan
    // Hitung berapa soal yang disimpan
    $count = count($request->questions);

    return redirect()->route('admin.dashboard')
        ->with('success', "Berhasil menambahkan $count soal sekaligus ke paket " . $package->title);
}
// A. MENAMPILKAN DETAIL PAKET & DAFTAR SOAL
    public function showPackage(Package $package)
    {
        // Ambil paket beserta soal-soalnya
        $package->load('questions');
        return view('admin.package.show', compact('package'));
    }

    // B. FORM EDIT SOAL
    public function editQuestion(Question $question)
    {
        return view('admin.question.edit', compact('question'));
    }

    // C. PROSES UPDATE SOAL
    public function updateQuestion(Request $request, Question $question)
    {
        $request->validate([
            'type' => 'required',
            'question_text' => 'required',
            'correct_answer' => 'required',
        ]);

        $data = [
            'type' => $request->type,
            'question_text' => $request->question_text,
            'correct_answer' => $request->correct_answer,
        ];

        // Update Options jika PG
        if ($request->type === 'multiple_choice') {
            $data['options'] = [
                'A' => $request->option_a,
                'B' => $request->option_b,
                'C' => $request->option_c,
                'D' => $request->option_d,
            ];
        } else {
            $data['options'] = null;
        }

        $question->update($data);

        // Kembali ke halaman Detail Paket
        return redirect()->route('admin.package.show', $question->package_id)
            ->with('success', 'Soal berhasil diperbarui!');
    }

    // D. HAPUS SOAL
    public function destroyQuestion(Question $question)
    {
        $packageId = $question->package_id;
        $question->delete();

        return redirect()->route('admin.package.show', $packageId)
            ->with('success', 'Soal berhasil dihapus.');
    }
   // MENU RIWAYAT SEMUA USER (DENGAN SEARCH & SORT)
    public function history(Request $request)
    {
        // 1. Mulai Query dasar
        $query = ExamSession::with(['user', 'package']);

        // 2. Logika SEARCH (Cari Nama, Email, atau Judul Paket)
        if ($request->has('search') && $request->search != null) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('package', function($p) use ($search) {
                    $p->where('title', 'like', "%{$search}%");
                });
            });
        }

        // 3. Logika SORT (Pengurutan)
        $sort = $request->sort ?? 'date_desc'; // Default: Terbaru

        switch ($sort) {
            case 'score_high':
                $query->orderBy('score', 'desc');
                break;
            case 'score_low':
                $query->orderBy('score', 'asc');
                break;
            case 'violation_high':
                $query->orderBy('violation_count', 'desc'); // Pantau yang curang
                break;
            case 'date_asc':
                $query->orderBy('created_at', 'asc');
                break;
            default: // date_desc
                $query->orderBy('created_at', 'desc');
                break;
        }

        // 4. Eksekusi dengan Pagination (10 data per halaman)
        // Gunakan paginate() bukan get()
        $histories = $query->paginate(10);

        return view('admin.history.index', compact('histories'));
    }
}
