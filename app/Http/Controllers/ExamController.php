<?php

namespace App\Http\Controllers;

use App\Models\ExamSession;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ExamController extends Controller
{
    // 1. Menampilkan Daftar Paket Soal (Dashboard)
    public function index()
    {
        $packages = Package::all();
        return view('dashboard', compact('packages'));
    }

    // 2. Memulai Ujian (Membuat Sesi)
    public function start($packageId)
    {
        $package = Package::with('questions')->findOrFail($packageId);

        // Cek apakah user sudah punya sesi yg belum selesai? (Opsional)
        // Disini kita buat sesi baru terus setiap klik start
        $session = ExamSession::create([
            'user_id' => Auth::id(),
            'package_id' => $package->id,
            'start_time' => now(),
            'status' => 'ongoing'
        ]);

        return redirect()->route('exam.show', $session->id);
    }
    public function logViolation($sessionId)
    {
        $session = ExamSession::where('user_id', Auth::id())->findOrFail($sessionId);

        // Tambah 1 ke kolom violation_count
        $session->increment('violation_count');

        return response()->json(['message' => 'Violation recorded', 'total' => $session->violation_count]);
    }
public function history()
    {
        // Ambil sesi ujian milik user yang sedang login
        // Urutkan dari yang terbaru
        $histories = ExamSession::where('user_id', Auth::id())
                        ->with('package') // Eager load relasi paket
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('history.index', compact('histories'));
    }
    // 3. Halaman Pengerjaan Soal
   public function show($sessionId)
    {
        $session = ExamSession::where('user_id', Auth::id())
                            ->with('package.questions')
                            ->findOrFail($sessionId);

        // Jika status sudah selesai, tendang ke dashboard
        if ($session->status == 'completed') {
            return redirect()->route('dashboard')->with('error', 'Ujian ini sudah selesai.');
        }

        // 1. HITUNG SISA WAKTU (PENTING)
        // Kapan ujian harus selesai? (Start Time + Durasi Paket)
        $endTime = $session->start_time->copy()->addMinutes($session->package->duration);

        // Berapa detik lagi dari sekarang?
        // diffInSeconds(..., false) -> false agar kalau lewat waktu hasilnya minus
        $timeLeft = now()->diffInSeconds($endTime, false);

        // Jika waktu sudah habis di server, langsung selesaikan
        if ($timeLeft <= 0) {
             $session->update(['status' => 'completed', 'end_time' => now()]);
             return redirect()->route('dashboard')->with('error', 'Waktu ujian telah habis!');
        }

        // Acak Soal
        $questions = $session->package->questions->shuffle();

        // Kirim variable $timeLeft ke View
        return view('exam.show', compact('session', 'questions', 'timeLeft'));
    }

    // 4. Submit Jawaban & Hitung Nilai
    public function submit(Request $request, $sessionId)
    {
        $session = ExamSession::where('user_id', Auth::id())->findOrFail($sessionId);
        $questions = $session->package->questions;

        $score = 0;
        $totalQuestions = $questions->count();
        $userAnswers = $request->answers ?? [];

        foreach ($questions as $question) {
            // Ambil jawaban user untuk soal ini
            $userAns = $userAnswers[$question->id] ?? null;

            if ($question->type == 'multiple_choice') {
                // Cek Jawaban PG
                if ($userAns == $question->correct_answer) {
                    $score++;
                }
            } elseif ($question->type == 'essay') {
                // Cek Jawaban Essay (Case Insensitive & Hapus Spasi berlebih)
                // Contoh: "  He Does Not Like You  " jadi "he does not like you"
                if (Str::lower(trim($userAns)) === Str::lower(trim($question->correct_answer))) {
                    $score++;
                }
            }
        }

        // Hitung nilai skala 100
        $finalScore = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;

        // Update Database
        $session->update([
            'end_time' => now(),
            'score' => $finalScore,
            'answers' => $userAnswers,
            'status' => 'completed'
        ]);

        return redirect()->route('dashboard')->with('success', 'Ujian Selesai! Nilai Kamu: ' . round($finalScore));
    }
}
