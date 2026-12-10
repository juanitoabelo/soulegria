<?php


/**
 * Base class that represents a query for the 'tblWebLog' table.
 *
 * 
 *
 * @method     TblweblogQuery orderByWebLogID($order = Criteria::ASC) Order by the WebLogID column
 * @method     TblweblogQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TblweblogQuery orderByLogText($order = Criteria::ASC) Order by the LogText column
 * @method     TblweblogQuery orderByIPAddress($order = Criteria::ASC) Order by the IPAddress column
 * @method     TblweblogQuery orderByLogDate($order = Criteria::ASC) Order by the LogDate column
 *
 * @method     TblweblogQuery groupByWebLogID() Group by the WebLogID column
 * @method     TblweblogQuery groupByUserID() Group by the UserID column
 * @method     TblweblogQuery groupByLogText() Group by the LogText column
 * @method     TblweblogQuery groupByIPAddress() Group by the IPAddress column
 * @method     TblweblogQuery groupByLogDate() Group by the LogDate column
 *
 * @method     TblweblogQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblweblogQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblweblogQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblweblog findOne(PropelPDO $con = null) Return the first Tblweblog matching the query
 * @method     Tblweblog findOneOrCreate(PropelPDO $con = null) Return the first Tblweblog matching the query, or a new Tblweblog object populated from the query conditions when no match is found
 *
 * @method     Tblweblog findOneByWebLogID(int $WebLogID) Return the first Tblweblog filtered by the WebLogID column
 * @method     Tblweblog findOneByUserID(int $UserID) Return the first Tblweblog filtered by the UserID column
 * @method     Tblweblog findOneByLogText(string $LogText) Return the first Tblweblog filtered by the LogText column
 * @method     Tblweblog findOneByIPAddress(string $IPAddress) Return the first Tblweblog filtered by the IPAddress column
 * @method     Tblweblog findOneByLogDate(string $LogDate) Return the first Tblweblog filtered by the LogDate column
 *
 * @method     array findByWebLogID(int $WebLogID) Return Tblweblog objects filtered by the WebLogID column
 * @method     array findByUserID(int $UserID) Return Tblweblog objects filtered by the UserID column
 * @method     array findByLogText(string $LogText) Return Tblweblog objects filtered by the LogText column
 * @method     array findByIPAddress(string $IPAddress) Return Tblweblog objects filtered by the IPAddress column
 * @method     array findByLogDate(string $LogDate) Return Tblweblog objects filtered by the LogDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblweblogQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblweblogQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblweblog', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblweblogQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblweblogQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblweblogQuery) {
			return $criteria;
		}
		$query = new TblweblogQuery();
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
	 * @return    Tblweblog|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblweblogPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblweblogQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblweblogPeer::WEBLOGID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblweblogQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblweblogPeer::WEBLOGID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the WebLogID column
	 * 
	 * @param     int|array $webLogID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblweblogQuery The current query, for fluid interface
	 */
	public function filterByWebLogID($webLogID = null, $comparison = null)
	{
		if (is_array($webLogID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblweblogPeer::WEBLOGID, $webLogID, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblweblogQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TblweblogPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TblweblogPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblweblogPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the LogText column
	 * 
	 * @param     string $logText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblweblogQuery The current query, for fluid interface
	 */
	public function filterByLogText($logText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($logText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $logText)) {
				$logText = str_replace('*', '%', $logText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblweblogPeer::LOGTEXT, $logText, $comparison);
	}

	/**
	 * Filter the query on the IPAddress column
	 * 
	 * @param     string $iPAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblweblogQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblweblogPeer::IPADDRESS, $iPAddress, $comparison);
	}

	/**
	 * Filter the query on the LogDate column
	 * 
	 * @param     string|array $logDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblweblogQuery The current query, for fluid interface
	 */
	public function filterByLogDate($logDate = null, $comparison = null)
	{
		if (is_array($logDate)) {
			$useMinMax = false;
			if (isset($logDate['min'])) {
				$this->addUsingAlias(TblweblogPeer::LOGDATE, $logDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($logDate['max'])) {
				$this->addUsingAlias(TblweblogPeer::LOGDATE, $logDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblweblogPeer::LOGDATE, $logDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblweblog $tblweblog Object to remove from the list of results
	 *
	 * @return    TblweblogQuery The current query, for fluid interface
	 */
	public function prune($tblweblog = null)
	{
		if ($tblweblog) {
			$this->addUsingAlias(TblweblogPeer::WEBLOGID, $tblweblog->getWebLogID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblweblogQuery
