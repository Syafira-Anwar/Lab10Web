<?php
class Database {
    protected $conn;
    public function __construct() {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli($config["host"], $config["username"], $config["password"], $config["db_name"]);
        if ($this->conn->connect_error) throw new RuntimeException("Koneksi database gagal.");
        $this->conn->set_charset("utf8mb4");
    }
    private function run($sql, $params = []) {
        $st = $this->conn->prepare($sql);
        if ($params) $st->bind_param(str_repeat("s", count($params)), ...$params);
        $st->execute();
        return $st;
    }
    // $table dan nama kolom hanya boleh berasal dari kode, bukan dari input pengguna
    public function getAll($table) {
        return $this->run("SELECT * FROM `$table`")->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function cariArtikel($q, $page, $per, $urut) {
        $like = "%" . addcslashes($q, "%_\\") . "%";
        $total = (int)$this->run("SELECT COUNT(*) AS n FROM artikel WHERE judul LIKE ? OR isi LIKE ?", [$like, $like])->get_result()->fetch_assoc()["n"];
        $pages = max(1, (int)ceil($total / $per));
        $page = min($page, $pages);
        $offset = ($page - 1) * $per;
        $urut = $urut === "ASC" ? "ASC" : "DESC";
        $st = $this->conn->prepare("SELECT id, judul, isi FROM artikel WHERE judul LIKE ? OR isi LIKE ? ORDER BY id $urut LIMIT ? OFFSET ?");
        $st->bind_param("ssii", $like, $like, $per, $offset);
        $st->execute();
        return ["data" => $st->get_result()->fetch_all(MYSQLI_ASSOC),
            "pagination" => ["current_page" => $page, "per_page" => $per, "total" => $total, "total_pages" => $pages]];
    }
    public function lastId() { return $this->conn->insert_id; }
    public function get($table, $key, $id) {
        return $this->run("SELECT * FROM `$table` WHERE `$key` = ?", [$id])->get_result()->fetch_assoc();
    }
    public function insert($table, $data) {
        $cols = implode("`,`", array_keys($data));
        $marks = implode(",", array_fill(0, count($data), "?"));
        $this->run("INSERT INTO `$table` (`$cols`) VALUES ($marks)", array_values($data));
    }
    public function update($table, $data, $key, $id) {
        $set = implode(",", array_map(fn($c) => "`$c` = ?", array_keys($data)));
        $this->run("UPDATE `$table` SET $set WHERE `$key` = ?", [...array_values($data), $id]);
    }
    public function delete($table, $key, $id) {
        $this->run("DELETE FROM `$table` WHERE `$key` = ?", [$id]);
    }
}
