@extends('layouts.app')

@section('title', 'Redemptions')

@push('styles')
    <style>
        .badge {
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-pending {
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #ffedd5;
        }

        .badge-completed {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #dcfce7;
        }

        .badge-cancelled {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fee2e2;
        }

        .btn-action {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-approve {
            background: #22c55e;
            color: white;
        }

        .btn-approve:hover {
            background: #16a34a;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: #ef4444;
            color: white;
        }

        .btn-cancel:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .btn-complete {
            background: var(--primary);
            color: white;
        }

        .btn-complete:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }
    </style>
@endpush

@section('content')
    <div class="main-header">
        <div>
            <h1>Manajemen Redemption</h1>
            <p>Kelola permintaan penukaran poin member menjadi hadiah.</p>
        </div>
        <a href="{{ route('redemptions.create') }}" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            New Redemption
        </a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Hadiah / Reward</th>
                    <th style="text-align: center;">Poin Digunakan</th>
                    <th style="text-align: center;">Status</th>
                    <th>Tanggal</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($redemptions as $redemption)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $redemption->customer->name }}</div>
                            <div style="font-size: 12px; color: #94a3b8;">{{ $redemption->customer->unique_code }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 500;">{{ $redemption->reward->name }}</div>
                        </td>
                        <td style="text-align: center;">
                            <span style="color: #ef4444; font-weight: 700;">-{{ number_format($redemption->points_used, 0) }}
                                pts</span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-{{ $redemption->status }}">{{ $redemption->status }}</span>
                        </td>
                        <td style="color: #64748b; font-size: 13px;">
                            <div>{{ $redemption->created_at->format('d M Y') }}</div>
                            <div style="font-size: 11px; opacity: 0.7;">{{ $redemption->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                @if($redemption->status === 'pending')
                                    <form action="{{ route('redemptions.updateStatus', $redemption) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn-action btn-approve" onclick="return confirm('Selesaikan penukaran ini?')">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="3">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('redemptions.updateStatus', $redemption) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn-action btn-cancel"
                                            onclick="return confirm('Batalkan pengajuan ini?')">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="3">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                            Cancel
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #cbd5e1; font-size: 12px;">Tidak ada aksi</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 60px; color: #94a3b8;">Belum ada riwayat penukaran
                            poin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection