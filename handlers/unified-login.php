<?php
header("Content-Type: application/json; charset=UTF-8");
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../class/Auth.php";

$identifier = trim($_POST["identifier"] ?? "");
$password   = (string)($_POST["password"] ?? "");

if ($identifier === "" || $password === "") {
  echo json_encode(["success" => false, "error" => "Email/Student ID and password are required."]);
  exit;
}

$db = new Database();
$conn = $db->connect();

$auth = new Auth($conn);
$res = $auth->attempt($identifier, $password);

if (!$res["success"]) {
  echo json_encode($res);
  exit;
}

$user = $res["user"];
unset($user["password"]);

unset($_SESSION["admin"], $_SESSION["instructor"], $_SESSION["student"]);

if ($res["role"] === "admin") $_SESSION["admin"] = $user;
if ($res["role"] === "instructor") $_SESSION["instructor"] = $user;
if ($res["role"] === "student") $_SESSION["student"] = $user;

$_SESSION["role"] = $res["role"];

echo json_encode([
  "success" => true,
  "role" => $res["role"],
  "redirect" => $res["redirect"],
  "message" => "Welcome!"
]);
