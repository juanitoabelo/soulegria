<?php


/**
 * Base class that represents a query for the 'tblSearchListingGroups' table.
 *
 * 
 *
 * @method     TblsearchlistinggroupsQuery orderByGroupID($order = Criteria::ASC) Order by the GroupID column
 * @method     TblsearchlistinggroupsQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistinggroupsQuery orderByGroupName($order = Criteria::ASC) Order by the GroupName column
 * @method     TblsearchlistinggroupsQuery orderByAddress($order = Criteria::ASC) Order by the Address column
 * @method     TblsearchlistinggroupsQuery orderByCity($order = Criteria::ASC) Order by the City column
 * @method     TblsearchlistinggroupsQuery orderByState($order = Criteria::ASC) Order by the State column
 * @method     TblsearchlistinggroupsQuery orderByZip($order = Criteria::ASC) Order by the Zip column
 * @method     TblsearchlistinggroupsQuery orderByGroupDate($order = Criteria::ASC) Order by the GroupDate column
 * @method     TblsearchlistinggroupsQuery orderByGroupTime($order = Criteria::ASC) Order by the GroupTime column
 * @method     TblsearchlistinggroupsQuery orderByAttendees($order = Criteria::ASC) Order by the Attendees column
 * @method     TblsearchlistinggroupsQuery orderBySummary($order = Criteria::ASC) Order by the Summary column
 *
 * @method     TblsearchlistinggroupsQuery groupByGroupID() Group by the GroupID column
 * @method     TblsearchlistinggroupsQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistinggroupsQuery groupByGroupName() Group by the GroupName column
 * @method     TblsearchlistinggroupsQuery groupByAddress() Group by the Address column
 * @method     TblsearchlistinggroupsQuery groupByCity() Group by the City column
 * @method     TblsearchlistinggroupsQuery groupByState() Group by the State column
 * @method     TblsearchlistinggroupsQuery groupByZip() Group by the Zip column
 * @method     TblsearchlistinggroupsQuery groupByGroupDate() Group by the GroupDate column
 * @method     TblsearchlistinggroupsQuery groupByGroupTime() Group by the GroupTime column
 * @method     TblsearchlistinggroupsQuery groupByAttendees() Group by the Attendees column
 * @method     TblsearchlistinggroupsQuery groupBySummary() Group by the Summary column
 *
 * @method     TblsearchlistinggroupsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistinggroupsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistinggroupsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistinggroups findOne(PropelPDO $con = null) Return the first Tblsearchlistinggroups matching the query
 * @method     Tblsearchlistinggroups findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistinggroups matching the query, or a new Tblsearchlistinggroups object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistinggroups findOneByGroupID(int $GroupID) Return the first Tblsearchlistinggroups filtered by the GroupID column
 * @method     Tblsearchlistinggroups findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlistinggroups filtered by the SearchListingID column
 * @method     Tblsearchlistinggroups findOneByGroupName(string $GroupName) Return the first Tblsearchlistinggroups filtered by the GroupName column
 * @method     Tblsearchlistinggroups findOneByAddress(string $Address) Return the first Tblsearchlistinggroups filtered by the Address column
 * @method     Tblsearchlistinggroups findOneByCity(string $City) Return the first Tblsearchlistinggroups filtered by the City column
 * @method     Tblsearchlistinggroups findOneByState(string $State) Return the first Tblsearchlistinggroups filtered by the State column
 * @method     Tblsearchlistinggroups findOneByZip(string $Zip) Return the first Tblsearchlistinggroups filtered by the Zip column
 * @method     Tblsearchlistinggroups findOneByGroupDate(string $GroupDate) Return the first Tblsearchlistinggroups filtered by the GroupDate column
 * @method     Tblsearchlistinggroups findOneByGroupTime(string $GroupTime) Return the first Tblsearchlistinggroups filtered by the GroupTime column
 * @method     Tblsearchlistinggroups findOneByAttendees(string $Attendees) Return the first Tblsearchlistinggroups filtered by the Attendees column
 * @method     Tblsearchlistinggroups findOneBySummary(string $Summary) Return the first Tblsearchlistinggroups filtered by the Summary column
 *
 * @method     array findByGroupID(int $GroupID) Return Tblsearchlistinggroups objects filtered by the GroupID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlistinggroups objects filtered by the SearchListingID column
 * @method     array findByGroupName(string $GroupName) Return Tblsearchlistinggroups objects filtered by the GroupName column
 * @method     array findByAddress(string $Address) Return Tblsearchlistinggroups objects filtered by the Address column
 * @method     array findByCity(string $City) Return Tblsearchlistinggroups objects filtered by the City column
 * @method     array findByState(string $State) Return Tblsearchlistinggroups objects filtered by the State column
 * @method     array findByZip(string $Zip) Return Tblsearchlistinggroups objects filtered by the Zip column
 * @method     array findByGroupDate(string $GroupDate) Return Tblsearchlistinggroups objects filtered by the GroupDate column
 * @method     array findByGroupTime(string $GroupTime) Return Tblsearchlistinggroups objects filtered by the GroupTime column
 * @method     array findByAttendees(string $Attendees) Return Tblsearchlistinggroups objects filtered by the Attendees column
 * @method     array findBySummary(string $Summary) Return Tblsearchlistinggroups objects filtered by the Summary column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistinggroupsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistinggroupsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistinggroups', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistinggroupsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistinggroupsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistinggroupsQuery) {
			return $criteria;
		}
		$query = new TblsearchlistinggroupsQuery();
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
	 * @return    Tblsearchlistinggroups|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistinggroupsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::GROUPID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::GROUPID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the GroupID column
	 * 
	 * @param     int|array $groupID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupID($groupID = null, $comparison = null)
	{
		if (is_array($groupID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::GROUPID, $groupID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearchlistinggroupsPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearchlistinggroupsPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the GroupName column
	 * 
	 * @param     string $groupName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupName($groupName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($groupName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $groupName)) {
				$groupName = str_replace('*', '%', $groupName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::GROUPNAME, $groupName, $comparison);
	}

	/**
	 * Filter the query on the Address column
	 * 
	 * @param     string $address The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByAddress($address = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($address)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $address)) {
				$address = str_replace('*', '%', $address);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::ADDRESS, $address, $comparison);
	}

	/**
	 * Filter the query on the City column
	 * 
	 * @param     string $city The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByCity($city = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($city)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $city)) {
				$city = str_replace('*', '%', $city);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::CITY, $city, $comparison);
	}

	/**
	 * Filter the query on the State column
	 * 
	 * @param     string $state The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByState($state = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($state)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $state)) {
				$state = str_replace('*', '%', $state);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::STATE, $state, $comparison);
	}

	/**
	 * Filter the query on the Zip column
	 * 
	 * @param     string $zip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByZip($zip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($zip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $zip)) {
				$zip = str_replace('*', '%', $zip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::ZIP, $zip, $comparison);
	}

	/**
	 * Filter the query on the GroupDate column
	 * 
	 * @param     string $groupDate The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupDate($groupDate = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($groupDate)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $groupDate)) {
				$groupDate = str_replace('*', '%', $groupDate);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::GROUPDATE, $groupDate, $comparison);
	}

	/**
	 * Filter the query on the GroupTime column
	 * 
	 * @param     string $groupTime The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByGroupTime($groupTime = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($groupTime)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $groupTime)) {
				$groupTime = str_replace('*', '%', $groupTime);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::GROUPTIME, $groupTime, $comparison);
	}

	/**
	 * Filter the query on the Attendees column
	 * 
	 * @param     string $attendees The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterByAttendees($attendees = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($attendees)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $attendees)) {
				$attendees = str_replace('*', '%', $attendees);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::ATTENDEES, $attendees, $comparison);
	}

	/**
	 * Filter the query on the Summary column
	 * 
	 * @param     string $summary The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function filterBySummary($summary = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($summary)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $summary)) {
				$summary = str_replace('*', '%', $summary);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinggroupsPeer::SUMMARY, $summary, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistinggroups $tblsearchlistinggroups Object to remove from the list of results
	 *
	 * @return    TblsearchlistinggroupsQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistinggroups = null)
	{
		if ($tblsearchlistinggroups) {
			$this->addUsingAlias(TblsearchlistinggroupsPeer::GROUPID, $tblsearchlistinggroups->getGroupID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistinggroupsQuery
