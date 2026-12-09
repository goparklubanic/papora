@extends('layouts.app')
@section('content')
    <div class="row mt-2 ff-dosis">
        <div class="col-sm-10 mx-auto">
            <section class="bg-white rounded-3 p-3 mb-2">
                <h3>Input Kinerja Triwulan {{ $tw }}</h3>
                <p class="mb-0 fw-bold">{{ $master_ik }}</p>
            </section>
            <section class="bg-white rounded-3 p-3 mb-2">
                <label for="desc1" class="fw-bold">{{ $topic }}</label>
                <p id="desc1" class="fst-italic">deskripsi</p>
                <label for="indicator" class="fw-bold mt-1">Indikator</label>
                <p id="indikator" class="fst-italic"></p>
                <label for="targets" class="fw-bold mt-1">Target Tahunan</label>
                <div class="d-flex gap-2 justify-content-start" id="targets">

                </div>
            </section>
            
            {{-- form ukin:begin --}}
            <section class="bg-white rounded-3 p-3 mb-2">
                <form id="form-ukin">
                    @csrf
                    <input type="hidden" name="master_ik" value="{{ $master_ik }}">

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="tahun" class="form-label fw-bold">Tahun</label>
                            <input type="number" class="form-control" id="tahun" name="tahun" value="{{ date('Y') }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label for="triwulan" class="form-label fw-bold">Triwulan</label>
                            <input type="number" class="form-control" id="triwulan" name="triwulan" value="{{ $tw }}" readonly>
                        </div>
                    </div>

                    <hr>

                    <p class="fw-bold mb-2">Kinerja</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="targ_kinerja" class="form-label">Target Kinerja</label>
                            <input type="number" step="0.01" min="-9999.99" max="9999.99" class="form-control" id="targ_kinerja" name="targ_kinerja" required>
                        </div>
                        <div class="col-md-4">
                            <label for="real_kinerja" class="form-label">Realisasi Kinerja</label>
                            <input type="number" step="0.01" min="-9999.99" max="9999.99" class="form-control" id="real_kinerja" name="real_kinerja" required>
                        </div>
                        <div class="col-md-4">
                            <label for="capn_kinerja" class="form-label">Capaian Kinerja (%)</label>
                            <input type="number" step="0.01" min="-9999.99" max="9999.99" class="form-control" id="capn_kinerja" name="capn_kinerja" readonly>
                        </div>
                    </div>

                    <p class="fw-bold mb-2 mt-3">Keuangan</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="targ_finance" class="form-label">Target Keuangan</label>
                            <input type="number" step="1" class="form-control" id="targ_finance" name="targ_finance" required>
                        </div>
                        <div class="col-md-4">
                            <label for="real_finance" class="form-label">Realisasi Keuangan</label>
                            <input type="number" step="1" class="form-control" id="real_finance" name="real_finance" required>
                        </div>
                        <div class="col-md-4">
                            <label for="capn_keuangan" class="form-label">Capaian Keuangan (%)</label>
                            <input type="number" step="0.01" min="-9999.99" max="9999.99" class="form-control" id="capn_keuangan" name="capn_keuangan" readonly>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label for="masalah" class="form-label fw-bold">Masalah</label>
                            <textarea class="form-control" id="masalah" name="masalah" rows="4" required></textarea>
                        </div>
                        <div class="col-md-4">
                            <label for="solusi" class="form-label fw-bold">Solusi</label>
                            <textarea class="form-control" id="solusi" name="solusi" rows="4" required></textarea>
                        </div>
                        <div class="col-md-4">
                            <label for="analisa" class="form-label fw-bold">Analisa</label>
                            <textarea class="form-control" id="analisa" name="analisa" rows="4" required></textarea>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <span id="ukin-status" class="ms-2"></span>
                    </div>
                </form>
            </section>
            {{-- form ukin:ended  --}}
        </div>
    </div>
