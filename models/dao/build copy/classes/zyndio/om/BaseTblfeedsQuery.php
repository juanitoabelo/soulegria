<?php


/**
 * Base class that represents a query for the 'tblFeeds' table.
 *
 * 
 *
 * @method     TblfeedsQuery orderByFeedID($order = Criteria::ASC) Order by the FeedID column
 * @method     TblfeedsQuery orderByFeedName($order = Criteria::ASC) Order by the FeedName column
 * @method     TblfeedsQuery orderByDomainKey($order = Criteria::ASC) Order by the DomainKey column
 * @method     TblfeedsQuery orderByFeedStatus($order = Criteria::ASC) Order by the FeedStatus column
 *
 * @method     TblfeedsQuery groupByFeedID() Group by the FeedID column
 * @method     TblfeedsQuery groupByFeedName() Group by the FeedName column
 * @method     TblfeedsQuery groupByDomainKey() Group by the DomainKey column
 * @method     TblfeedsQuery groupByFeedStatus() Group by the FeedStatus column
 *
 * @method     TblfeedsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblfeedsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblfeedsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblfeeds findOne(PropelPDO $con = null) Return the first Tblfeeds matching the query
 * @method     Tblfeeds findOneOrCreate(PropelPDO $con = null) Return the first Tblfeeds matching the query, or a new Tblfeeds object populated from the query conditions when no match is found
 *
 * @method     Tblfeeds findOneByFeedID(int $FeedID) Return the first Tblfeeds filtered by the FeedID column
 * @method     Tblfeeds findOneByFeedName(string $FeedName) Return the first Tblfeeds filtered by the FeedName column
 * @method     Tblfeeds findOneByDomainKey(string $DomainKey) Return the first Tblfeeds filtered by the DomainKey column
 * @method     Tblfeeds findOneByFeedStatus(string $FeedStatus) Return the first Tblfeeds filtered by the FeedStatus column
 *
 * @method     array findByFeedID(int $FeedID) Return Tblfeeds objects filtered by the FeedID column
 * @method     array findByFeedName(string $FeedName) Return Tblfeeds objects filtered by the FeedName column
 * @method     array findByDomainKey(string $DomainKey) Return Tblfeeds objects filtered by the DomainKey column
 * @method     array findByFeedStatus(string $FeedStatus) Return Tblfeeds objects filtered by the FeedStatus column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblfeedsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblfeedsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblfeeds', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblfeedsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblfeedsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblfeedsQuery) {
			return $criteria;
		}
		$query = new TblfeedsQuery();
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
	 * @return    Tblfeeds|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblfeedsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblfeedsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblfeedsPeer::FEEDID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblfeedsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblfeedsPeer::FEEDID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the FeedID column
	 * 
	 * @param     int|array $feedID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedsQuery The current query, for fluid interface
	 */
	public function filterByFeedID($feedID = null, $comparison = null)
	{
		if (is_array($feedID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblfeedsPeer::FEEDID, $feedID, $comparison);
	}

	/**
	 * Filter the query on the FeedName column
	 * 
	 * @param     string $feedName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedsQuery The current query, for fluid interface
	 */
	public function filterByFeedName($feedName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedName)) {
				$feedName = str_replace('*', '%', $feedName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblfeedsPeer::FEEDNAME, $feedName, $comparison);
	}

	/**
	 * Filter the query on the DomainKey column
	 * 
	 * @param     string $domainKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedsQuery The current query, for fluid interface
	 */
	public function filterByDomainKey($domainKey = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($domainKey)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $domainKey)) {
				$domainKey = str_replace('*', '%', $domainKey);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblfeedsPeer::DOMAINKEY, $domainKey, $comparison);
	}

	/**
	 * Filter the query on the FeedStatus column
	 * 
	 * @param     string $feedStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedsQuery The current query, for fluid interface
	 */
	public function filterByFeedStatus($feedStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($feedStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $feedStatus)) {
				$feedStatus = str_replace('*', '%', $feedStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblfeedsPeer::FEEDSTATUS, $feedStatus, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblfeeds $tblfeeds Object to remove from the list of results
	 *
	 * @return    TblfeedsQuery The current query, for fluid interface
	 */
	public function prune($tblfeeds = null)
	{
		if ($tblfeeds) {
			$this->addUsingAlias(TblfeedsPeer::FEEDID, $tblfeeds->getFeedID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblfeedsQuery
