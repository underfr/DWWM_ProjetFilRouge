<?php
include_once "./utils/bdd.php";
function findAllCategory(): array {
    try {
        $request = "SELECT c.id, c.name FROM categories AS c";
        $req = connectBDD()->prepare($request);
        $req->execute();
        return $req->fetchAll(\PDO::FETCH_ASSOC);
    } catch (\Exception $e) {
        throw new \Exception($e->getMessage());
    }
}
