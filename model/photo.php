<?php

include_once "./utils/bdd.php";

function addPhoto(string $name, string $description,
                  string $link,string $alt,bool $visible, 
                  int $idCategory, int $user): void{
    try {
        $request = "INSERT INTO photos(name, description, link, alt, 
        visible, id_category, id_user) VALUES (?,?,?,?,?,?,?)";
        //prépararation de la requête
        $req = connectBDD()->prepare($request);
        //bind param
        $req->bindParam(1, $name, \PDO::PARAM_STR);
        $req->bindParam(2, $description, \PDO::PARAM_STR);
        $req->bindParam(3, $link, \PDO::PARAM_STR);
        $req->bindParam(4, $alt, \PDO::PARAM_STR);
        $req->bindParam(5, $visible, \PDO::PARAM_BOOL);
        $req->bindParam(6, $idCategory, \PDO::PARAM_INT);
        $req->bindParam(7, $user, \PDO::PARAM_INT);
        //éxécution de la requête
        $req->execute();
    } catch(\Exception $e) {
        throw new \Exception("Erreur d'enregistrement en base de données.");
    }
}

function findAllPhotos(): array {
    try {
        $request = "SELECT p.id, p.name,p.description,
        p.link,p.alt,p.visible,p.date_upload,p.id_category,p.id_user,
        c.name as category_name FROM photos p 
        INNER JOIN categories c ON p.id_category = c.id";
        $req = connectBDD()->prepare($request);
        $req->execute();
        return $req->fetchAll(\PDO::FETCH_ASSOC);
    } catch (\Exception $e) {
        throw new \Exception($e->getMessage());
    }
}
