@if ($e->isNotEmpty())
    <script>
        $(function () {
            const table = $('#assessment-matrix');
            const content = $('#assessment-matrix-content');

            if (!$.fn.DataTable || !table.length) {
                return;
            }

            content.removeClass('assessment-table-scroll');
            table.DataTable({
                autoWidth: false,
                initComplete: function () {
                    content.find('.assessment-table-scroll').attr({
                        tabindex: 0,
                        role: 'region',
                        'aria-label': 'Tabel matriks penilaian'
                    });
                },
                dom: '<"assessment-table-tools"lf><"assessment-table-scroll"t><"assessment-table-footer"ip>',
                language: {
                    search: 'Cari elemen:',
                    searchPlaceholder: 'Nama atau kata kunci',
                    lengthMenu: 'Tampilkan _MENU_ baris',
                    info: '_START_–_END_ dari _TOTAL_ elemen',
                    infoEmpty: 'Tidak ada elemen',
                    infoFiltered: '(dari _MAX_ elemen)',
                    zeroRecords: 'Tidak ada elemen yang cocok',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });
        });
    </script>
@endif
