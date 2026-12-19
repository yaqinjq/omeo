@extends('layouts.app')
@section('title', 'Laporan OMEO Sport')
@section('content')
<div class="p-4" style="max-width:1000px;">
    <h1 style="font-size:19px; font-weight:800; color:#1e293b; margin:0 0 4px 0;">Laporan OMEO Sport (Admin Finance)</h1>
    <p style="font-size:12px; color:#94A3B8; margin:0 0 16px 0;">Peserta unik dan kehadiran (orang-sesi) ditampilkan terpisah — satu orang bisa hadir di beberapa event. Total event selalu dihitung dari periode+sport saja, tidak berubah karena filter grup.</p>

    @if(session('success'))
    <div style="background:#F0FDF4; border:1px solid #BBF7D0; color:#166534; padding:10px 14px; border-radius:10px; font-size:13px; margin-bottom:12px;">✓ {{ session('success') }}</div>
    @endif

    <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; background:white; border:1.5px solid #E2E8F0; border-radius:12px; padding:12px;">
        <div>
            <label style="font-size:11px; color:#64748B; display:block;">Dari</label>
            <input type="date" name="from" value="{{ $filters['from'] }}" style="border:1px solid #E2E8F0; border-radius:6px; padding:5px 8px; font-size:12.5px;">
        </div>
        <div>
            <label style="font-size:11px; color:#64748B; display:block;">Sampai</label>
            <input type="date" name="to" value="{{ $filters['to'] }}" style="border:1px solid #E2E8F0; border-radius:6px; padding:5px 8px; font-size:12.5px;">
        </div>
        <div>
            <label style="font-size:11px; color:#64748B; display:block;">Cabang Olahraga</label>
            <select name="sport" style="border:1px solid #E2E8F0; border-radius:6px; padding:5px 8px; font-size:12.5px;">
                <option value="">Semua</option>
                @foreach($sports as $s)
                <option value="{{ $s }}" @selected($filters['sport'] === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="font-size:11px; color:#64748B; display:block;">Grup Peserta</label>
            <select name="group" style="border:1px solid #E2E8F0; border-radius:6px; padding:5px 8px; font-size:12.5px;">
                <option value="all" @selected($filters['group'] === 'all')>Semua (MKO + Non-MKO terpisah)</option>
                <option value="mko" @selected($filters['group'] === 'mko')>MKO saja</option>
                <option value="non_mko" @selected($filters['group'] === 'non_mko')>Non-MKO saja</option>
            </select>
        </div>
        <div>
            <label style="font-size:11px; color:#64748B; display:block;">Brand</label>
            <select name="brand" style="border:1px solid #E2E8F0; border-radius:6px; padding:5px 8px; font-size:12.5px;">
                <option value="">Semua Brand</option>
                @foreach($brands as $b)
                <option value="{{ $b }}" @selected(($filters['brand'] ?? null) === $b)>{{ $b }}</option>
                @endforeach
            </select>
        </div>
        <div style="align-self:flex-end;">
            <button type="submit" style="background:#4F46E5; color:white; border:none; padding:7px 16px; border-radius:6px; font-size:12.5px; font-weight:600; cursor:pointer;">Terapkan Filter</button>
        </div>
        <div style="align-self:flex-end;">
            <a href="{{ route('sport.admin.reports.export', request()->query()) }}" style="background:#059669; color:white; padding:7px 16px; border-radius:6px; font-size:12.5px; font-weight:600; text-decoration:none;">⬇ Export Excel</a>
        </div>
        <div style="align-self:flex-end;">
            <a href="{{ route('sport.admin.reports.fiscal-settings') }}" style="background:#F1F5F9; color:#475569; padding:7px 16px; border-radius:6px; font-size:12.5px; font-weight:600; text-decoration:none;">⚙ Setting Fiscal Year</a>
        </div>
    </form>

    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:10px; margin-bottom:20px;">
        @foreach([
            'Total Event' => $summary['total_events'],
            'Peserta Unik MKO' => $summary['unique_participants_mko'],
            'Peserta Unik Non-MKO' => $summary['unique_participants_non_mko'],
            'Sesi Hadir MKO (orang-sesi)' => $summary['attendance_sessions_mko'],
            'Sesi Hadir Non-MKO (orang-sesi)' => $summary['attendance_sessions_non_mko'],
            'Pembatalan Disetujui' => $summary['cancellations_approved'],
            'Belum Terkonfirmasi' => $summary['not_confirmed'],
        ] as $label => $value)
        <div style="background:white; border:1.5px solid #E2E8F0; border-radius:12px; padding:12px;">
            <div style="font-size:10.5px; color:#94A3B8; font-weight:600;">{{ $label }}</div>
            <div style="font-size:22px; font-weight:800; color:#1e293b;">{{ $value ?? '—' }}</div>
        </div>
        @endforeach
    </div>

    <h2 style="font-size:14px; font-weight:800; color:#1e293b; margin:20px 0 8px 0;">Laporan Bulanan</h2>
    <table style="width:100%; border-collapse:collapse; font-size:12px; background:white; border:1.5px solid #E2E8F0; border-radius:10px; overflow:hidden;">
        <thead><tr style="background:#FAFAFA;"><th style="padding:8px;">Bulan</th><th style="padding:8px;">Event</th><th style="padding:8px;">Unik MKO</th><th style="padding:8px;">Unik Non-MKO</th><th style="padding:8px;">Sesi MKO</th><th style="padding:8px;">Sesi Non-MKO</th></tr></thead>
        <tbody>
            @forelse($monthly as $m)
            <tr style="border-top:1px solid #F1F5F9; text-align:center;">
                <td style="padding:7px;">{{ $m['month'] }}</td><td>{{ $m['events'] }}</td><td>{{ $m['unique_mko'] ?? '—' }}</td><td>{{ $m['unique_non_mko'] ?? '—' }}</td><td>{{ $m['sessions_mko'] ?? '—' }}</td><td>{{ $m['sessions_non_mko'] ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="padding:16px; text-align:center; color:#94A3B8;">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($quarterly['type'] === 'unconfigured')
    <h2 style="font-size:14px; font-weight:800; color:#1e293b; margin:20px 0 8px 0;">Periode Kustom <span style="font-size:10.5px; color:#92400E; font-weight:700;">(BUKAN quarter fiskal — fiscal year belum disetel)</span></h2>
    <p style="font-size:11.5px; color:#92400E; background:#FFFBEB; border:1px solid #FDE68A; border-radius:8px; padding:8px 12px; margin:0 0 8px 0;">{{ $quarterly['note'] }} <a href="{{ route('sport.admin.reports.fiscal-settings') }}" style="color:#7C3AED; font-weight:700;">Setel sekarang →</a></p>
    @else
    <h2 style="font-size:14px; font-weight:800; color:#1e293b; margin:20px 0 8px 0;">Laporan Triwulanan (Fiscal Quarter)</h2>
    <p style="font-size:11px; color:#64748B; margin:0 0 8px 0;">{{ $quarterly['note'] }}</p>
    @endif
    <table style="width:100%; border-collapse:collapse; font-size:12px; background:white; border:1.5px solid #E2E8F0; border-radius:10px; overflow:hidden;">
        <thead><tr style="background:#FAFAFA;"><th style="padding:8px;">{{ $quarterly['type'] === 'fiscal' ? 'Fiscal Quarter' : 'Periode' }}</th><th style="padding:8px;">Event</th><th style="padding:8px;">Unik MKO</th><th style="padding:8px;">Unik Non-MKO</th><th style="padding:8px;">Sesi MKO</th><th style="padding:8px;">Sesi Non-MKO</th></tr></thead>
        <tbody>
            @forelse($quarterly['rows'] as $q)
            <tr style="border-top:1px solid #F1F5F9; text-align:center;">
                <td style="padding:7px;">{{ $q['label'] }}</td><td>{{ $q['events'] }}</td><td>{{ $q['unique_mko'] ?? '—' }}</td><td>{{ $q['unique_non_mko'] ?? '—' }}</td><td>{{ $q['sessions_mko'] ?? '—' }}</td><td>{{ $q['sessions_non_mko'] ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="padding:16px; text-align:center; color:#94A3B8;">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin:20px 0 8px 0;">
        <h2 style="font-size:14px; font-weight:800; color:#1e293b; margin:0;">Rekap Reward per Karyawan per Brand</h2>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('sport.admin.reports.export', array_merge(request()->query(), ['sheet' => 'rekap'])) }}" style="background:#059669; color:white; padding:7px 14px; border-radius:6px; font-size:12.5px; font-weight:600; text-decoration:none;">⬇ Export Rekap per Brand (Excel)</a>
            <a href="{{ route('sport.admin.reports.export', request()->query()) }}" style="background:#F1F5F9; color:#475569; padding:7px 14px; border-radius:6px; font-size:12.5px; font-weight:600; text-decoration:none;">⬇ Export Semua Laporan</a>
        </div>
    </div>
    <p style="font-size:11px; color:#64748B; margin:0 0 10px 0;">Satu baris per karyawan MKO, identitas brand mengikuti outlet penugasan, dikelompokkan per brand untuk keperluan pencairan bonus. Klik tab brand untuk melihat satu brand saja.
        @if($employeeBrandRecap['reward_configured'])
        Kolom reward dihitung dari draft konfigurasi reward badminton (tarif tier per sesi) — masih draft, bukan persetujuan pembayaran.
        @else
        Kolom reward kosong karena draft konfigurasi reward badminton belum terisi tarifnya.
        @endif
    </p>

    <div id="brand-tabs" style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:10px;">
        <button type="button" class="brand-tab" data-brand="" style="border:1.5px solid #4F46E5; background:#4F46E5; color:white; padding:6px 14px; border-radius:999px; font-size:12.5px; font-weight:700; cursor:pointer;">Semua Brand</button>
        @foreach($employeeBrandRecap['brand_totals'] as $bt)
        <button type="button" class="brand-tab" data-brand="{{ $bt['brand'] }}" style="border:1.5px solid #E2E8F0; background:white; color:#475569; padding:6px 14px; border-radius:999px; font-size:12.5px; font-weight:700; cursor:pointer;">{{ $bt['brand'] }} <span style="font-weight:500; color:#94A3B8;">({{ $bt['employees'] }})</span></button>
        @endforeach
    </div>

    <div style="overflow-x:auto; border:1.5px solid #E2E8F0; border-radius:10px; background:white;">
    <table id="rekap-brand-table" style="width:100%; border-collapse:collapse; font-size:12px; background:white;">
        <thead>
            <tr style="background:#4F46E5; color:white;">
                <th rowspan="2" style="padding:9px 8px; border:1px solid #4338CA;">No.</th>
                <th rowspan="2" style="padding:9px 8px; text-align:left; border:1px solid #4338CA;">Nama</th>
                <th rowspan="2" style="padding:9px 8px; text-align:left; border:1px solid #4338CA;">Brand</th>
                @foreach($employeeBrandRecap['months'] as $month)
                <th colspan="2" style="padding:9px 8px; border:1px solid #4338CA;">{{ $month['label'] }}</th>
                @endforeach
                <th rowspan="2" style="padding:9px 8px; border:1px solid #4338CA;">Total Reward</th>
            </tr>
            <tr style="background:#6366F1; color:white;">
                @foreach($employeeBrandRecap['months'] as $month)
                <th style="padding:6px 8px; border:1px solid #4F46E5;">Kehadiran</th><th style="padding:6px 8px; border:1px solid #4F46E5;">Reward</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $currentBrand = null; $no = 0; @endphp
            @forelse($employeeBrandRecap['rows'] as $row)
                @if($row['brand'] !== $currentBrand)
                    @php $currentBrand = $row['brand']; $brandTotal = collect($employeeBrandRecap['brand_totals'])->firstWhere('brand', $currentBrand); @endphp
                    <tr class="brand-subtotal" data-brand="{{ $currentBrand }}" style="background:#EEF2FF; font-weight:800; color:#3730A3;">
                        <td colspan="{{ 4 + count($employeeBrandRecap['months']) * 2 }}" style="padding:7px 8px; border:1px solid #E0E7FF;">{{ $currentBrand }} — {{ $brandTotal['employees'] }} karyawan, {{ $brandTotal['total_sessions'] }} sesi, total reward Rp{{ number_format($brandTotal['total_reward'], 0, ',', '.') }}</td>
                    </tr>
                @endif
                @php $no++; @endphp
                <tr class="rekap-row" data-brand="{{ $row['brand'] }}" style="text-align:center;">
                    <td class="rekap-no" style="padding:7px 8px; border:1px solid #F1F5F9;">{{ $no }}</td>
                    <td style="padding:7px 8px; text-align:left; border:1px solid #F1F5F9;">{{ $row['name'] }}@if($row['outlet'])<div style="font-size:10.5px; color:#94A3B8;">{{ $row['outlet'] }}</div>@endif</td>
                    <td style="padding:7px 8px; text-align:left; border:1px solid #F1F5F9;">{{ $row['brand'] }}</td>
                    @foreach($employeeBrandRecap['months'] as $month)
                        @php $cell = $row['months'][$month['key']]; @endphp
                        <td style="padding:7px 8px; border:1px solid #F1F5F9;">{{ $cell['sessions'] > 0 ? $cell['sessions'] . ' kali' : '-' }}</td>
                        <td style="padding:7px 8px; border:1px solid #F1F5F9;">{{ $cell['reward'] !== null && $cell['reward'] > 0 ? number_format($cell['reward'], 0, ',', '.') : '-' }}</td>
                    @endforeach
                    <td style="padding:7px 8px; font-weight:700; border:1px solid #F1F5F9;">{{ $row['total_reward'] > 0 ? number_format($row['total_reward'], 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="{{ 4 + count($employeeBrandRecap['months']) * 2 }}" style="padding:16px; text-align:center; color:#94A3B8;">Tidak ada kehadiran karyawan MKO pada rentang/filter ini.</td></tr>
            @endforelse
            @if(!empty($employeeBrandRecap['rows']))
                <tr id="rekap-grand-total" style="background:#FAFAFA; font-weight:800; text-align:right;">
                    <td colspan="{{ 3 + count($employeeBrandRecap['months']) * 2 }}" style="padding:8px; border:1px solid #F1F5F9;">Total Semua Brand</td>
                    <td style="padding:8px; border:1px solid #F1F5F9;">{{ number_format($employeeBrandRecap['grand_total_reward'], 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>
    </div>
    <script>
    (function () {
        var tabs = document.querySelectorAll('#brand-tabs .brand-tab');
        var rows = document.querySelectorAll('#rekap-brand-table .rekap-row');
        var subtotals = document.querySelectorAll('#rekap-brand-table .brand-subtotal');
        var grandTotal = document.getElementById('rekap-grand-total');
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var brand = tab.getAttribute('data-brand');
                tabs.forEach(function (t) {
                    var active = t === tab;
                    t.style.background = active ? '#4F46E5' : 'white';
                    t.style.color = active ? 'white' : '#475569';
                    t.style.borderColor = active ? '#4F46E5' : '#E2E8F0';
                });
                var no = 0;
                rows.forEach(function (row) {
                    var show = !brand || row.getAttribute('data-brand') === brand;
                    row.style.display = show ? '' : 'none';
                    if (show) {
                        no++;
                        row.querySelector('.rekap-no').textContent = no;
                        row.style.background = no % 2 === 0 ? '#F8FAFC' : 'white';
                    }
                });
                subtotals.forEach(function (row) {
                    row.style.display = !brand ? '' : 'none';
                });
                if (grandTotal) {
                    grandTotal.style.display = !brand ? '' : 'none';
                }
            });
        });
        // Zebra awal untuk tampilan Semua Brand.
        var n = 0;
        rows.forEach(function (row) {
            n++;
            row.style.background = n % 2 === 0 ? '#F8FAFC' : 'white';
        });
    })();
    </script>

    <h2 style="font-size:14px; font-weight:800; color:#1e293b; margin:20px 0 8px 0;">Per Event</h2>
    <table style="width:100%; border-collapse:collapse; font-size:12px; background:white; border:1.5px solid #E2E8F0; border-radius:10px; overflow:hidden;">
        <thead><tr style="background:#FAFAFA;"><th style="padding:8px;">Tanggal</th><th style="padding:8px;">Sport</th><th style="padding:8px;">Judul</th><th style="padding:8px;">Registrasi</th><th style="padding:8px;">Hadir MKO</th><th style="padding:8px;">Hadir Non-MKO</th><th style="padding:8px;">Status</th></tr></thead>
        <tbody>
            @forelse($perEvent as $e)
            <tr style="border-top:1px solid #F1F5F9; text-align:center;">
                <td style="padding:7px;">{{ $e['event_date'] }}</td><td>{{ ucfirst($e['sport']) }}</td><td style="text-align:left;">{{ $e['title'] }}</td><td>{{ $e['registrations'] ?? '—' }}</td><td>{{ $e['attendances_mko'] ?? '—' }}</td><td>{{ $e['attendances_non_mko'] ?? '—' }}</td><td>{{ $e['status'] }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="padding:16px; text-align:center; color:#94A3B8;">Tidak ada event pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
