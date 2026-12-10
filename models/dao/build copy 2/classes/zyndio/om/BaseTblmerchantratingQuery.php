<?php


/**
 * Base class that represents a query for the 'tblMerchantRating' table.
 *
 * 
 *
 * @method     TblmerchantratingQuery orderByMerchantRatingID($order = Criteria::ASC) Order by the MerchantRatingID column
 * @method     TblmerchantratingQuery orderByRatingName($order = Criteria::ASC) Order by the RatingName column
 * @method     TblmerchantratingQuery orderByLoadPercent($order = Criteria::ASC) Order by the LoadPercent column
 *
 * @method     TblmerchantratingQuery groupByMerchantRatingID() Group by the MerchantRatingID column
 * @method     TblmerchantratingQuery groupByRatingName() Group by the RatingName column
 * @method     TblmerchantratingQuery groupByLoadPercent() Group by the LoadPercent column
 *
 * @method     TblmerchantratingQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblmerchantratingQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblmerchantratingQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblmerchantrating findOne(PropelPDO $con = null) Return the first Tblmerchantrating matching the query
 * @method     Tblmerchantrating findOneOrCreate(PropelPDO $con = null) Return the first Tblmerchantrating matching the query, or a new Tblmerchantrating object populated from the query conditions when no match is found
 *
 * @method     Tblmerchantrating findOneByMerchantRatingID(int $MerchantRatingID) Return the first Tblmerchantrating filtered by the MerchantRatingID column
 * @method     Tblmerchantrating findOneByRatingName(string $RatingName) Return the first Tblmerchantrating filtered by the RatingName column
 * @method     Tblmerchantrating findOneByLoadPercent(int $LoadPercent) Return the first Tblmerchantrating filtered by the LoadPercent column
 *
 * @method     array findByMerchantRatingID(int $MerchantRatingID) Return Tblmerchantrating objects filtered by the MerchantRatingID column
 * @method     array findByRatingName(string $RatingName) Return Tblmerchantrating objects filtered by the RatingName column
 * @method     array findByLoadPercent(int $LoadPercent) Return Tblmerchantrating objects filtered by the LoadPercent column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblmerchantratingQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblmerchantratingQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblmerchantrating', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblmerchantratingQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblmerchantratingQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblmerchantratingQuery) {
			return $criteria;
		}
		$query = new TblmerchantratingQuery();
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
	 * @return    Tblmerchantrating|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblmerchantratingPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblmerchantratingQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblmerchantratingPeer::MERCHANTRATINGID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblmerchantratingQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblmerchantratingPeer::MERCHANTRATINGID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the MerchantRatingID column
	 * 
	 * @param     int|array $merchantRatingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantratingQuery The current query, for fluid interface
	 */
	public function filterByMerchantRatingID($merchantRatingID = null, $comparison = null)
	{
		if (is_array($merchantRatingID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblmerchantratingPeer::MERCHANTRATINGID, $merchantRatingID, $comparison);
	}

	/**
	 * Filter the query on the RatingName column
	 * 
	 * @param     string $ratingName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantratingQuery The current query, for fluid interface
	 */
	public function filterByRatingName($ratingName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($ratingName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $ratingName)) {
				$ratingName = str_replace('*', '%', $ratingName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantratingPeer::RATINGNAME, $ratingName, $comparison);
	}

	/**
	 * Filter the query on the LoadPercent column
	 * 
	 * @param     int|array $loadPercent The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantratingQuery The current query, for fluid interface
	 */
	public function filterByLoadPercent($loadPercent = null, $comparison = null)
	{
		if (is_array($loadPercent)) {
			$useMinMax = false;
			if (isset($loadPercent['min'])) {
				$this->addUsingAlias(TblmerchantratingPeer::LOADPERCENT, $loadPercent['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($loadPercent['max'])) {
				$this->addUsingAlias(TblmerchantratingPeer::LOADPERCENT, $loadPercent['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantratingPeer::LOADPERCENT, $loadPercent, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblmerchantrating $tblmerchantrating Object to remove from the list of results
	 *
	 * @return    TblmerchantratingQuery The current query, for fluid interface
	 */
	public function prune($tblmerchantrating = null)
	{
		if ($tblmerchantrating) {
			$this->addUsingAlias(TblmerchantratingPeer::MERCHANTRATINGID, $tblmerchantrating->getMerchantRatingID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblmerchantratingQuery
