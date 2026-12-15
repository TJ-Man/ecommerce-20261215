<?php
namespace app\models;

use PDO;
    class categorie{
        public function __construct(private PDO $db)
        {
        }
        function liste_categories() {
            return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
        }
    }



?>