@endsection
@section('scriptes')
<script src="{{ asset('js/glofunc.js') }}"></script>
<script>
    $(function(){
        let mik = "{{ $master_ik }}";
        let thn = "{{ date('Y') }}";
        let idx = thn-2025;
        // console.log(idx);
        let tgt='tt'+idx;

        if(mik!='00-00-00-00-00-00'){
            fetch(apiurl + "/view/"+mik)
            .then(response => response.json())
            .then(data => {
                $("#desc1").text(data.des.deskripsi_1);
                $("#indikator").text(data.ind.indikator);
                // $("#iku_alasan").text(data.ind.iku_alasan);
                // $("#iku_formulasi").text(data.ind.iku_formulasi);
                // $("#iku_tipehitung").text(data.ind.iku_tipehitung);
                // $("#iku_do").text(data.ind.iku_do);
                // $("#iku_sumberdata").text(data.ind.iku_sumberdata);

                // Target Tahunan
                // $("#tg_tahunan").text(data.ind['t'+idx]);

                // target kerja triwulan
                // $("#kt_tw1").text(data.ind[tgt+'_tw1']);
                // $("#kt_tw2").text(data.ind[tgt+'_tw2']);
                // $("#kt_tw3").text(data.ind[tgt+'_tw3']);
                // $("#kt_tw4").text(data.ind[tgt+'_tw4']);
                let tahun = parseInt(data.des.tahun);
                for (let t = 1; t <= 5; t++) {
                    let lth = tahun + t;
                    $("#targets").append(`
                    <div class="card w-50px">
                        <div class="card-header bg-info text-cenger py-0">${lth}</div>
                        <div class="card-body bg-white pt-0 pb-1 text-end fw-bold">${data.ind['t' + t] ?? ''}</div>
                    </div>
                    `);
                }

            })
        }

        // hitung capaian otomatis dari target dan realisasi
        function hitungCapaian(targetId, realId, capnId) {
            const target = parseFloat($(targetId).val()) || 0;
            const real = parseFloat($(realId).val()) || 0;
            const capaian = target > 0 ? (real / target) * 100 : 0;
            $(capnId).val(capaian.toFixed(2));
        }

        $('#targ_kinerja, #real_kinerja').on('input', function() {
            hitungCapaian('#targ_kinerja', '#real_kinerja', '#capn_kinerja');
        });

        $('#targ_finance, #real_finance').on('input', function() {
            hitungCapaian('#targ_finance', '#real_finance', '#capn_keuangan');
        });

        hitungCapaian('#targ_kinerja', '#real_kinerja', '#capn_kinerja');
        hitungCapaian('#targ_finance', '#real_finance', '#capn_keuangan');

        // kirim form benchmark ke API
        $('#form-ukin').on('submit', function(e) {
            e.preventDefault();

            const payload = {
                master_ik: $('input[name="master_ik"]').val(),
                tahun: parseInt($('#tahun').val(), 10),
                triwulan: parseInt($('#triwulan').val(), 10),
                targ_kinerja: parseFloat($('#targ_kinerja').val()) || 0,
                real_kinerja: parseFloat($('#real_kinerja').val()) || 0,
                capn_kinerja: parseFloat($('#capn_kinerja').val()) || 0,
                targ_finance: parseInt($('#targ_finance').val(), 10) || 0,
                real_finance: parseInt($('#real_finance').val(), 10) || 0,
                capn_keuangan: parseFloat($('#capn_keuangan').val()) || 0,
                masalah: $('#masalah').val(),
                solusi: $('#solusi').val(),
                analisa: $('#analisa').val(),
            };

            $.ajax({
                url: apiurl + '/ukin/benchmark',
                method: 'POST',
                data: JSON.stringify(payload),
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                success: function(res) {
                    $('#ukin-status')
                        .removeClass('text-danger')
                        .addClass('text-success')
                        .text(res.message);
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON && xhr.responseJSON.errors
                        ? Object.values(xhr.responseJSON.errors).flat().join(' ')
                        : 'Gagal menyimpan data.';
                    $('#ukin-status')
                        .removeClass('text-success')
                        .addClass('text-danger')
                        .text(errors);
                }
            });
        });
    })
</script>
@endsection
