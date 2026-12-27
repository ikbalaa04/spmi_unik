@extends('template.BaseView')
@section('content')
    <div class="row">
        <div class="col">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Target Butir Penilaian - {{ $prodi->name }}</h6>
                </div>
                <div class="card-body">
                    @if (session()->has('pesan'))
                        <div class="alert alert-info">{{ session()->get('pesan') }}</div>
                    @endif
                    @error('value')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    @can('manage-prodi', $prodi)
                        <form action="{{ route('target.create', $prodi->kode) }}" method="POST" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Buat Target yang Belum Ada</button>
                        </form>
                    @endcan
                    @if ($target->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Value</th>
                                        <th width="50px">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Name</th>
                                        <th>Value</th>
                                        <th width="50px">Aksi</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @foreach ($target as $i)
                                        <tr>
                                            <td>{{ optional($i->l1)->name ?? 'Kriteria tidak tersedia' }}</td>
                                            <td>{{ $i->value }}</td>
                                            <td width="150px">
                                                @can('manage-prodi', $prodi)
                                                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal"
                                                    data-target="#modelEdit{{ $i->id }}">
                                                    Edit
                                                </button>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-primary" role="alert">
                            <strong>Data Tidak Ditemukan</strong><br>
                            Program Studi {{ $prodi->name }} belum memiliki data target pencapaian.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>



    @foreach ($target as $i)
        @can('manage-prodi', $prodi)
        <div class="modal fade" id="modelEdit{{ $i->id }}" tabindex="-1"
            role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="/target/update/{{ $i->id }}" method="POST">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Target</h5>
                            <button type="button" class="close"
                                data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="">Butir Target Penilaian</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ optional($i->l1)->name ?? 'Kriteria tidak tersedia' }}" disabled>
                            </div>

                            <div class="form-group">
                                <label for="">Nilai</label>
                                <input type="text" name="value" class="form-control"
                                    value="{{ $i->value }}" required>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @endcan
    @endforeach
@endsection
