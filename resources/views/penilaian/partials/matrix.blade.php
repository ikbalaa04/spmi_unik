<section class="assessment-panel assessment-matrix" aria-labelledby="assessment-matrix-heading">
    <header class="assessment-panel-heading">
        <h2 id="assessment-matrix-heading">Matriks Penilaian</h2>
    </header>

    @if (session()->has('pesan'))
        <div class="assessment-matrix-message">{!! session()->get('pesan') !!}</div>
    @endif

    @if ($e->isEmpty())
        <div class="assessment-empty">
            <span class="assessment-icon" aria-hidden="true">
                <i class="{{ $publicView ? 'bi bi-list-check' : 'fas fa-tasks' }}"></i>
            </span>
            <h3>Belum ada elemen penilaian</h3>
            @unless ($publicView)
                @can('manage-prodi', $p)
                    <a class="assessment-link" href="{{ route('tambah-element', ['prodi' => $p->kode]) }}">
                        Tambah elemen <span aria-hidden="true">→</span>
                    </a>
                @endcan
            @endunless
        </div>
    @else
        <div class="assessment-table-scroll" id="assessment-matrix-content">
            <table class="table assessment-matrix-table" id="assessment-matrix">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Elemen</th>
                        @unless ($criterionView)
                            <th scope="col">Berkas</th>
                        @endunless
                        <th scope="col">Nilai</th>
                        <th scope="col">Bobot</th>
                        <th scope="col">Nilai Berbobot</th>
                        <th scope="col">Terakreditasi</th>
                        <th scope="col">Unggul</th>
                        <th scope="col">Baik Sekali</th>
                        @if ($criterionView)
                            <th scope="col">Kondisi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($e as $element)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="assessment-element-name">{{ optional($element->l1)->name ?? 'Elemen penilaian' }}</div>
                                @foreach ([$element->l2, $element->l3, $element->l4] as $level)
                                    @if (optional($level)->name)
                                        <div class="assessment-element-level">{{ $level->name }}</div>
                                    @endif
                                @endforeach
                                @if (!$criterionView && optional($element->indikator)->dec)
                                    <div class="assessment-indicator">{!! $element->indikator->dec !!}</div>
                                @endif
                            </td>
                            @unless ($criterionView)
                                <td data-order="{{ $element->count_berkas ?? 0 }}">
                                    {{ $element->count_berkas ? $element->count_berkas . ' berkas' : 'Belum ada' }}
                                </td>
                            @endunless
                            @foreach (['score_berkas', 'bobot', 'score_hitung'] as $field)
                                <td class="assessment-number" data-order="{{ $element->{$field} }}">
                                    {{ $element->{$field} === null ? '—' : number_format((float) $element->{$field}, 2, ',', '.') }}
                                </td>
                            @endforeach
                            @foreach (['akreditasi', 'unggul', 'baik'] as $type)
                                @php($minimum = $element->{'min_' . $type})
                                <td>
                                    @if ($minimum > 0)
                                        @php($met = $element->{'status_' . $type} === 'Y')
                                        <span class="assessment-status {{ $met ? 'is-met' : 'is-pending' }}">
                                            {{ $met ? 'Terpenuhi' : 'Belum terpenuhi' }}
                                        </span>
                                        <small class="assessment-minimum">Min. {{ number_format($minimum, 2, ',', '.') }}</small>
                                    @else
                                        <span class="assessment-muted" aria-label="Syarat belum ditetapkan">—</span>
                                    @endif
                                </td>
                            @endforeach
                            @if ($criterionView)
                                <td>
                                    @if ($avg === null)
                                        <span class="assessment-muted" aria-label="Nilai minimum belum tersedia">—</span>
                                    @elseif ($element->score_hitung >= $avg)
                                        <span class="assessment-status is-met">Nilai minimum tercapai</span>
                                    @else
                                        <span class="assessment-status is-pending">Perlu peningkatan</span>
                                        <details class="assessment-element-details">
                                            <summary>Cek ketentuan</summary>
                                            @if (optional($element->indikator)->dec)
                                                <div class="assessment-indicator">{!! $element->indikator->dec !!}</div>
                                            @endif
                                            @can('manage-prodi', $p)
                                                <a class="assessment-link" href="{{ url('element/unggah-berkas/' . $element->id) }}">Unggah berkas</a>
                                            @endcan
                                        </details>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
