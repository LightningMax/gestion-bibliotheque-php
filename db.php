<?php 
namespace App\Db;

use PDO;

class Database {

  private $host;
  private $db;
  private $user;
  private $pwd;
  private $charset;
  private $options;
  private PDO $pdo;

  public function __construct($host, $db, $user, $pwd, $charset, $options ){
    $this->host = $host;
    $this->db = $db;
    $this->user = $user;
    $this->pwd = $pwd;
    $this->charset = $charset;
    $this->options = $options;

    $this->pdo = new PDO("mysql:host=".$this->host.";dbname=".$this->db.";charset=". $this->charset, $this->user, $this->pwd, $this->options);
  }

  public function pdo(){
    return $this->pdo;
  }
}