<?php
include 'koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$foto_lama = $_POST['foto_lama'];

$namaFile = $foto_lama;

if($_FILES['foto']['name'] != ""){

    $namaFoto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $size = $_FILES['foto']['size'];

    $ext = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png'];

    if(in_array($ext, $allowed) && $size <= 2000000){

        $namaBaru = time() . '.' . $ext;

        move_uploaded_file($tmp, 'uploads/' . $namaBaru);

        $namaFile = $namaBaru;

        if($foto_lama != "" && file_exists("uploads/$foto_lama")){
            unlink("uploads/$foto_lama");
        }
    }
}

if($id == ""){

    mysqli_query($conn, "INSERT INTO mahasiswa
    VALUES(NULL, '$nim', '$nama', '$jurusan', '$namaFile')");

}else{

    mysqli_query($conn, "UPDATE mahasiswa SET
        nim='$nim',
        nama_lengkap='$nama',
        jurusan='$jurusan',
        foto='$namaFile'
        WHERE id='$id'
    ");
}

echo "
<script>
alert('Data berhasil disimpan!');
window.location='index.php';
</script>
";
?>