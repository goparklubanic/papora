@extends('layouts.app')
@section('content')
    <div class="row ff-dosis">
        <div class="col-sm-10 mx-auto">
            <section class="bg-white p-2">

                <p class="mb-3 h3">Daftar Sub Kegiatan</p>
                <div class="mb-3">
                    <input type="text" id="filter-subkegiatan" class="form-control" placeholder="Filter deskripsi sub kegiatan...">
                </div>
                {{-- <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th width="4%">Nomor</th>
                            <th width="32%">Program</th>
                            <th width="32%">Kegiatan</th>
                            <th width="32%">Sub Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody id="ukin-data"></tbody>
                </table> --}}
                <div class="overflow-scroll vh-100">
                    <div id="ukin-data"></div>
                </div>
            </section>

        </div>
    </div>
@endsection

@section('scriptes')
<script>
    let base_url = "{{ url('/') }}";
    let descs = [];

    $(function(){
        fetch(apiurl + "/descmap")
            .then(response => response.json())
            .then(data => {
                descs = data.data;
                renderData();
            });

        $("#filter-subkegiatan").on("input", function(){
            renderData($(this).val());
        });
    });

    function renderData(filter = ""){
        const keyword = filter.trim().toLowerCase();
        $("#ukin-data").empty();

        descs
            .filter(desc => {
                if(keyword === "") return true;
                return desc.subkegiatan.deskripsi.toLowerCase().includes(keyword);
            })
            .forEach(desc => {
                $("#ukin-data").append(`
                <div class="card mb-3">
                    <div class="card-header bg-gray-400 fw-bold">
                        ${splitString(desc.subkegiatan.deskripsi,1)}
                        <span class="float-end">
                            <a class="btn btn-sm btn-dark" href="${base_url}/rensi/ukur-kinerja/${desc.indikator.id}">Input Penilaian</a>
                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tbody>
                                <tr><td>Kegiatan</td><td>${splitString(desc.kegiatan.deskripsi,1)}</td></tr>
                                <tr><td width="125px">Program</td><td>${splitString(desc.program.deskripsi,1)}</td></tr>
                                <tr><td>Indikator</td><td>${desc.indikator.deskripsi}</td></tr>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
                `);
            });
    }

    function splitString(deskripsi,q){
        des = deskripsi.split(": ");
        let newDes="";
        if(q>1){
            newDes = des[0] + ".<br>" + des[1]+".";
        }else{
            newDes = des[0] + ".";
        }
        return newDes;
    }
</script>
@endsection