@extends('template.HomeView',['title'=>"Diagram $p->name "])
@section('content')


    <main id="main">


        <!-- ======= About Us Section ======= -->
        <section>
            <div class="container">

                <div class="section-title">
                    <h2>Diagram {{ $p->name }}</h2>
                    <p>Berikut ini adalah diagram pencapaian nilai asessmen prodi <b>{{ $p->name }}</b>
                    </p>
                </div>

                <div class="row">
                    <div class="col">
                        <div class=py-4>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Status Keberhasil</h4>
                                    <div class="card">
                                        <div class="card-body ">
                                            <p class="card-text">Nilai Asesmen Kecukupan : <b>{{ $score_hitung }}</b>
                                            </p>
                                            <p class="card-text">Syarat Perlu Terakreditasi : <b>
                                                    @if ($terakreditas->count() >= 3)
                                                        <b>TERPENUHI</b>
                                                    @else
                                                        <b>TIDAK TERPENUHI</b>
                                                    @endif
                                                </b></p>
                                            <p class="card-text">Syarat Perlu Peringkat Unggul : <b>
                                                    @if ($unggul->count() >= 4)
                                                        <b>TERPENUHI</b>
                                                    @else
                                                        <b>TIDAK TERPENUHI</b>
                                                    @endif
                                                </b></p>
                                            <p class="card-text">Syarat Perlu Peringkat Baik Sekali : <b>
                                                    @if ($baik->count() >= 4)
                                                        <b>TERPENUHI</b>
                                                    @else
                                                        <b>TIDAK TERPENUHI</b>
                                                    @endif
                                                </b>
                                            </p>
                                            <hr>
                                            <p class="card-text">Element Pertimbangan : <b>{{ $count_element }}</b>
                                                Element
                                            </p>
                                            <p class="card-text">Ketersediaan Berkas : <b>{{ $count_berkas }}</b>
                                                Berkas</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Diagram Pencapaian</h4>
                                    @if ($chart->whereNotNull('target')->isEmpty())
                                        <div class="alert alert-primary" role="alert">
                                            Program Studi {{ $p->name }} belum memiliki target pencapaian, silahkan
                                            buat target
                                            pencapaian untuk menampilkan diagram
                                        </div>
                                    @else
                                        <canvas id="radarChart" width="300" height="300"></canvas>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Matrik Penilain {{ $p->name }}</h6>
                                </div>
                                <div class="card-body">
                                    @if (session()->has('pesan'))
                                        {!! session()->get('pesan') !!}
                                    @endif
                                    {{-- @foreach ($alert as $i)
                                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            Tinggkatkan Kualitas pada <b>{{ optional($i->l1)->name }}</b> {!! optional($i->indikator)->dec !!} <a
                                                href="{{ url('element/unggah-berkas/' . $i->id) }}" target="_blank">Klik disini
                                                !!!</a>
                                        </div>
                                    @endforeach --}}
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Element</th>
                                                    <th width="70px">Item</th>
                                                    <th width="70px">Score</th>
                                                    <th width="70px">Bobot</th>
                                                    <th width="70px">Score x Bobot</th>
                                                    <th>Syarat Perlu Akreditasi</th>
                                                    <th>Syarat Peringkat Unggul</th>
                                                    <th>Syarat Peringkat Baik</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Element</th>
                                                    <th width="70px">Item</th>
                                                    <th width="70px">Score</th>
                                                    <th width="70px">Bobot</th>
                                                    <th width="70px">Score x Bobot</th>
                                                    <th>Syarat Perlu Akreditasi</th>
                                                    <th>Syarat Peringkat Unggul</th>
                                                    <th>Syarat Peringkat Baik</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                <?php $no = 1; ?>
                                                @foreach ($e as $i)
                                                    <tr>
                                                        <td>{{ $no }}</td>
                                                        @if (($i->l2_id == 0) & ($i->l3_id == 0) & ($i->l4_id == 0))
                                                            <td>
                                                                <b>{{ optional($i->l1)->name }}</b><br>
                                                                {!! optional($i->indikator)->dec !!}
                                                            </td>
                                                        @elseif($i->l3_id == 0 & $i->l4_id == 0)
                                                            <td>
                                                                <b>{{ optional($i->l1)->name }}</b><br>
                                                                {{ optional($i->l2)->name }}<br>
                                                                {!! optional($i->indikator)->dec !!}
                                                            </td>
                                                        @elseif($i->l4_id == 0)
                                                            <td>
                                                                <b>{{ optional($i->l1)->name }}</b><br>
                                                                {{ optional($i->l2)->name }}<br>
                                                                {{ optional($i->l3)->name }}<br>
                                                                {!! optional($i->indikator)->dec !!}
                                                            </td>
                                                        @else()
                                                            <td>
                                                                <b>{{ optional($i->l1)->name }}</b><br>
                                                                {{ optional($i->l2)->name }}<br>
                                                                {{ optional($i->l3)->name }}<br>
                                                                {{ optional($i->l4)->name }}<br>
                                                                {!! optional($i->indikator)->dec !!}
                                                            </td>
                                                        @endif
                                                        <td>
                                                            @if ($i->count_berkas < 1)
                                                                {{ 'Tidak Ada Berkas' }}
                                                            @else
                                                                {{ $i->count_berkas . ' Berkas' }}
                                                            @endif
                                                        </td>
                                                        <td>{{ $i->score_berkas }}</td>
                                                        <td>{{ $i->bobot }}</td>

                                                        @if ($i->score_hitung > 10)
                                                            <td>{{ $i->score_hitung }}</td>
                                                        @elseif($i->score_hitung > 1)
                                                            <td>{{ ltrim($i->score_hitung, 0) }}</td>
                                                        @else
                                                            <td> {{ $i->score_hitung }}</td>
                                                        @endif

                                                        @if ($i->min_akreditasi > 0)
                                                            @if ($i->status_akreditasi == 'Y')
                                                                <td>
                                                                    MIN = <b>{{ $i->min_akreditasi }}</b>
                                                                    <hr>
                                                                    <span class="badge badge-success">Terpenuhi</span>
                                                                </td>
                                                            @else
                                                                <td>
                                                                    MIN = <b>{{ $i->min_akreditasi }}</b>
                                                                    <hr>
                                                                    <span class="badge badge-danger">Tidak Terpenuhi</span>
                                                                </td>
                                                            @endif
                                                        @else
                                                            <td></td>
                                                        @endif

                                                        @if ($i->min_unggul > 0)
                                                            @if ($i->status_unggul == 'Y')
                                                                <td>
                                                                    MIN = <b>{{ $i->min_unggul }}</b>
                                                                    <hr>
                                                                    <span class="badge badge-success">Terpenuhi</span>
                                                                </td>
                                                            @else
                                                                <td>
                                                                    MIN = <b>{{ $i->min_unggul }}</b>
                                                                    <hr>
                                                                    <span class="badge badge-danger">Tidak Terpenuhi</span>
                                                                </td>
                                                            @endif
                                                        @else
                                                            <td></td>
                                                        @endif

                                                        @if ($i->min_baik > 0)
                                                            @if ($i->status_baik == 'Y')
                                                                <td>
                                                                    MIN = <b>{{ $i->min_baik }}</b>
                                                                    <hr>
                                                                    <span class="badge badge-success">Terpenuhi</span>
                                                                </td>
                                                            @else
                                                                <td>
                                                                    MIN = <b>{{ $i->min_baik }}</b>
                                                                    <hr>
                                                                    <span class="badge badge-danger">Tidak Terpenuhi</span>
                                                                </td>
                                                            @endif
                                                        @else
                                                            <td></td>
                                                        @endif
                                                    </tr>
                                                    <?php $no++; ?>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- End About Us Section -->


    </main>
    <!-- End #main -->
