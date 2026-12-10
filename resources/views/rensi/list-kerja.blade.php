<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Indikator Kinerja</title>
    {{-- bootstrap cdn --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" integrity="sha384-CK2SzKma4jA5H/MXDUU7i1TqZlCFaD4T01vtyDFvPlD97JQyS+IsSh1nI2EFbpyk" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('/css/ukin.css') }}">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col">
                {{-- <div class="table-responsive"> --}}
                    <table class="table table-bordered table-sm align-middle mb-0" id="list-kinerja">
                        <thead>
                            <tr class="text-center">
                                <th class='fw-normal text-xs'>ID Indikator</th>
                                <th class="text-xs fw-normal">Kategori</th>
                                <th class="text-xs fw-normal">Deskripsi kategori</th>
                                <th class="text-xs fw-normal">Indikator</th>
                                <th class="text-xs fw-normal">Tahun</th>
                                <th class="text-xs fw-normal">Triwulan</th>
                                <th class="text-xs fw-normal">Target Kinerja</th>
                                <th class="text-xs fw-normal">Realisasi Kinerja</th>
                                <th class="text-xs fw-normal">Capaian Kinerja</th>
                                <th class="text-xs fw-normal">Permasalahan</th>
                                <th class="text-xs fw-normal">Solusi</th>
                                <th class="text-xs fw-normal">Analisa</th>
                                <th class="text-xs fw-normal">Target Keuangan</th>
                                <th class="text-xs fw-normal">Realisasi Keuangan</th>
                                <th class="text-xs fw-normal">Capaian Keuangan</th>
                            </tr>
                        </thead>
                        <tbody id="indidata"></tbody>
                    </table>
                {{-- </div> --}}
            </div>
        </div>
    </div>
    
    
    {{-- bootstrap js cdn --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    {{-- jquery cdn --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        const apiurl = "{{ url('/api/v0') }}";
        $(function(){
            fetch(apiurl + "/ukin/indilist")
            .then(response=>response.json())
            .then(resp=>{
                $("#indidata").empty();
                resp.data.forEach(d => {
                    $("#indidata").append(`
                    <tr>
                        <td>${d.master_ik}</td>
                        <td>${d.kategori}</td>
                        <td>${d.deskripsi.deskripsi_1}</td>
                        <td>${d.indikator}</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    `);
                });
            })
        })
    </script>
</body>
</html>