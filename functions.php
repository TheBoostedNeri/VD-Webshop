<?php
function getCategoriesByGender($conn) {
    $query = "SELECT id, category_name FROM categories ORDER BY category_name ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getGenders($conn) {
    $query = "SELECT * FROM genders";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getGenderIdByName($conn, $name) {
    $stmt = $conn->prepare("SELECT id FROM genders WHERE gender_name = :name");
    $stmt->bindParam(":name", $name);
    $stmt->execute();
    return $stmt->fetchColumn();
}