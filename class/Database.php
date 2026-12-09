<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok FROM data_barang ORDER BY id_barang ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare("SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok FROM data_barang WHERE id_barang = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function insertBarang($nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar = "")
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssddis", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar);
        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = ? WHERE id_barang = ?"
        );
        $stmt->bind_param("ssddisi", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id);
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getBarangStats()
    {
        $result = $this->conn->query(
            "SELECT COUNT(*) AS total_produk, COALESCE(SUM(stok), 0) AS total_stok, COALESCE(SUM(harga_jual * stok), 0) AS nilai_aset FROM data_barang"
        );
        return $result->fetch_assoc() ?: ["total_produk" => 0, "total_stok" => 0, "nilai_aset" => 0];
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role, created_at FROM users ORDER BY id ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $defaultHash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $defaultHash, $role);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function updateUserRole($id, $role)
    {
        $allowed = ["user", "admin"];
        if (!in_array($role, $allowed, true)) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $role, $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
