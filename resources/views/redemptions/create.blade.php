@extends('layouts.app')

@section('title', 'Redemption Baru')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
    .ts-control { 
        border-radius: 12px !important; 
        padding: 12px 16px !important; 
        border: 1px solid #e2e8f0 !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 14px !important;
        box-shadow: none !important;
    }
    .ts-dropdown {
        border-radius: 12px !important;
        margin-top: 5px !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
        border: 1px solid #e2e8f0 !important;
    }
    
    .summary-card {
        background: #f8fafc;
        padding: 24px;
        border-radius: 16px;
        margin-bottom: 30px;
        border: 1px solid #e2e8f0;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
        color: #64748b;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px dashed #cbd5e1;
        font-weight: 800;
        font-size: 18px;
    }
</style>
@endpush

@section('content')
<div class="main-header" style="flex-direction: column; align-items: flex-start;">
    <h1>Input Redemption</h1>
    <p>Tukarkan poin pelanggan dengan hadiah secara manual.</p>
</div>

<div class="card card-form">
        <form action="{{ route('redemptions.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Pilih Pelanggan <span style="color: #ef4444;">*</span></label>
                <select name="customer_id" id="customer_id" placeholder="Cari Pelanggan..." autocomplete="off" required>
                    <option value="">Cari pelanggan...</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" 
                                data-points="{{ $customer->total_points }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->unique_code }} - {{ $customer->name }} ({{ number_format($customer->total_points) }} pts)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Hadiah / Reward <span style="color: #ef4444;">*</span></label>
                <select name="reward_id" id="reward_id" placeholder="Pilih hadiah..." autocomplete="off" required>
                    <option value="">Cari reward...</option>
                    @foreach($rewards as $reward)
                        <option value="{{ $reward->id }}" 
                                data-points="{{ $reward->points_required }}"
                                {{ old('reward_id') == $reward->id ? 'selected' : '' }}>
                            {{ $reward->name }} - {{ number_format($reward->points_required) }} pts (Stok: {{ $reward->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="summary-section" class="summary-card" style="display: none;">
                <div class="summary-row">
                    <span>Poin Pelanggan Saat Ini</span>
                    <span id="display_customer_points" style="font-weight: 600; color: var(--dark-alt);">-</span>
                </div>
                <div class="summary-row">
                    <span>Poin Yang Dibutuhkan</span>
                    <span id="display_points_required" style="font-weight: 600; color: #ef4444;">-</span>
                </div>
                <div class="summary-total">
                    <span>Sisa Poin Akhir</span>
                    <span id="display_remaining">-</span>
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    Proses Penukaran Poin
                </button>
                <a href="{{ route('redemptions.index') }}" class="btn btn-secondary" style="padding: 12px 24px;">Batalkan</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    const tsCustomer = new TomSelect("#customer_id", { create: false });
    const tsReward = new TomSelect("#reward_id", { create: false });

    const customerSelect = document.getElementById('customer_id');
    const rewardSelect = document.getElementById('reward_id');
    const summarySection = document.getElementById('summary-section');
    
    const displayCustomerPoints = document.getElementById('display_customer_points');
    const displayPointsRequired = document.getElementById('display_points_required');
    const displayRemaining = document.getElementById('display_remaining');

    function updateSummary() {
        const customerOption = customerSelect.options[customerSelect.selectedIndex];
        const rewardOption = rewardSelect.options[rewardSelect.selectedIndex];
        
        const customerId = customerSelect.value;
        const rewardId = rewardSelect.value;

        if (customerId && rewardId && customerOption && rewardOption) {
            const customerPoints = parseInt(customerOption.dataset.points || 0);
            const rewardPoints = parseInt(rewardOption.dataset.points || 0);
            const remaining = customerPoints - rewardPoints;

            summarySection.style.display = 'block';
            displayCustomerPoints.innerText = customerPoints.toLocaleString() + ' pts';
            displayPointsRequired.innerText = rewardPoints.toLocaleString() + ' pts';
            displayRemaining.innerText = remaining.toLocaleString() + ' pts';
            
            if (remaining < 0) {
                displayRemaining.style.color = '#ef4444';
            } else {
                displayRemaining.style.color = '#059669';
            }
        } else {
            summarySection.style.display = 'none';
        }
    }

    tsCustomer.on('change', updateSummary);
    tsReward.on('change', updateSummary);
    updateSummary();
</script>
@endpush
@endsection
