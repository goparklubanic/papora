@extends('layouts.wd-app')

@section('content')
    <div class="container-fluid py-2">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h4 class="mb-0">Manajemen Deskripsi</h4>
                <small class="text-muted">CRUD tabel <code>ccd_descs</code></small>
            </div>
            <button type="button" class="btn btn-primary" id="btnTambahDesc">
                <i class="bi bi-plus-lg"></i> Tambah Deskripsi
            </button>
        </div>

        <div id="descAlert"></div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="text" id="descSearch" class="form-control"
                            placeholder="Cari master ID atau deskripsi...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle" id="descTable">
                        <thead class="table-light">
                            <tr>
                                <th width="150">Master ID</th>
                                <th width="170">Kode</th>
                                <th>Deskripsi 1</th>
                                <th>Deskripsi 2</th>
                                <th width="70">Tahun</th>
                                <th width="110" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($descs as $desc)
                                <tr data-search="{{ strtolower($desc->master_id . ' ' . $desc->deskripsi_1 . ' ' . $desc->deskripsi_2) }}">
                                    <td><code>{{ $desc->master_id }}</code></td>
                                    <td class="fsz-6">
                                        {{ $desc->tj_id }}-{{ $desc->ss_id }}-{{ $desc->pg_id }}-{{ $desc->kg_id }}-{{ $desc->sk_id }}
                                    </td>
                                    <td>{{ $desc->deskripsi_1 }}</td>
                                    <td>{{ $desc->deskripsi_2 }}</td>
                                    <td>{{ $desc->tahun }}</td>
                                    <td class="text-end text-nowrap">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-warning btn-edit-desc"
                                            title="Edit" aria-label="Edit"
                                            data-master_id="{{ $desc->master_id }}"
                                            data-tahun="{{ $desc->tahun }}"
                                            data-tj_id="{{ $desc->tj_id }}"
                                            data-ss_id="{{ $desc->ss_id }}"
                                            data-pg_id="{{ $desc->pg_id }}"
                                            data-kg_id="{{ $desc->kg_id }}"
                                            data-sk_id="{{ $desc->sk_id }}"
                                            data-deskripsi_1="{{ $desc->deskripsi_1 }}"
                                            data-deskripsi_2="{{ $desc->deskripsi_2 }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-delete-desc"
                                            title="Hapus" aria-label="Hapus"
                                            data-id="{{ $desc->master_id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada data deskripsi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Form Deskripsi --}}
    <div class="modal fade" id="descModal" tabindex="-1" aria-labelledby="descModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <form id="descForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="descModalTitle">Tambah Deskripsi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="descFormErrors"></div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="desc_master_id" class="form-label">Master ID <span class="text-danger">*</span></label>
                                <input type="text" id="desc_master_id" class="form-control"
                                    placeholder="00-00-00-00-00" maxlength="14" required>
                                <small class="text-muted">Format: TJ-SS-PG-KG-SK (2 digit per segmen).</small>
                            </div>
                            <div class="col-md-3">
                                <label for="desc_tahun" class="form-label">Tahun</label>
                                <input type="number" id="desc_tahun" class="form-control"
                                    min="2000" max="2100" value="{{ date('Y') }}">
                            </div>
                            <div class="col-md-4">
                                <label for="desc_tj_id" class="form-label">TJ</label>
                                <input type="text" id="desc_tj_id" class="form-control" maxlength="2">
                            </div>
                            <div class="col-md-3">
                                <label for="desc_ss_id" class="form-label">SS</label>
                                <input type="text" id="desc_ss_id" class="form-control" maxlength="2">
                            </div>
                            <div class="col-md-3">
                                <label for="desc_pg_id" class="form-label">PG</label>
                                <input type="text" id="desc_pg_id" class="form-control" maxlength="2">
                            </div>
                            <div class="col-md-3">
                                <label for="desc_kg_id" class="form-label">KG</label>
                                <input type="text" id="desc_kg_id" class="form-control" maxlength="2">
                            </div>
                            <div class="col-md-3">
                                <label for="desc_sk_id" class="form-label">SK</label>
                                <input type="text" id="desc_sk_id" class="form-control" maxlength="2">
                            </div>
                            <div class="col-12">
                                <label for="desc_deskripsi_1" class="form-label">Deskripsi 1 <span class="text-danger">*</span></label>
                                <textarea id="desc_deskripsi_1" rows="3" class="form-control" required></textarea>
                            </div>
                            <div class="col-12">
                                <label for="desc_deskripsi_2" class="form-label">Deskripsi 2</label>
                                <textarea id="desc_deskripsi_2" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="descSubmitBtn">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scriptes')
    <script>
        $(function () {
            const storeUrl = "{{ route('walidata.desc.store') }}";
            const saveBase = "{{ url('admin/desc/save') }}";
            const destroyBase = "{{ url('admin/desc/destroy') }}";
            const csrf = $('meta[name="csrf-token"]').attr('content');

            const descModalEl = document.getElementById('descModal');
            const descModal = new bootstrap.Modal(descModalEl);
            let editingId = null;

            function showAlert(type, html) {
                $('#descAlert').html(
                    '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
                    html +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>'
                );
            }

            function showErrors(xhr, target) {
                const res = xhr.responseJSON || {};
                let html = '<div class="alert alert-danger mb-3">';
                html += '<div>' + $('<div>').text(res.message || 'Terjadi kesalahan.').html() + '</div>';

                if (res.errors) {
                    html += '<ul class="mb-0 ps-3">';
                    Object.values(res.errors).flat().forEach(function (msg) {
                        html += '<li>' + $('<div>').text(msg).html() + '</li>';
                    });
                    html += '</ul>';
                }
                html += '</div>';

                if (target) {
                    $(target).html(html);
                } else {
                    showAlert('danger', html);
                }
            }

            function syncSegmentsFromMasterId() {
                const parts = $('#desc_master_id').val().split('-');
                if (parts.length === 5) {
                    $('#desc_tj_id').val(parts[0]);
                    $('#desc_ss_id').val(parts[1]);
                    $('#desc_pg_id').val(parts[2]);
                    $('#desc_kg_id').val(parts[3]);
                    $('#desc_sk_id').val(parts[4]);
                }
            }

            function resetForm() {
                editingId = null;
                $('#descForm')[0].reset();
                $('#descFormErrors').empty();
                $('#desc_tahun').val(new Date().getFullYear());
                $('#descModalTitle').text('Tambah Deskripsi');
                $('#desc_master_id').prop('readonly', false);
                $('#descSubmitBtn').html('<i class="bi bi-save"></i> Simpan');
            }

            $('#btnTambahDesc').on('click', function () {
                resetForm();
                descModal.show();
            });

            $('#desc_master_id').on('input', function () {
                if (editingId === null) {
                    syncSegmentsFromMasterId();
                }
            });

            $('#descTable').on('click', '.btn-edit-desc', function () {
                const btn = $(this);
                resetForm();
                editingId = btn.attr('data-master_id');

                $('#desc_master_id').val(btn.attr('data-master_id')).prop('readonly', true);
                $('#desc_tahun').val(btn.attr('data-tahun'));
                $('#desc_tj_id').val(btn.attr('data-tj_id'));
                $('#desc_ss_id').val(btn.attr('data-ss_id'));
                $('#desc_pg_id').val(btn.attr('data-pg_id'));
                $('#desc_kg_id').val(btn.attr('data-kg_id'));
                $('#desc_sk_id').val(btn.attr('data-sk_id'));
                $('#desc_deskripsi_1').val(btn.attr('data-deskripsi_1'));
                $('#desc_deskripsi_2').val(btn.attr('data-deskripsi_2'));

                $('#descModalTitle').text('Edit Deskripsi');
                $('#descSubmitBtn').html('<i class="bi bi-save"></i> Simpan Perubahan');
                descModal.show();
            });

            $('#descForm').on('submit', function (ev) {
                ev.preventDefault();
                const isCreate = editingId === null;
                const payload = {
                    master_id: $('#desc_master_id').val().trim(),
                    tahun: $('#desc_tahun').val() || null,
                    tj_id: $('#desc_tj_id').val().trim() || null,
                    ss_id: $('#desc_ss_id').val().trim() || null,
                    pg_id: $('#desc_pg_id').val().trim() || null,
                    kg_id: $('#desc_kg_id').val().trim() || null,
                    sk_id: $('#desc_sk_id').val().trim() || null,
                    deskripsi_1: $('#desc_deskripsi_1').val(),
                    deskripsi_2: $('#desc_deskripsi_2').val(),
                };

                const url = isCreate
                    ? storeUrl
                    : saveBase + '/' + encodeURIComponent(editingId);

                $('#descSubmitBtn').prop('disabled', true);

                $.ajax({
                    url: url,
                    method: isCreate ? 'POST' : 'PUT',
                    contentType: 'application/json',
                    data: JSON.stringify(payload),
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    success: function (res) {
                        descModal.hide();
                        showAlert('success', res.message || 'Data berhasil disimpan.');
                        setTimeout(function () {
                            window.location.reload();
                        }, 500);
                    },
                    error: function (xhr) {
                        showErrors(xhr, '#descFormErrors');
                    },
                    complete: function () {
                        $('#descSubmitBtn').prop('disabled', false);
                    },
                });
            });

            $('#descTable').on('click', '.btn-delete-desc', function () {
                const id = $(this).attr('data-id');
                if (!confirm('Yakin ingin menghapus deskripsi ' + id + '?')) {
                    return;
                }

                $.ajax({
                    url: destroyBase + '/' + encodeURIComponent(id),
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    success: function (res) {
                        showAlert('success', res.message || 'Data berhasil dihapus.');
                        setTimeout(function () {
                            window.location.reload();
                        }, 400);
                    },
                    error: function (xhr) {
                        showErrors(xhr);
                    },
                });
            });

            $('#descSearch').on('input', function () {
                const keyword = $(this).val().toLowerCase().trim();
                $('#descTable tbody tr').each(function () {
                    const text = ($(this).attr('data-search') || $(this).text()).toLowerCase();
                    $(this).toggle(keyword === '' || text.indexOf(keyword) !== -1);
                });
            });
        });
    </script>
@endsection
