<?php 

require "../lib/class.Banco.php";
require "../models/class.Usuario.php";
session_start();


class UsuarioDAO {
    private $pdo;

    function __construct(){$this->pdo = Banco::getConexao();}

    function getById($id){
    $sql = 'SELECT id, nome,google_id,email FROM Usuarios WHERE id = :id';
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

    function getAll(){
        $sql = 'select * from Usuarios';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, Usuario::class);
        $Usuarios = $stmt->fetchAll();

        return $Usuarios ?? [];
    }
    function insert(Usuario $Usuario){
        $sql = 'insert into Usuarios values (null, :nome, :email, :google_id)';
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([
            'nome' => $Usuario->getNome(),
            'email' => $Usuario->getEmail(),
            'google_id' => $Usuario->getGoogleId()
        ]);
        if($result){
            $id = $this->pdo->lastInsertId();
            return $this->getById($id) ?? [];
        }
    }

   function update($id, Usuario $Usuario){
    $sql = 'UPDATE Usuarios 
            SET nome = :nome, email = :email, google_id = :google_id 
            WHERE id = :id';
           

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'id' => $id,
        'nome' => $Usuario->getNome(),
        'email' => $Usuario->getEmail(),
        'google_id' => $Usuario->getGoogleId()
    ]);

    return $this->getById($id);
}

}