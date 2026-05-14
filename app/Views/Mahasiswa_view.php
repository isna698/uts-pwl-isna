<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa AJAX</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<h2>Data Mahasiswa</h2>

<form id="formMahasiswa">
    <input type="text" id="nama" placeholder="Nama">
    <input type="text" id="prodi" placeholder="Prodi">
    <button type="submit">Simpan</button>
</form>

<br>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Prodi</th>
        </tr>
    </thead>
    <tbody id="tbody"></tbody>
</table>

<script>
$(document).ready(function() {

    loadData();

    function loadData() {
        $.ajax({
            url: "<?= base_url('mahasiswa/getData') ?>",
            method: "GET",
            dataType: "json",
            success: function(response) {
                let html = "";

                response.data.forEach(function(row) {
                    html += "<tr>";
                    html += "<td>" + row.id + "</td>";
                    html += "<td>" + row.nama + "</td>";
                    html += "<td>" + row.prodi + "</td>";
                    html += "</tr>";
                });

                $("#tbody").html(html);
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert("Gagal mengambil data mahasiswa");
            }
        });
    }

    $("#formMahasiswa").submit(function(e) {
        e.preventDefault();

        let nama = $("#nama").val();
        let prodi = $("#prodi").val();

        if (nama == "" || prodi == "") {
            alert("Nama dan prodi wajib diisi");
            return;
        }

        $.ajax({
            url: "<?= base_url('mahasiswa/simpan') ?>",
            method: "POST",
            dataType: "json",
            data: {
                nama: nama,
                prodi: prodi
            },
            success: function(res) {
                alert(res.message);

                if (res.status == true) {
                    $("#nama").val("");
                    $("#prodi").val("");
                    loadData();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert("Gagal menyimpan data mahasiswa");
            }
        });
    });

});
</script>

</body>
</html>