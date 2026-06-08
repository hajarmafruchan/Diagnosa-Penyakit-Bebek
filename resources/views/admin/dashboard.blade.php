<x-app-layout>
    <x-slot name="title">
        Dashboard
    </x-slot>

    <!-- Welcome Section with Gradient Background -->
    <div class="welcome-section mb-4">
        <div class="welcome-card">
            <div class="welcome-content">
                <div class="welcome-text">
                    <h1 class="welcome-title">
                        <i class="fas fa-shield-alt"></i> 
                        Selamat Datang di SIDA BEBEK
                    </h1>
                    <p class="welcome-subtitle">Sistem Diagnosa Penyakit Bebek - Platform untuk mendiagnosa penyakit bebek secara akurat</p>
                    <div class="welcome-stats">
                        <div class="welcome-stat">
                            <span class="stat-number">{{ App\Models\User::count() }}</span>
                            <span class="stat-label">Total User</span>
                        </div>
                        <div class="welcome-stat">
                            <span class="stat-number">{{ App\Models\Riwayat::count() }}</span>
                            <span class="stat-label">Total Diagnosa</span>
                        </div>
                        <div class="welcome-stat">
                            <span class="stat-number">{{ App\Models\Penyakit::count() }}</span>
                            <span class="stat-label">Penyakit</span>
                        </div>
                    </div>
                </div>
                <div class="welcome-illustration">
                    <svg width="160" height="160" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g>
                            <ellipse cx="60" cy="80" rx="36" ry="24" fill="#ffe066"/>
                            <ellipse cx="60" cy="56" rx="24" ry="20" fill="#ffe066"/>
                            <ellipse cx="80" cy="88" rx="10" ry="5" fill="#ffe066"/>
                        </g>
                        <g>
                            <ellipse cx="40" cy="44" rx="14" ry="14" fill="#ffe066"/>
                            <ellipse cx="34" cy="44" rx="3" ry="3" fill="#222"/>
                            <ellipse cx="46" cy="50" rx="4" ry="2" fill="#ffb300"/>
                        </g>
                        <g>
                            <ellipse cx="68" cy="72" rx="10" ry="5" fill="#fff3cd"/>
                        </g>
                        <g>
                            <ellipse cx="76" cy="104" rx="4" ry="1.4" fill="#ffb300"/>
                            <ellipse cx="44" cy="104" rx="4" ry="1.4" fill="#ffb300"/>
                        </g>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards with Modern Design -->
    <section class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-success">
                <div class="stat-card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-card-content">
                    <h3 class="stat-card-number">{{ App\Models\User::count() }}</h3>
                    <p class="stat-card-label">Total User</p>
                    <div class="stat-card-trend">
                        <i class="fas fa-arrow-up"></i>
                        <span>+12%</span>
                    </div>
                    <div class="stat-card-progress">
                        <div class="progress-bar" style="width: 85%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-primary">
                <div class="stat-card-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div class="stat-card-content">
                    <h3 class="stat-card-number">{{ App\Models\Riwayat::count() }}</h3>
                    <p class="stat-card-label">Total Diagnosa</p>
                    <div class="stat-card-trend">
                        <i class="fas fa-arrow-up"></i>
                        <span>+8%</span>
                    </div>
                    <div class="stat-card-progress">
                        <div class="progress-bar" style="width: 72%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-warning">
                <div class="stat-card-icon">
                    <i class="fas fa-disease"></i>
                </div>
                <div class="stat-card-content">
                    <h3 class="stat-card-number">{{ App\Models\Penyakit::count() }}</h3>
                    <p class="stat-card-label">Daftar Penyakit</p>
                    <div class="stat-card-trend">
                        <i class="fas fa-arrow-up"></i>
                        <span>+5%</span>
                    </div>
                    <div class="stat-card-progress">
                        <div class="progress-bar" style="width: 65%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-danger">
                <div class="stat-card-icon">
                    <i class="fas fa-list-alt"></i>
                </div>
                <div class="stat-card-content">
                    <h3 class="stat-card-number">{{ App\Models\Gejala::count() }}</h3>
                    <p class="stat-card-label">Daftar Gejala</p>
                    <div class="stat-card-trend">
                        <i class="fas fa-arrow-up"></i>
                        <span>+15%</span>
                    </div>
                    <div class="stat-card-progress">
                        <div class="progress-bar" style="width: 90%"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions with Modern Design -->
    <section class="row mb-4">
        <div class="col-12">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-content">
                        <h5 class="header-title">
                            <i class="fas fa-bolt text-warning"></i>
                            Aksi Cepat
                        </h5>
                        <p class="header-subtitle">Akses cepat ke fitur-fitur utama sistem</p>
                    </div>
                </div>
                <div class="card-body-modern">
                    <div class="quick-actions-grid">
                        <a href="{{ route('admin.diagnosa') }}" class="action-card action-primary">
                            <div class="action-icon">
                                <i class="fas fa-stethoscope"></i>
                            </div>
                            <div class="action-content">
                                <h6>Mulai Diagnosa</h6>
                                <p>Lakukan diagnosa penyakit bebek</p>
                            </div>
                            <div class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </a>
                        <a href="{{ route('admin.riwayat.daftar') }}" class="action-card action-info">
                            <div class="action-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="action-content">
                                <h6>Riwayat Diagnosa</h6>
                                <p>Lihat semua riwayat diagnosa</p>
                            </div>
                            <div class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </a>
                        <a href="{{ route('admin.penyakit') }}" class="action-card action-warning">
                            <div class="action-icon">
                                <i class="fas fa-disease"></i>
                            </div>
                            <div class="action-content">
                                <h6>Kelola Penyakit</h6>
                                <p>Manajemen data penyakit</p>
                            </div>
                            <div class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </a>
                        <a href="{{ route('admin.gejala') }}" class="action-card action-success">
                            <div class="action-icon">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            <div class="action-content">
                                <h6>Kelola Gejala</h6>
                                <p>Manajemen data gejala</p>
                            </div>
                            <div class="action-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Charts Section -->
    <section class="row">
        <div class="col-md-12">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-content">
                        <h5 class="header-title">
                            <i class="fas fa-chart-area text-primary"></i>
                            Statistik Hasil Diagnosa
                        </h5>
                        <p class="header-subtitle">Grafik perkembangan diagnosa dalam 7 hari terakhir</p>
                    </div>
                </div>
                <div class="card-body-modern">
                    <div class="chart-container">
                        <canvas id="diagnosaChart"></canvas>
                  </div>
                </div>
              </div>
        </div>
    </section>

    <x-slot name="script">
        <style>
        /* Welcome Section */
        .welcome-section {
            margin-bottom: 2rem;
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 2.5rem;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .welcome-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 1;
        }

        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .welcome-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .welcome-stats {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .welcome-stat {
            text-align: center;
        }

        .welcome-stat .stat-number {
            display: block;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .welcome-stat .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .welcome-illustration {
            font-size: 8rem;
            opacity: 0.3;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Modern Stat Cards */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card-success::before { background: linear-gradient(90deg, #1cc88a, #13855c); }
        .stat-card-primary::before { background: linear-gradient(90deg, #4e73df, #224abe); }
        .stat-card-warning::before { background: linear-gradient(90deg, #f6c23e, #dda20a); }
        .stat-card-danger::before { background: linear-gradient(90deg, #e74a3b, #be2617); }

        .stat-card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }

        .stat-card-success .stat-card-icon { background: linear-gradient(135deg, #1cc88a, #13855c); }
        .stat-card-primary .stat-card-icon { background: linear-gradient(135deg, #4e73df, #224abe); }
        .stat-card-warning .stat-card-icon { background: linear-gradient(135deg, #f6c23e, #dda20a); }
        .stat-card-danger .stat-card-icon { background: linear-gradient(135deg, #e74a3b, #be2617); }

        .stat-card-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }

        .stat-card-label {
            color: #718096;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .stat-card-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .stat-card-trend i {
            color: #1cc88a;
        }

        .stat-card-trend span {
            color: #1cc88a;
        }

        .stat-card-progress {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            overflow: hidden;
        }

        .stat-card-progress .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        /* Modern Cards */
        .modern-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
        }

        .modern-card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .card-header-modern {
            background: linear-gradient(135deg, #f8f9fc 0%, #eaecf4 100%);
            padding: 1.5rem;
            border-bottom: 1px solid #e3e6f0;
        }

        .header-title {
            font-weight: 700;
            color: #5a5c69;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .header-subtitle {
            color: #858796;
            margin: 0.25rem 0 0 0;
            font-size: 0.9rem;
        }

        .card-body-modern {
            padding: 1.5rem;
        }

        /* Quick Actions Grid */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .action-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .action-card:hover::before {
            left: 100%;
        }

        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-decoration: none;
        }

        .action-primary:hover { border-color: #4e73df; background: #f8f9ff; }
        .action-info:hover { border-color: #36b9cc; background: #f0f9ff; }
        .action-warning:hover { border-color: #f6c23e; background: #fffbf0; }
        .action-success:hover { border-color: #1cc88a; background: #f0fff4; }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            flex-shrink: 0;
        }

        .action-primary .action-icon { background: linear-gradient(135deg, #4e73df, #224abe); }
        .action-info .action-icon { background: linear-gradient(135deg, #36b9cc, #258391); }
        .action-warning .action-icon { background: linear-gradient(135deg, #f6c23e, #dda20a); }
        .action-success .action-icon { background: linear-gradient(135deg, #1cc88a, #13855c); }

        .action-content {
            flex: 1;
        }

        .action-content h6 {
            margin: 0;
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1rem;
        }

        .action-content p {
            margin: 0.25rem 0 0 0;
            font-size: 0.9rem;
            color: #718096;
        }

        .action-arrow {
            color: #cbd5e0;
            transition: all 0.3s ease;
        }

        .action-card:hover .action-arrow {
            color: #4a5568;
            transform: translateX(5px);
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 400px;
            padding: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .welcome-title {
                font-size: 2rem;
              }
            
            .welcome-content {
                flex-direction: column;
                text-align: center;
                gap: 2rem;
            }
            
            .welcome-stats {
                justify-content: center;
            }

            .welcome-illustration {
                font-size: 4rem;
            }
            
            .quick-actions-grid {
                grid-template-columns: 1fr;
            }
            
            .action-card {
                padding: 1rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-card-number {
                font-size: 1.5rem;
            }
        }
        </style>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const ctx = document.getElementById('diagnosaChart').getContext('2d');
        const diagnosaChart = new Chart(ctx, {
            type: 'bar',
              data: {
                labels: {!! json_encode($riwayat->pluck('days')) !!},
                datasets: [{
                    label: 'Jumlah Diagnosa',
                    data: {!! json_encode($riwayat->pluck('total')) !!},
                    backgroundColor: 'rgba(102, 126, 234, 0.7)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    maxBarThickness: 40
                }]
              },
              options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: false }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: '#f1f1f1' } }
                }
              }
            });
        </script>
    </x-slot>
</x-app-layout>