<?php


/**
 * Base class that represents a query for the 'tblAds' table.
 *
 * 
 *
 * @method     TbladsQuery orderByAdID($order = Criteria::ASC) Order by the AdID column
 * @method     TbladsQuery orderByAdSlotID($order = Criteria::ASC) Order by the AdSlotID column
 * @method     TbladsQuery orderByAdImageURL($order = Criteria::ASC) Order by the AdImageURL column
 * @method     TbladsQuery orderByAdLinkURL($order = Criteria::ASC) Order by the AdLinkURL column
 * @method     TbladsQuery orderByAdCompanyID($order = Criteria::ASC) Order by the AdCompanyID column
 * @method     TbladsQuery orderByAdStatus($order = Criteria::ASC) Order by the AdStatus column
 *
 * @method     TbladsQuery groupByAdID() Group by the AdID column
 * @method     TbladsQuery groupByAdSlotID() Group by the AdSlotID column
 * @method     TbladsQuery groupByAdImageURL() Group by the AdImageURL column
 * @method     TbladsQuery groupByAdLinkURL() Group by the AdLinkURL column
 * @method     TbladsQuery groupByAdCompanyID() Group by the AdCompanyID column
 * @method     TbladsQuery groupByAdStatus() Group by the AdStatus column
 *
 * @method     TbladsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbladsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbladsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblads findOne(PropelPDO $con = null) Return the first Tblads matching the query
 * @method     Tblads findOneOrCreate(PropelPDO $con = null) Return the first Tblads matching the query, or a new Tblads object populated from the query conditions when no match is found
 *
 * @method     Tblads findOneByAdID(int $AdID) Return the first Tblads filtered by the AdID column
 * @method     Tblads findOneByAdSlotID(int $AdSlotID) Return the first Tblads filtered by the AdSlotID column
 * @method     Tblads findOneByAdImageURL(string $AdImageURL) Return the first Tblads filtered by the AdImageURL column
 * @method     Tblads findOneByAdLinkURL(string $AdLinkURL) Return the first Tblads filtered by the AdLinkURL column
 * @method     Tblads findOneByAdCompanyID(int $AdCompanyID) Return the first Tblads filtered by the AdCompanyID column
 * @method     Tblads findOneByAdStatus(string $AdStatus) Return the first Tblads filtered by the AdStatus column
 *
 * @method     array findByAdID(int $AdID) Return Tblads objects filtered by the AdID column
 * @method     array findByAdSlotID(int $AdSlotID) Return Tblads objects filtered by the AdSlotID column
 * @method     array findByAdImageURL(string $AdImageURL) Return Tblads objects filtered by the AdImageURL column
 * @method     array findByAdLinkURL(string $AdLinkURL) Return Tblads objects filtered by the AdLinkURL column
 * @method     array findByAdCompanyID(int $AdCompanyID) Return Tblads objects filtered by the AdCompanyID column
 * @method     array findByAdStatus(string $AdStatus) Return Tblads objects filtered by the AdStatus column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbladsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbladsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblads', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbladsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbladsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbladsQuery) {
			return $criteria;
		}
		$query = new TbladsQuery();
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
	 * @return    Tblads|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbladsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbladsPeer::ADID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbladsPeer::ADID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the AdID column
	 * 
	 * @param     int|array $adID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByAdID($adID = null, $comparison = null)
	{
		if (is_array($adID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbladsPeer::ADID, $adID, $comparison);
	}

	/**
	 * Filter the query on the AdSlotID column
	 * 
	 * @param     int|array $adSlotID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByAdSlotID($adSlotID = null, $comparison = null)
	{
		if (is_array($adSlotID)) {
			$useMinMax = false;
			if (isset($adSlotID['min'])) {
				$this->addUsingAlias(TbladsPeer::ADSLOTID, $adSlotID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($adSlotID['max'])) {
				$this->addUsingAlias(TbladsPeer::ADSLOTID, $adSlotID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladsPeer::ADSLOTID, $adSlotID, $comparison);
	}

	/**
	 * Filter the query on the AdImageURL column
	 * 
	 * @param     string $adImageURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByAdImageURL($adImageURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($adImageURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $adImageURL)) {
				$adImageURL = str_replace('*', '%', $adImageURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbladsPeer::ADIMAGEURL, $adImageURL, $comparison);
	}

	/**
	 * Filter the query on the AdLinkURL column
	 * 
	 * @param     string $adLinkURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByAdLinkURL($adLinkURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($adLinkURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $adLinkURL)) {
				$adLinkURL = str_replace('*', '%', $adLinkURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbladsPeer::ADLINKURL, $adLinkURL, $comparison);
	}

	/**
	 * Filter the query on the AdCompanyID column
	 * 
	 * @param     int|array $adCompanyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByAdCompanyID($adCompanyID = null, $comparison = null)
	{
		if (is_array($adCompanyID)) {
			$useMinMax = false;
			if (isset($adCompanyID['min'])) {
				$this->addUsingAlias(TbladsPeer::ADCOMPANYID, $adCompanyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($adCompanyID['max'])) {
				$this->addUsingAlias(TbladsPeer::ADCOMPANYID, $adCompanyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbladsPeer::ADCOMPANYID, $adCompanyID, $comparison);
	}

	/**
	 * Filter the query on the AdStatus column
	 * 
	 * @param     string $adStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function filterByAdStatus($adStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($adStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $adStatus)) {
				$adStatus = str_replace('*', '%', $adStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbladsPeer::ADSTATUS, $adStatus, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblads $tblads Object to remove from the list of results
	 *
	 * @return    TbladsQuery The current query, for fluid interface
	 */
	public function prune($tblads = null)
	{
		if ($tblads) {
			$this->addUsingAlias(TbladsPeer::ADID, $tblads->getAdID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbladsQuery
