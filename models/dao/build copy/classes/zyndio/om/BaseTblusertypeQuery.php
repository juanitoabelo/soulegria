<?php


/**
 * Base class that represents a query for the 'tblUserType' table.
 *
 * 
 *
 * @method     TblusertypeQuery orderByUserTypeID($order = Criteria::ASC) Order by the UserTypeID column
 * @method     TblusertypeQuery orderByUserTypeDesc($order = Criteria::ASC) Order by the UserTypeDesc column
 *
 * @method     TblusertypeQuery groupByUserTypeID() Group by the UserTypeID column
 * @method     TblusertypeQuery groupByUserTypeDesc() Group by the UserTypeDesc column
 *
 * @method     TblusertypeQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblusertypeQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblusertypeQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblusertype findOne(PropelPDO $con = null) Return the first Tblusertype matching the query
 * @method     Tblusertype findOneOrCreate(PropelPDO $con = null) Return the first Tblusertype matching the query, or a new Tblusertype object populated from the query conditions when no match is found
 *
 * @method     Tblusertype findOneByUserTypeID(int $UserTypeID) Return the first Tblusertype filtered by the UserTypeID column
 * @method     Tblusertype findOneByUserTypeDesc(string $UserTypeDesc) Return the first Tblusertype filtered by the UserTypeDesc column
 *
 * @method     array findByUserTypeID(int $UserTypeID) Return Tblusertype objects filtered by the UserTypeID column
 * @method     array findByUserTypeDesc(string $UserTypeDesc) Return Tblusertype objects filtered by the UserTypeDesc column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblusertypeQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblusertypeQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblusertype', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblusertypeQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblusertypeQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblusertypeQuery) {
			return $criteria;
		}
		$query = new TblusertypeQuery();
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
	 * @return    Tblusertype|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblusertypePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblusertypeQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblusertypePeer::USERTYPEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblusertypeQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblusertypePeer::USERTYPEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the UserTypeID column
	 * 
	 * @param     int|array $userTypeID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusertypeQuery The current query, for fluid interface
	 */
	public function filterByUserTypeID($userTypeID = null, $comparison = null)
	{
		if (is_array($userTypeID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblusertypePeer::USERTYPEID, $userTypeID, $comparison);
	}

	/**
	 * Filter the query on the UserTypeDesc column
	 * 
	 * @param     string $userTypeDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblusertypeQuery The current query, for fluid interface
	 */
	public function filterByUserTypeDesc($userTypeDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($userTypeDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $userTypeDesc)) {
				$userTypeDesc = str_replace('*', '%', $userTypeDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblusertypePeer::USERTYPEDESC, $userTypeDesc, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblusertype $tblusertype Object to remove from the list of results
	 *
	 * @return    TblusertypeQuery The current query, for fluid interface
	 */
	public function prune($tblusertype = null)
	{
		if ($tblusertype) {
			$this->addUsingAlias(TblusertypePeer::USERTYPEID, $tblusertype->getUserTypeID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblusertypeQuery
