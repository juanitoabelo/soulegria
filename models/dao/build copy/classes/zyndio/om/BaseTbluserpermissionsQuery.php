<?php


/**
 * Base class that represents a query for the 'tblUserPermissions' table.
 *
 * 
 *
 * @method     TbluserpermissionsQuery orderByUserPermissionID($order = Criteria::ASC) Order by the UserPermissionID column
 * @method     TbluserpermissionsQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TbluserpermissionsQuery orderByPermissionID($order = Criteria::ASC) Order by the PermissionID column
 *
 * @method     TbluserpermissionsQuery groupByUserPermissionID() Group by the UserPermissionID column
 * @method     TbluserpermissionsQuery groupByUserID() Group by the UserID column
 * @method     TbluserpermissionsQuery groupByPermissionID() Group by the PermissionID column
 *
 * @method     TbluserpermissionsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbluserpermissionsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbluserpermissionsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbluserpermissions findOne(PropelPDO $con = null) Return the first Tbluserpermissions matching the query
 * @method     Tbluserpermissions findOneOrCreate(PropelPDO $con = null) Return the first Tbluserpermissions matching the query, or a new Tbluserpermissions object populated from the query conditions when no match is found
 *
 * @method     Tbluserpermissions findOneByUserPermissionID(int $UserPermissionID) Return the first Tbluserpermissions filtered by the UserPermissionID column
 * @method     Tbluserpermissions findOneByUserID(int $UserID) Return the first Tbluserpermissions filtered by the UserID column
 * @method     Tbluserpermissions findOneByPermissionID(int $PermissionID) Return the first Tbluserpermissions filtered by the PermissionID column
 *
 * @method     array findByUserPermissionID(int $UserPermissionID) Return Tbluserpermissions objects filtered by the UserPermissionID column
 * @method     array findByUserID(int $UserID) Return Tbluserpermissions objects filtered by the UserID column
 * @method     array findByPermissionID(int $PermissionID) Return Tbluserpermissions objects filtered by the PermissionID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbluserpermissionsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbluserpermissionsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbluserpermissions', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbluserpermissionsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbluserpermissionsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbluserpermissionsQuery) {
			return $criteria;
		}
		$query = new TbluserpermissionsQuery();
		if (null !== $modelAlias) {
			$query->setModelAlias($modelAlias);
		}
		if ($criteria instanceof Criteria) {
			$query->mergeWith($criteria);
		}
		return $query;
	}

	/**
	 * Find object by primary key
	 * Use instance pooling to avoid a database query if the object exists
	 * <code>
	 * $obj  = $c->findPk(12, $con);
	 * </code>
	 * @param     mixed $key Primary key to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    Tbluserpermissions|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbluserpermissionsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
			// the object is alredy in the instance pool
			return $obj;
		} else {
			// the object has not been requested yet, or the formatter is not an object formatter
			$criteria = $this->isKeepQuery() ? clone $this : $this;
			$stmt = $criteria
				->filterByPrimaryKey($key)
				->getSelectStatement($con);
			return $criteria->getFormatter()->init($criteria)->formatOne($stmt);
		}
	}

	/**
	 * Find objects by primary key
	 * <code>
	 * $objs = $c->findPks(array(12, 56, 832), $con);
	 * </code>
	 * @param     array $keys Primary keys to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    PropelObjectCollection|array|mixed the list of results, formatted by the current formatter
	 */
	public function findPks($keys, $con = null)
	{	
		$criteria = $this->isKeepQuery() ? clone $this : $this;
		return $this
			->filterByPrimaryKeys($keys)
			->find($con);
	}

	/**
	 * Filter the query by primary key
	 *
	 * @param     mixed $key Primary key to use for the query
	 *
	 * @return    TbluserpermissionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbluserpermissionsPeer::USERPERMISSIONID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbluserpermissionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbluserpermissionsPeer::USERPERMISSIONID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the UserPermissionID column
	 * 
	 * @param     int|array $userPermissionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbluserpermissionsQuery The current query, for fluid interface
	 */
	public function filterByUserPermissionID($userPermissionID = null, $comparison = null)
	{
		if (is_array($userPermissionID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbluserpermissionsPeer::USERPERMISSIONID, $userPermissionID, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbluserpermissionsQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TbluserpermissionsPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TbluserpermissionsPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbluserpermissionsPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the PermissionID column
	 * 
	 * @param     int|array $permissionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbluserpermissionsQuery The current query, for fluid interface
	 */
	public function filterByPermissionID($permissionID = null, $comparison = null)
	{
		if (is_array($permissionID)) {
			$useMinMax = false;
			if (isset($permissionID['min'])) {
				$this->addUsingAlias(TbluserpermissionsPeer::PERMISSIONID, $permissionID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($permissionID['max'])) {
				$this->addUsingAlias(TbluserpermissionsPeer::PERMISSIONID, $permissionID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbluserpermissionsPeer::PERMISSIONID, $permissionID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbluserpermissions $tbluserpermissions Object to remove from the list of results
	 *
	 * @return    TbluserpermissionsQuery The current query, for fluid interface
	 */
	public function prune($tbluserpermissions = null)
	{
		if ($tbluserpermissions) {
			$this->addUsingAlias(TbluserpermissionsPeer::USERPERMISSIONID, $tbluserpermissions->getUserPermissionID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbluserpermissionsQuery
