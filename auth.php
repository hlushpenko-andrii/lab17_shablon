<?php
// Обробник форми входу (temp/form_auth.tpl надсилає дані сюди).
// Демонструє спільну роботу класів User (робота з таблицею users)
// та Message (системні повідомлення з lib/text/messages.ini).
require_once "lib/database_class.php";
require_once "lib/user_class.php";
require_once "lib/message_class.php";

$message = new Message();
$db      = new Database();
$user    = new User($db);

$login    = isset($_POST["login"])    ? trim($_POST["login"])    : "";
$password = isset($_POST["password"]) ? md5(trim($_POST["password"])) : "";

if ($login == "") {
	echo "<h2>" . $message->getTitle("UNKNOWN_ERROR") . "</h2>";
	echo "<p>" . $message->getText("UNKNOWN_ERROR") . "</p>";
} else {
	$data = $user->getUserOnLogin($login);
	if (($data) && ($data["password"] == $password)) {
		echo "<h2>Вітаємо, " . htmlspecialchars($data["login"]) . "!</h2>";
		echo "<p>Ви успішно увійшли на сайт. Дата реєстрації: " . date("d.m.Y H:i", $data["regdate"]) . "</p>";
	} else {
		echo "<h2>" . $message->getTitle("UNKNOWN_ERROR") . "</h2>";
		echo "<p>Невірний логін або пароль. " . $message->getText("UNKNOWN_ERROR") . "</p>";
	}
}
echo "<p><a href='index.php'>На головну</a></p>";
?>
