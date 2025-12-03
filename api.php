
<!-- funkcje znajduja sie w lini 46 i 71 -->


<?php
$JSONData = file_get_contents('php://input');
header('Content-Type: application/json');

if($JSONData){
    $con = new mysqli("localhost", "root", "", "crud");

    if ($con->connect_error){
        echo json_encode([
            'status' => 'error',
            'message' => 'Problem z połączeniem z bazą danych.'
        ]);
        exit();
    }
}

$data = json_decode($JSONData);

switch($data->action){
    case 'delete':
        $id = $data->id;
        echo json_encode(deleteRow($con, $id));
        break;
    case 'insert':
        $name = $data->name;
        $lastname = $data->lastname;
        $avatar = $data->avatar;
        echo json_encode(insertUser($con, $name, $lastname, $avatar));
        break;
    case 'update':
        $id = $data->id;
        $name = $data->name;
        $lastname = $data->lastname;
        $avatar = $data->avatar;
        echo json_encode(updateUser($con, $id, $name, $lastname, $avatar));
        break;
    default:
        echo json_encode([
            'status' => 'error',
            'message' => 'Nieznana akcja.'
        ]);
        break;
}

// FUNKCJA INSERT
function insertUser($con, $name, $lastname, $avatar){
    $name = $con->real_escape_string($name);
    $lastname = $con->real_escape_string($lastname);
    $avatar = $con->real_escape_string($avatar);
    
    $sql = "INSERT INTO users (name, lastname, avatar) VALUES ('$name', '$lastname', '$avatar')";
    
    if($con->query($sql)){
        return [
            'status' => 'success',
            'message' => 'Użytkownik został dodany.'
        ];
    } else {
        return [
            'status' => 'error',
            'message' => 'Błąd podczas dodawania: ' . $con->error
        ];
    }
}

//FUNKCJA UPDATE
function updateUser($con, $id, $name, $lastname, $avatar){
    $id = (int)$id;
    $name = $con->real_escape_string($name);
    $lastname = $con->real_escape_string($lastname);
    $avatar = $con->real_escape_string($avatar);
    
    $sql = "UPDATE users SET name='$name', lastname='$lastname', avatar='$avatar' WHERE id=$id";
    
    if($con->query($sql)){
        if($con->affected_rows > 0){
            return [
                'status' => 'success',
                'message' => 'Dane zostały zaktualizowane.'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'Nie znaleziono użytkownika.'
            ];
        }
    } else {
        return [
            'status' => 'error',
            'message' => 'Błąd podczas aktualizacji: ' . $con->error
        ];
    }
}

function deleteRow($con, $id){
    $count = countRows($con);
    $sql = "DELETE FROM users WHERE id = ".$id;
    $con->query($sql);
    $newCount = countRows($con);
    if($newCount < $count){
        return [
        'status' => 'success',
        'message' => 'Udało się usunąć wskazany rekord.'
        ];
    } else {
        return [
            'status' => 'error',
            'message' => 'Nie udało się usunąć wskazanego rekordu.'
        ];
    }
}

function countRows($con){
    $sql = 'SELECT COUNT(*) AS "total" FROM users';
    $result = $con->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}
