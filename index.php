<?php
require_once "lib/database_class.php";
require_once "lib/shablon_class.php";

// Клас головної сторінки успадковує абстрактний клас Modules (шаблонізатор)
class Main extends Modules {

	// заголовок сторінки (йде у <title>)
	protected function getTitle() {
		return "Test.Local - Головна сторінка";
	}

	// мета-опис сторінки
	protected function getDescription() {
		return "Сторінка, згенерована власним шаблонізатором на PHP";
	}

	// мета-ключові слова
	protected function getKeywords() {
		return "php, шаблонізатор, шаблони, лабораторна";
	}

	// контент центральної частини сторінки
	protected function getMiddle() {
		// якщо в адресі є ?section=N - показуємо статті цього розділу, інакше всі статті
		if (isset($this->data["section"])) {
			$articles = $this->article->getAllOnSectionID((int)$this->data["section"]);
		} else {
			$articles = $this->article->getAllSortDate();
		}

		$text = "";
		for ($i = 0; $i < count($articles); $i++) {
			$str["title"] = $articles[$i]["title"];
			$str["body"]  = $articles[$i]["body"];
			$str["date"]  = $articles[$i]["date"];
			$text .= $this->getReplaceTemplate($str, "article"); // підстановка даних у шаблон article.tpl
		}

		// якщо статей немає - показуємо системне повідомлення з messages.ini
		if ($text == "") {
			$text = "<h2>" . $this->message->getTitle("UNKNOWN_ERROR") . "</h2>" .
			        "<p>" . $this->message->getText("UNKNOWN_ERROR") . "</p>";
		}
		return $text;
	}
}

$db   = new Database();     // об'єкт роботи з БД
$page = new Main($db);      // об'єкт сторінки
echo $page->getContent();   // виводимо зібрану з шаблонів сторінку
?>
