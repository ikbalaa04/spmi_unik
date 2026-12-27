<header class="assessment-heading">
    <div>
        <h1>{{ $p->name }}</h1>
        <p>{{ $p->kode }}</p>
    </div>
    @unless ($publicView)
        <div class="assessment-actions">
            <a href="{{ route('element.show', $p->kode) }}" class="assessment-button">
                <i class="fas fa-folder-open" aria-hidden="true"></i> Elemen &amp; Berkas
            </a>
            <a href="{{ url('target/' . $p->kode) }}" class="assessment-button assessment-button-primary">
                <i class="fas fa-bullseye" aria-hidden="true"></i>
                @can('manage-prodi', $p)
                    Kelola Target
                @else
                    Lihat Target
                @endcan
            </a>
        </div>
    @endunless
</header>
