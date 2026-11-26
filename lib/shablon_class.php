<?php
require_once "config_class.php";
require_once "article_class.php";
require_once "section_class.php";
require_once "banner_class.php";
require_once "menu_class.php";
require_once "user_class.php";
require_once "message_class.php";

abstract class Modules { // створено абстрактний клас Modules з основними функціями для роботи з блоками сайту
	protected $config;   // конфігураційні дані, які в даному класі використовуються, що відповідають за обробку своєї частини звичайної сторінки
	protected $article;
	protected $section;
	protected $user;
	protected $menu;
	protected $banner;
	protected $message;
	protected $data;

	public function __construct($db) { // створюємо конструктор, в який передаємо усі об'єкти бази даних
		$this->config  = new Config();
		$this->article = new Article($db);
		$this->section = new Section($db);
		$this->user    = new User($db);
		$this->menu    = new Menu($db);
		$this->banner  = new Banner($db);
		$this->message = new Message();
		$this->data    = $this->secureData($_GET);
	}

	// створюємо функцію, яка збирає значення елементів шаблону файлу main.tpl
	public function getContent() {
		$str["meta_title"] = $this->getTitle();
		$str["meta_desc"]  = $this->getDescription();
		$str["meta_key"]   = $this->getKeywords();
		$str["menu"]       = $this->getMenu();
		$str["auth"]       = $this->getAuth();
		$str["banners"]    = $this->getBanners();
		$str["top"]        = $this->getTop();
		$str["middle"]     = $this->getMiddle();
		$str["bottom"]     = $this->getBottom();
		return $this->getReplaceTemplate($str, "main");
	}

	// створюємо функції для лінків, які присутні в кожному класі, що відповідають за формування контенту цих сторінок
	abstract protected function getTitle();
	abstract protected function getDescription();
	abstract protected function getKeywords();
	abstract protected function getMiddle();

	// створюємо функцію, що формує всі пункти меню та здійснює з'єднання їх за допомогою шаблону menu_item.tpl
	protected function getMenu() {
		$menu = $this->menu->getAll();
		$text = "";
		for ($i = 0; $i < count($menu); $i++) {
			$str["name"] = $menu[$i]["name"];
			$str["link"] = $menu[$i]["link"];
			$text .= $this->getReplaceTemplate($str, "menu_item");
		}
		return $text;
	}

	// створюємо функцію, що формує форму входу на сайт
	protected function getAuth() {
		$str["message_auth"] = "";
		return $this->getReplaceTemplate($str, "form_auth");
	}

	// створюємо функцію, що здійснює обробку банерів із бази даних
	protected function getBanners() {
		$banners = $this->banner->getAll();
		$text = "";
		for ($i = 0; $i < count($banners); $i++) {
			$str["code"] = $banners[$i]["code"];
			$text .= $this->getReplaceTemplate($str, "banner");
		}
		return $text;
	}

	// створюємо функції getTop та getBottom для контенту, який присутній на окремих сторінках сайту
	protected function getTop() {
		return "";
	}

	protected function getBottom() {
		return "";
	}

	// створюємо функцію, яка здійснює перевірку даних на коректність введення та їх екранування
	private function secureData($data) {
		foreach ($data as $key => $value) {
			if (is_array($value)) $this->secureData($value); // якщо значення є масивом - обробляємо рекурсивно
			else $data[$key] = htmlspecialchars($value);
		}
		return $data;
	}

	// створюємо функцію, в яку передають назву шаблону, та що повертає вміст цього шаблону
	protected function getTemplate($name) {
		$str = file_get_contents($this->config->dir_temp . $name . ".tpl");
		return str_replace("%address%", $this->config->address, $str);
	}

	// створюємо функцію, яка дозволяє перетворити всі tpl-файли, підставивши в них потрібні дані
	protected function getReplaceTemplate($str, $template) {
		return $this->getReplaceContent($str, $this->getTemplate($template));
	}

	// допоміжна функція: формує масиви для str_replace (%ключ% => значення)
	private function getReplaceContent($str, $content) {
		$search = array();
		$replace = array();
		$i = 0;
		foreach ($str as $key => $value) {
			$search[$i]  = "%" . $key . "%";
			$replace[$i] = $value;
			$i++;
		}
		return str_replace($search, $replace, $content);
	}
}
?>
