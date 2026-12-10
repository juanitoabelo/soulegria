<?php


/**
 * Base class that represents a query for the 'tblPermissions' table.
 *
 * 
 *
 * @method     TblpermissionsQuery orderByPermissionID($order = Criteria::ASC) Order by the PermissionID column
 * @method     TblpermissionsQuery orderByPermissionName($order = Criteria::ASC) Order by the PermissionName column
 *
 * @method     TblpermissionsQuery groupByPermissionID() Group by the PermissionID column
 * @method     TblpermissionsQuery groupByPermissionName() Group by the PermissionName column
 *
 * @method     TblpermissionsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblpermissionsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblpermissionsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblpermissions findOne(PropelPDO $con = null) Return the first Tblpermissions matching the query
 * @method     Tblpermissions findOneOrCreate(PropelPDO $con = null) Return the first Tblpermissions matching the query, or a new Tblpermissions object populated from the query conditions when no match is found
 *
 * @method     Tblpermissions findOneByPermissionID(int $PermissionID) Return the first Tblpermissions filtered by the PermissionID column
 * @method     Tblpermissions findOneByPermissionName(string $PermissionName) Return the first Tblpermissions filtered by the PermissionName column
 *
 * @method     array findByPermissionID(int $PermissionID) Return Tblpermissions objects filtered by the PermissionID column
 * @method     array findByPermissionName(string $PermissionName) Return Tblpermissions objects filtered by the PermissionName column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblpermissionsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblpermissionsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblpermissions', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblpermissionsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblpermissionsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblpermissionsQuery) {
			return $criteria;
		}
		$query = new TblpermissionsQuery();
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
	 * @return    Tblpermissions|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblpermissionsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblpermissionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblpermissionsPeer::PERMISSIONID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblpermissionsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblpermissionsPeer::PERMISSIONID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the PermissionID column
	 * 
	 * @param     int|array $permissionID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpermissionsQuery The current query, for fluid interface
	 */
	public function filterByPermissionID($permissionID = null, $comparison = null)
	{
		if (is_array($permissionID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblpermissionsPeer::PERMISSIONID, $permissionID, $comparison);
	}

	/**
	 * Filter the query on the PermissionName column
	 * 
	 * @param     string $permissionName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblpermissionsQuery The current query, for fluid interface
	 */
	public function filterByPermissionName($permissionName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($permissionName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $permissionName)) {
				$permissionName = str_replace('*', '%', $permissionName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblpermissionsPeer::PERMISSIONNAME, $permissionName, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblpermissions $tblpermissions Object to remove from the list of results
	 *
	 * @return    TblpermissionsQuery The current query, for fluid interface
	 */
	public function prune($tblpermissions = null)
	{
		if ($tblpermissions) {
			$this->addUsingAlias(TblpermissionsPeer::PERMISSIONID, $tblpermissions->getPermissionID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblpermissionsQuery
