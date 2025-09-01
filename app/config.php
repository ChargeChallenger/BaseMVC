<?php

// $link = mysqli_connect('localhost', 'root', 'root', 'igor');
// $sql = "SELECT * FROM positions";
// $result = $link->query($sql);
// $data = $result->fetch_assoc();

class Database
{
	const DB_HOST = 'localhost';
	const DB_NAME = "clownmvc_dev";
	const DB_USER = "root";
	const DB_PASSWORD = "root";

	public static function host()
	{
		return getenv('DB_HOST') ?: self::DB_HOST;
	}

	public static function name()
	{
		return getenv('DB_NAME') ?: self::DB_NAME;
	}

	public static function user()
	{
		return getenv('DB_USER') ?: self::DB_USER;
	}

	public static function password()
	{
		return getenv('DB_PASSWORD') ?: self::DB_PASSWORD;
	}
}