@endsection
@if ($chart->whereNotNull('target')->isEmpty())
    <script>
        console.log("Data Tidak Ditemukan !")
    </script>
@else
    @section('script')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
        <script>
            const options = {
                type: 'radar',
                data: {
                    labels: @json($chart->pluck('label')),
                    datasets: [{
                            label: "Target Program Studi",
                            backgroundColor: "rgba(200,0,0,0.2)",
                            data: @json($chart->pluck('target'))
                        },
                        {
                            label: "Nilai Tercapai",
                            backgroundColor: "rgba(0,0,200,0.2)",
                            data: @json($chart->pluck('score'))
                        }
                    ]
                },
                options: {
                    onClick: (evt, activeEls, chart) => {
                        const {
                            x,
                            y
                        } = evt;
                        let index = -1;

                        for (let i = 0; i < chart.scales.r._pointLabelItems.length; i++) {
                            const {
                                bottom,
                                top,
                                left,
                                right
                            } = chart.scales.r._pointLabelItems[i];

                            if (x >= left && x <= right && y >= top && y <= bottom) {
                                index = i;
                                break;
                            }
                        }

                        if (index === -1) {
                            return;
                        }

                        const clickedLabel = chart.scales.r._pointLabels[index];

                        window.open("login");

                    }
                }
            }

            const ctx = document.getElementById('radarChart').getContext('2d');
            new Chart(ctx, options);
        </script>

    @endsection
@endif
