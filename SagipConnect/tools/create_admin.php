<?php
// Run only from a trusted local terminal: php tools/create_admin.php
if(PHP_SAPI!=='cli'){http_response_code(403);exit('Run this script from the command line only.');}
require_once __DIR__.'/../includes/db_connect.php';
echo "SagipConnect – Create authorized administrator\n";
$first=trim(readline('First name: '));$last=trim(readline('Last name: '));$email=strtolower(trim(readline('Email: ')));$username=trim(readline('Username: '));$address=trim(readline('Address: '));$phone=trim(readline('Contact number: '));$password=readline('Password (minimum 12 characters): ');
if(!$first||!$last||!filter_var($email,FILTER_VALIDATE_EMAIL)||!preg_match('/^[A-Za-z0-9_.-]{4,60}$/',$username)||!$address||!$phone||strlen($password)<12){exit("Invalid input or password too short.\n");}
$s=$pdo->prepare('SELECT id FROM users WHERE email=? OR username=?');$s->execute([$email,$username]);if($s->fetch())exit("Email or username already exists.\n");
$s=$pdo->prepare("INSERT INTO users(first_name,last_name,address,contact_number,email,username,password_hash,role) VALUES(?,?,?,?,?,?,?,'admin')");$s->execute([$first,$last,$address,$phone,$email,$username,password_hash($password,PASSWORD_DEFAULT)]);echo "Administrator created successfully. Remove or restrict this script after setup.\n";
