@extends('template.HomeView', ['title' => 'Diagram ' . $p->name])

@include('penilaian.partials.styles')

@section('content')
    <main id="main" class="assessment-public">
        <div class="container assessment-page">
            <nav class="assessment-breadcrumb" aria-label="Lokasi halaman">
                <a href="{{ route('diagram') }}">Diagram Pencapaian</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $p->kode }}</span>
            </nav>

            @include('penilaian.partials.heading', ['publicView' => true])
            @include('penilaian.partials.overview', ['publicView' => true])
            @include('penilaian.partials.matrix', ['publicView' => true, 'criterionView' => false])
        </div>
    </main>
@endsection

@section('script')
    @include('penilaian.partials.matrix-script')
    @include('penilaian.partials.chart-script')
@endsection
