
<?php
class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "classy";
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
            die("Koneksi gagal: " . $e->getMessage());
        }
    }

    // Menampilkan semua data
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();
        return $query->fetchAll();
    }

    // Menampilkan data berdasarkan kondisi
    public function getWhere($tabel, $where)
    {
        $condition = [];
        $values = [];

        foreach ($where as $key => $value) {
            $condition[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM `$tabel` WHERE " .
               implode(" AND ", $condition);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetchAll();
    }

    // Mengambil satu data
    public function get($tabel, $where)
    {
        $condition = [];
        $values = [];

        foreach ($where as $key => $value) {
            $condition[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM `$tabel` WHERE " .
               implode(" AND ", $condition) . " LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetch();
    }

    // Menghitung data
    public function countWhere($tabel, $where)
    {
        $condition = [];
        $values = [];

        foreach ($where as $key => $value) {
            $condition[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT COUNT(*) FROM `$tabel` WHERE " .
               implode(" AND ", $condition);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetchColumn();
    }

    // Menghapus data
    public function del($tabel, $where)
    {
        $condition = [];
        $values = [];

        foreach ($where as $key => $value) {
            $condition[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "DELETE FROM `$tabel` WHERE " .
               implode(" AND ", $condition);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->rowCount();
    }

    // Menambahkan data
    public function insert($tabel, $data = [])
    {
        try {
            $columns = array_keys($data);
            $columnString = implode(',', $columns);

            $placeholders = implode(
                ',',
                array_fill(0, count($data), '?')
            );

            $sql = "INSERT INTO `$tabel`
                    ($columnString)
                    VALUES ($placeholders)";

            $query = $this->db->prepare($sql);
            $query->execute(array_values($data));

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // Mengubah data
    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $set = [];
            $where = [];
            $values = [];

            foreach ($setvals as $key => $value) {
                $set[] = "`$key` = ?";
                $values[] = $value;
            }

            foreach ($condition as $key => $value) {
                $where[] = "`$key` = ?";
                $values[] = $value;
            }

            $sql = "UPDATE `$tabel` SET " .
                   implode(', ', $set) .
                   " WHERE " . implode(' AND ', $where);

            $query = $this->db->prepare($sql);
            $query->execute($values);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // Menjalankan query SQL
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}
?>
