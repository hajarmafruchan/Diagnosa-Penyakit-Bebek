<x-user-layout>
    <x-slot name="title">Dashboard User</x-slot>
    
    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session()->get('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if(session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session()->get('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Modern Header Section -->
    <div class="userdash-header mb-4 p-4 rounded shadow d-flex align-items-center justify-content-between flex-wrap userdash-animate-fade-in">
        <div class="d-flex align-items-center flex-wrap">
            <div class="d-flex align-items-center">
                <img src="{{ asset((auth()->user()->avatar) ? 'storage/'.auth()->user()->avatar : 'dist/img/boy.png') }}" class="userdash-avatar mr-4 mb-2 mb-md-0 userdash-animate-grow" alt="Avatar">
                <!-- SVG Animasi Bebek -->
                <div class="userdash-duck-anim-container mr-4">
                    <svg class="userdash-duck-anim" width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g class="duck-body">
                            <ellipse cx="30" cy="40" rx="18" ry="12" fill="#ffe066"/>
                            <ellipse cx="30" cy="28" rx="12" ry="10" fill="#ffe066"/>
                            <ellipse cx="40" cy="44" rx="5" ry="2.5" fill="#ffe066"/>
                        </g>
                        <g class="duck-head">
                            <ellipse cx="20" cy="22" rx="7" ry="7" fill="#ffe066"/>
                            <ellipse cx="17" cy="22" rx="1.5" ry="1.5" fill="#222"/>
                            <ellipse cx="23" cy="25" rx="2" ry="1" fill="#ffb300"/>
                        </g>
                        <g class="duck-wing">
                            <ellipse cx="34" cy="36" rx="5" ry="2.5" fill="#fff3cd"/>
                        </g>
                        <g class="duck-foot">
                            <ellipse cx="38" cy="52" rx="2" ry="0.7" fill="#ffb300"/>
                            <ellipse cx="22" cy="52" rx="2" ry="0.7" fill="#ffb300"/>
                        </g>
                    </svg>
                </div>
            </div>
            <div>
                <h2 class="userdash-title mb-1 userdash-animate-slide-up">Halo, <span class="userdash-title-gradient">{{ auth()->user()->name ?? 'User' }}</span>!</h2>
                <p class="userdash-subtitle mb-0 userdash-animate-fade-in" style="animation-delay:0.2s;">Selamat datang di dashboard Anda. Kelola riwayat diagnosa dengan mudah dan aman.</p>
            </div>
        </div>
        <div class="userdash-header-join text-right mt-3 mt-md-0 userdash-animate-fade-in" style="animation-delay:0.3s;">
            <span class="badge badge-pill badge-primary p-2 px-3">Bergabung: {{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : 'N/A' }}</span>
        </div>
    </div>

    <!-- Statistik Cards Modern -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="userdash-stat-card shadow-lg border-0 userdash-animate-slide-up" style="animation-delay:0.1s;">
                <div class="userdash-stat-icon bg-primary text-white">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <div class="userdash-stat-label">Total Diagnosa</div>
                    <div class="userdash-stat-value">{{ $totalDiagnoses ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="userdash-stat-card shadow-lg border-0 userdash-animate-slide-up" style="animation-delay:0.2s;">
                <div class="userdash-stat-icon bg-success text-white">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <div class="userdash-stat-label">7 Hari Terakhir</div>
                    <div class="userdash-stat-value">{{ $recentDiagnoses ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="userdash-stat-card shadow-lg border-0 userdash-animate-slide-up" style="animation-delay:0.3s;">
                <div class="userdash-stat-icon bg-info text-white">
                    <i class="fas fa-disease"></i>
                </div>
                <div>
                    <div class="userdash-stat-label">Penyakit Tersedia</div>
                    <div class="userdash-stat-value">{{ $totalDiseases ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="userdash-stat-card shadow-lg border-0 userdash-animate-slide-up" style="animation-delay:0.4s;">
                <div class="userdash-stat-icon bg-warning text-white">
                    <i class="fas fa-thermometer-half"></i>
                </div>
                <div>
                    <div class="userdash-stat-label">Gejala Tersedia</div>
                    <div class="userdash-stat-value">{{ $totalSymptoms ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Diagnosa Terbaru Modern Table -->
        <div class="col-xl-8 col-lg-7">
            <div class="userdash-card shadow-lg userdash-animate-fade-in" style="animation-delay:0.2s;">
                <div class="userdash-card-header d-flex justify-content-between align-items-center">
                    <div class="header-content">
                        <h5 class="header-title mb-0">
                            <i class="fas fa-history text-primary"></i>
                            Diagnosa Terbaru
                        </h5>
                        <p class="header-subtitle mb-0">Riwayat diagnosa terbaru Anda</p>
                    </div>
                    <a href="{{ route('user.history') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-arrow-right"></i> Lihat Semua
                    </a>
                </div>
                <div class="userdash-card-body">
                    @if(isset($riwayat) && $riwayat->count() > 0)
                        <div class="table-responsive userdash-animate-fade-in" style="animation-delay:0.3s;">
                            <table class="table table-hover userdash-table align-middle">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama</th>
                                        <th>Hasil</th>
                                        <th>CF</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($riwayat as $item)
                                    <tr class="userdash-animate-row-fade">
                                        <td>
                                            <div class="d-flex flex-column">
                                                <strong><i class="far fa-calendar-alt text-info"></i> {{ $item->created_at ? $item->created_at->format('d M') : 'N/A' }}</strong>
                                                <small class="text-muted">{{ $item->created_at ? $item->created_at->format('H:i') : '' }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><i class="fas fa-user text-secondary"></i> {{ $item->nama ?? 'N/A' }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-info"><i class="fas fa-disease"></i> {{ $item->hasil_diagnosa ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <span class="badge badge-primary">
                                                    @if(is_numeric($item->cf_max))
                                                        <i class="fas fa-percentage"></i> {{ number_format($item->cf_max * 100, 0) . '%' }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.riwayat', $item->id) }}" class="btn btn-sm btn-outline-info shadow" target="_blank" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="userdash-empty-state userdash-animate-fade-in" style="animation-delay:0.4s;">
                            <div class="userdash-empty-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h4>Belum ada riwayat diagnosa</h4>
                            <p>Mulai diagnosa pertama Anda untuk melihat riwayat di sini</p>
                            <a href="{{ route('user.diagnosa') }}" class="btn btn-primary btn-lg shadow">
                                <i class="fas fa-plus"></i> Mulai Diagnosa Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Content Modern -->
        <div class="col-xl-4 col-lg-5">
            <!-- Common Diseases Pie Chart -->
            <div class="userdash-card mb-4 shadow-lg userdash-animate-fade-in" style="animation-delay:0.3s;">
                <div class="userdash-card-header">
                    <h5 class="header-title mb-0">
                        <i class="fas fa-chart-pie text-success"></i>
                        Penyakit Terdiagnosa
                    </h5>
                </div>
                <div class="userdash-card-body">
                    <canvas id="commonDiseasesChart"></canvas>
                </div>
            </div>

            <!-- Quick Actions Modern -->
            <div class="userdash-card shadow-lg userdash-animate-fade-in" style="animation-delay:0.4s;">
                <div class="userdash-card-header">
                    <h5 class="header-title mb-0">
                        <i class="fas fa-bolt text-warning"></i>
                        Aksi Cepat
                    </h5>
                </div>
                <div class="userdash-card-body">
                    <div class="userdash-quick-actions">
                        <a href="{{ route('user.diagnosa') }}" class="userdash-action-card action-primary userdash-animate-grow">
                            <div class="userdash-action-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="userdash-action-content">
                                <h6>Diagnosa Baru</h6>
                                <p>Mulai diagnosa penyakit baru</p>
                            </div>
                        </a>
                        <a href="{{ route('user.history') }}" class="userdash-action-card action-info userdash-animate-grow" style="animation-delay:0.1s;">
                            <div class="userdash-action-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="userdash-action-content">
                                <h6>Riwayat Diagnosa</h6>
                                <p>Lihat semua riwayat diagnosa</p>
                            </div>
                        </a>
                        <a href="{{ route('user.profile') }}" class="userdash-action-card action-secondary userdash-animate-grow" style="animation-delay:0.2s;">
                            <div class="userdash-action-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="userdash-action-content">
                                <h6>Edit Profil</h6>
                                <p>Ubah data profil Anda</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
    }
    
    /* Enhanced Header Section - Admin-like styling */
    .userdash-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
        border-radius: 1.2rem;
        position: relative;
        overflow: hidden;
    }
    
    .userdash-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: float 8s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(180deg); }
    }
    
    .userdash-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        animation: avatarPulse 2s ease-in-out infinite;
        position: relative;
        z-index: 1;
    }
    
    .userdash-avatar:hover {
        transform: scale(1.1);
        border-color: rgba(255, 255, 255, 0.6);
    }
    
    @keyframes avatarPulse {
        0%, 100% { box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); }
        50% { box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3); }
    }
    
    .userdash-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.2rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }
    
    .userdash-title-gradient {
        background: linear-gradient(45deg, #fff, #ffd700, #fff);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: titleShimmer 3s ease-in-out infinite;
    }
    
    @keyframes titleShimmer {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    .userdash-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        font-weight: 400;
        line-height: 1.6;
        position: relative;
        z-index: 1;
    }
    
    .userdash-header-join .badge {
        font-size: 1rem;
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
        z-index: 1;
    }
    
    /* Enhanced Stat Cards - Admin-like styling */
    .userdash-stat-card {
        display: flex;
        align-items: center;
        gap: 1.2rem;
        background: #fff;
        border-radius: 1.2rem;
        padding: 1.8rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.08);
    }
    
    .userdash-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transform: scaleX(0);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .userdash-stat-card:hover::before {
        transform: scaleX(1);
    }
    
    .userdash-stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 50px rgba(102, 126, 234, 0.15);
    }
    
    .userdash-stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #fff;
        margin-right: 0.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }
    
    .userdash-stat-icon.bg-primary { 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
    }
    .userdash-stat-icon.bg-success { 
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); 
    }
    .userdash-stat-icon.bg-info { 
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); 
    }
    .userdash-stat-icon.bg-warning { 
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); 
    }
    
    .userdash-stat-label {
        font-size: 1rem;
        color: #718096;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }
    
    .userdash-stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #2d3748;
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
    }
    
    /* Enhanced Card Styles - Admin-like styling */
    .userdash-card {
        background: #fff;
        border-radius: 1.2rem;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.08);
        margin-bottom: 2rem;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .userdash-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.12);
    }
    
    .userdash-card-header {
        background: linear-gradient(135deg, #f8f9fc 0%, #eaecf4 100%);
        color: #5a5c69;
        padding: 1.5rem;
        border-bottom: 1px solid #e3e6f0;
        border-radius: 1.2rem 1.2rem 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .userdash-card-body {
        padding: 1.5rem;
    }
    
    .header-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #5a5c69;
        margin-bottom: 0.2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .header-subtitle {
        font-size: 0.9rem;
        color: #858796;
        margin: 0.25rem 0 0 0;
    }
    
    /* Enhanced Table Styles */
    .userdash-table th, .userdash-table td {
        vertical-align: middle !important;
        font-size: 0.97rem;
        padding: 1rem;
        border: none;
    }
    
    .userdash-table thead th {
        background: #f8f9fc;
        border: none;
        font-weight: 700;
        color: #5a5c69;
    }
    
    .userdash-table tbody tr {
        transition: all 0.3s ease;
    }
    
    .userdash-table tbody tr:hover {
        background: #f8f9fc;
        transform: scale(1.01);
    }
    
    /* Enhanced Badge Styles */
    .badge {
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.15);
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
    }
    
    .badge-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .badge-info {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }
    
    /* Enhanced Button Styles */
    .btn {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 0.5rem;
        font-weight: 600;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .btn-outline-primary {
        border: 2px solid #667eea;
        color: #667eea;
        background: transparent;
    }
    
    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        transform: translateY(-2px);
    }
    
    /* Enhanced Empty State */
    .userdash-empty-state .btn {
        font-size: 1rem;
        padding: 0.75rem 2rem;
        border-radius: 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .userdash-empty-state .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    /* Enhanced Quick Actions */
    .userdash-quick-actions {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }
    
    .userdash-action-card {
        display: flex;
        align-items: center;
        gap: 1.2rem;
        padding: 1.5rem;
        border-radius: 1rem;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e3e6f0;
        background: #fff;
        position: relative;
        overflow: hidden;
    }
    
    .userdash-action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 0;
    }
    
    .userdash-action-card:hover::before {
        opacity: 0.05;
    }
    
    .userdash-action-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        border-color: #667eea;
        text-decoration: none;
    }
    
    .action-primary .userdash-action-icon { 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        color: #fff; 
    }
    .action-info .userdash-action-icon { 
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); 
        color: #fff; 
    }
    .action-secondary .userdash-action-icon { 
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); 
        color: #fff; 
    }
    
    .userdash-action-icon {
        width: 60px;
        height: 60px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        position: relative;
        z-index: 1;
    }
    
    .userdash-action-content {
        position: relative;
        z-index: 1;
    }
    
    .userdash-action-content h6 {
        margin: 0;
        font-weight: 700;
        color: #2d3748;
        font-size: 1.1rem;
    }
    
    .userdash-action-content p {
        margin: 0;
        font-size: 0.9rem;
        color: #718096;
    }
    
    /* Enhanced Duck Animation */
    .userdash-duck-anim-container {
        display: flex;
        align-items: center;
        height: 70px;
        position: relative;
        z-index: 1;
    }
    
    .userdash-duck-anim {
        animation: userdash-duckWobble 2.5s infinite ease-in-out;
        transform-origin: 50% 60%;
        will-change: transform;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    }
    
    @keyframes userdash-duckWobble {
        0% { transform: rotate(-5deg) scale(1); }
        20% { transform: rotate(5deg) scale(1.05); }
        40% { transform: rotate(-3deg) scale(1.02); }
        60% { transform: rotate(3deg) scale(1.04); }
        80% { transform: rotate(-2deg) scale(1.01); }
        100% { transform: rotate(-5deg) scale(1); }
    }
    
    /* Enhanced Animations */
    @keyframes userdash-fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes userdash-slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes userdash-growIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    
    .userdash-animate-fade-in {
        opacity: 0;
        animation: userdash-fadeIn 0.7s ease forwards;
    }
    
    .userdash-animate-slide-up {
        opacity: 0;
        animation: userdash-slideUp 0.7s cubic-bezier(.4,2,.6,1) forwards;
    }
    
    .userdash-animate-grow {
        opacity: 0;
        animation: userdash-growIn 0.7s cubic-bezier(.4,2,.6,1) forwards;
    }
    
    .userdash-animate-row-fade {
        opacity: 0;
        animation: userdash-fadeIn 0.7s ease forwards;
    }
    
    .userdash-animate-fade-in, .userdash-animate-slide-up, .userdash-animate-grow, .userdash-animate-row-fade {
        animation-delay: 0.1s;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .userdash-header, .userdash-card-header {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 1rem;
        }
        
        .userdash-avatar {
            width: 60px;
            height: 60px;
        }
        
        .userdash-stat-card {
            padding: 1.5rem;
        }
        
        .userdash-stat-value {
            font-size: 2rem;
        }
        
        .userdash-title {
            font-size: 2rem;
        }
        
        .userdash-duck-anim-container { 
            height: 50px; 
        }
        
        .userdash-duck-anim { 
            width: 40px; 
            height: 40px; 
        }
    }
    </style>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctxPie = document.getElementById('commonDiseasesChart').getContext('2d');
        const commonDiseasesChart = new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: {!! json_encode($commonDiseases->pluck('hasil_diagnosa')) !!},
                datasets: [{
                    data: {!! json_encode($commonDiseases->pluck('total')) !!},
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.7)',
                        'rgba(118, 75, 162, 0.7)',
                        'rgba(54, 185, 204, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(231, 76, 60, 0.7)'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                    title: { display: false }
                }
            }
        });
    </script>
    @endpush
</x-user-layout> 