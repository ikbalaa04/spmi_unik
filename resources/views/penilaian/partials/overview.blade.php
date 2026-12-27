@php
    $requirements = [
        ['label' => 'Terakreditasi', 'met' => $terakreditas->count(), 'minimum' => 3],
        ['label' => 'Peringkat Unggul', 'met' => $unggul->count(), 'minimum' => 4],
        ['label' => 'Peringkat Baik Sekali', 'met' => $baik->count(), 'minimum' => 4],
    ];
    $hasTargets = $chart->whereNotNull('target')->isNotEmpty();
    $canOpenCriterion = !$publicView || (auth()->check() && auth()->user()->can('view-prodi', $p));
@endphp

<dl class="assessment-metrics" aria-label="Ringkasan penilaian">
    <div class="assessment-metric assessment-metric-primary">
        <dt>
            <span class="assessment-icon" aria-hidden="true">
                <i class="{{ $publicView ? 'bi bi-bar-chart-line' : 'fas fa-chart-line' }}"></i>
            </span>
            Nilai Asesmen Kecukupan
        </dt>
        <dd>{{ number_format((float) $score_hitung, 2, ',', '.') }}</dd>
    </div>
    <div class="assessment-metric">
        <dt>
            <span class="assessment-icon" aria-hidden="true">
                <i class="{{ $publicView ? 'bi bi-list-check' : 'fas fa-tasks' }}"></i>
            </span>
            Elemen Penilaian
        </dt>
        <dd>{{ number_format($count_element, 0, ',', '.') }}</dd>
    </div>
    <div class="assessment-metric">
        <dt>
            <span class="assessment-icon" aria-hidden="true">
                <i class="{{ $publicView ? 'bi bi-file-earmark-text' : 'fas fa-file-alt' }}"></i>
            </span>
            Berkas Pendukung
        </dt>
        <dd>{{ number_format($count_berkas, 0, ',', '.') }}</dd>
    </div>
</dl>

<div class="assessment-overview">
    <section class="assessment-panel" aria-labelledby="assessment-chart-heading">
        <header class="assessment-panel-heading">
            <h2 id="assessment-chart-heading">Diagram Pencapaian</h2>
            @if ($hasTargets)
                <div class="assessment-legend">
                    <span><i class="assessment-legend-target" aria-hidden="true"></i> Target</span>
                    <span><i aria-hidden="true"></i> Nilai tercapai</span>
                </div>
            @endif
        </header>

        @if ($hasTargets)
            <div class="assessment-chart">
                <canvas id="radarChart" role="img" aria-label="Perbandingan nilai tercapai dan target per kriteria">
                    Perbandingan nilai dan target tersedia pada rincian per kriteria.
                </canvas>
            </div>
        @else
            <div class="assessment-empty">
                <span class="assessment-icon" aria-hidden="true">
                    <i class="{{ $publicView ? 'bi bi-bullseye' : 'fas fa-bullseye' }}"></i>
                </span>
                <h3>Belum ada target pencapaian</h3>
                <p>Diagram akan tampil setelah target program studi diisi.</p>
                @unless ($publicView)
                    @can('manage-prodi', $p)
                        <a class="assessment-link" href="{{ url('target/' . $p->kode) }}">Atur target pencapaian <span aria-hidden="true">→</span></a>
                    @endcan
                @endunless
            </div>
        @endif

        @if ($chart->isNotEmpty())
            <details class="assessment-criterion-list">
                <summary>Rincian per kriteria</summary>
                <div class="assessment-table-scroll">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Kriteria</th>
                                <th scope="col">Target</th>
                                <th scope="col">Tercapai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($chart as $point)
                                <tr>
                                    <td>
                                        @if ($canOpenCriterion && $point['label'])
                                            <a class="assessment-link"
                                                href="{{ route('prodi.butir', [$p->kode, $point['label']]) }}"
                                                data-chart-index="{{ $loop->index }}">{{ $point['label'] }}</a>
                                        @else
                                            {{ $point['label'] ?: 'Kriteria tanpa nama' }}
                                        @endif
                                    </td>
                                    <td>{{ $point['target'] === null ? '—' : number_format($point['target'], 2, ',', '.') }}</td>
                                    <td>{{ number_format($point['score'], 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        @endif
    </section>

    <section class="assessment-panel assessment-requirements" aria-labelledby="assessment-requirements-heading">
        <header class="assessment-panel-heading">
            <h2 id="assessment-requirements-heading">Syarat Akreditasi</h2>
        </header>
        <ul>
            @foreach ($requirements as $requirement)
                @php($met = $requirement['met'] >= $requirement['minimum'])
                <li>
                    <div class="assessment-requirement-heading">
                        <h3 id="assessment-requirement-{{ $loop->index }}">{{ $requirement['label'] }}</h3>
                        <span class="assessment-status {{ $met ? 'is-met' : 'is-pending' }}">
                            {{ $met ? 'Terpenuhi' : 'Belum terpenuhi' }}
                        </span>
                    </div>
                    <progress value="{{ min($requirement['met'], $requirement['minimum']) }}"
                        max="{{ $requirement['minimum'] }}" aria-labelledby="assessment-requirement-{{ $loop->index }}">
                    </progress>
                    <small>{{ $requirement['met'] }} dari {{ $requirement['minimum'] }} elemen minimum</small>
                </li>
            @endforeach
        </ul>
    </section>
</div>
