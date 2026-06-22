<?php
namespace Libs\Database;
use PDOException;
class Userstable{
    private $db = null;
    public function __construct(MySQL $db){
        $this->db = $db->connect();
    }
    public function insert($data){
        try{
            $query ="INSERT INTO users(name,email,phone,address,password,role_id,created_at) VALUES(:name,:email,:phone,:address,:password,:role_id,NOW())";
            $statement = $this->db->prepare($query);
            $statement->execute($data);

            return $this->db->lastInsertId();
        }catch(PDOException $e){
            return $e->getMessage();
        }
    }
    public function getAll(){
       try{
         $statement = $this->db->query("SELECT users.*,roles.name AS role,roles.value FROM users LEFT JOIN roles ON users.role_id=roles.id ORDER BY users.id ASC");
        return $statement->fetchAll();
       }catch(PDOException $e){
        return $e->getMessage();
       }
    }
    public function getCount($search = ''){
        try{
            if($search){
                $q = "%$search%";
                $stmt = $this->db->prepare("SELECT COUNT(*) FROM users LEFT JOIN roles ON users.role_id=roles.id WHERE users.name LIKE :q OR users.email LIKE :q OR roles.name LIKE :q");
                $stmt->execute(['q'=>$q]);
            }else{
                $stmt = $this->db->query("SELECT COUNT(*) FROM users");
            }
            return (int)$stmt->fetchColumn();
        }catch(PDOException $e){ return 0; }
    }
    public function getFiltered($search = '', $limit = 10, $offset = 0){
        try{
            $base = "SELECT users.*,roles.name AS role,roles.value FROM users LEFT JOIN roles ON users.role_id=roles.id";
            if($search){
                $q = "%$search%";
                $stmt = $this->db->prepare("$base WHERE users.name LIKE :q OR users.email LIKE :q OR roles.name LIKE :q ORDER BY users.id ASC LIMIT :lim OFFSET :off");
                $stmt->bindValue(':q', $q);
                $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
                $stmt->bindValue(':off', $offset, \PDO::PARAM_INT);
                $stmt->execute();
            }else{
                $stmt = $this->db->prepare("$base ORDER BY users.id ASC LIMIT :lim OFFSET :off");
                $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
                $stmt->bindValue(':off', $offset, \PDO::PARAM_INT);
                $stmt->execute();
            }
            return $stmt->fetchAll();
        }catch(PDOException $e){ return []; }
    }
    public function updateProfile($id, $name, $phone, $address){
        $statement = $this->db->prepare("UPDATE users SET name=:name, phone=:phone, address=:address WHERE id=:id");
        $statement->execute([
            'name'    => $name,
            'phone'   => $phone,
            'address' => $address,
            'id'      => $id
        ]);
        return $statement->rowCount();
    }
    public function findByEmailAndPassword($email,$password){
        $statement = $this->db->prepare("SELECT users.*,roles.name AS role,roles.value FROM users LEFT JOIN roles ON users.role_id=roles.id WHERE email=:email AND password=:password");
        $statement->execute([
            'email' => $email,
            'password' => $password
        ]);
        $row= $statement->fetch();
        return $row ?? false;
    }
    public function updatePhoto($id,$name){
        $statement = $this->db->prepare("UPDATE users SET photo=:name WHERE id=:id");
        $statement->execute([
            'name' => $name,
            'id' => $id
        ]);
        return $statement->rowCount();
    }
    public function suspend($id){
        $statement = $this->db->prepare("UPDATE users SET suspended=1 WHERE id=:id");
        $statement->execute([
            'id' => $id
        ]);
        return $statement->rowCount();
    }
    public function unsuspend($id){
        $statement = $this->db->prepare("UPDATE users SET suspended=0 WHERE id=:id");
        $statement->execute([
            'id' => $id
        ]);
        return $statement->rowCount();
    }
    public function changeRole($id,$role){
        $statement = $this->db->prepare("UPDATE users SET role_id=:role WHERE id=:id");
        $statement->execute([
            'id' => $id,
            'role' => $role,
        ]);
        return $statement->rowCount();
    }
    public function delete($id){
        $statement = $this->db->prepare("DELETE FROM users WHERE id=:id");
        $statement->execute([
            'id' => $id
        ]);
        return $statement->rowCount();
    }
}