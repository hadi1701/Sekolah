$(document).ready(function () {
    $("#btn-submit").click(function (event) {
        event.preventDefault();

        const formData = {
            NoReg: $("#NoReg").val(),
            Nama: $("#Nama").val(),
            JK: $("input[name='JK']:checked").val(),
            Alamat: $("#Alamat").val(),
            Agama: $("#Agama").val(),
            AsalSekolah: $("#AsalSekolah").val(),
            Jurusan: $("#Jurusan").val()
        };

        console.log("Data yang dikirim; ", formData); //debugging

        $.ajax({
            url: "../action/saveRegis.php",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function (response) {
                if (response.status == "success") {
                    alert("Data Berhasil disimpan.");
                    window.location.href = "../public/tabelRegis.php"; 
                    $("#formRegistrasi")[0].reset(); //kosongin form setelah ngisi data
                } else {
                    alert("Gagal Menyimpan Data: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                alert("Terjadi kesalahan: " + error);
            }
        });
    });

    $('.btn-update').on('click', function (e) {
        e.preventDefault(); // biar tombol tidak reload halaman

        // ambil NoReg dari atribut data-noreg di tombol yang diklik
        const noReg = $(this).data('noreg');

        // tampilkan modal update
        $('#modalUpdate').modal('show');

        // tampilkan NoReg di input (opsional, kalau mau readonly)
        $('#modalUpdate #NoReg').val(noReg);

        // ambil data dari server
        $.ajax({
            url: "../action/getData.php",
            type: "GET",
            data: { noReg: noReg },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    const data = response.data;
                    
                    // isi field di modal dengan data dari server
                    $('#modalUpdate #Nama').val(data.Nama);
                    $('#modalUpdate #Alamat').val(data.Alamat);
                    $('#modalUpdate #Agama').val(data.Agama);
                    $('#modalUpdate #AsalSekolah').val(data.AsalSekolah);
                    $('#modalUpdate #Jurusan').val(data.Jurusan);

                    const jk = data.JK.trim().toLowerCase();

                    if (jk === "laki-laki") {
                        $('#updateJKL').prop('checked', true);
                    } else if (jk === "perempuan") {
                        $('#updateJKP').prop('checked', true);
                    }
                } else {
                    alert("Data tidak ditemukan: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                alert("Terjadi kesalahan saat mengambil data: " + error);
            }
        });
    });

    $('#formUpdate').on('submit', function (e) {
        e.preventDefault();

        const data = $(this).serialize(); // ambil semua input name=value

        $.ajax({
            url: "../action/update.php",
            type: "POST",
            data: data, // kirim data form langsung
            dataType: "json",
            success: function (response) {
                // const res = parseJSON(response)
                if (response.status === "success") {
                    alert("Data berhasil diperbarui!");
                    $('#modalUpdate').modal('hide');
                    location.reload(); // reload tabel agar data terbaru tampil
                } else {
                    alert("Gagal update data: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                alert("Terjadi kesalahan saat update: " + error);
                console.log(xhr.responseText);
            }
        });
    });

    $(document).on("click", ".btn-delete", function (e) {
        e.preventDefault();
        const noReg = $(this).data("noreg");
        console.log("NoReg dari tombol:", noReg);

        if (!noReg) {
            alert("atribut data-noreg tidak terbaca!");
            return;
        }

        if (confirm("Yakin ingin menghapus data dengan NoReg " + noReg + "?")) {
            $.ajax({
                url: "../action/delete.php",
                type: "POST",
                data: { NoReg: noReg },
                dataType: "json",
                success: function (response) {
                    console.log("Response dari server:", response);
                    if (response.status === "success") {
                        alert("Data berhasil dihapus!");
                        location.reload();
                    } else {
                        alert("Gagal delete data: " + response.message);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error AJAX:", xhr.responseText);
                    alert("Terjadi kesalahan: " + error);
                }
            });
        }
    });
});

var keyword = document.getElementById("keyword");
var btnSearch = document.getElementById("btn-search");
var container = document.getElementById("container");

keyword.addEventListener("keyup", function () {
    // Buat objek AJAX
    var xhr = new XMLHttpRequest(); 

    // Cek kesiapan AJAX
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            container.innerHTML = xhr.responseText;
        }
    }

    // Eksekusi AJAX
    xhr.open("GET", '../action/search.php?keyword=' + keyword.value, true);
    xhr.send();
});
