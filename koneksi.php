<?php
class database {
    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop";
    var $koneksi = "";

    function __construct(){
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        if (mysqli_connect_errno()) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }
    }

    // ================== DATA BARANG ==================
    function tampil_data(){
        $hasil = [];
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang");
        if (!$data) die("Query gagal: " . mysqli_error($this->koneksi));
        while($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    // ================== DATA CUSTOMER ==================
    function tampil_customer(){
        $hasil = [];
        $data = mysqli_query($this->koneksi, "SELECT * FROM customer");
        if (!$data) die("Query gagal: " . mysqli_error($this->koneksi));
        while($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    function tambah_customer($id,$nik,$nama,$jk,$alamat,$telp,$email,$pass){
        $query = "INSERT INTO customer (id_customer, nik_customer, nama_customer, jenis_kelamin, alamat_customer, telepon_customer, email_customer, pass_customer)
                  VALUES ('$id','$nik','$nama','$jk','$alamat','$telp','$email','$pass')";
        return mysqli_query($this->koneksi, $query);
    }

    function hapus_customer($id){
        return mysqli_query($this->koneksi, "DELETE FROM customer WHERE id_customer='$id'");
    }

    function get_customer_by_id($id){
        $data = mysqli_query($this->koneksi, "SELECT * FROM customer WHERE id_customer='$id'");
        return mysqli_fetch_array($data);
    }

    function update_customer($id,$nik,$nama,$jk,$alamat,$telp,$email,$pass){
        $query = "UPDATE customer SET 
                    nik_customer='$nik',
                    nama_customer='$nama',
                    jenis_kelamin='$jk',
                    alamat_customer='$alamat',
                    telepon_customer='$telp',
                    email_customer='$email',
                    pass_customer='$pass'
                  WHERE id_customer='$id'";
        return mysqli_query($this->koneksi, $query);
    }

    // ================== DATA SUPPLIER ==================
    function tampil_supplier(){
        $hasil = [];
        $data = mysqli_query($this->koneksi, "SELECT * FROM supplier");
        if (!$data) die("Query gagal: " . mysqli_error($this->koneksi));
        while($row = mysqli_fetch_array($data)){
            $hasil[] = $row;
        }
        return $hasil;
    }

    function tambah_supplier($id,$nama,$alamat,$telp,$email,$pass){
        $query = "INSERT INTO supplier (id_supplier, nama_supplier, alamat_supplier, telepon_supplier, email_supplier, pass_supplier)
                  VALUES ('$id','$nama','$alamat','$telp','$email','$pass')";
        return mysqli_query($this->koneksi, $query);
    }

    function hapus_supplier($id){
        return mysqli_query($this->koneksi, "DELETE FROM supplier WHERE id_supplier='$id'");
    }

    function get_supplier_by_id($id){
        $data = mysqli_query($this->koneksi, "SELECT * FROM supplier WHERE id_supplier='$id'");
        return mysqli_fetch_array($data);
    }

    function update_supplier($id,$nama,$alamat,$telp,$email,$pass){
        $query = "UPDATE supplier SET 
                    nama_supplier='$nama',
                    alamat_supplier='$alamat',
                    telepon_supplier='$telp',
                    email_supplier='$email',
                    pass_supplier='$pass'
                  WHERE id_supplier='$id'";
        return mysqli_query($this->koneksi, $query);
    }
}
?>
