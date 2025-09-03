<?php


header('Content-type: application/json');

require_once 'connect.php';
require_once 'functions.php';

$method = $_SERVER["REQUEST_METHOD"];

$q = $_GET['q'];
$params = explode('/', $q);

$type = $params[0];
$id = $params[1] ?? null;

if($method === "GET"){
    if($type === 'tasks'){
    
        if (isset($id)) {
            getTask($connect, $id);
        } else {
            getTasks($connect);
        }
    }
} elseif ($method === "POST"){
    if ($type === 'tasks'){
        addTask($connect, $_POST);
    }
} elseif ($method === "PUT"){
    if ($type === 'tasks'){
        if(isset($id)){
            $data = file_get_contents('php://input');
            $data = json_decode($data, true);
            editTask($connect, $id, $data);
        }
    }
} elseif ($method === "DELETE"){
    if ($type === 'tasks'){
        if(isset($id)){
            deleteTask($connect, $id);
        }
    };
}


?>


