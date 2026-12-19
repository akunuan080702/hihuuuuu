@extends('layouts.app', [
    'activePage'  => 'anggaran',
    'breadcrumb'  => 'Pagu & Penyerapan',
    'heading'     => 'PAGU & PENYERAPAN ANGGARAN',
    'subtitle'    => 'Tren Pagu dan Realisasi Multi-Tahun serta Kurva Penyerapan Anggaran Bulanan',
    'showFilters' => true,
])

@section('content')
@php $defTahun = (int) (\App\Models\SatuanKerja::orderBy('id')->value('tahun_aktif') ?? now()->year); @endphp
<!-- Charts Row -->
<section class="row g-3 mb-3">
    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading">Pagu dan Realisasi Anggaran</div>
                <div id="paguSubtitle" class="chart-subheading">Tahun Anggaran {{ $defTahun - 4 }} s.d. {{ $defTahun }}</div>
                <div id="chartPaguRealisasi" class="chart-box"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading">Penyerapan Anggaran</div>
                <div id="penyerapanSubtitle" class="chart-subheading">Tahun Anggaran: {{ $defTahun }}</div>
                <div id="chartPenyerapan" class="chart-box"></div>
            </div>
        </div>
    </div>
</section>

<!-- Detail Tables Row -->
<section class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Tabel Historis Pagu &amp; Realisasi (Miliar)</div>
                <div class="table-responsive">
                    <table id="tablePaguDetail" class="table table-bordered table-smart">
                        <thead>
                            <tr>
                                <th class="text-center">Tahun</th>
                                <th class="text-end">Pagu (Miliar)</th>
                                <th class="text-end">Realisasi (Miliar)</th>
                                <th class="text-end">% Serap</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Tabel Penyerapan Bulanan (Miliar)</div>
                <div class="table-responsive">
                    <table id="tablePenyerapanDetail" class="table table-bordered table-smart">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Bulan</th>
                                <th class="text-end">Rencana Awal</th>
                                <th class="text-end">Realisasi</th>
                                <th class="text-end">Rencana Revisi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush
