@extends('layouts.app')
@section('content')
    {{-- 
    <div class="row">
        <div class="col col-title">
            <h2>Pengukuran Kinerja Tahun …</h2>
            <p class='fw-bold'>{{ $master_ik }}</p>
        </div>
    </div> 
    --}}
    <div class="row mt-2 ff-dosis">
        <div class="col-sm-10 mx-auto">
            @if($master_ik=="00-00-00-00-00-00")
            {{-- Cari Sub Kegiatan:begin --}}
            <section class="bg-white rouded p-3 mb-3">
                <h4>Cari Sub Kegiatan</h4>
                <a href="{{ route('rensi.sk-list') }}" class="btn btn-success rounded">Cari Data!</a>
            </section>
            {{-- Cari Sub Kegiatan:ended --}}
{{-- 
            <section class="bg-white rounded-3 p-3 mb-2">
                <h4>Tentukan indikator kinerja</h4>
                <input type="text" class="form-control border border-1 border-secondary" id="paramindi" placeholder="Tulis beberapa kalimat awal indikator, lalu tekan enter">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>ID Indikator</th>
                            <th>Indikator</th>
                        </tr>
                    </thead>
                    <tbody id="indidata" class="fsz-6"></tbody>
                </table>
            </section>
             --}}
            @endif
            <section class="bg-white rounded-3 p-3 mb-2">
                <h3>Pengukuran Kinerja Tahun {{ date('Y') }}</h3>
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <td class="title" style="width:25%">Nama {{ $topic }}</td>
                            <td id="nama"></td>
                        </tr>
                        <tr>
                            <td class="title">Indikator</td>
                            <td id="indikator"></td>
                        </tr>
                        <tr>
                            <td class="title">Alasan Pemilihan Indikator</td>
                            <td id="iku_alasan"></td>
                        </tr>
                        <tr>
                            <td class="title">Formulasi Pengukuran</td>
                            <td id="iku_formulasi"></td>
                        </tr>
                        <tr>
                            <td class="title">Tipe Perhitungan</td>
                            <td id="iku_tipehitung"></td>
                        </tr>
                        <tr>
                            <td class="title">Definisi Operasional</td>
                            <td id="iku_do"></td>
                        </tr>
                        <tr>
                            <td class="title">Penanggungjawab</td>
                            <td id="penanggungjawab"></td>
                        </tr>
                        <tr>
                            <td class="title">Sumber Data</td>
                            <td id="iku_sumberdata"></td>
                        </tr>
                        <tr>
                            <td class="title">Target Tahunan</td>
                            <td id="tg_tahunan"></td>
                        </tr>
                    </tbody>
                </table>
            </section>
            {{-- Navigasi Input Kinerja - begin --}}
            <section class="bg-white rounded-3 p-3 mb-2">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    @for ($tw = 1; $tw <= 4; $tw++)
                        <a href="{{ route('rensi.ukin.tw', ['master_ik' => $master_ik, 'tw' => $tw]) }}"
                           class="btn btn-primary btn-sm">
                            Input Tri Wulan {{ $tw }}
                        </a>
                    @endfor
                </div>
            </section>
            {{-- Navigasi Input Kinerja - ended --}}

            

        </div>
    </div>
@endsection

@section('scriptes')
<script src="{{ asset('js/glofunc.js') }}"></script>
<script>
    $(function () {
        let mik = "{{ $master_ik }}";
        let thn = "{{ date('Y') }}";
        let idx = thn-2025;
        // console.log(idx);
        let tgt='tt'+idx;

        if(mik!='00-00-00-00-00-00'){
            fetch(apiurl + "/view/"+mik)
            .then(response => response.json())
            .then(data => {
                $("#nama").text(data.des.deskripsi_1);
                $("#indikator").text(data.ind.indikator);
                $("#iku_alasan").text(data.ind.iku_alasan);
                $("#iku_formulasi").text(data.ind.iku_formulasi);
                $("#iku_tipehitung").text(data.ind.iku_tipehitung);
                $("#iku_do").text(data.ind.iku_do);
                $("#iku_sumberdata").text(data.ind.iku_sumberdata);

                // Target Tahunan
                $("#tg_tahunan").text(data.ind['t'+idx]);

                // target kerja triwulan
                $("#kt_tw1").text(data.ind[tgt+'_tw1']);
                $("#kt_tw2").text(data.ind[tgt+'_tw2']);
                $("#kt_tw3").text(data.ind[tgt+'_tw3']);
                $("#kt_tw4").text(data.ind[tgt+'_tw4']);

            })
        }
        // query pencarian indikator
        
        $("#paramindi").on('keypress', function (ev) {
            if (ev.which === 13) {
                ev.preventDefault();
                const data = { data: $("#paramindi").val() };
                $.ajax({
                    url: apiurl + "/ukin/get-indi",
                    method: "POST",
                    data: JSON.stringify(data),
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    success: function (res) {
                        if (res.message === 'data ditemukan') {
                            let html = "";
                            res.data.forEach(function (item) {
                                let urltext = '/rensi/ukur-kinerja/'+item.master_ik;
                                html += "<tr><td class='ff-mono'><a href="+urltext+">" + item.master_ik + "</a></td><td>" + item.indikator + "</td></tr>";
                            });
                            $("#indidata").html(html);
                        }
                    }
                });
            }
        });


        // deteksi perubahan kelas .cet
        $("td.cet").on('keydown',function(e){
            allowNumbersAndDot(e);
        })

        $('td.cet').on('keyup',function(){
            // console.log(this.id)
            let tw=this.id.split('_')[1];
            let ob=this.id.substring(0,1);
            t = $("#"+ob+'t_'+tw).text()
            r = $(this).text();
            vt = parseFloat(t);
            vr = parseFloat(r);
            if(vt>0){
                c = (vr/vt)*100+"%";
            }else{
                c = 'Target 0';
            }
            console.log(c);

            $("#"+ob+"c_"+tw).text(c);
        })
    });
</script>


@endsection