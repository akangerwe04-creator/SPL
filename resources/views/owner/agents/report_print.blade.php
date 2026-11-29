@php
    $section = request('section', 'all'); // 'all', 'detail', 'summary'
    $selectedAgentId = request('agent_id');
    $singleAgent = ($selectedAgentId && $agents->count() === 1) ? $agents->first() : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $singleAgent ? 'Rincian Konsumen & Paket - Agen ' . $singleAgent->name : ($section === 'detail' ? 'Laporan Rincian Konsumen per Agen' : 'Laporan Rekapitulasi Distribusi Agen & Paket Konsumen') }} - {{ $appSetting->app_name }}</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.cdnfonts.com/css/aptos');
        @font-face {
            font-family: 'Aptos Display';
            src: local('Aptos Display'), local('AptosDisplay');
        }
        .rincian-agent-table, 
        .rincian-agent-table th, 
        .rincian-agent-table td,
        .rincian-agent-header {
            font-family: 'Aptos Display', 'Aptos', Calibri, 'Segoe UI', Arial, sans-serif !important;
            font-size: 12px !important;
        }
        .rincian-agent-table th {
            background-color: #9f1239 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            text-align: center;
            border: 1px solid #cbd5e1 !important;
            padding: 6px 8px !important;
            line-height: 1.25;
        }
        .rincian-agent-table td {
            border: 1px solid #cbd5e1 !important;
            padding: 5px 8px !important;
            vertical-align: middle;
            color: #0f172a;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { size: A4 landscape; margin: 8mm; }
            .page-break { page-break-before: always; }
            .avoid-break { break-inside: avoid; page-break-inside: avoid; }
            .agent-sheet-break { page-break-after: always; break-after: page; }
            .rincian-agent-table th {
                background-color: #9f1239 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .rincian-agent-table td {
                border: 1px solid #94a3b8 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 p-4 md:p-8 font-sans">

    <!-- FLOATING ACTION BUTTONS (NO PRINT) -->
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-3 pb-4 no-print text-xs">
        <div class="flex items-center space-x-2 flex-wrap gap-y-2">
            <a href="{{ route('owner.agents.report', request()->all()) }}" class="px-3 py-1.5 bg-white border border-slate-300 rounded-xl font-bold text-slate-700 hover:bg-slate-50 hover:text-slate-900 flex items-center shadow-2xs">
                &larr; Kembali ke Tampilan Web
            </a>

            <!-- PILIHAN BAGIAN DOKUMEN -->
            <div class="flex items-center space-x-1 bg-white p-1 rounded-xl border border-slate-300 shadow-2xs">
                <a href="{{ route('owner.agents.report.print', array_merge(request()->all(), ['section' => 'all'])) }}" 
                   class="px-2.5 py-1 rounded-lg font-bold text-[11px] transition {{ $section === 'all' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    Semua (Lengkap)
                </a>
                <a href="{{ route('owner.agents.report.print', array_merge(request()->all(), ['section' => 'detail'])) }}" 
                   class="px-2.5 py-1 rounded-lg font-bold text-[11px] transition {{ $section === 'detail' ? 'bg-purple-700 text-white shadow-2xs' : 'text-purple-800 hover:bg-purple-50' }}">
                    <i class="fa-solid fa-users-viewfinder mr-1"></i> Khusus Rincian Konsumen
                </a>
                <a href="{{ route('owner.agents.report.print', array_merge(request()->all(), ['section' => 'summary'])) }}" 
                   class="px-2.5 py-1 rounded-lg font-bold text-[11px] transition {{ $section === 'summary' ? 'bg-emerald-700 text-white shadow-2xs' : 'text-emerald-800 hover:bg-emerald-50' }}">
                    Khusus Rekap Matriks
                </a>
            </div>

            <!-- FILTER AGEN CEPAT -->
            <div class="flex items-center space-x-1.5 bg-white px-2.5 py-1 rounded-xl border border-slate-300 shadow-2xs">
                <span class="text-[11px] font-bold text-slate-500"><i class="fa-solid fa-user-tie text-slate-400 mr-1"></i> Agen:</span>
                <select onchange="window.location.href = this.value" class="px-2 py-0.5 rounded-lg border border-slate-200 bg-slate-50 font-bold text-xs text-slate-800 focus:outline-none cursor-pointer">
                    <option value="{{ route('owner.agents.report.print', array_merge(request()->except('agent_id'), ['section' => $section])) }}">
                        -- Semua Agen ({{ $allAgentsList->count() }} Orang) --
                    </option>
                    @foreach($allAgentsList as $ag)
                        <option value="{{ route('owner.agents.report.print', array_merge(request()->all(), ['agent_id' => $ag->id])) }}" {{ request('agent_id') == $ag->id ? 'selected' : '' }}>
                            Agen: {{ $ag->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button onclick="window.print()" class="px-5 py-2.5 bg-pink-700 hover:bg-pink-800 text-white font-extrabold rounded-xl shadow transition flex items-center shrink-0">
            <i class="fa-solid fa-print mr-1.5"></i> Cetak Dokumen / Simpan PDF
        </button>
    </div>

    <div class="max-w-6xl mx-auto bg-white p-6 sm:p-10 rounded-2xl shadow-sm border border-slate-200 print:border-none print:shadow-none print:p-0">

        <!-- KOP RESMI SURAT SPL -->
        <div class="flex items-center justify-between pb-4 border-b-2 border-slate-900 mb-6">
            <div class="flex items-center space-x-4">
                @if($appSetting->logo_path)
                    <img src="{{ asset($appSetting->logo_path) }}" alt="Logo SPL" class="h-16 w-16 object-contain rounded-lg">
                @else
                    <div class="h-14 w-14 rounded-xl bg-emerald-800 text-white font-extrabold flex items-center justify-center text-xl">
                        SPL
                    </div>
                @endif
                <div>
                    <h1 class="text-xl font-black uppercase tracking-tight text-slate-900 leading-tight">
                        {{ $appSetting->app_name ?: 'SPL (SUSI PARSEL LEBARAN)' }}
                    </h1>
                    <div class="text-xs font-bold text-emerald-800 mt-0.5">
                        Pimpinan: {{ $appSetting->owner_name ?: 'Susi' }}
                    </div>
                    <div class="text-[11px] text-slate-600">
                        {{ $appSetting->owner_address ?: 'Pusat Distribusi Parsel & Tabungan Lebaran, Paseh' }}
                    </div>
                </div>
            </div>
            <div class="text-right text-[11px] text-slate-600 leading-snug">
                <div><strong>Kontak / WA:</strong> {{ $appSetting->contact_person ?: '0812-3456-7890' }}</div>
                <div><strong>Musim:</strong> {{ $appSetting->program_period ?: 'Lebaran 1447 H / 2026' }}</div>
                <div class="text-slate-400 mt-1">Dicetak: {{ date('d F Y, H:i') }} WIB</div>
            </div>
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="text-center mb-6">
            @if($singleAgent)
                <h2 class="text-base sm:text-lg font-black uppercase tracking-wide text-slate-900">
                    LEMBAR RESMI RINCIAN KONSUMEN &amp; PAKET YANG DIPILIH
                </h2>
                <div class="text-xs font-bold text-purple-900 mt-1">
                    AGEN PENANGGUNG JAWAB: {{ strtoupper($singleAgent->name) }} &bull; NO. WA: {{ $singleAgent->phone ?: '-' }} &bull; ALAMAT: {{ $singleAgent->address ?: '-' }}
                </div>
            @elseif($section === 'detail')
                <h2 class="text-base sm:text-lg font-black uppercase tracking-wide text-slate-900">
                    LAPORAN RINCIAN KONSUMEN &amp; PAKET YANG DIPILIH PER AGEN
                </h2>
                <div class="text-xs text-slate-500 mt-0.5">
                    Daftar lengkap konsumen binaan dan rincian pilihan paket per masing-masing agen lapangan
                </div>
            @else
                <h2 class="text-base sm:text-lg font-black uppercase tracking-wide text-slate-900">
                    LAPORAN KESELURUHAN DISTRIBUSI AGEN &amp; PERSEBARAN PAKET KONSUMEN
                </h2>
                <div class="text-xs text-slate-500 mt-0.5">
                    Rekapitulasi resmi agen lapangan, alamat, jumlah binaan konsumen, dan jenis paket yang dipesan
                </div>
            @endif
        </div>

        <!-- 4 SUMMARY BADGES -->
        <div class="grid grid-cols-4 gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200 text-center text-xs mb-6">
            @if($singleAgent)
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Agen Lapangan</div>
                    <div class="text-base font-extrabold text-slate-900 mt-0.5">{{ $singleAgent->name }}</div>
                    <div class="text-[9px] text-slate-500">{{ $singleAgent->phone ?: '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Total Konsumen Binaan</div>
                    <div class="text-base font-extrabold text-blue-900 mt-0.5">{{ $singleAgent->customers->count() }} Konsumen</div>
                    <div class="text-[9px] text-slate-500">Lolos Aman: {{ $singleAgent->safe_customers_count }} &bull; Belum: {{ $singleAgent->unreached_customers_count }}</div>
                </div>
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Total Paket Terpesan</div>
                    <div class="text-base font-extrabold text-amber-800 mt-0.5">{{ $singleAgent->total_orders }} Paket</div>
                    <div class="text-[9px] text-slate-500">Tingkat Aman: {{ $singleAgent->safe_rate }}%</div>
                </div>
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Total Target Nilai Pesanan</div>
                    <div class="text-base font-extrabold text-emerald-800 mt-0.5">Rp {{ number_format($singleAgent->total_target_amount, 0, ',', '.') }}</div>
                    <div class="text-[9px] text-slate-500">Disetor: Rp {{ number_format($singleAgent->total_paid_amount, 0, ',', '.') }}</div>
                </div>
            @else
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Total Agen Lapangan</div>
                    <div class="text-base font-extrabold text-slate-900 mt-0.5">{{ $agents->count() }} Orang</div>
                </div>
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Total Konsumen Binaan</div>
                    <div class="text-base font-extrabold text-blue-900 mt-0.5">{{ $totalCustomersCount }} Konsumen</div>
                    <div class="text-[9px] text-slate-500">H: {{ $totalHarianCustomersCount }} &bull; M: {{ $totalMingguanCustomersCount }} &bull; E: {{ $totalEcerCustomersCount }}</div>
                </div>
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Total Paket Terpesan</div>
                    <div class="text-base font-extrabold text-amber-800 mt-0.5">{{ $totalPackagesCount }} Paket</div>
                    <div class="text-[9px] text-slate-500">H: {{ $totalHarianOrdersCount }} &bull; M: {{ $totalMingguanOrdersCount }} &bull; E: {{ $totalEcerOrdersCount }}</div>
                </div>
                <div>
                    <div class="text-[10px] text-slate-500 uppercase font-bold">Total Target Nilai Pesanan</div>
                    <div class="text-base font-extrabold text-emerald-800 mt-0.5">Rp {{ number_format($totalTargetNominalSum, 0, ',', '.') }}</div>
                </div>
            @endif
        </div>

        @if($section !== 'detail')
        <!-- BAGIAN I: TABEL REKAPITULASI PARSEL HARIAN -->
        <div class="mb-8">
            <div class="font-extrabold text-xs uppercase tracking-wider text-slate-900 mb-2 flex items-center justify-between">
                <span>I. REKAPITULASI AGEN, ALAMAT &amp; JUMLAH PESANAN PARSEL HARIAN</span>
                <span class="text-[10px] text-slate-500 font-semibold font-mono">{{ $harianPackages->count() }} Jenis Paket Parsel Harian</span>
            </div>

            <table class="w-full text-left border-collapse text-[11px] border border-slate-900">
                <thead>
                    <tr class="bg-emerald-50 text-slate-900 font-bold border-b border-slate-900 text-center">
                        <th class="py-2 px-2 border-r border-slate-300 w-8">No</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">Nama Agen</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">No. WA</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">Alamat Agen</th>
                        <th class="py-2 px-2 border-r border-slate-300 w-24 bg-emerald-100/70">Jml Konsumen (Harian)</th>
                        @foreach($harianPackages as $pkg)
                            <th class="py-1.5 px-1.5 border-r border-slate-300 text-center min-w-[55px]">
                                <div class="font-mono text-[9px] font-bold text-emerald-800">{{ $pkg->code }}</div>
                                <div class="text-[9px] font-normal leading-tight truncate max-w-[85px]">{{ $pkg->name }}</div>
                                <div class="text-[8px] text-slate-500 font-mono">{{ $pkg->installment_count }} Hari</div>
                            </th>
                        @endforeach
                        <th class="py-2 px-2 w-20 bg-emerald-200/60 font-extrabold">Total Parsel</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($agents as $idx => $agent)
                        <tr>
                            <td class="py-2 px-2 text-center font-mono border-r border-slate-200">{{ $idx + 1 }}</td>
                            <td class="py-2 px-2.5 font-bold text-slate-900 border-r border-slate-200">{{ $agent->name }}</td>
                            <td class="py-2 px-2.5 font-mono text-[10px] border-r border-slate-200">{{ $agent->phone }}</td>
                            <td class="py-2 px-2.5 border-r border-slate-200 text-[10px] text-slate-600">{{ $agent->address ?: '-' }}</td>
                            <td class="py-2 px-2 text-center font-extrabold text-emerald-900 bg-emerald-50/40 border-r border-slate-200">
                                {{ $agent->harian_customers_count }} Orang
                            </td>
                            @foreach($harianPackages as $pkg)
                                @php
                                    $cnt = $agent->harian_package_counts[$pkg->id] ?? 0;
                                @endphp
                                <td class="py-2 px-1.5 text-center border-r border-slate-200 font-semibold {{ $cnt > 0 ? 'text-slate-900 font-bold bg-emerald-50/30' : 'text-slate-300' }}">
                                    {{ $cnt > 0 ? $cnt : '-' }}
                                </td>
                            @endforeach
                            <td class="py-2 px-2 text-center font-extrabold text-emerald-950 bg-emerald-100/40">
                                {{ $agent->total_harian_orders }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-900 text-white font-bold border-t-2 border-slate-900 text-[11px]">
                        <td colspan="4" class="py-2.5 px-3 text-right uppercase tracking-wider font-extrabold">
                            TOTAL SE-SPL (PARSEL HARIAN):
                        </td>
                        <td class="py-2.5 px-2 text-center text-emerald-200 font-extrabold border-r border-slate-800">
                            {{ $totalHarianCustomersCount }}
                        </td>
                        @foreach($harianPackages as $pkg)
                            @php
                                $pkgSum = $harianPackageTotals[$pkg->id] ?? 0;
                            @endphp
                            <td class="py-2.5 px-1.5 text-center border-r border-slate-800 {{ $pkgSum > 0 ? 'text-emerald-300 font-extrabold' : 'text-slate-500' }}">
                                {{ $pkgSum > 0 ? $pkgSum : '-' }}
                            </td>
                        @endforeach
                        <td class="py-2.5 px-2 text-center text-emerald-300 font-extrabold">
                            {{ $totalHarianOrdersCount }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- BAGIAN II: TABEL REKAPITULASI PAKET MINGGUAN LAINNYA / STANDAR -->
        @if($mingguanPackages->isNotEmpty())
        <div class="mb-8 avoid-break">
            <div class="font-extrabold text-xs uppercase tracking-wider text-slate-900 mb-2 flex items-center justify-between">
                <span>II. REKAPITULASI AGEN, ALAMAT &amp; JUMLAH PESANAN PAKET MINGGUAN LAINNYA</span>
                <span class="text-[10px] text-purple-700 font-semibold font-mono">{{ $mingguanPackages->count() }} Jenis Paket Mingguan Reguler</span>
            </div>

            <table class="w-full text-left border-collapse text-[11px] border border-slate-900">
                <thead>
                    <tr class="bg-purple-50 text-slate-900 font-bold border-b border-slate-900 text-center">
                        <th class="py-2 px-2 border-r border-slate-300 w-8">No</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">Nama Agen</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">No. WA</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">Alamat Agen</th>
                        <th class="py-2 px-2 border-r border-slate-300 w-24 bg-purple-100/70">Jml Konsumen (Mingguan)</th>
                        @foreach($mingguanPackages as $pkg)
                            <th class="py-1.5 px-1.5 border-r border-slate-300 text-center min-w-[55px]">
                                <div class="font-mono text-[9px] font-bold text-purple-800">{{ $pkg->code }}</div>
                                <div class="text-[9px] font-normal leading-tight truncate max-w-[85px]">{{ $pkg->name }}</div>
                                <div class="text-[8px] text-slate-500 font-mono">{{ $pkg->installment_count }} Minggu</div>
                            </th>
                        @endforeach
                        <th class="py-2 px-2 w-20 bg-purple-200/60 font-extrabold">Total Mingguan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($agents as $idx => $agent)
                        <tr>
                            <td class="py-2 px-2 text-center font-mono border-r border-slate-200">{{ $idx + 1 }}</td>
                            <td class="py-2 px-2.5 font-bold text-slate-900 border-r border-slate-200">{{ $agent->name }}</td>
                            <td class="py-2 px-2.5 font-mono text-[10px] border-r border-slate-200">{{ $agent->phone }}</td>
                            <td class="py-2 px-2.5 border-r border-slate-200 text-[10px] text-slate-600">{{ $agent->address ?: '-' }}</td>
                            <td class="py-2 px-2 text-center font-extrabold text-purple-900 bg-purple-50/40 border-r border-slate-200">
                                {{ $agent->mingguan_customers_count }} Orang
                            </td>
                            @foreach($mingguanPackages as $pkg)
                                @php
                                    $cnt = $agent->mingguan_package_counts[$pkg->id] ?? 0;
                                @endphp
                                <td class="py-2 px-1.5 text-center border-r border-slate-200 font-semibold {{ $cnt > 0 ? 'text-slate-900 font-bold bg-purple-50/30' : 'text-slate-300' }}">
                                    {{ $cnt > 0 ? $cnt : '-' }}
                                </td>
                            @endforeach
                            <td class="py-2 px-2 text-center font-extrabold text-purple-950 bg-purple-100/40">
                                {{ $agent->total_mingguan_orders }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-purple-950 text-white font-bold border-t-2 border-slate-900 text-[11px]">
                        <td colspan="4" class="py-2.5 px-3 text-right uppercase tracking-wider font-extrabold">
                            TOTAL SE-SPL (MINGGUAN LAINNYA):
                        </td>
                        <td class="py-2.5 px-2 text-center text-purple-200 font-extrabold border-r border-purple-800">
                            {{ $totalMingguanCustomersCount }}
                        </td>
                        @foreach($mingguanPackages as $pkg)
                            @php
                                $pkgSum = $mingguanPackageTotals[$pkg->id] ?? 0;
                            @endphp
                            <td class="py-2.5 px-1.5 text-center border-r border-purple-800 {{ $pkgSum > 0 ? 'text-purple-300 font-extrabold' : 'text-purple-600/60' }}">
                                {{ $pkgSum > 0 ? $pkgSum : '-' }}
                            </td>
                        @endforeach
                        <td class="py-2.5 px-2 text-center text-purple-200 font-extrabold">
                            {{ $totalMingguanOrdersCount }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif

        <!-- BAGIAN III: TABEL REKAPITULASI PARSEL ECERAN / MINGGUAN (DENGAN NAMA BARANG ECERAN) -->
        <div class="mb-8 avoid-break">
            <div class="font-extrabold text-xs uppercase tracking-wider text-slate-900 mb-2 flex items-center justify-between">
                <span>III. REKAPITULASI AGEN &amp; PERSEBARAN BARANG ECERAN (MINGGUAN)</span>
                <span class="text-[10px] text-blue-700 font-semibold font-mono">{{ count($ecerItemColumns) }} Komoditas Barang Eceran</span>
            </div>

            <table class="w-full text-left border-collapse text-[11px] border border-slate-900">
                <thead>
                    <tr class="bg-blue-50 text-slate-900 font-bold border-b border-slate-900 text-center">
                        <th class="py-2 px-2 border-r border-slate-300 w-8">No</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">Nama Agen</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">No. WA</th>
                        <th class="py-2 px-2.5 border-r border-slate-300 text-left">Alamat Agen</th>
                        <th class="py-2 px-2 border-r border-slate-300 w-24 bg-blue-100/70">Jml Konsumen (Eceran)</th>
                        @foreach($ecerItemColumns as $colName)
                            <th class="py-1.5 px-1.5 border-r border-slate-300 text-center min-w-[65px]">
                                <div class="text-[8px] font-extrabold uppercase text-blue-800">Eceran</div>
                                <div class="text-[9px] font-bold leading-tight truncate max-w-[90px]">{{ $colName }}</div>
                            </th>
                        @endforeach
                        <th class="py-2 px-2 w-20 bg-blue-200/60 font-extrabold">Total Item</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($agents as $idx => $agent)
                        <tr>
                            <td class="py-2 px-2 text-center font-mono border-r border-slate-200">{{ $idx + 1 }}</td>
                            <td class="py-2 px-2.5 font-bold text-slate-900 border-r border-slate-200">{{ $agent->name }}</td>
                            <td class="py-2 px-2.5 font-mono text-[10px] border-r border-slate-200">{{ $agent->phone }}</td>
                            <td class="py-2 px-2.5 border-r border-slate-200 text-[10px] text-slate-600">{{ $agent->address ?: '-' }}</td>
                            <td class="py-2 px-2 text-center font-extrabold text-blue-900 bg-blue-50/40 border-r border-slate-200">
                                {{ $agent->ecer_customers_count }} Orang
                            </td>
                            @foreach($ecerItemColumns as $colName)
                                @php
                                    $custCount = $agent->ecer_item_counts[$colName] ?? 0;
                                @endphp
                                <td class="py-2 px-1.5 text-center border-r border-slate-200 font-semibold {{ $custCount > 0 ? 'text-blue-950 font-black bg-blue-50/40' : 'text-slate-300' }}">
                                    {{ $custCount > 0 ? $custCount . ' Org' : '-' }}
                                </td>
                            @endforeach
                            <td class="py-2 px-2 text-center font-extrabold text-blue-950 bg-blue-100/40">
                                {{ $agent->total_ecer_orders }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-blue-950 text-white font-bold border-t-2 border-slate-900 text-[11px]">
                        <td colspan="4" class="py-2.5 px-3 text-right uppercase tracking-wider font-extrabold">
                            TOTAL SE-SPL (PARSEL ECERAN):
                        </td>
                        <td class="py-2.5 px-2 text-center text-blue-200 font-extrabold border-r border-slate-800">
                            {{ $totalEcerCustomersCount }}
                        </td>
                        @foreach($ecerItemColumns as $colName)
                            @php
                                $totCust = $ecerItemTotals[$colName]['customers'] ?? 0;
                            @endphp
                            <td class="py-2.5 px-1.5 text-center border-r border-slate-800 {{ $totCust > 0 ? 'text-blue-200 font-extrabold' : 'text-slate-500' }}">
                                {{ $totCust > 0 ? $totCust . ' Org' : '-' }}
                            </td>
                        @endforeach
                        <td class="py-2.5 px-2 text-center text-blue-200 font-extrabold">
                            {{ $totalEcerOrdersCount }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($tabunganPackages->isNotEmpty())
            <!-- BAGIAN IV: TABEL REKAPITULASI TABUNGAN LEBARAN -->
            <div class="mb-8 avoid-break">
                <div class="font-extrabold text-xs uppercase tracking-wider text-slate-900 mb-2 flex items-center justify-between">
                    <span>IV. REKAPITULASI AGEN &amp; PAKET TABUNGAN LEBARAN</span>
                    <span class="text-[10px] text-amber-700 font-semibold font-mono">{{ $tabunganPackages->count() }} Jenis Paket Tabungan</span>
                </div>

                <table class="w-full text-left border-collapse text-[11px] border border-slate-900">
                    <thead>
                        <tr class="bg-amber-50 text-slate-900 font-bold border-b border-slate-900 text-center">
                            <th class="py-2 px-2 border-r border-slate-300 w-8">No</th>
                            <th class="py-2 px-2.5 border-r border-slate-300 text-left">Nama Agen</th>
                            <th class="py-2 px-2.5 border-r border-slate-300 text-left">No. WA</th>
                            <th class="py-2 px-2.5 border-r border-slate-300 text-left">Alamat Agen</th>
                            <th class="py-2 px-2 border-r border-slate-300 w-24 bg-amber-100/70">Jml Konsumen</th>
                            @foreach($tabunganPackages as $pkg)
                                <th class="py-1.5 px-1.5 border-r border-slate-300 text-center min-w-[55px]">
                                    <div class="font-mono text-[9px] font-bold text-amber-800">{{ $pkg->code }}</div>
                                    <div class="text-[9px] font-normal leading-tight truncate max-w-[85px]">{{ $pkg->name }}</div>
                                    <div class="text-[8px] text-amber-700 font-mono">{{ $pkg->formatted_target }}</div>
                                </th>
                            @endforeach
                            <th class="py-2 px-2 w-20 bg-amber-200/60 font-extrabold">Total Tabungan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($agents as $idx => $agent)
                            <tr>
                                <td class="py-2 px-2 text-center font-mono border-r border-slate-200">{{ $idx + 1 }}</td>
                                <td class="py-2 px-2.5 font-bold text-slate-900 border-r border-slate-200">{{ $agent->name }}</td>
                                <td class="py-2 px-2.5 font-mono text-[10px] border-r border-slate-200">{{ $agent->phone }}</td>
                                <td class="py-2 px-2.5 border-r border-slate-200 text-[10px] text-slate-600">{{ $agent->address ?: '-' }}</td>
                                <td class="py-2 px-2 text-center font-extrabold text-amber-900 bg-amber-50/40 border-r border-slate-200">
                                    {{ $agent->tabungan_customers_count }} Orang
                                </td>
                                @foreach($tabunganPackages as $pkg)
                                    @php
                                        $cnt = $agent->tabungan_package_counts[$pkg->id] ?? 0;
                                    @endphp
                                    <td class="py-2 px-1.5 text-center border-r border-slate-200 font-semibold {{ $cnt > 0 ? 'text-slate-900 font-bold bg-amber-50/30' : 'text-slate-300' }}">
                                        {{ $cnt > 0 ? $cnt : '-' }}
                                    </td>
                                @endforeach
                                <td class="py-2 px-2 text-center font-extrabold text-amber-950 bg-amber-100/40">
                                    {{ $agent->total_tabungan_orders }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-amber-950 text-white font-bold border-t-2 border-slate-900 text-[11px]">
                            <td colspan="4" class="py-2.5 px-3 text-right uppercase tracking-wider font-extrabold">
                                TOTAL SE-SPL (TABUNGAN):
                            </td>
                            <td class="py-2.5 px-2 text-center text-amber-200 font-extrabold border-r border-slate-800">
                                {{ $totalTabunganCustomersCount }}
                            </td>
                            @foreach($tabunganPackages as $pkg)
                                @php
                                    $pkgSum = $tabunganPackageTotals[$pkg->id] ?? 0;
                                @endphp
                                <td class="py-2.5 px-1.5 text-center border-r border-slate-800 {{ $pkgSum > 0 ? 'text-amber-300 font-extrabold' : 'text-slate-500' }}">
                                    {{ $pkgSum > 0 ? $pkgSum : '-' }}
                                </td>
                            @endforeach
                            <td class="py-2.5 px-2 text-center text-amber-300 font-extrabold">
                                {{ $totalTabunganOrdersCount }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
        @endif

        @if($section !== 'summary')
        <!-- BAGIAN II (DETAIL): RINCIAN HIERARKIS SUB-DATA KONSUMEN PER AGEN -->
        <div class="{{ $section !== 'detail' ? 'page-break' : '' }} mb-8">
            @foreach($agents as $agent)
                @php
                    $orderRows = [];
                    foreach ($agent->customers as $cust) {
                        $packagesList = $cust->customerPackages;
                        if ($packagesList->isEmpty()) {
                            $orderRows[] = [
                                'is_empty' => true,
                                'cust_name' => $cust->name,
                                'pkg_name' => 'Belum memilih paket',
                                'pkg_type' => '-',
                                'packaging_name' => 'Standar',
                                'period_text' => '-',
                                'paid_days' => '-',
                                'target' => 0.0,
                                'paid' => 0.0,
                                'remaining' => 0.0,
                                'note_str' => '-',
                            ];
                        } else {
                            foreach ($packagesList as $cp) {
                                $pkg = $cp->package;
                                $pkgName = $pkg ? $pkg->name : 'Paket Kustom';
                                $pkgType = $pkg ? ucfirst($pkg->type) : 'Parsel';
                                $rawPackagingName = $cp->packaging ? $cp->packaging->name : 'Standar';
                                $periodText = $pkg ? (($pkg->installment_label ?? 'Mingguan') . ' (' . $pkg->installment_count . ' ' . ($pkg->period_label ?? 'Mgg') . ')') : '-';
                                $paidDays = $cp->paid_installments_count;
                                $totPeriods = $cp->total_installments_count;
                                $unitLabel = ($pkg && $pkg->isHarian()) ? 'Hari' : 'Minggu';
                                $paidDaysText = $totPeriods > 0 ? "{$paidDays} / {$totPeriods} {$unitLabel}" : "{$paidDays} {$unitLabel}";
                                $target = (float) $cp->total_target;
                                $paid = (float) $cp->total_paid;
                                $remaining = max(0, $target - $paid);

                                $notes = [];
                                if ($cp->package && $cp->package->isEcer()) {
                                    $itemDetails = [];
                                    if ($cp->customItems && $cp->customItems->isNotEmpty()) {
                                        foreach ($cp->customItems as $cItem) {
                                            $name = $cItem->item ? trim($cItem->item->name) : trim($cItem->item_name ?? '');
                                            if (empty($name)) {
                                                $name = 'Item';
                                            }
                                            $itemDetails[] = $name . ($cItem->quantity > 0 ? ' (' . $cItem->quantity . ')' : '');
                                        }
                                    } elseif ($cp->package->packageItems && $cp->package->packageItems->isNotEmpty()) {
                                        foreach ($cp->package->packageItems as $pItem) {
                                            $name = $pItem->item ? trim($pItem->item->name) : 'Item';
                                            $itemDetails[] = $name . ($pItem->quantity > 0 ? ' (' . $pItem->quantity . ')' : '');
                                        }
                                    }
                                    if (!empty($itemDetails)) {
                                        $notes[] = "Barang:\n" . implode(', ', $itemDetails);
                                    }
                                }
                                if ($cp->is_bonus_forfeited) {
                                    $notes[] = 'Bonus Hangus';
                                }
                                if ($cust->notes) {
                                    $notes[] = $cust->notes;
                                }
                                $noteStr = !empty($notes) ? implode(' | ', $notes) : '-';

                                $orderRows[] = [
                                    'is_empty' => false,
                                    'cust_name' => $cust->name,
                                    'pkg_name' => $pkgName,
                                    'pkg_type' => $pkgType,
                                    'packaging_name' => $rawPackagingName,
                                    'period_text' => $periodText,
                                    'paid_days' => $paidDaysText,
                                    'target' => $target,
                                    'paid' => $paid,
                                    'remaining' => $remaining,
                                    'note_str' => $noteStr,
                                ];
                            }
                        }
                    }

                    // Sortir multi-kolom identik dengan Excel & gambar:
                    // 1. Kemasan Dipilih (A - Z): COUNTENER BOX -> KERANJANG -> KOPER -> Standar
                    // 2. Jenis Paket (A - Z): Ecer -> Parsel -> Tabungan
                    // 3. Paket Dipesan (A - Z)
                    // 4. Nama Konsumen (A - Z)
                    usort($orderRows, function ($a, $b) {
                        if ($a['is_empty'] !== $b['is_empty']) {
                            return $a['is_empty'] ? 1 : -1;
                        }
                        $cmpKemasan = strcasecmp($a['packaging_name'], $b['packaging_name']);
                        if ($cmpKemasan !== 0) return $cmpKemasan;

                        $cmpJenis = strcasecmp($a['pkg_type'], $b['pkg_type']);
                        if ($cmpJenis !== 0) return $cmpJenis;

                        $cmpPaket = strcasecmp($a['pkg_name'], $b['pkg_name']);
                        if ($cmpPaket !== 0) return $cmpPaket;

                        return strcasecmp($a['cust_name'], $b['cust_name']);
                    });

                    $agentTotalTarget = collect($orderRows)->sum('target');
                    $agentTotalPaid = collect($orderRows)->sum('paid');
                    $agentTotalRemaining = collect($orderRows)->sum('remaining');
                @endphp

                <div class="mb-8 avoid-break {{ ($section === 'detail' && !$loop->last) ? 'agent-sheet-break' : '' }}">
                    <!-- HEADER AGEN PERSIS SEPERTI GAMBAR -->
                    <div class="rincian-agent-header mb-2.5">
                        <div class="font-extrabold text-[#9f1239] text-[13px] uppercase tracking-wide">
                            {{ $appSetting->app_name ?: 'SPL (SUSI PARSEL LEBARAN)' }}
                        </div>
                        <div class="font-extrabold text-slate-900 text-xs uppercase tracking-wide">
                            II. RINCIAN SUB-DATA KONSUMEN &amp; PAKET YANG DIPILIH PER AGEN
                        </div>
                        <div class="text-[12px] text-slate-800 font-medium">
                            <strong>Agen Penanggung Jawab:</strong> {{ $agent->name }} | <strong>Telp:</strong> {{ $agent->phone ?: '-' }} | <strong>Alamat:</strong> {{ $agent->address ?: '-' }}
                        </div>
                        <div class="text-[11px] text-slate-500">
                            Periode: {{ $appSetting->program_period ?: 'Periode Musim Lebaran 1447 H / 2026' }} | Dicetak: {{ date('d F Y H:i') }} | Total Konsumen Binaan: {{ $agent->customers->count() }} Orang
                        </div>
                    </div>

                    <!-- TABEL PERSIS SEPERTI GAMBAR (FONT APTOS DISPLAY SIZE 12) -->
                    <table class="w-full text-left border-collapse rincian-agent-table border border-slate-300">
                        <thead>
                            <tr>
                                <th class="w-8 text-center">No</th>
                                <th class="text-left">Nama Konsumen</th>
                                <th class="text-left">Paket Dipesan</th>
                                <th class="text-left">Kemasan Dipilih</th>
                                <th class="text-left">Skema &amp; Durasi</th>
                                <th class="text-center">Hari/Periode Lunas</th>
                                <th class="text-right whitespace-nowrap">Target Nominal<br>(Rp)</th>
                                <th class="text-right whitespace-nowrap">Total Disetor<br>(Rp)</th>
                                <th class="text-right whitespace-nowrap">Sisa Tagihan<br>(Rp)</th>
                                <th class="text-left">Catatan Khusus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orderRows as $row)
                                <tr>
                                    <td class="text-center font-mono">{{ $loop->iteration }}</td>
                                    <td class="font-medium">{{ $row['cust_name'] }}</td>
                                    <td>{{ $row['pkg_name'] }}</td>
                                    <td>{{ $row['packaging_name'] }}</td>
                                    <td>{{ $row['period_text'] }}</td>
                                    <td class="text-center whitespace-nowrap">{{ $row['paid_days'] }}</td>
                                    <td class="text-right font-mono whitespace-nowrap">
                                        Rp {{ number_format($row['target'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-right font-mono whitespace-nowrap">
                                        Rp {{ number_format($row['paid'], 0, ',', '.') }}
                                    </td>
                                    <td class="text-right font-mono whitespace-nowrap">
                                        Rp {{ number_format($row['remaining'], 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-pre-line text-[11px]">{{ $row['note_str'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="py-3 text-center text-slate-400 italic">
                                        Belum ada pesanan konsumen binaan terdaftar pada agen ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold border-t border-slate-300">
                            <tr>
                                <td colspan="6" class="text-right uppercase tracking-wider font-extrabold py-2 px-2.5">
                                    TOTAL BINAAN AGEN {{ strtoupper($agent->name) }}:
                                </td>
                                <td class="text-right font-mono font-extrabold text-slate-900 py-2 px-2.5 whitespace-nowrap">
                                    Rp {{ number_format($agentTotalTarget, 0, ',', '.') }}
                                </td>
                                <td class="text-right font-mono font-extrabold text-emerald-800 py-2 px-2.5 whitespace-nowrap">
                                    Rp {{ number_format($agentTotalPaid, 0, ',', '.') }}
                                </td>
                                <td class="text-right font-mono font-extrabold text-slate-900 py-2 px-2.5 whitespace-nowrap">
                                    Rp {{ number_format($agentTotalRemaining, 0, ',', '.') }}
                                </td>
                                <td class="text-center text-slate-400 py-2 px-2.5">-</td>
                            </tr>
                        </tfoot>
                    </table>

                    @if($singleAgent || $section === 'detail')
                        <div class="mt-4 p-3 bg-slate-50 border border-slate-200 rounded-xl text-[11px] flex justify-between items-end avoid-break">
                            <div>
                                <div class="text-slate-500 font-medium">Tanda Tangan Penerima / Agen Lapangan:</div>
                                <div class="h-10"></div>
                                <div class="font-extrabold text-slate-900 underline">{{ $agent->name }}</div>
                                <div class="text-[10px] text-slate-400">Agen SPL &bull; Telp: {{ $agent->phone ?: '-' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-slate-500 font-medium">Paseh, {{ date('d F Y') }}</div>
                                <div class="text-slate-500 font-medium">Pimpinan &amp; Penanggung Jawab SPL:</div>
                                <div class="h-10"></div>
                                <div class="font-extrabold text-slate-900 underline">{{ $appSetting->owner_name ?: 'Hj. Susi Susilawati, S.E.' }}</div>
                                <div class="text-[10px] text-slate-400">Owner Super Admin SPL</div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        @endif

        @if(!$singleAgent && $section !== 'detail')
        <!-- TANDA TANGAN PENGESAHAN DOKUMEN -->
        <div class="mt-8 pt-4 border-t border-slate-300 text-xs flex justify-between items-end avoid-break">
            <div>
                <div class="text-[11px] text-slate-500">
                    Catatan SPL: Laporan ini diterbitkan sebagai rekapitulasi data resmi operasional dan logistik pesanan parsel/tabungan.
                </div>
            </div>
            <div class="text-center w-64">
                <div class="text-slate-600 mb-1">Paseh, {{ date('d F Y') }}</div>
                <div class="font-bold text-slate-800 mb-16">Pengelola & Penanggung Jawab SPL,</div>
                <div class="font-black text-slate-900 underline text-sm">
                    {{ $appSetting->owner_name ?: 'Hj. Susi Susilawati, S.E.' }}
                </div>
                <div class="text-[10px] text-slate-500">Owner Super Admin SPL 2026</div>
            </div>
        </div>
        @endif

    </div>

</body>
</html>

