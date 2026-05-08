<?php
include 'db.php';

// Users Table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    fayda_id VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Birth Registrations
$sql_births = "CREATE TABLE IF NOT EXISTS births (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    reg_id VARCHAR(50) NOT NULL UNIQUE,
    user_id INT(11) NOT NULL,
    child_name VARCHAR(255),
    child_name_am VARCHAR(255),
    sex VARCHAR(20),
    dob DATE,
    tob TIME,
    region VARCHAR(100),
    birth_type VARCHAR(100),
    mother_name VARCHAR(255),
    mother_fayda VARCHAR(50),
    father_name VARCHAR(255),
    father_fayda VARCHAR(50),
    hospital VARCHAR(255),
    fac_type VARCHAR(100),
    notes TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

// Death Registrations
$sql_deaths = "CREATE TABLE IF NOT EXISTS deaths (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    reg_id VARCHAR(50) NOT NULL UNIQUE,
    user_id INT(11) NOT NULL,
    deceased_name VARCHAR(255),
    fayda_id VARCHAR(50),
    sex VARCHAR(20),
    dob DATE,
    dod DATE,
    place VARCHAR(255),
    region VARCHAR(100),
    cause VARCHAR(255),
    marital VARCHAR(50),
    informant_name VARCHAR(255),
    informant_fayda VARCHAR(50),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

// Marriage Registrations
$sql_marriages = "CREATE TABLE IF NOT EXISTS marriages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    reg_id VARCHAR(50) NOT NULL UNIQUE,
    user_id INT(11) NOT NULL,
    spouse1 VARCHAR(255),
    fayda1 VARCHAR(50),
    dob1 DATE,
    spouse2 VARCHAR(255),
    fayda2 VARCHAR(50),
    dob2 DATE,
    marriage_date DATE,
    marriage_type VARCHAR(100),
    venue VARCHAR(255),
    officiant VARCHAR(255),
    witness1 VARCHAR(255),
    witness2 VARCHAR(255),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

// Divorce Registrations
$sql_divorces = "CREATE TABLE IF NOT EXISTS divorces (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    reg_id VARCHAR(50) NOT NULL UNIQUE,
    user_id INT(11) NOT NULL,
    party1 VARCHAR(255),
    fayda1 VARCHAR(50),
    party2 VARCHAR(255),
    fayda2 VARCHAR(50),
    court VARCHAR(255),
    case_no VARCHAR(100),
    decree_date DATE,
    marriage_date DATE,
    divorce_type VARCHAR(100),
    grounds TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

$tables = [
    "users" => $sql_users,
    "births" => $sql_births,
    "deaths" => $sql_deaths,
    "marriages" => $sql_marriages,
    "divorces" => $sql_divorces
];

foreach ($tables as $name => $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Table '$name' is ready!<br>";
    } else {
        echo "Error creating table '$name': " . $conn->error . "<br>";
    }
}

$conn->close();
?>
