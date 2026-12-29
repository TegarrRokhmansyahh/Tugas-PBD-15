<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Data Mahasiswa</h3>
        <button class="btn btn-primary" id="btnTambah">+ Tambah Data</button>
    </div>

    <div id="notifikasi"></div>

    <div class="card">
        <div class="card-body table-responsive">
            <table id="tabel" class="table table-striped w-100">
                <thead>
                    <tr><th>No</th><th>NPM</th><th>Nama</th><th>Kelas</th><th>Prodi</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Create & Update -->
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="formData">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModal"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="errorForm"></div>
                <input type="hidden" name="id" id="id">
                <div class="mb-3">
                    <label class="form-label" for="npm">NPM</label>
                    <input class="form-control" name="npm" id="npm" maxlength="20" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama</label>
                    <input class="form-control" name="nama" id="nama" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="kelas">Kelas</label>
                    <input class="form-control" name="kelas" id="kelas" maxlength="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="prodi">Prodi</label>
                    <input class="form-control" name="prodi" id="prodi" maxlength="50" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">Yakin ingin menghapus data <strong id="namaHapus"></strong>?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger" id="btnHapus">Hapus</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function () {
    const BASE = '<?= site_url('mahasiswa') ?>/';
    const modalForm = new bootstrap.Modal('#modalForm');
    const modalHapus = new bootstrap.Modal('#modalHapus');
    const teks = $.fn.dataTable.render.text(); // mencegah XSS
    let idHapus = null;

    // READ (client side)
    const tabel = $('#tabel').DataTable({
        ajax: BASE + 'data',
        order: [], // pakai urutan dari server (data terbaru di atas)
        drawCallback: function () {
            // Nomor urut tetap rapi saat diurutkan, dicari, atau pindah halaman
            const api = this.api();
            const awal = api.page.info().start;
            api.column(0, { page: 'current' }).nodes().each((sel, i) => sel.textContent = awal + i + 1);
        },
        columns: [
            { data: null, defaultContent: '', orderable: false, searchable: false },
            { data: 'npm', render: teks },
            { data: 'nama', render: teks },
            { data: 'kelas', render: teks },
            { data: 'prodi', render: teks },
            {
                data: null, orderable: false, searchable: false,
                defaultContent:
                    '<button class="btn btn-sm btn-warning btn-edit">Edit</button> ' +
                    '<button class="btn btn-sm btn-danger btn-delete">Hapus</button>'
            }
        ]
    });

    function notif(pesan, jenis) {
        $('#notifikasi').html($('<div>').addClass('alert alert-' + jenis).text(pesan));
        setTimeout(() => $('#notifikasi').empty(), 3000);
    }

    function pesanError(xhr) {
        return xhr.responseJSON?.pesan || 'Gagal terhubung ke server';
    }

    // Muat ulang isi tabel saja, halaman tidak di-refresh
    function muatUlang() {
        tabel.ajax.reload(null, false);
    }

    // Buka modal CREATE
    $('#btnTambah').on('click', function () {
        $('#formData')[0].reset();
        $('#id').val('');
        $('#errorForm').addClass('d-none');
        $('#judulModal').text('Tambah Data');
        modalForm.show();
    });

    // Buka modal UPDATE
    $('#tabel').on('click', '.btn-edit', function () {
        const data = tabel.row($(this).closest('tr')).data();
        $('#errorForm').addClass('d-none');
        $('#judulModal').text('Edit Data');
        ['id', 'npm', 'nama', 'kelas', 'prodi'].forEach(k => $('#' + k).val(data[k]));
        modalForm.show();
    });

    // Simpan CREATE / UPDATE
    $('#formData').on('submit', function (e) {
        e.preventDefault(); // cegah refresh halaman
        const aksi = $('#id').val() ? 'update' : 'simpan';
        $.post(BASE + aksi, $(this).serialize())
            .done(res => {
                modalForm.hide();
                muatUlang();
                notif(res.pesan, 'success');
            })
            .fail(xhr => $('#errorForm').text(pesanError(xhr)).removeClass('d-none'));
    });

    // Buka modal DELETE
    $('#tabel').on('click', '.btn-delete', function () {
        const data = tabel.row($(this).closest('tr')).data();
        idHapus = data.id;
        $('#namaHapus').text(data.nama);
        modalHapus.show();
    });

    // Konfirmasi DELETE
    $('#btnHapus').on('click', function () {
        $.post(BASE + 'hapus', { id: idHapus })
            .done(res => {
                muatUlang();
                notif(res.pesan, 'success');
            })
            .fail(xhr => notif(pesanError(xhr), 'danger'))
            .always(() => modalHapus.hide());
    });
});
</script>
</body>
</html>
