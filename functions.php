<?php
    function getTasks($connect){
         $tasks = mysqli_query($connect, "SELECT * FROM `tasks`");

        $tasksList = [];

        while($task = mysqli_fetch_assoc($tasks)){
            $tasksList[] = $task;
        }

        echo json_encode($tasksList);
    }


    function getTask($connect, $id){
        $task = mysqli_query($connect, "SELECT * FROM `tasks` WHERE `id` = $id");

        if(mysqli_num_rows($task) === 0){
            $res = [
                "status" => false,
                "message" => "Задача не найдена"
            ];
            echo json_encode($res);
            http_response_code(404);
        } else{
            $task = mysqli_fetch_assoc($task);
            echo json_encode($task);
        }
    }

    function addTask($connect, $data){
        
        $title = $data['title'];
        $description = $data['description'];
        $status = $data['status'];

        
        if (!$title || !$description || !$status){
            $res = [
            "status" => false,
            "message" => "Некоторые данные не заполнены"
        ];

        echo json_encode($res);
        http_response_code(400);

        } else {
            mysqli_query($connect, "INSERT INTO `tasks` (`id`, `title`, `description`, `status`) VALUES (NULL, '$title', '$description', '$status')");
            $res = [
                "status" => true,
                "message" => "Задача добавлена успешно",
                "id" => mysqli_insert_id($connect)
            ];
    
            echo json_encode($res);
            http_response_code(201);
        }
    }

    function editTask($connect, $id, $data){
        $title = $data['title'];
        $description = $data['description'];
        $status = $data['status'];

        if (!$title || !$description || !$status){
            $res = [
            "status" => false,
            "message" => "Некоторые поля не заполнены"
        ];

        echo json_encode($res);
        http_response_code(400);

        } else {
            mysqli_query($connect, "UPDATE `tasks` SET `title` = '$title', `description` = '$description', `status` = '$status' WHERE `tasks`.`id` = '$id'");
            $res = [
                "status" => true,
                "message" => "Задача успешно обновлена"
            ];
    
            echo json_encode($res);
            http_response_code(200);
        }


    }

    function deleteTask($connect, $id){
        mysqli_query($connect, "DELETE FROM tasks WHERE `tasks`.`id` = $id");

        $res = [
            "status" => true,
            "message" => "Задача успешно удалена"
        ];

        echo json_encode($res);
        http_response_code(200);

    }

    
?>