<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Riwayat;
use App\Models\Penyakit;
use App\Models\Gejala;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;

class UserDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show user dashboard
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $user = auth()->user();
            
            // Get user's diagnosis history with safe defaults
            $riwayat = collect();
            $totalDiagnoses = 0;
            $recentDiagnoses = 0;
            $commonDiseases = collect();
            $totalDiseases = 0;
            $totalSymptoms = 0;
            
            // Only query if user exists and has ID
            if ($user && $user->id) {
                // Get user's diagnosis history
                $riwayat = Riwayat::where('user_id', $user->id)
                    ->latest()
                    ->take(5)
                    ->get();
                
                // Get total diagnoses count
                $totalDiagnoses = Riwayat::where('user_id', $user->id)->count();
                
                // Get diagnoses in last 7 days
                $recentDiagnoses = Riwayat::where('user_id', $user->id)
                    ->where('created_at', '>=', Carbon::now()->subDays(7))
                    ->count();
                
                // Get most common diseases diagnosed
                $commonDiseases = Riwayat::where('user_id', $user->id)
                    ->select('hasil_diagnosa', DB::raw('count(*) as total'))
                    ->groupBy('hasil_diagnosa')
                    ->orderBy('total', 'desc')
                    ->limit(5)
                    ->get();
            }
            
            // Get available diseases count
            $totalDiseases = Penyakit::count();
            
            // Get available symptoms count
            $totalSymptoms = Gejala::count();
            
            return view('user.dashboard', compact(
                'riwayat',
                'totalDiagnoses',
                'recentDiagnoses',
                'commonDiseases',
                'totalDiseases',
                'totalSymptoms'
            ));
            
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('User Dashboard Error: ' . $e->getMessage());
            
            // Return view with safe defaults
            return view('user.dashboard', [
                'riwayat' => collect(),
                'totalDiagnoses' => 0,
                'recentDiagnoses' => 0,
                'commonDiseases' => collect(),
                'totalDiseases' => 0,
                'totalSymptoms' => 0
            ]);
        }
    }

    /**
     * Show user's diagnosis history
     *
     * @return \Illuminate\Http\Response
     */
    public function history()
    {
        try {
            $user = auth()->user();
            $riwayat = collect();
            
            if ($user && $user->id) {
                $riwayat = Riwayat::where('user_id', $user->id)
                    ->latest()
                    ->paginate(10);
            }
            
            return view('user.history', compact('riwayat'));
        } catch (\Exception $e) {
            \Log::error('User History Error: ' . $e->getMessage());
            return view('user.history', ['riwayat' => collect()]);
        }
    }

    /**
     * Show user's profile
     *
     * @return \Illuminate\Http\Response
     */
    public function profile()
    {
        try {
            $user = auth()->user();
            return view('user.profile', compact('user'));
        } catch (\Exception $e) {
            \Log::error('User Profile Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat profil.');
        }
    }

    /**
     * Update user profile
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return back()->with('error', 'User tidak ditemukan!');
            }
            
            $request->validate([
                'name' => 'required|string|max:255',
                'old_password' => 'nullable|string',
                'new_password' => 'nullable|string|min:8|confirmed',
            ]);
            
            $data = ['name' => $request->name];
            
            // Update password if provided
            if ($request->old_password && $request->new_password) {
                if (!Hash::check($request->old_password, $user->password)) {
                    return back()->with('error', 'Password lama tidak sesuai!');
                }
                $data['password'] = Hash::make($request->new_password);
            }
            
            $user->update($data);
            
            return back()->with('success', 'Profil berhasil diperbarui!');
        } catch (\Exception $e) {
            \Log::error('User Profile Update Error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui profil.');
        }
    }
} 