<?php

// Sample user data
$users = [
    1 => ["name" => "John", "age" => 20, "contact" => "09171234567", "email" => "john@gmail.com"],
    2 => ["name" => "Anna", "age" => 22, "contact" => "09182345678", "email" => "anna@gmail.com"],
    3 => ["name" => "Mike", "age" => 25, "contact" => "09193456789", "email" => "mike@gmail.com"],
    4 => ["name" => "Sarah", "age" => 19, "contact" => "09204567890", "email" => "sarah@gmail.com"],
    5 => ["name" => "David", "age" => 23, "contact" => "09215678901", "email" => "david@gmail.com"],
    6 => ["name" => "Emma", "age" => 21, "contact" => "09226789012", "email" => "emma@gmail.com"],
    7 => ["name" => "Chris", "age" => 24, "contact" => "09237890123", "email" => "chris@gmail.com"],
    8 => ["name" => "Sophia", "age" => 20, "contact" => "09248901234", "email" => "sophia@gmail.com"],
    9 => ["name" => "James", "age" => 26, "contact" => "09259012345", "email" => "james@gmail.com"],
    10 => ["name" => "Liam", "age" => 18, "contact" => "09260123456", "email" => "liam@gmail.com"]
];

$id = $_GET['id'];

if (array_key_exists($id, $users)) {
    echo "Name: " . $users[$id]["name"] . "<br>";
    echo "Age: " . $users[$id]["age"] . "<br>";
    echo "Contact: " . $users[$id]["contact"] . "<br>";
    echo "Email: " . $users[$id]["email"];
} else {
    echo "User not found.";
}

?>