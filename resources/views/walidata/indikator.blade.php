@extends('layouts.wd-app')

@section('content')
    <div class="container-fluid py-2">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h4 class="mb-0">Manajemen Indikator</h4>
                <small class="text-muted">CRUD tabel <code>ccd_indicators</code></small>
            </div>
            <button type="button" class="btn btn-primary" id="btnTambahInd">
                <i class="bi bi-plus-lg"></i> Tambah Indikator
            </button>
        </div>

        <div id="indAlert"></div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="text" id="indSearch" class="form-control"
                            placeholder="Cari master IK, indikator, atau satuan...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle" id="indTable">
                        <thead class="table-light">
                            <tr>
                                <th width="160">Master IK</th>
                                <th width="150">Master ID</th>
                                <th width="60">IK ID</th>
                                <th>Indikator</th>
                                <th width="110">Satuan</th>
                                <th width="90">Baseline</th>
                                <th width="140" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($indicators as $indicator)
                                <tr data-search="{{ strtolower($indicator->master_ik . ' ' . $indicator->master_id . ' ' . $indicator->indikator . ' ' . $indicator->satuan) }}">
                                    <td><code>{{ $indicator->master_ik }}</code></td>
                                    <td><code>{{ $indicator->master_id }}</code></td>
                                    <td>{{ $indicator->ik_id }}</td>
                                    <td>{{ $indicator->indikator }}</td>
                                    <td>{{ $indicator->satuan }}</td>
                                    <td>{{ $indicator->baseline }}</td>
                                    <td class="text-end text-nowrap">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-info btn-detail-ind"
                                            title="Detail" aria-label="Detail"
                                            data-id="{{ $indicator->master_ik }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-warning btn-edit-ind"
                                            title="Edit" aria-label="Edit"
                                            data-id="{{ $indicator->master_ik }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-delete-ind"
                                            title="Hapus" aria-label="Hapus"
                                            data-id="{{ $indicator->master_ik }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Belum ada data indikator.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail Indikator --}}
    <div class="modal fade" id="detailIndModal" tabindex="-1" aria-labelledby="detailIndTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailIndTitle">Detail Indikator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tbody>
                            <tr><th width="200">Master IK</th><td id="d_master_ik">-</td></tr>
                            <tr><th>Master ID</th><td id="d_master_id">-</td></tr>
                            <tr><th>IK ID</th><td id="d_ik_id">-</td></tr>
                            <tr><th>Indikator</th><td id="d_indikator">-</td></tr>
                            <tr><th>Satuan</th><td id="d_satuan">-</td></tr>
                            <tr><th>Baseline</th><td id="d_baseline">-</td></tr>
                            <tr><th>Target 2026</th><td id="d_t1">-</td></tr>
                            <tr><th>Target 2027</th><td id="d_t2">-</td></tr>
                            <tr><th>Target 2028</th><td id="d_t3">-</td></tr>
                            <tr><th>Target 2029</th><td id="d_t4">-</td></tr>
                            <tr><th>Target 2030</th><td id="d_t5">-</td></tr>
                            <tr><th>Alasan Pemilihan</th><td id="d_iku_alasan">-</td></tr>
                            <tr><th>Formulasi</th><td id="d_iku_formulasi">-</td></tr>
                            <tr><th>Tipe Perhitungan</th><td id="d_iku_tipehitung">-</td></tr>
                            <tr><th>Definisi Operasional</th><td id="d_iku_do">-</td></tr>
                            <tr><th>Sumber Data</th><td id="d_iku_sumberdata">-</td></tr>
                            <tr><th>Penanggung Jawab</th><td id="d_iku_penjab">-</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Form Indikator --}}
    <div class="modal fade" id="indModal" tabindex="-1" aria-labelledby="indModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <form id="indForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="indModalTitle">Tambah Indikator</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="indFormErrors"></div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="ind_master_ik" class="form-label">Master IK <span class="text-danger">*</span></label>
                                <input type="text" id="ind_master_ik" class="form-control"
                                    placeholder="00-00-00-00-00-00" maxlength="17" required>
                                <small class="text-muted">Format: TJ-SS-PG-KG-SK-IK.</small>
                            </div>
                            <div class="col-md-4">
                                <label for="ind_master_id" class="form-label">Master ID <span class="text-danger">*</span></label>
                                <input type="text" id="ind_master_id" class="form-control"
                                    placeholder="00-00-00-00-00" maxlength="14" required>
                            </div>
                            <div class="col-md-2">
                                <label for="ind_ik_id" class="form-label">IK ID</label>
                                <input type="text" id="ind_ik_id" class="form-control" maxlength="2">
                            </div>
                            <div class="col-md-2">
                                <label for="ind_baseline" class="form-label">Baseline</label>
                                <input type="text" id="ind_baseline" class="form-control">
                            </div>

                            <div class="col-md-8">
                                <label for="ind_indikator" class="form-label">Indikator <span class="text-danger">*</span></label>
                                <textarea id="ind_indikator" rows="3" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label for="ind_satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                <input type="text" id="ind_satuan" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-0">Target Kinerja Per Tahun</h6>
                            </div>
                            @php
                                $targetYears = ['t1' => '2026', 't2' => '2027', 't3' => '2028', 't4' => '2029', 't5' => '2030'];
                            @endphp
                            @foreach ($targetYears as $field => $year)
                                <div class="col-md">
                                    <label for="ind_{{ $field }}" class="form-label">{{ $year }}</label>
                                    <input type="number" step="0.01" id="ind_{{ $field }}"
                                        class="form-control text-end" data-target="{{ $field }}">
                                </div>
                            @endforeach

                            <div class="col-md-6">
                                <label for="ind_iku_tipehitung" class="form-label">Tipe Perhitungan</label>
                                <input type="text" id="ind_iku_tipehitung" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="ind_iku_sumberdata" class="form-label">Sumber Data</label>
                                <input type="text" id="ind_iku_sumberdata" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="ind_iku_penjab" class="form-label">Penanggung Jawab</label>
                                <input type="text" id="ind_iku_penjab" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="ind_iku_alasan" class="form-label">Alasan Pemilihan</label>
                                <textarea id="ind_iku_alasan" rows="3" class="form-control"></textarea>
                            </div>
                            <div class="col-md-4">
                                <label for="ind_iku_formulasi" class="form-label">Formulasi</label>
                                <textarea id="ind_iku_formulasi" rows="3" class="form-control"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label for="ind_iku_do" class="form-label">Definisi Operasional</label>
                                <textarea id="ind_iku_do" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="indSubmitBtn">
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
            const storeUrl = "{{ route('walidata.indikator.store') }}";
            const detailBase = "{{ url('admin/indikator/detail') }}";
            const saveBase = "{{ url('admin/indikator/save') }}";
            const destroyBase = "{{ url('admin/indikator/destroy') }}";
            const csrf = $('meta[name="csrf-token"]').attr('content');

            const indModalEl = document.getElementById('indModal');
            const indModal = new bootstrap.Modal(indModalEl);
            const detailModalEl = document.getElementById('detailIndModal');
            const detailModal = new bootstrap.Modal(detailModalEl);

            const indicatorFields = [
                'master_ik', 'master_id', 'ik_id', 'indikator', 'satuan', 'baseline',
                't1', 't2', 't3', 't4', 't5',
                'iku_alasan', 'iku_formulasi', 'iku_tipehitung', 'iku_do', 'iku_sumberdata', 'iku_penjab',
            ];
            let editingId = null;

            function showAlert(type, html) {
                $('#indAlert').html(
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

            function syncIdsFromMasterIk() {
                const parts = $('#ind_master_ik').val().split('-');
                if (parts.length === 6) {
                    $('#ind_master_id').val(parts.slice(0, 5).join('-'));
                    $('#ind_ik_id').val(parts[5]);
                }
            }

            function resetForm() {
                editingId = null;
                $('#indForm')[0].reset();
                $('#indFormErrors').empty();
                $('#indModalTitle').text('Tambah Indikator');
                $('#ind_master_ik, #ind_master_id').prop('readonly', false);
                $('#indSubmitBtn').html('<i class="bi bi-save"></i> Simpan');
            }

            function collectPayload() {
                const payload = {};
                indicatorFields.forEach(function (field) {
                    payload[field] = $('#ind_' + field).val();
                });

                ['t1', 't2', 't3', 't4', 't5'].forEach(function (field) {
                    if (payload[field] === '') {
                        payload[field] = null;
                    }
                });

                if (payload.baseline === '') {
                    payload.baseline = null;
                }

                return payload;
            }

            $('#btnTambahInd').on('click', function () {
                resetForm();
                indModal.show();
            });

            $('#ind_master_ik').on('input', function () {
                if (editingId === null) {
                    syncIdsFromMasterIk();
                }
            });

            $('#indTable').on('click', '.btn-detail-ind', function () {
                const id = $(this).attr('data-id');

                $.ajax({
                    url: detailBase + '/' + encodeURIComponent(id),
                    method: 'GET',
                    headers: { 'Accept': 'application/json' },
                    success: function (res) {
                        const data = res.data || {};
                        indicatorFields.forEach(function (field) {
                            const value = data[field];
                            $('#d_' + field).text(value !== null && value !== undefined && value !== '' ? value : '-');
                        });
                        detailModal.show();
                    },
                    error: function (xhr) {
                        showErrors(xhr);
                    },
                });
            });

            $('#indTable').on('click', '.btn-edit-ind', function () {
                const id = $(this).attr('data-id');

                $.ajax({
                    url: detailBase + '/' + encodeURIComponent(id),
                    method: 'GET',
                    headers: { 'Accept': 'application/json' },
                    success: function (res) {
                        const data = res.data || {};
                        resetForm();
                        editingId = id;
                        indicatorFields.forEach(function (field) {
                            const value = data[field];
                            $('#ind_' + field).val(value !== null && value !== undefined ? value : '');
                        });
                        $('#ind_master_ik, #ind_master_id').prop('readonly', true);
                        $('#indModalTitle').text('Edit Indikator');
                        $('#indSubmitBtn').html('<i class="bi bi-save"></i> Simpan Perubahan');
                        indModal.show();
                    },
                    error: function (xhr) {
                        showErrors(xhr);
                    },
                });
            });

            $('#indForm').on('submit', function (ev) {
                ev.preventDefault();
                const isCreate = editingId === null;
                const payload = collectPayload();
                const url = isCreate
                    ? storeUrl
                    : saveBase + '/' + encodeURIComponent(editingId);

                $('#indSubmitBtn').prop('disabled', true);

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
                        indModal.hide();
                        showAlert('success', res.message || 'Data berhasil disimpan.');
                        setTimeout(function () {
                            window.location.reload();
                        }, 500);
                    },
                    error: function (xhr) {
                        showErrors(xhr, '#indFormErrors');
                    },
                    complete: function () {
                        $('#indSubmitBtn').prop('disabled', false);
                    },
                });
            });

            $('#indTable').on('click', '.btn-delete-ind', function () {
                const id = $(this).attr('data-id');
                if (!confirm('Yakin ingin menghapus indikator ' + id + '?')) {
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

            $('#indSearch').on('input', function () {
                const keyword = $(this).val().toLowerCase().trim();
                $('#indTable tbody tr').each(function () {
                    const text = ($(this).attr('data-search') || $(this).text()).toLowerCase();
                    $(this).toggle(keyword === '' || text.indexOf(keyword) !== -1);
                });
            });
        });
    </script>
@endsection
