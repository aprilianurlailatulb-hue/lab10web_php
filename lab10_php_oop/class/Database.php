<?php
/**
 * Class Database - koneksi dan operasi data memakai MySQLi + prepared statement.
 */
class Database
{
    protected $conn;

    // Whitelist tabel & kolom (identifier tidak bisa diparameterkan pada prepared statement)
    private $columns = [
        "users"    => ["nama", "email"],
        "kategori" => ["nama"],
        "artikel"  => ["judul", "kategori_id", "status", "tag", "isi"],
    ];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /** Query tanpa input pengguna (mis. SELECT statis). */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Menjalankan prepared statement; mengembalikan objek statement. */
    public function run($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            throw new RuntimeException("Query gagal disiapkan.");
        }
        if ($types !== "") $stmt->bind_param($types, ...$params);
        if (!$stmt->execute()) {
            error_log($stmt->error);
            $stmt->close();
            throw new RuntimeException("Query gagal dijalankan (data mungkin duplikat atau tidak valid).");
        }
        return $stmt;
    }

    public function getAll($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        $res  = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    public function getOne($sql, $types = "", $params = [])
    {
        $rows = $this->getAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    private function cek($table, array $data)
    {
        if (!isset($this->columns[$table])) throw new InvalidArgumentException("Tabel tidak diizinkan.");
        foreach (array_keys($data) as $c) {
            if (!in_array($c, $this->columns[$table], true)) throw new InvalidArgumentException("Kolom tidak diizinkan.");
        }
    }

    private function tipe(array $data)
    {
        $t = "";
        foreach ($data as $v) $t .= is_int($v) ? "i" : "s";
        return $t;
    }

    public function insert($table, array $data)
    {
        $this->cek($table, $data);
        $cols = implode(",", array_map(fn($c) => "`$c`", array_keys($data)));
        $ph   = implode(",", array_fill(0, count($data), "?"));
        $stmt = $this->run("INSERT INTO `$table` ($cols) VALUES ($ph)", $this->tipe($data), array_values($data));
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function update($table, $id, array $data)
    {
        $this->cek($table, $data);
        $set    = implode(",", array_map(fn($c) => "`$c` = ?", array_keys($data)));
        $params = array_values($data);
        $params[] = (int)$id;
        $stmt = $this->run("UPDATE `$table` SET $set WHERE id = ?", $this->tipe($data) . "i", $params);
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n;
    }

    public function delete($table, $id)
    {
        $this->cek($table, []);
        $stmt = $this->run("DELETE FROM `$table` WHERE id = ?", "i", [(int)$id]);
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n > 0;
    }

    // ---- Method khusus tabel users (Latihan 3) ----
    public function getAllUsers()
    {
        return $this->getAll("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function insertUser($nama, $email)
    {
        return $this->insert("users", ["nama" => $nama, "email" => $email]) > 0;
    }

    public function deleteUser($id)
    {
        return $this->delete("users", $id);
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
