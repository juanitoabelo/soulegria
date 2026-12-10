<?php


/**
 * Base class that represents a query for the 'tblClientActivity' table.
 *
 * 
 *
 * @method     TblclientactivityQuery orderByClientActivityID($order = Criteria::ASC) Order by the ClientActivityID column
 * @method     TblclientactivityQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TblclientactivityQuery orderByActivityType($order = Criteria::ASC) Order by the ActivityType column
 * @method     TblclientactivityQuery orderByActivityDate($order = Criteria::ASC) Order by the ActivityDate column
 * @method     TblclientactivityQuery orderByActivityText($order = Criteria::ASC) Order by the ActivityText column
 *
 * @method     TblclientactivityQuery groupByClientActivityID() Group by the ClientActivityID column
 * @method     TblclientactivityQuery groupByClientID() Group by the ClientID column
 * @method     TblclientactivityQuery groupByActivityType() Group by the ActivityType column
 * @method     TblclientactivityQuery groupByActivityDate() Group by the ActivityDate column
 * @method     TblclientactivityQuery groupByActivityText() Group by the ActivityText column
 *
 * @method     TblclientactivityQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblclientactivityQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblclientactivityQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblclientactivity findOne(PropelPDO $con = null) Return the first Tblclientactivity matching the query
 * @method     Tblclientactivity findOneOrCreate(PropelPDO $con = null) Return the first Tblclientactivity matching the query, or a new Tblclientactivity object populated from the query conditions when no match is found
 *
 * @method     Tblclientactivity findOneByClientActivityID(int $ClientActivityID) Return the first Tblclientactivity filtered by the ClientActivityID column
 * @method     Tblclientactivity findOneByClientID(int $ClientID) Return the first Tblclientactivity filtered by the ClientID column
 * @method     Tblclientactivity findOneByActivityType(int $ActivityType) Return the first Tblclientactivity filtered by the ActivityType column
 * @method     Tblclientactivity findOneByActivityDate(string $ActivityDate) Return the first Tblclientactivity filtered by the ActivityDate column
 * @method     Tblclientactivity findOneByActivityText(string $ActivityText) Return the first Tblclientactivity filtered by the ActivityText column
 *
 * @method     array findByClientActivityID(int $ClientActivityID) Return Tblclientactivity objects filtered by the ClientActivityID column
 * @method     array findByClientID(int $ClientID) Return Tblclientactivity objects filtered by the ClientID column
 * @method     array findByActivityType(int $ActivityType) Return Tblclientactivity objects filtered by the ActivityType column
 * @method     array findByActivityDate(string $ActivityDate) Return Tblclientactivity objects filtered by the ActivityDate column
 * @method     array findByActivityText(string $ActivityText) Return Tblclientactivity objects filtered by the ActivityText column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientactivityQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblclientactivityQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblclientactivity', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblclientactivityQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblclientactivityQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblclientactivityQuery) {
			return $criteria;
		}
		$query = new TblclientactivityQuery();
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
	 * @return    Tblclientactivity|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblclientactivityPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblclientactivityPeer::CLIENTACTIVITYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblclientactivityPeer::CLIENTACTIVITYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ClientActivityID column
	 * 
	 * @param     int|array $clientActivityID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function filterByClientActivityID($clientActivityID = null, $comparison = null)
	{
		if (is_array($clientActivityID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblclientactivityPeer::CLIENTACTIVITYID, $clientActivityID, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TblclientactivityPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TblclientactivityPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientactivityPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the ActivityType column
	 * 
	 * @param     int|array $activityType The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function filterByActivityType($activityType = null, $comparison = null)
	{
		if (is_array($activityType)) {
			$useMinMax = false;
			if (isset($activityType['min'])) {
				$this->addUsingAlias(TblclientactivityPeer::ACTIVITYTYPE, $activityType['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($activityType['max'])) {
				$this->addUsingAlias(TblclientactivityPeer::ACTIVITYTYPE, $activityType['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientactivityPeer::ACTIVITYTYPE, $activityType, $comparison);
	}

	/**
	 * Filter the query on the ActivityDate column
	 * 
	 * @param     string|array $activityDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function filterByActivityDate($activityDate = null, $comparison = null)
	{
		if (is_array($activityDate)) {
			$useMinMax = false;
			if (isset($activityDate['min'])) {
				$this->addUsingAlias(TblclientactivityPeer::ACTIVITYDATE, $activityDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($activityDate['max'])) {
				$this->addUsingAlias(TblclientactivityPeer::ACTIVITYDATE, $activityDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientactivityPeer::ACTIVITYDATE, $activityDate, $comparison);
	}

	/**
	 * Filter the query on the ActivityText column
	 * 
	 * @param     string $activityText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function filterByActivityText($activityText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($activityText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $activityText)) {
				$activityText = str_replace('*', '%', $activityText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientactivityPeer::ACTIVITYTEXT, $activityText, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblclientactivity $tblclientactivity Object to remove from the list of results
	 *
	 * @return    TblclientactivityQuery The current query, for fluid interface
	 */
	public function prune($tblclientactivity = null)
	{
		if ($tblclientactivity) {
			$this->addUsingAlias(TblclientactivityPeer::CLIENTACTIVITYID, $tblclientactivity->getClientActivityID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblclientactivityQuery
