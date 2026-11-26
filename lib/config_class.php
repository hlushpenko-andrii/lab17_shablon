<?php
// Клас конфігурації сайту (Рисунок 13 методички)
class Config {
	var $sitename   = "Test.Local";               // Назва сайту
	var $address    = "http://localhost/lab17_shablon/"; // Адреса сайту (папка відносно кореня сервера)
	var $secret     = "it_prof1";                 // Секретне слово для покращення безпеки сайту
	var $host       = "localhost";                // Адреса хоста
	var $db         = "hlushpenko";                   // Ім'я створеної бази даних
	var $db_prefix  = "q_";                       // Префікс для таблиць бази даних
	var $user       = "root";                     // Логін адміністратора MySQL
	var $password   = "";                         // Пароль адміністратора MySQL (у Laragon за замовчуванням порожній)
	var $adminname  = "Глушпенко Андрій";         // Ім'я адміністратора
	var $adminmail  = "admin@test.local";         // E-mail адміністратора

	var $dir_text   = "lib/text/";                // Папка для розміщення повідомлень про роботу сайту
	var $dir_temp   = "temp/";                    // Шлях до папки з розміщенням темплейтів
	var $count_blog = 3;                          // Кількість матеріалів на сторінці
	var $min_login  = 5;                          // Мінімальна кількість символів логіна
	var $max_login  = 7;                          // Максимальна довжина логіна
}
?>
