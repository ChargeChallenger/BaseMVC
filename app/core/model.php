<?php

class Model
{

	protected static $db = null;
	protected $table;
	protected $primaryKey = 'id';

	public function __construct($table_name)
	{
		$this->table = $table_name;

		$this->connect();
	}

	protected function connect()
	{
		if (static::$db === null) {
			try {
				$db = mysqli_connect(
					Database::host(),
					Database::user(),
					Database::password(),
					Database::name()
				);

				if (!$db) {
					throw new Exception("Database connection failed: " . mysqli_connect_error());
				}

				mysqli_set_charset($db, 'utf8mb4');
				static::$db = $db;
			} catch (Exception $e) {
				die("Database error: " . $e->getMessage());
			}
		}
	}

	public function getDB()
	{
		return static::$db;
	}

	public function escape($data)
	{
		return mysqli_real_escape_string(static::$db, $data);
	}

	protected function query($sql)
	{
		$result = mysqli_query(static::$db, $sql);
		if (!$result) {
			throw new Exception("Query failed: " . mysqli_error(static::$db));
		}
		return $result;
	}

	public function find($id)
	{
		$id = $this->escape($id);
		$sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = '{$id}' LIMIT 1";
		$result = $this->query($sql);
		return mysqli_fetch_assoc($result);
	}

	public function all($orderBy = null, $limit = null)
	{
		$sql = "SELECT * FROM {$this->table}";

		if ($orderBy) {
			$sql .= " ORDER BY {$orderBy}";
		}

		if ($limit) {
			$sql .= " LIMIT {$limit}";
		}

		$result = $this->query($sql);
		return mysqli_fetch_all($result, MYSQLI_ASSOC);
	}

	public function where($conditions, $orderBy = null, $limit = null)
	{
		$sql = "SELECT * FROM {$this->table} WHERE ";

		$whereClause = [];
		foreach ($conditions as $field => $value) {
			$field = $this->escape($field);
			$value = $this->escape($value);
			$whereClause[] = "{$field} = '{$value}'";
		}

		$sql .= implode(' AND ', $whereClause);

		if ($orderBy) {
			$sql .= " ORDER BY {$orderBy}";
		}

		if ($limit) {
			$sql .= " LIMIT {$limit}";
		}

		$result = $this->query($sql);
		return mysqli_fetch_all($result, MYSQLI_ASSOC);
	}

	public function create($data)
	{
		$fields = [];
		$values = [];

		foreach ($data as $field => $value) {
			$fields[] = $this->escape($field);
			$values[] = "'" . $this->escape($value) . "'";
		}

		$sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values) . ")";

		$this->query($sql);
		return mysqli_insert_id(static::$db);
	}

	public function update($id, $data)
	{
		$id = $this->escape($id);
		$sets = [];

		foreach ($data as $field => $value) {
			$field = $this->escape($field);
			$value = $this->escape($value);
			$sets[] = "{$field} = '{$value}'";
		}

		$sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . "WHERE {$this->primaryKey} = '{$id}'";

		return $this->query($sql);
	}

	public function delete($id)
	{
		$id = $this->escape($id);
		$sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = '{$id}'";

		return $this->query($sql);
	}

	public function getLastInsertId()
	{
		return mysqli_insert_id(static::$db);
	}
}
