<div class="admin-form-card" id="akreditasi-institusi">
    <div class="admin-form-card-header">
        <div class="admin-form-header-icon"><i class="fas fa-university" aria-hidden="true"></i></div>
        <h2 class="mb-0">{{ $institution ? 'Edit' : 'Tambah' }} Akreditasi Institusi</h2>
    </div>

    <form action="{{ route($institution ? 'akreditasi.institution.update' : 'akreditasi.institution.store') }}"
        method="POST" class="admin-form-body pt-4">
        @csrf
        @if ($institution)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group col-lg-6">
                <label for="nama_institusi">Nama Institusi</label>
                <input type="text" class="form-control" id="nama_institusi" name="nama_institusi" maxlength="150"
                    value="{{ old('nama_institusi', optional($institution)->nama_institusi ?? $siteSettings['campus_name']) }}" required>
            </div>
            <div class="form-group col-lg-6">
                <label for="institusi_peringkat">Peringkat Akreditasi</label>
                <input type="text" class="form-control" id="institusi_peringkat" name="peringkat" maxlength="100"
                    value="{{ old('nama_institusi') !== null ? old('peringkat') : optional($institution)->peringkat }}" required>
            </div>
            <div class="form-group col-lg-6">
                <label for="institusi_sk">Nomor SK</label>
                <input type="text" class="form-control" id="institusi_sk" name="nomor_sk" maxlength="255"
                    value="{{ old('nama_institusi') !== null ? old('nomor_sk') : optional($institution)->nomor_sk }}" required>
            </div>
            <div class="form-group col-lg-6">
                <label for="institusi_tanggal">Tanggal Akreditasi</label>
                <input type="date" class="form-control" id="institusi_tanggal" name="tanggal_akreditasi"
                    value="{{ old('nama_institusi') !== null ? old('tanggal_akreditasi') : optional(optional($institution)->tanggal_akreditasi)->format('Y-m-d') }}" required>
            </div>
            <div class="form-group col-12">
                <label for="institusi_sertifikat">Link Download Sertifikat</label>
                <input type="url" class="form-control" id="institusi_sertifikat" name="sertifikat_url" maxlength="2000"
                    value="{{ old('nama_institusi') !== null ? old('sertifikat_url') : optional($institution)->sertifikat_url }}">
            </div>
        </div>

        <div class="admin-form-actions pt-2">
            <button type="submit" class="btn admin-btn-primary">Simpan Akreditasi Institusi</button>
        </div>
    </form>
</div>
