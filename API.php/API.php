<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Method:POST");
$data = [
    ['id' => 1, "name" => "Reaksmey", "email" => "reaksmey@gmail.com"],
    ["id" => 2, "name" => "Bora", "email" => "bora@gmail.com"]
];
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    foreach ($data as $row) {
        if ($row['id' == $id]) {
            echo json_encode($row, JSON_PRETTY_PRINT);
            exit;
        }
    }
    echo json_encode(["error" => "User not found "], JSON_PRETTY_PRINT);
} else {
    echo json_encode($data, JSON_PRETTY_PRINT);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data["name"]) && isset($data["email"])) {
        $newUser = [
            "id" => rand(3, 100),
            "name" => $data["name"],
            "email" => $data["email"]
        ];
        echo json_encode(["message" => "User added successfully", "user" => $newUser]);
    } else {
        echo json_encode(["error" => "Missing required field"]);
    }
}
header("Access-Control-Allow-Methods:DELETE");
