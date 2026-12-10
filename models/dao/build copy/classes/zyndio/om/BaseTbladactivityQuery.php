<?php


/**
 * Base class that represents a query for the 'tblAdActivity' table.
 *
 * 
 *
 * @method     TbladactivityQuery orderByAdActivityID($order = Criteria::ASC) Order by the AdActivityID column
 * @method     TbladactivityQuery orderByIsView($order = Criteria::ASC) Order by the IsView column
 * @method     TbladactivityQuery orderByIsClick($order = Criteria::ASC) Order by the IsClick column
 * @method     TbladactivityQuery orderByIPAddress($order = Criteria::ASC) Order by the IPAddress column
 * @method     TbladactivityQuery orderByAdID($order = Criteria::ASC) Order by the AdID column
 * @method     TbladactivityQuery orderByActivityDate($order = Criteria::ASC) Order by the ActivityDate column
 *
 * @method     TbladactivityQuery groupByAdActivityID() Group by the AdActivityID column
 * @method     TbladactivityQuery groupByIsView() Group by the IsView column
 * @method     TbladactivityQuery groupByIsClick() Group by the IsClick column
 * @method     TbladactivityQuery groupByIPAddress() Group by the IPAddress column
 * @method     TbladactivityQuery groupByAdID() Group by the AdID column
 * @method     TbladactivityQuery groupByActivityDate() Group by the ActivityDate column
 *
 * @method     TbladactivityQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbladactivityQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbladactivityQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbladactivity findOne(PropelPDO $con = null) Return the first Tbladactivity matching the query
 * @method     Tbladactivity findOneOrCreate(PropelPDO $con = null) Return the first Tbladactivity matching the query, or a new Tbladactivity object populated from the query conditions when no match is found
 *
 * @method     Tbladactivity findOneByAdActivityID(int $AdActivityID) Return the first Tbladactivity filtered by the AdActivityID column
 * @method     Tbladactivity findOneByIsView(int $IsView) Return the first Tbladactivity filtered by the IsView column
 * @method     Tbladactivity findOneByIsClick(int $IsClick) Return the first Tbladactivity filtered by the IsClick column
 * @method     Tbladactivity findOneByIPAddress(string $IPAddress) Return the first Tbladactivity filtered by the IPAddress column
 * @method     Tbladactivity findOneByAdID(int $AdID) Return the first Tbladactivity filtered by the AdID column
 * @method     Tbladactivity findOneByActivityDate(string $ActivityDate) Return the first Tbladactivity filtered by the ActivityDate column
 *
 * @method     array findByAdActivityID(int $AdActivityID) Return Tbladactivity objects filtered by the AdActivityID column
 * @method     array findByIsView(int $IsView) Return Tbladactivity objects filtered by the IsView column
 * @method     array findByIsClick(int $IsClick) Return Tbladactivity objects filtered by the IsClick column
 * @method     array findByIPAddress(string $IPAddress) Return Tbladactivity objects filtered by the IPAddress column
 * @method     array findByAdID(int $AdID) Return Tbladactivity objects filtered by the AdID column
 * @method     array findByActivityDate(string $ActivityDate) Return Tbladactivity objects filtered by the ActivityDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbladactivityQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbladactivityQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbladactivity', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbladactivityQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbladactivityQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbladactivityQuery) {
			return $criteria;
		}
		$query = new TbladactivityQuery();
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
	 * @return    Tbladactivity|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbladactivityPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbladactivityPeer::ADACTIVITYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbladactivityPeer::ADACTIVITYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the AdActivityID column
	 * 
	 * @param     int|array $adActivityID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByAdActivityID($adActivityID = null, $comparison = null)
	{
		if (is_array($adActivityID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbladactivityPeer::ADACTIVITYID, $adActivityID, $comparison);
	}

	/**
	 * Filter the query on the IsView column
	 * 
	 * @param     int|array $isView The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByIsView($isView = null, $comparison = null)
	{
		if (is_array($isView)) {
			$useMinMax = false;
			if (isset($isView['min'])) {
				$this->addUsingAlias(TbladactivityPeer::ISVIEW, $isView['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isView['max'])) {
				$this->addUsingAlias(TbladactivityPeer::ISVIEW, $isView['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladactivityPeer::ISVIEW, $isView, $comparison);
	}

	/**
	 * Filter the query on the IsClick column
	 * 
	 * @param     int|array $isClick The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByIsClick($isClick = null, $comparison = null)
	{
		if (is_array($isClick)) {
			$useMinMax = false;
			if (isset($isClick['min'])) {
				$this->addUsingAlias(TbladactivityPeer::ISCLICK, $isClick['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isClick['max'])) {
				$this->addUsingAlias(TbladactivityPeer::ISCLICK, $isClick['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladactivityPeer::ISCLICK, $isClick, $comparison);
	}

	/**
	 * Filter the query on the IPAddress column
	 * 
	 * @param     string $iPAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByIPAddress($iPAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($iPAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $iPAddress)) {
				$iPAddress = str_replace('*', '%', $iPAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbladactivityPeer::IPADDRESS, $iPAddress, $comparison);
	}

	/**
	 * Filter the query on the AdID column
	 * 
	 * @param     int|array $adID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByAdID($adID = null, $comparison = null)
	{
		if (is_array($adID)) {
			$useMinMax = false;
			if (isset($adID['min'])) {
				$this->addUsingAlias(TbladactivityPeer::ADID, $adID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($adID['max'])) {
				$this->addUsingAlias(TbladactivityPeer::ADID, $adID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladactivityPeer::ADID, $adID, $comparison);
	}

	/**
	 * Filter the query on the ActivityDate column
	 * 
	 * @param     string|array $activityDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function filterByActivityDate($activityDate = null, $comparison = null)
	{
		if (is_array($activityDate)) {
			$useMinMax = false;
			if (isset($activityDate['min'])) {
				$this->addUsingAlias(TbladactivityPeer::ACTIVITYDATE, $activityDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($activityDate['max'])) {
				$this->addUsingAlias(TbladactivityPeer::ACTIVITYDATE, $activityDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladactivityPeer::ACTIVITYDATE, $activityDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbladactivity $tbladactivity Object to remove from the list of results
	 *
	 * @return    TbladactivityQuery The current query, for fluid interface
	 */
	public function prune($tbladactivity = null)
	{
		if ($tbladactivity) {
			$this->addUsingAlias(TbladactivityPeer::ADACTIVITYID, $tbladactivity->getAdActivityID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbladactivityQuery
