@extends('layouts.app')
@section('content')
    <div class="row mt-2 ff-dosis">
        <div class="col-sm-12 mx-auto">
            {{-- Pilihan kategori, tahun, dan triwulan --}}
            <section class="bg-white rounded-3 p-3 mb-2">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="kategori" class="form-label fw-bold">Kategori</label>
                        <select class="form-select" id="kategori">
                            <option value="Sasaran">Sasaran</option>
                            <option value="Program">Program</option>
                            <option value="Kegiatan">Kegiatan</option>
                            <option value="Sub Kegiatan">Sub Kegiatan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="tahun" class="form-label fw-bold">Tahun</label>
                        <select class="form-select" id="tahun">
                            @for ($th = 2026; $th <= 2030; $th++)
                                <option value="{{ $th }}" @selected($th == date('Y'))>{{ $th }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="triwulan" class="form-label fw-bold">Triwulan</label>
                        <select class="form-select" id="triwulan">
                            @for ($tw = 1; $tw <= 4; $tw++)
                                <option value="{{ $tw }}">{{ $tw }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" id="btn-tampilkan" class="btn btn-primary w-100">Tampilkan</button>
                    </div>
                </div>
            </section>

            {{-- Header penilaian --}}
            <section class="bg-white rounded-3 p-3 mb-2">
                <h3 id="judul-penilaian" class="mb-1">Penilaian Kinerja Sasaran Tahun 2026</h3>
                <p class="mb-1">Dinas Pendidikan Kepemudaan dan Olahraga Kabupaten Banjarnegara</p>
                <p class="mb-0" id="label-triwulan">Triwulan 1</p>
            </section>

            {{-- Tabel penilaian kinerja --}}
            <section class="bg-white rounded-3 p-3 mb-2">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0">
                        <thead class="text-center">
                            <tr>
                                <th rowspan="2">Bidang &amp; Kode</th>
                                <th rowspan="2">
                                    Deskripsi
                                </th>
                                <th rowspan="2">Indikator</th>
                                <th rowspan="2">Triwulan</th>
                                <th colspan="3">Kinerja</th>
                                <th rowspan="2">Permasalahan</th>
                                <th rowspan="2">Solusi</th>
                                <th rowspan="2">Analisis Ketercapaian</th>
                                <th colspan="3">Keuangan</th>
                            </tr>
                            <tr>
                                <th>Target</th>
                                <th>Realisasi</th>
                                <th>Capaian</th>
                                <th>Target</th>
                                <th>Realisasi</th>
                                <th>Capaian</th>
                            </tr>
                        </thead>
                        <tbody id="nilai-kinerja-body">
                            <tr>
                                <td colspan="12" class="text-center text-muted">Belum ada data.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection

@section('scriptes')
<script>
    $(function () {
        function perbaruiHeader() {
            const kategori = $('#kategori').val();
            const tahun = $('#tahun').val();
            const triwulan = $('#triwulan').val();

            $('#judul-penilaian').text(`Penilaian Kinerja ${kategori} Tahun ${tahun}`);
            $('#label-triwulan').text(`Triwulan ${triwulan}`);
        }

        function formatAngka(nilai) {
            if (nilai === null || nilai === undefined || nilai === '') {
                return '-';
            }

            return Number(nilai).toLocaleString('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2,
            });
        }

        function formatCapaian(nilai) {
            if (nilai === null || nilai === undefined || nilai === '') {
                return '-';
            }

            return `${formatAngka(nilai)}%`;
        }

        function escapeHtml(text) {
            return $('<div>').text(text ?? '').html();
        }

        function muatData() {
            const $tbody = $('#nilai-kinerja-body');
            $tbody.html('<tr><td colspan="12" class="text-center text-muted">Memuat data...</td></tr>');

            $.ajax({
                url: apiurl + '/ukin/nilai-kinerja',
                method: 'GET',
                data: {
                    kategori: $('#kategori').val(),
                    tahun: $('#tahun').val(),
                    triwulan: $('#triwulan').val(),
                },
                dataType: 'json',
                success: function (res) {
                    const rows = res.data || [];
                    const pjkd = res.pjk || [];
                    $tbody.empty();

                    if (!rows.length) {
                        $tbody.append('<tr><td colspan="12" class="text-center text-muted">Belum ada data.</td></tr>');
                        return;
                    }

                    rows.forEach(function (row) {
                        const pjk = pjkd[row.master_ik] || {};

                        $tbody.append(`
                            <tr>
                                <td>
                                    ${escapeHtml(pjk.bidang ?? pjk.penjab ?? '-')}<br/><br/>
                                    ${escapeHtml(pjk.kodepok ?? '-')}<br/><br/>
                                    ${escapeHtml(row.master_ik)}
                                </td>
                                <td>                                
                                    ${escapeHtml(row.deskripsi)}
                                </td>
                                <td>${escapeHtml(row.indikator)}</td>
                                <td class="text-center">${escapeHtml(row.triwulan)}</td>
                                <td class="text-end">${formatAngka(row.kinerja.target)}</td>
                                <td class="text-end">${formatAngka(row.kinerja.realisasi)}</td>
                                <td class="text-end">${formatCapaian(row.kinerja.capaian)}</td>
                                <td>${escapeHtml(row.permasalahan)}</td>
                                <td>${escapeHtml(row.solusi)}</td>
                                <td>${escapeHtml(row.analisis)}</td>
                                <td class="text-end">${formatAngka(row.keuangan.target)}</td>
                                <td class="text-end">${formatAngka(row.keuangan.realisasi)}</td>
                                <td class="text-end">${formatCapaian(row.keuangan.capaian)}</td>
                            </tr>
                        `);
                    });
                },
                error: function () {
                    $tbody.html('<tr><td colspan="12" class="text-center text-danger">Gagal memuat data.</td></tr>');
                }
            });
        }

        $('#kategori, #tahun, #triwulan').on('change', function () {
            perbaruiHeader();
        });

        $('#btn-tampilkan').on('click', function () {
            perbaruiHeader();
            muatData();
        });

        perbaruiHeader();
        muatData();
    });
</script>
@endsection
