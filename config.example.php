
<?php

class Database
{
    private $db;

    private $servername = "localhost";
    private $username = "username_database";
    private $password = "password_database";
    private $dbname = "nama_database";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->db->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    private function identifier($name)
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $name)) {
            throw new InvalidArgumentException("Nama tabel atau kolom tidak valid.");
        }

        return "`$name`";
    }

    public function show($tabel)
    {
        $tabel = $this->identifier($tabel);

        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();

        return $query->fetchAll();
    }

    public function getWhere($tabel, $where)
    {
        return $this->getData($tabel, $where, false);
    }

    public function get($tabel, $where)
    {
        return $this->getData($tabel, $where, true);
    }

    private function getData($tabel, $where, $single)
    {
        $tabel = $this->identifier($tabel);

        if (empty($where)) {
            throw new InvalidArgumentException("Kondisi tidak boleh kosong.");
        }

        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = $this->identifier($key) . " = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM $tabel WHERE " .
               implode(" AND ", $conditions);

        if ($single) {
            $sql .= " LIMIT 1";
        }

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $single ? $query->fetch() : $query->fetchAll();
    }

    public function countWhere($tabel, $where)
    {
        $tabel = $this->identifier($tabel);

        if (empty($where)) {
            throw new InvalidArgumentException("Kondisi tidak boleh kosong.");
        }

        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = $this->identifier($key) . " = ?";
            $values[] = $value;
        }

        $sql = "SELECT COUNT(*) FROM $tabel WHERE " .
               implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return (int) $query->fetchColumn();
    }

    public function del($tabel, $where)
    {
        $tabel = $this->identifier($tabel);

        if (empty($where)) {
            throw new InvalidArgumentException("Kondisi hapus tidak boleh kosong.");
        }

        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = $this->identifier($key) . " = ?";
            $values[] = $value;
        }

        $sql = "DELETE FROM $tabel WHERE " .
               implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->rowCount();
    }

    public function insert($tabel, $data = [])
    {
        try {
            $tabel = $this->identifier($tabel);

            if (empty($data)) {
                return 0;
            }

            $columns = [];
            $placeholders = [];
            $values = [];

            foreach ($data as $key => $value) {
                $columns[] = $this->identifier($key);
                $placeholders[] = "?";
                $values[] = $value;
            }

            $sql = "INSERT INTO $tabel (" .
                   implode(",", $columns) .
                   ") VALUES (" .
                   implode(",", $placeholders) .
                   ")";

            $query = $this->db->prepare($sql);
            $query->execute($values);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $tabel = $this->identifier($tabel);

            if (empty($setvals) || empty($condition)) {
                return 0;
            }

            $set = [];
            $conditions = [];
            $values = [];

            foreach ($setvals as $key => $value) {
                $set[] = $this->identifier($key) . " = ?";
                $values[] = $value;
            }

            foreach ($condition as $key => $value) {
                $conditions[] = $this->identifier($key) . " = ?";
                $values[] = $value;
            }

            $sql = "UPDATE $tabel SET " .
                   implode(", ", $set) .
                   " WHERE " .
                   implode(" AND ", $conditions);

            $query = $this->db->prepare($sql);
            $query->execute($values);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    public function sql($sql, $params = [])
    {
        $query = $this->db->prepare($sql);
        $query->execute($params);

        return $query->fetchAll();
    }
}
