<?php


/**
 * Base class that represents a query for the 'tblActivityType' table.
 *
 * 
 *
 * @method     TblactivitytypeQuery orderByActivityID($order = Criteria::ASC) Order by the ActivityTypeID column
 * @method     TblactivitytypeQuery orderByActivityName($order = Criteria::ASC) Order by the ActivityName column
 *
 * @method     TblactivitytypeQuery groupByActivityID() Group by the ActivityTypeID column
 * @method     TblactivitytypeQuery groupByActivityName() Group by the ActivityName column
 *
 * @method     TblactivitytypeQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblactivitytypeQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblactivitytypeQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblactivitytype findOne(PropelPDO $con = null) Return the first Tblactivitytype matching the query
 * @method     Tblactivitytype findOneOrCreate(PropelPDO $con = null) Return the first Tblactivitytype matching the query, or a new Tblactivitytype object populated from the query conditions when no match is found
 *
 * @method     Tblactivitytype findOneByActivityID(int $ActivityTypeID) Return the first Tblactivitytype filtered by the ActivityTypeID column
 * @method     Tblactivitytype findOneByActivityName(string $ActivityName) Return the first Tblactivitytype filtered by the ActivityName column
 *
 * @method     array findByActivityID(int $ActivityTypeID) Return Tblactivitytype objects filtered by the ActivityTypeID column
 * @method     array findByActivityName(string $ActivityName) Return Tblactivitytype objects filtered by the ActivityName column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblactivitytypeQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblactivitytypeQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblactivitytype', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblactivitytypeQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblactivitytypeQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblactivitytypeQuery) {
			return $criteria;
		}
		$query = new TblactivitytypeQuery();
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
	 * @return    Tblactivitytype|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblactivitytypePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblactivitytypeQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblactivitytypePeer::ACTIVITYTYPEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblactivitytypeQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblactivitytypePeer::ACTIVITYTYPEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ActivityTypeID column
	 * 
	 * @param     int|array $activityID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblactivitytypeQuery The current query, for fluid interface
	 */
	public function filterByActivityID($activityID = null, $comparison = null)
	{
		if (is_array($activityID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblactivitytypePeer::ACTIVITYTYPEID, $activityID, $comparison);
	}

	/**
	 * Filter the query on the ActivityName column
	 * 
	 * @param     string $activityName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblactivitytypeQuery The current query, for fluid interface
	 */
	public function filterByActivityName($activityName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($activityName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $activityName)) {
				$activityName = str_replace('*', '%', $activityName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblactivitytypePeer::ACTIVITYNAME, $activityName, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblactivitytype $tblactivitytype Object to remove from the list of results
	 *
	 * @return    TblactivitytypeQuery The current query, for fluid interface
	 */
	public function prune($tblactivitytype = null)
	{
		if ($tblactivitytype) {
			$this->addUsingAlias(TblactivitytypePeer::ACTIVITYTYPEID, $tblactivitytype->getActivityID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblactivitytypeQuery
