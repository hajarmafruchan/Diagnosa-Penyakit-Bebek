<x-user-layout>
    <x-slot name="title">Profil User</x-slot>
    
    <x-alert-error></x-alert-error>
    @if(session()->has('success'))
        <x-alert type="success" message="{{ session()->get('success') }}" />
    @endif
    @if(session()->has('error'))
        <x-alert type="error" message="{{ session()->get('error') }}" />
    @endif

    <div class="row">
        <div class="col-lg-4">
            <!-- Profile Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Profil Saya</h6>
                </div>
                <div class="card-body text-center">
                    <img class="img-profile rounded-circle mb-3" src="{{ asset((auth()->user()->avatar) ? 'storage/'.auth()->user()->avatar : 'dist/img/boy.png') }}" alt="Profile" style="width: 120px; height: 120px; object-fit: cover;">
                    <h5 class="mb-1 text-gradient-primary font-weight-bold">{{ auth()->user()->name }}</h5>
                    <p class="text-secondary mb-3 font-italic">@{{ auth()->user()->username }}</p>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-right">
                                <h6 class="text-primary mb-0 font-weight-bold">{{ auth()->user()->riwayats()->count() }}</h6>
                                <small class="text-muted">Total Diagnosa</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h6 class="text-success mb-0 font-weight-bold">{{ auth()->user()->created_at->format('M Y') }}</h6>
                            <small class="text-muted">Bergabung</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Singkat</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-sm">Diagnosa Bulan Ini</span>
                            <span class="font-weight-bold">{{ auth()->user()->riwayats()->whereMonth('created_at', now()->month)->count() }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-sm">Diagnosa Minggu Ini</span>
                            <span class="font-weight-bold">{{ auth()->user()->riwayats()->where('created_at', '>=', now()->subWeek())->count() }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between">
                            <span class="text-sm">Diagnosa Hari Ini</span>
                            <span class="font-weight-bold">{{ auth()->user()->riwayats()->whereDate('created_at', today())->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Profile Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Profil</h6>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.profile.update') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" value="{{ auth()->user()->username }}" readonly>
                            <small class="form-text text-muted">Username tidak dapat diubah</small>
                        </div>

                        <hr>

                        <h6 class="font-weight-bold text-primary mb-3">Ubah Password</h6>
                        <div class="form-group">
                            <label for="old_password">Password Lama</label>
                            <input type="password" class="form-control @error('old_password') is-invalid @enderror" id="old_password" name="old_password">
                            @error('old_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
                        </div>

                        <div class="form-group">
                            <label for="new_password">Password Baru</label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" name="new_password">
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation">
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
                </div>
                <div class="card-body">
                    @php
                        $activities = \Spatie\Activitylog\Models\Activity::where('causer_id', auth()->id())
                            ->latest()
                            ->limit(5)
                            ->get();
                    @endphp
                    
                    @if($activities->count() > 0)
                        @foreach($activities as $activity)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <div class="icon-circle bg-primary">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ml-3">
                                <div class="small text-gray-500">{{ $activity->created_at->format('d M Y H:i') }}</div>
                                <span class="font-weight-bold">{{ $activity->description }}</span>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">Belum ada aktivitas</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
    /* Enhanced profile page styling */
    .card {
        transition: all 0.3s ease;
        border: none;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .img-profile {
        transition: all 0.3s ease;
        border: 3px solid transparent;
    }
    
    .img-profile:hover {
        transform: scale(1.05);
        border-color: rgba(102, 126, 234, 0.3);
    }
    
    .form-control {
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-1px);
    }
    
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .border-right {
        border-right: 1px solid #e3e6f0 !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 1rem;
        }
        
        .img-profile {
            width: 100px !important;
            height: 100px !important;
        }
    }
    
    .text-gradient-primary {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-fill-color: transparent;
    }
    .text-secondary {
        color: #6c757d !important;
    }
    .font-italic {
        font-style: italic;
    }
    </style>
</x-user-layout> 