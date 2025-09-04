<?php
namespace App\Core;

use \App\Core\DatabaseConnection;
use \PDO;

abstract class Model
{
    private $dbc;

    final public function __construct(DatabaseConnection $dbc)
{
    $this->dbc = $dbc;
}

protected function getDatabaseConnection(): DatabaseConnection
{
    return $this->dbc;
}


    final protected function getTableName(): string
    {
        $imeKlase = static::class;

        $matches = [];
        \preg_match('@^App\\\Models\\\((?:[A-Z][a-z]+)+)Model$@', $imeKlase, $matches);

        $grupa = $matches[1];

        $grupaSaDonjomCrtom = \preg_replace('|[A-Z]|', '_$0', $grupa);

        $malimSlovima = strtolower($grupaSaDonjomCrtom);

        $tableName = \substr($malimSlovima, 1);

        return $tableName;
    }

    public function getAll(): array
    {
        $tableName = $this->getTableName();
        $pdo = $this->dbc->getConnection();
        $sql = 'SELECT * FROM ' . $tableName . ';';
        $prep = $pdo->prepare($sql);
        $items = [];

        if ($prep) {
            $res = $prep->execute();

            if ($res) {
                $items = $prep->fetchAll(PDO::FETCH_OBJ);
            }
        }

        return $items;
    }

    public function getById(int $id): ?\stdClass
    {
        $tableName = $this->getTableName();
        $pdo = $this->dbc->getConnection();
        $sql = 'SELECT * FROM ' . $tableName . ' WHERE ' . $tableName . '_id = ?;';
        $prep = $pdo->prepare($sql);
        $item = null;

        if ($prep) {
            $prep->execute([$id]);

            $item = $prep->fetch(PDO::FETCH_OBJ);

            if (!$item) {
                $item = null;
            }
        }

        return $item;
    }

    public function getByIdandUserId(int $id, int $userId): ?\stdClass
    {
        $tableName = $this->getTableName();
        $pdo = $this->dbc->getConnection();
        $sql = 'SELECT * FROM ' . $tableName . ' WHERE ' . $tableName . '_id = ? and user_id= ?;';
        $prep = $pdo->prepare($sql);
        $item = null;

        if ($prep) {
            $prep->execute([$id, $userId]);

            $item = $prep->fetch(PDO::FETCH_OBJ);

            if (!$item) {
                $item = null;
            }
        }

        return $item;
    }

    final protected function isFieldNameValid(string $fieldName)
    {
        return boolval(preg_match('#^[a-z]+[a-z0-9_]*[a-z0-9]$#', $fieldName));
    }

    public function getAllByFieldName(string $fieldName, $value)
    {

        if (!$this->isFieldNameValid(fieldName: $fieldName)) {

            throw new \Exception('Ime polja nije validno!');

        }

        $tableName = $this->getTableName();
        $pdo = $this->dbc->getConnection();
        $sql = 'SELECT * FROM ' . $tableName . ' WHERE ' . $fieldName . '= ?;';
        $prep = $pdo->prepare($sql);
        $items = [];

        if ($prep) {

            $prep->execute([$value]);
            $items = $prep->fetchAll(PDO::FETCH_OBJ);

            if (!$items) {
                $items = [];

            }
        }

        return $items;
    }

    public function getAllByFieldNameTimeSorted(string $fieldName, $value)
    {
        if (!$this->isFieldNameValid($fieldName)) {

            throw new \Exception('Ime polja nije validno!');
        }
        $tableName = $this->getTableName();
        $pdo = $this->dbc->getConnection();
        $sql = 'SELECT * FROM ' . $tableName . ' WHERE ' . $fieldName . '= ? ORDER BY created_at DESC;';
        $prep = $pdo->prepare($sql);
        $items = [];

        if ($prep) {

            $prep->execute([$value]);
            $items = $prep->fetchAll(PDO::FETCH_OBJ);

            if (!$items) {
                $items = [];

            }
        }

        return $items;

    }

    public function getByFieldName(string $fieldName, $value)
    {
        if (!$this->isFieldNameValid($fieldName)) {

            throw new \Exception('Ime polja nije validno!');
        }

        $tableName = $this->getTableName();
        $pdo = $this->dbc->getConnection();
        $sql = 'SELECT * FROM ' . $tableName . ' WHERE ' . $fieldName . '= ?;';
        $prep = $pdo->prepare($sql);
        $item = null;

        if ($prep) {

            $prep->execute([$value]);
            $item = $prep->fetch(PDO::FETCH_OBJ);

            if (!$item) {
                $item = null;

            }
        }

        return $item;
    }

    protected function getFields()
    {

        return [];

    }

    final protected function isFieldNameSupported($name)
    {


        if (!$this->isFieldNameValid($name)) {

            return false;
        }

        $supportedFields = $this->getFields();

        foreach ($supportedFields as $supportedFieldName => $supportedField) {

            if ($supportedFieldName == $name) {

                return true;
            }
        }

        return false;
    }

    final public function add(array $data)
    {

        $supportedFields = $this->getFields();
        $requestedFields = array_keys($data);

        foreach ($requestedFields as $requestedField) {

            if (!$this->isFieldNameSupported($requestedField)) {

                throw new \Exception('Field name' . $requestedField . ' is not supported');
            }

            $requestedValue = $data[$requestedField];

            //To DO
        }

        $tableName = $this->getTableName();

        $nizParova = [];

        foreach ($requestedFields as $requestedFieldName) {

            $nizParova[] = "{$requestedFieldName} = ?";
        }
        $fieldNamesForSQL = implode(', ', $requestedFields);

        $placeHoledrs = str_repeat('? ', count($requestedFields));
        $placeHoledrs = \substr($placeHoledrs, 0, strlen($placeHoledrs) - 1);

        $sql = "INSERT {$tableName}  ({$$fieldNamesForSQL}) VALUES ({$placeHoledrs});";
        $pdo = $this->dbc->getConnection();
        $prep = $pdo->prepare($sql);

        if (!$prep) {

            return false;
        }
        $res = $prep->execute(array_values($data));

        if (!$res) {
            return false;
        }

        return $pdo->lastInsertId();

    }

    final public function editById($id, array $data)
    {

        $supportedFields = $this->getFields();
        $requestedFields = array_keys($data);

        foreach ($requestedFields as $requestedField) {

            if (!$this->isFieldNameSupported($requestedField)) {

                throw new \Exception('Field name' . $requestedField . ' is not supported');
            }

            $requestedValue = $data[$requestedField];

            //To DO
        }

        $tableName = $this->getTableName();

        $nizParova = [];

        foreach ($requestedFields as $requestedFieldName) {

            $nizParova[] = "{$requestedFieldName} = ?";
        }

        $sqlPartNames = implode(', ', $nizParova);
        $sql = "UPDATE {$tableName} SET {$sqlPartNames} WHERE {$tableName}_id = ?;";

        $pdo = $this->dbc->getConnection();
        $prep = $pdo->prepare($sql);

        if (!$prep) {

            return false;
        }

        $vrenostZaUpitnike = array_values($data);
        $vrenostZaUpitnike = $id;
        return $prep->execute($vrenostZaUpitnike);
    } 


    final public function deleteById($id) {
        $tableName = $this->getTableName(); 
        $sql = "DELETE FROM {$tableName} WHERE {$tableName}_id = ?;"; 
        $pdo = $this->dbc->getConnection();
        $prep = $pdo->prepare($sql); 

        if (!$prep) {

            return false;
        } 

        return $prep ->execute( [$id]);


    }
}


