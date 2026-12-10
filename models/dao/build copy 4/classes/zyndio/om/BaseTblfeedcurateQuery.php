<?php


/**
 * Base class that represents a query for the 'tblFeedCurate' table.
 *
 * 
 *
 * @method     TblfeedcurateQuery orderByFeedCurateID($order = Criteria::ASC) Order by the FeedCurateID column
 * @method     TblfeedcurateQuery orderByRSSURL($order = Criteria::ASC) Order by the RSSURL column
 * @method     TblfeedcurateQuery orderByKeywords($order = Criteria::ASC) Order by the Keywords column
 * @method     TblfeedcurateQuery orderByMinChar($order = Criteria::ASC) Order by the MinChar column
 * @method     TblfeedcurateQuery orderByStatus($order = Criteria::ASC) Order by the Status column
 *
 * @method     TblfeedcurateQuery groupByFeedCurateID() Group by the FeedCurateID column
 * @method     TblfeedcurateQuery groupByRSSURL() Group by the RSSURL column
 * @method     TblfeedcurateQuery groupByKeywords() Group by the Keywords column
 * @method     TblfeedcurateQuery groupByMinChar() Group by the MinChar column
 * @method     TblfeedcurateQuery groupByStatus() Group by the Status column
 *
 * @method     TblfeedcurateQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblfeedcurateQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblfeedcurateQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblfeedcurate findOne(PropelPDO $con = null) Return the first Tblfeedcurate matching the query
 * @method     Tblfeedcurate findOneOrCreate(PropelPDO $con = null) Return the first Tblfeedcurate matching the query, or a new Tblfeedcurate object populated from the query conditions when no match is found
 *
 * @method     Tblfeedcurate findOneByFeedCurateID(int $FeedCurateID) Return the first Tblfeedcurate filtered by the FeedCurateID column
 * @method     Tblfeedcurate findOneByRSSURL(string $RSSURL) Return the first Tblfeedcurate filtered by the RSSURL column
 * @method     Tblfeedcurate findOneByKeywords(string $Keywords) Return the first Tblfeedcurate filtered by the Keywords column
 * @method     Tblfeedcurate findOneByMinChar(int $MinChar) Return the first Tblfeedcurate filtered by the MinChar column
 * @method     Tblfeedcurate findOneByStatus(string $Status) Return the first Tblfeedcurate filtered by the Status column
 *
 * @method     array findByFeedCurateID(int $FeedCurateID) Return Tblfeedcurate objects filtered by the FeedCurateID column
 * @method     array findByRSSURL(string $RSSURL) Return Tblfeedcurate objects filtered by the RSSURL column
 * @method     array findByKeywords(string $Keywords) Return Tblfeedcurate objects filtered by the Keywords column
 * @method     array findByMinChar(int $MinChar) Return Tblfeedcurate objects filtered by the MinChar column
 * @method     array findByStatus(string $Status) Return Tblfeedcurate objects filtered by the Status column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblfeedcurateQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblfeedcurateQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblfeedcurate', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblfeedcurateQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblfeedcurateQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblfeedcurateQuery) {
			return $criteria;
		}
		$query = new TblfeedcurateQuery();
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
	 * @return    Tblfeedcurate|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblfeedcuratePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblfeedcuratePeer::FEEDCURATEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblfeedcuratePeer::FEEDCURATEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the FeedCurateID column
	 * 
	 * @param     int|array $feedCurateID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function filterByFeedCurateID($feedCurateID = null, $comparison = null)
	{
		if (is_array($feedCurateID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblfeedcuratePeer::FEEDCURATEID, $feedCurateID, $comparison);
	}

	/**
	 * Filter the query on the RSSURL column
	 * 
	 * @param     string $rSSURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function filterByRSSURL($rSSURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($rSSURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $rSSURL)) {
				$rSSURL = str_replace('*', '%', $rSSURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblfeedcuratePeer::RSSURL, $rSSURL, $comparison);
	}

	/**
	 * Filter the query on the Keywords column
	 * 
	 * @param     string $keywords The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function filterByKeywords($keywords = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($keywords)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $keywords)) {
				$keywords = str_replace('*', '%', $keywords);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblfeedcuratePeer::KEYWORDS, $keywords, $comparison);
	}

	/**
	 * Filter the query on the MinChar column
	 * 
	 * @param     int|array $minChar The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function filterByMinChar($minChar = null, $comparison = null)
	{
		if (is_array($minChar)) {
			$useMinMax = false;
			if (isset($minChar['min'])) {
				$this->addUsingAlias(TblfeedcuratePeer::MINCHAR, $minChar['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($minChar['max'])) {
				$this->addUsingAlias(TblfeedcuratePeer::MINCHAR, $minChar['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblfeedcuratePeer::MINCHAR, $minChar, $comparison);
	}

	/**
	 * Filter the query on the Status column
	 * 
	 * @param     string $status The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function filterByStatus($status = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($status)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $status)) {
				$status = str_replace('*', '%', $status);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblfeedcuratePeer::STATUS, $status, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblfeedcurate $tblfeedcurate Object to remove from the list of results
	 *
	 * @return    TblfeedcurateQuery The current query, for fluid interface
	 */
	public function prune($tblfeedcurate = null)
	{
		if ($tblfeedcurate) {
			$this->addUsingAlias(TblfeedcuratePeer::FEEDCURATEID, $tblfeedcurate->getFeedCurateID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblfeedcurateQuery
