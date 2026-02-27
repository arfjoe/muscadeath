<?php

class Database
{
	public static $_instance;

	private const HOST		= 'localhost';
	private const DBNAME	= 'muscadeath';
	private const USER		= 'root';
	private const PWD		= '';

	public function __construct()
	{
		//	Connexion à la base de données
		try 
		{

			if (self::$_instance === null) {
				self::$_instance = new PDO(
					'mysql:host='.self::HOST.';dbname='.self::DBNAME.';charset=UTF8',
					self::USER,
					self::PWD,
					[
						PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
						PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
					]
				);
				self::$_instance->exec('SET NAMES utf8mb4 COLLATE utf8mb4_general_ci');
			}
		} 
		catch (PDOException $e) 
		{
			echo "Message d'erreur : " . $e->getMessage() . " \nCode erreur : " . $e->getCode();
		}
	}

	/**
	 * Description Requête Insert/Update/Delete
	 * @param string $sql
	 * @param array $values
	 *
	 * @return int Le dernier id inseré en bdd sur cette table
	 */
	public function executeSql($sql, array $values = array())
	{
		if (self::$_instance === null) {
			$this->__construct();
		}
		if (self::$_instance === null) {
			return 0;
		}

		try 
		{
			$query = self::$_instance->prepare($sql);
			$query->execute($values);
		} 
		catch (PDOException $e) 
		{
			echo "Message d'erreur : " . $e->getMessage() . " <br />";
		}

		return self::$_instance->lastInsertId();
	}

	/**
	 * Description Requête Select pour récupérer un ensemble de résultats
	 * @param string $sql
	 * @param array $criteria
	 *
	 * @return array Ensemble de résultats
	 */
	public function findAll($sql, array $criteria = array())
	{
		if (self::$_instance === null) {
			$this->__construct();
		}
		if (self::$_instance === null) {
			return [];
		}

		try 
		{
			$query = self::$_instance->prepare($sql);
			$query->execute($criteria);
		} 
		catch (PDOException $e) 
		{
			echo "Message d'erreur : " . $e->getMessage();
		}

		if (!isset($query)) {
			return [];
		}

		return $query->fetchAll();
	}

	/**
	 * Descritption Requête Select pour récupérer un seul résultat
	 * @param string $sql
	 * @param array $criteria
	 *
	 * @return array Un élément
	 */
	public function findOne($sql, array $criteria = array())
	{
		if (self::$_instance === null) {
			$this->__construct();
		}
		if (self::$_instance === null) {
			return [];
		}

		try 
		{
			$query = self::$_instance->prepare($sql);
			$query->execute($criteria);
		} 
		catch (PDOException $e) 
		{
			echo "Message d'erreur : " . $e->getMessage();
		}

		if (!isset($query)) {
			return [];
		}

		return $query->fetch();
	}
}
