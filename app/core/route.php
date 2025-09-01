<?php

class Route
{
	private static $defaultController = 'Home';
	private static $defaultAction = 'index';

	static function start()
	{
		$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
		$segments = array_filter(explode('/', $uri));

		$segments = array_values($segments);

		$controllerName = self::$defaultController;
		$actionName = self::$defaultAction;
		$isAdmin = false;

		if (!empty($segments)) {
			if ($segments[0] === 'admin') {
				$isAdmin = true;
				array_shift($segments);
			}

			if (!empty($segments[0])) {
				$controllerName = ucfirst($segments[0]);
			}

			if (!empty($segments[1])) {
				$actionName = $segments[1];
			}
		}

		if ($isAdmin) {
			$actionName = 'admin_' . $actionName;
		}

		$controllerClass = $controllerName . 'Controller';
		$controllerFile = "app/controllers/{$controllerClass}.php";

		// var_dump($controllerFile);
		// die();

		if (!file_exists($controllerFile)) {
			self::error404();
			return;
		}

		require_once $controllerFile;

		if (!class_exists($controllerClass)) {
			self::error404();
			return;
		}

		$controller = new $controllerClass();

		if (!method_exists($controller, $actionName)) {
			self::error404();
			return;
		}

		$controller->$actionName();
	}

	static function error404()
	{
		http_response_code(404);
		$view = new View();
		$view->generate('404_view.php');
		exit;
	}

	static function redirect($path)
	{
		$host = 'http://' . $_SERVER['HTTP_HOST'] . '/';
		$location = $host . $path;
		header('Location: ' . $location);
		exit;
	}

	/**
	 * Проверка, является ли маршрут админским
	 */
	public static function isAdmin()
	{
		$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
		$segments = array_filter(explode('/', $uri));
		return !empty($segments) && $segments[0] === 'admin';
	}
}
