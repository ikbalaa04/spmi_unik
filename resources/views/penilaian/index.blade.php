@extends('template.BaseView', ['title' => 'Penilaian ' . $p->name])

@include('penilaian.partials.styles')

@section('content')
    <div class="assessment-page">
        <nav class="assessment-breadcrumb" aria-label="Lokasi halaman">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Penilaian &amp; Diagram</span>
        </nav>

        @include('penilaian.partials.heading', ['publicView' => false])
        @include('penilaian.partials.overview', ['publicView' => false])
        @include('penilaian.partials.matrix', ['publicView' => false, 'criterionView' => false])
    </div>
@endsection

@section('script')
    @include('penilaian.partials.matrix-script')
    @include('penilaian.partials.chart-script')
@endsection
