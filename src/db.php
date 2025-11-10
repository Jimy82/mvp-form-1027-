<?php
function getDBConnection(){

$host = 'mysql';

$db = 'mvp\_db';

	$user = 'root';

	$pass = 'rootpass';

    $dbname = 'mvp_db';

	$charset = 'utf8mb4';



	$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";



	try{

		$pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;

	} catch (Exception $e) {

		var_dump("Error de conexión: " . $e->getMessage());die;

	}

}
?>