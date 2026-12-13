<?php

namespace models;

use PDO;

class Invite {
    public $id = 0;
    public $res = false;

    static public function load() {
        $sql = 'SELECT * from invite';
        $query = DB->prepare($sql);
        $query->execute();

        $invites = $query->fetchAll(PDO::FETCH_CLASS, self::class);

        return $invites;
    }

    public function update() {
        $sql = 'UPDATE invite set
            res = :res
        where id = :id';

        $query = DB->prepare($sql);
        $query->execute([
            'id' => $this->id,
            'res' => $this->res ? 1 : 0
        ]);

    }
}