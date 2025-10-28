<?php
include('database.php');
class Db extends Database
{
    private $cn;
    public $lastId;
    public function connect()
    {
        $this->cn = new mysqli(
            $this->dbHost,
            $this->dbUser,
            $this->dbPass,
            $this->dbName
        );
        $this->cn->set_charset("utf8");
    }
    function __construct()
    {
        $this->connect();
    }
    public function saveData($tbl, $val)
    {
        // $this->connect();
        $sql = "INSERT INTO $tbl VALUES($val)";
        $this->cn->query($sql);
        $this->lastId = $this->cn->insert_id;
    }
    public function updData($tbl, $fld, $con)
    {
        // $this->connect();
        $sql = "UPDATE $tbl SET $fld WHERE $con";
        $this->cn->query($sql);
    }
    public function dplData($tbl, $fld, $con)
    {
        // $this->connect();
        $sql = "SELECT $fld FROM $tbl WHERE $con";
        $rs = $this->cn->query($sql);
        if ($rs->num_rows > 0) {
            return true;
        }
        return false;
    }
    public function realStr($fld)
    {
        // $this->connect();
        return $this->cn->real_escape_string($fld);
    }
    public function countData($tbl, $con)
    {
        // $this->connect();
        $sql = "SELECT COUNT(*) AS total FROM $tbl WHERE $con";
        $rs = $this->cn->query($sql);
        $row = $rs->fetch_array();
        return $row[0];
    }
    public function getData($tbl, $fld, $con, $od, $s, $e)
    {
        $data = array();
        $sql = "SELECT $fld FROM $tbl WHERE $con ORDER BY $od LIMIT $s,$e";
        $rs = $this->cn->query($sql);
        if ($rs->num_rows > 0) {
            while ($row = $rs->fetch_array()) {
                $data[] = $row;
            }
            return $data;
        }
        return 0;
    }
    public function getCurrentData($tbl, $fld, $con)
    {
        $sql = "SELECT $fld FROM $tbl WHERE $con";
        $rs = $this->cn->query($sql);
        $row = 0;
        if ($rs->num_rows > 0) {
            $row = $rs->fetch_array();
        }
        return $row;
    }
    //slug string
    public function slugStr($str)
    {
        return preg_replace("#(\p{P}|\p{C}|\p{S}|\p{Z})+#u", "-", $str);
    }
    public function get_post_date($time, $date)
    {
        $previousTimeStamp = strtotime($time . " " . $date);
        $lastTimeStamp = strtotime(date("Y-m-d h:i:sa"));
        $menos = $lastTimeStamp - $previousTimeStamp;
        $mins = $menos / 60;
        if ($mins < 1) {
            $showing = "ទើបបញ្ចូល";
        } else {
            $minsfinal = floor($mins);
            $secondsfinal = $menos - ($minsfinal * 60);
            $hours = $minsfinal / 60;
            if ($hours < 1) {
                $showing = $minsfinal . " នាទីមុន";
            } else {
                $hoursfinal = floor($hours);
                $minssuperfinal = $minsfinal - ($hoursfinal * 60);
                $days = $hoursfinal / 24;
                if ($days < 1) {
                    $showing = $hoursfinal . " ម៉ោងមុន";
                } else if ($days < 2) {
                    $showing = " ម្សិលមិញ ម៉ោង " . $time;
                } else {
                    $d = date("d", strtotime($date));
                    $m = date("m", strtotime($date));
                    $y = date("Y", strtotime($date));
                    if ($m == 1) {
                        $m = 'មករា';
                    } else if ($m == 2) {
                        $m = 'កុម្ភៈ';
                    } else if ($m == 3) {
                        $m = 'មីនា';
                    } else if ($m == 4) {
                        $m = 'មេសា';
                    } else if ($m == 5) {
                        $m = 'ឧសភា';
                    } else if ($m == 6) {
                        $m = 'មិថុនា';
                    } else if ($m == 7) {
                        $m = 'កក្តដា';
                    } else if ($m == 8) {
                        $m = 'សីហា';
                    } else if ($m == 9) {
                        $m = 'កញ្ញា';
                    } else if ($m == 10) {
                        $m = 'តុលា';
                    } else if ($m == 11) {
                        $m = 'វិច្ឆិកា';
                    } else if ($m == 12) {
                        $m = 'ធ្នូ';
                    }
                    $showing = $d . "-" . $m . "-" . $y . " - ម៉ោង " . $time;
                }
            }
        }
        return $showing;
    }
}
