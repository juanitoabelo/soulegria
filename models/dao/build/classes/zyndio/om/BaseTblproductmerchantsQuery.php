<?php


/**
 * Base class that represents a query for the 'tblProductMerchants' table.
 *
 * 
 *
 * @method     TblproductmerchantsQuery orderByProductMerchantID($order = Criteria::ASC) Order by the ProductMerchantID column
 * @method     TblproductmerchantsQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblproductmerchantsQuery orderByMerchantID($order = Criteria::ASC) Order by the MerchantID column
 * @method     TblproductmerchantsQuery orderByLoadPercent($order = Criteria::ASC) Order by the LoadPercent column
 *
 * @method     TblproductmerchantsQuery groupByProductMerchantID() Group by the ProductMerchantID column
 * @method     TblproductmerchantsQuery groupByProductID() Group by the ProductID column
 * @method     TblproductmerchantsQuery groupByMerchantID() Group by the MerchantID column
 * @method     TblproductmerchantsQuery groupByLoadPercent() Group by the LoadPercent column
 *
 * @method     TblproductmerchantsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblproductmerchantsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblproductmerchantsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblproductmerchants findOne(PropelPDO $con = null) Return the first Tblproductmerchants matching the query
 * @method     Tblproductmerchants findOneOrCreate(PropelPDO $con = null) Return the first Tblproductmerchants matching the query, or a new Tblproductmerchants object populated from the query conditions when no match is found
 *
 * @method     Tblproductmerchants findOneByProductMerchantID(int $ProductMerchantID) Return the first Tblproductmerchants filtered by the ProductMerchantID column
 * @method     Tblproductmerchants findOneByProductID(int $ProductID) Return the first Tblproductmerchants filtered by the ProductID column
 * @method     Tblproductmerchants findOneByMerchantID(int $MerchantID) Return the first Tblproductmerchants filtered by the MerchantID column
 * @method     Tblproductmerchants findOneByLoadPercent(int $LoadPercent) Return the first Tblproductmerchants filtered by the LoadPercent column
 *
 * @method     array findByProductMerchantID(int $ProductMerchantID) Return Tblproductmerchants objects filtered by the ProductMerchantID column
 * @method     array findByProductID(int $ProductID) Return Tblproductmerchants objects filtered by the ProductID column
 * @method     array findByMerchantID(int $MerchantID) Return Tblproductmerchants objects filtered by the MerchantID column
 * @method     array findByLoadPercent(int $LoadPercent) Return Tblproductmerchants objects filtered by the LoadPercent column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblproductmerchantsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblproductmerchantsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblproductmerchants', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblproductmerchantsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblproductmerchantsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblproductmerchantsQuery) {
			return $criteria;
		}
		$query = new TblproductmerchantsQuery();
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
	 * @return    Tblproductmerchants|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblproductmerchantsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblproductmerchantsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblproductmerchantsPeer::PRODUCTMERCHANTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblproductmerchantsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblproductmerchantsPeer::PRODUCTMERCHANTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ProductMerchantID column
	 * 
	 * @param     int|array $productMerchantID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductmerchantsQuery The current query, for fluid interface
	 */
	public function filterByProductMerchantID($productMerchantID = null, $comparison = null)
	{
		if (is_array($productMerchantID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblproductmerchantsPeer::PRODUCTMERCHANTID, $productMerchantID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductmerchantsQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblproductmerchantsPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblproductmerchantsPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductmerchantsPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the MerchantID column
	 * 
	 * @param     int|array $merchantID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductmerchantsQuery The current query, for fluid interface
	 */
	public function filterByMerchantID($merchantID = null, $comparison = null)
	{
		if (is_array($merchantID)) {
			$useMinMax = false;
			if (isset($merchantID['min'])) {
				$this->addUsingAlias(TblproductmerchantsPeer::MERCHANTID, $merchantID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($merchantID['max'])) {
				$this->addUsingAlias(TblproductmerchantsPeer::MERCHANTID, $merchantID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductmerchantsPeer::MERCHANTID, $merchantID, $comparison);
	}

	/**
	 * Filter the query on the LoadPercent column
	 * 
	 * @param     int|array $loadPercent The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductmerchantsQuery The current query, for fluid interface
	 */
	public function filterByLoadPercent($loadPercent = null, $comparison = null)
	{
		if (is_array($loadPercent)) {
			$useMinMax = false;
			if (isset($loadPercent['min'])) {
				$this->addUsingAlias(TblproductmerchantsPeer::LOADPERCENT, $loadPercent['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($loadPercent['max'])) {
				$this->addUsingAlias(TblproductmerchantsPeer::LOADPERCENT, $loadPercent['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductmerchantsPeer::LOADPERCENT, $loadPercent, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblproductmerchants $tblproductmerchants Object to remove from the list of results
	 *
	 * @return    TblproductmerchantsQuery The current query, for fluid interface
	 */
	public function prune($tblproductmerchants = null)
	{
		if ($tblproductmerchants) {
			$this->addUsingAlias(TblproductmerchantsPeer::PRODUCTMERCHANTID, $tblproductmerchants->getProductMerchantID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblproductmerchantsQuery
