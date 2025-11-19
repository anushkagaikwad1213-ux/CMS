<?php
require 'db_connect.php';

function create_user($mysqli, $username, $display_name, $password, $role='employee', $email=null) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO users (username, display_name, password, role, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $username, $display_name, $hash, $role, $email);
    $stmt->execute();
    echo "Created user: $display_name<br>";
}

// Owner
create_user($mysqli, 'owneruser', 'Owner User', 'ownerpass123', 'owner', 'owner@example.com');

// Employees
create_user($mysqli, 'alok gaikwad', 'Alok Gaikwad', 'alokpass', 'employee', 'alok@example.com');
create_user($mysqli, 'ramesh gaikwad', 'Ramesh Gaikwad', 'rameshpass', 'employee', 'ramesh@example.com');
create_user($mysqli, 'sayali sakpal', 'Sayali Sakpal', 'sayalipass', 'employee', 'sayali@example.com');
create_user($mysqli, 'ravin shinde', 'Ravin Shinde', 'ravinpass', 'employee', 'ravin@example.com');
create_user($mysqli, 'ashok patil', 'Ashok Patil', 'ashokpass', 'employee', 'ashok@example.com');
create_user($mysqli, 'jyoti kadam', 'Jyoti Kadam', 'jyotipass', 'employee', 'jyoti@example.com');
create_user($mysqli, 'shantanu pandey', 'Shantanu Pandey', 'shantanu123', 'employee', 'shantanu@example.com');
create_user($mysqli, 'ramesh chaudhari', 'Ramesh Chaudhari', 'chaudharipass', 'employee', 'ramesh2@example.com');

echo "<br>All users created successfully!";