@extends('template.BaseView', ['title' => $label . ' · ' . $p->name])

@include('penilaian.partials.styles')

@section('content')
    <div class="assessment-page">
        <nav class="assessment-breadcrumb" aria-label="Lokasi halaman">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('prodi.show', $p->kode) }}">{{ $p->name }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Rincian butir</span>
        </nav>

        <header class="assessment-heading">
            <div>
                <h1>{{ $label }}</h1>
                <p>{{ $p->name }} <span aria-hidden="true">·</span> {{ $p->kode }}</p>
            </div>
        </header>

        <dl class="assessment-metrics" aria-label="Ringkasan butir penilaian">
            <div class="assessment-metric assessment-metric-primary">
                <dt>Target pencapaian</dt>
                <dd>
                    {{ $target === null ? '—' : number_format($target, 2, ',', '.') }}
                    @if ($target === null)
                        <small class="assessment-metric-note">Target pencapaian belum ditetapkan</small>
                    @endif
                </dd>
            </div>
            <div class="assessment-metric">
                <dt>Nilai minimum rata-rata per elemen</dt>
                <dd>{{ $avg === null ? '—' : number_format($avg, 2, ',', '.') }}</dd>
            </div>
            <div class="assessment-metric">
                <dt>Elemen penilaian</dt>
                <dd>{{ number_format($e->count(), 0, ',', '.') }}</dd>
            </div>
        </dl>

        @include('penilaian.partials.matrix', ['publicView' => false, 'criterionView' => true])
    </div>
@endsection

@section('script')
    @include('penilaian.partials.matrix-script')
@endsection
