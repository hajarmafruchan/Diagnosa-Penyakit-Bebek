<x-user-layout>
    <x-slot name="title">Riwayat Diagnosa</x-slot>
    
    <x-alert-error></x-alert-error>
    @if(session()->has('success'))
        <x-alert type="success" message="{{ session()->get('success') }}" />
    @endif

    <x-x-card>
        <x-slot name="option">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </x-slot>
        
        <x-slot name="title">
            <h5 class="card-title mb-0">
                <i class="fas fa-history"></i> Riwayat Diagnosa
            </h5>
        </x-slot>

        <div class="table-responsive modern-table-bg p-2 rounded">
            @if($riwayat->count() > 0)
                <table class="table table-hover table-borderless align-middle modern-table">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Hasil Diagnosa</th>
                            <th>CF</th>
                            <th>Gejala Terpilih</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $index => $item)
                        <tr>
                            <td><span class="badge badge-primary">{{ $index + 1 + ($riwayat->currentPage() - 1) * $riwayat->perPage() }}</span></td>
                            <td><i class="far fa-calendar-alt text-info"></i> {{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td><i class="fas fa-user text-secondary"></i> {{ $item->nama }}</td>
                            <td>
                                <span class="badge badge-info">{{ $item->hasil_diagnosa }}</span>
                            </td>
                            <td><span class="badge badge-success">{{ number_format($item->cf_max * 100, 1) }}%</span></td>
                            <td>
                                <button type="button" class="btn btn-outline-info btn-sm shadow-sm" data-toggle="modal" data-target="#gejalaModal{{ $item->id }}">
                                    <i class="fas fa-eye"></i> Lihat Gejala
                                </button>
                            </td>
                            <td>
                                <a href="{{ route('admin.riwayat', $item->id) }}" class="btn btn-info btn-sm shadow-sm" target="_blank">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                @if($item->file_pdf)
                                    <a href="{{ asset('storage/' . $item->file_pdf) }}" class="btn btn-success btn-sm shadow-sm" target="_blank">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </a>
                                @endif
                            </td>
                        </tr>
                        
                        <!-- Modal untuk menampilkan gejala -->
                        <div class="modal fade" id="gejalaModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="gejalaModalLabel{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content modern-modal">
                                    <div class="modal-header gradient-modal-header">
                                        <h5 class="modal-title" id="gejalaModalLabel{{ $item->id }}">
                                            <i class="fas fa-stethoscope"></i> Gejala Terpilih - {{ $item->nama }}
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            @php
                                                $gejalaArray = json_decode($item->gejala_terpilih, true);
                                            @endphp
                                            @if($gejalaArray && is_array($gejalaArray))
                                                @foreach($gejalaArray as $gejala)
                                                <div class="col-md-6 mb-2">
                                                    <div class="card border-left-info modern-gejala-card">
                                                        <div class="card-body py-2 d-flex align-items-center">
                                                            <i class="fas fa-check-circle text-info mr-2"></i>
                                                            <span class="text-sm">{{ $gejala }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            @else
                                                <div class="col-12">
                                                    <p class="text-muted text-center">Tidak ada data gejala</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $riwayat->links() }}
                </div>
            @else
                <div class="text-center py-5 modern-empty-state">
                    <i class="fas fa-clipboard-list fa-4x text-primary mb-3"></i>
                    <h5 class="text-muted font-weight-bold">Belum ada riwayat diagnosa</h5>
                    <p class="text-muted">Mulai diagnosa pertama Anda untuk melihat riwayat di sini</p>
                    <a href="{{ route('user.diagnosa') }}" class="btn btn-primary btn-lg shadow">
                        <i class="fas fa-plus"></i> Mulai Diagnosa
                    </a>
                </div>
            @endif
        </div>
    </x-x-card>

    <style>
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
    }
    .modern-table-bg {
        background: #fff;
        box-shadow: 0 0.5rem 1.5rem rgba(102, 126, 234, 0.08);
    }
    .modern-table thead {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border-radius: 0.5rem;
    }
    .modern-table th, .modern-table td {
        vertical-align: middle !important;
        font-size: 0.97rem;
    }
    .modern-table tbody tr:hover {
        background: #f1f5fa;
        transition: background 0.2s;
    }
    .badge {
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        box-shadow: 0 0.1rem 0.3rem rgba(102, 126, 234, 0.08);
    }
    .modern-empty-state i {
        color: #667eea !important;
        opacity: 0.7;
    }
    .modern-empty-state h5 {
        font-size: 1.2rem;
    }
    .modern-empty-state .btn {
        font-size: 1rem;
        padding: 0.75rem 2rem;
        border-radius: 2rem;
    }
    .gradient-modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-bottom: none;
    }
    .modern-modal {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 0.5rem 1.5rem rgba(102, 126, 234, 0.15);
    }
    .modern-gejala-card {
        border-radius: 0.5rem;
        box-shadow: 0 0.2rem 0.5rem rgba(102, 126, 234, 0.08);
        border: none !important;
    }
    @media (max-width: 768px) {
        .modern-table th, .modern-table td {
            font-size: 0.85rem;
        }
        .modern-empty-state .btn {
            font-size: 0.9rem;
            padding: 0.5rem 1.2rem;
        }
    }
    </style>
</x-user-layout> 