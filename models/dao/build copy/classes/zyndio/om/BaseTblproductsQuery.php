<?php


/**
 * Base class that represents a query for the 'tblProducts' table.
 *
 * 
 *
 * @method     TblproductsQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblproductsQuery orderByProductName($order = Criteria::ASC) Order by the ProductName column
 * @method     TblproductsQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblproductsQuery orderByIsShipping($order = Criteria::ASC) Order by the IsShipping column
 * @method     TblproductsQuery orderByThumbnail($order = Criteria::ASC) Order by the Thumbnail column
 * @method     TblproductsQuery orderByProductDescription($order = Criteria::ASC) Order by the ProductDescription column
 * @method     TblproductsQuery orderByProductHealth($order = Criteria::ASC) Order by the ProductHealth column
 * @method     TblproductsQuery orderByProductStatus($order = Criteria::ASC) Order by the ProductStatus column
 * @method     TblproductsQuery orderByLimitAmount($order = Criteria::ASC) Order by the LimitAmount column
 *
 * @method     TblproductsQuery groupByProductID() Group by the ProductID column
 * @method     TblproductsQuery groupByProductName() Group by the ProductName column
 * @method     TblproductsQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblproductsQuery groupByIsShipping() Group by the IsShipping column
 * @method     TblproductsQuery groupByThumbnail() Group by the Thumbnail column
 * @method     TblproductsQuery groupByProductDescription() Group by the ProductDescription column
 * @method     TblproductsQuery groupByProductHealth() Group by the ProductHealth column
 * @method     TblproductsQuery groupByProductStatus() Group by the ProductStatus column
 * @method     TblproductsQuery groupByLimitAmount() Group by the LimitAmount column
 *
 * @method     TblproductsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblproductsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblproductsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblproducts findOne(PropelPDO $con = null) Return the first Tblproducts matching the query
 * @method     Tblproducts findOneOrCreate(PropelPDO $con = null) Return the first Tblproducts matching the query, or a new Tblproducts object populated from the query conditions when no match is found
 *
 * @method     Tblproducts findOneByProductID(int $ProductID) Return the first Tblproducts filtered by the ProductID column
 * @method     Tblproducts findOneByProductName(string $ProductName) Return the first Tblproducts filtered by the ProductName column
 * @method     Tblproducts findOneByCompanyID(int $CompanyID) Return the first Tblproducts filtered by the CompanyID column
 * @method     Tblproducts findOneByIsShipping(int $IsShipping) Return the first Tblproducts filtered by the IsShipping column
 * @method     Tblproducts findOneByThumbnail(string $Thumbnail) Return the first Tblproducts filtered by the Thumbnail column
 * @method     Tblproducts findOneByProductDescription(string $ProductDescription) Return the first Tblproducts filtered by the ProductDescription column
 * @method     Tblproducts findOneByProductHealth(string $ProductHealth) Return the first Tblproducts filtered by the ProductHealth column
 * @method     Tblproducts findOneByProductStatus(string $ProductStatus) Return the first Tblproducts filtered by the ProductStatus column
 * @method     Tblproducts findOneByLimitAmount(string $LimitAmount) Return the first Tblproducts filtered by the LimitAmount column
 *
 * @method     array findByProductID(int $ProductID) Return Tblproducts objects filtered by the ProductID column
 * @method     array findByProductName(string $ProductName) Return Tblproducts objects filtered by the ProductName column
 * @method     array findByCompanyID(int $CompanyID) Return Tblproducts objects filtered by the CompanyID column
 * @method     array findByIsShipping(int $IsShipping) Return Tblproducts objects filtered by the IsShipping column
 * @method     array findByThumbnail(string $Thumbnail) Return Tblproducts objects filtered by the Thumbnail column
 * @method     array findByProductDescription(string $ProductDescription) Return Tblproducts objects filtered by the ProductDescription column
 * @method     array findByProductHealth(string $ProductHealth) Return Tblproducts objects filtered by the ProductHealth column
 * @method     array findByProductStatus(string $ProductStatus) Return Tblproducts objects filtered by the ProductStatus column
 * @method     array findByLimitAmount(string $LimitAmount) Return Tblproducts objects filtered by the LimitAmount column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblproductsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblproductsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblproducts', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblproductsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblproductsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblproductsQuery) {
			return $criteria;
		}
		$query = new TblproductsQuery();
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
	 * @return    Tblproducts|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblproductsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblproductsPeer::PRODUCTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblproductsPeer::PRODUCTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblproductsPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the ProductName column
	 * 
	 * @param     string $productName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByProductName($productName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($productName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $productName)) {
				$productName = str_replace('*', '%', $productName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::PRODUCTNAME, $productName, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblproductsPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblproductsPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the IsShipping column
	 * 
	 * @param     int|array $isShipping The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByIsShipping($isShipping = null, $comparison = null)
	{
		if (is_array($isShipping)) {
			$useMinMax = false;
			if (isset($isShipping['min'])) {
				$this->addUsingAlias(TblproductsPeer::ISSHIPPING, $isShipping['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isShipping['max'])) {
				$this->addUsingAlias(TblproductsPeer::ISSHIPPING, $isShipping['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::ISSHIPPING, $isShipping, $comparison);
	}

	/**
	 * Filter the query on the Thumbnail column
	 * 
	 * @param     string $thumbnail The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByThumbnail($thumbnail = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($thumbnail)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $thumbnail)) {
				$thumbnail = str_replace('*', '%', $thumbnail);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::THUMBNAIL, $thumbnail, $comparison);
	}

	/**
	 * Filter the query on the ProductDescription column
	 * 
	 * @param     string $productDescription The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByProductDescription($productDescription = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($productDescription)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $productDescription)) {
				$productDescription = str_replace('*', '%', $productDescription);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::PRODUCTDESCRIPTION, $productDescription, $comparison);
	}

	/**
	 * Filter the query on the ProductHealth column
	 * 
	 * @param     string $productHealth The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByProductHealth($productHealth = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($productHealth)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $productHealth)) {
				$productHealth = str_replace('*', '%', $productHealth);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::PRODUCTHEALTH, $productHealth, $comparison);
	}

	/**
	 * Filter the query on the ProductStatus column
	 * 
	 * @param     string $productStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByProductStatus($productStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($productStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $productStatus)) {
				$productStatus = str_replace('*', '%', $productStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::PRODUCTSTATUS, $productStatus, $comparison);
	}

	/**
	 * Filter the query on the LimitAmount column
	 * 
	 * @param     string|array $limitAmount The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function filterByLimitAmount($limitAmount = null, $comparison = null)
	{
		if (is_array($limitAmount)) {
			$useMinMax = false;
			if (isset($limitAmount['min'])) {
				$this->addUsingAlias(TblproductsPeer::LIMITAMOUNT, $limitAmount['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($limitAmount['max'])) {
				$this->addUsingAlias(TblproductsPeer::LIMITAMOUNT, $limitAmount['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductsPeer::LIMITAMOUNT, $limitAmount, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblproducts $tblproducts Object to remove from the list of results
	 *
	 * @return    TblproductsQuery The current query, for fluid interface
	 */
	public function prune($tblproducts = null)
	{
		if ($tblproducts) {
			$this->addUsingAlias(TblproductsPeer::PRODUCTID, $tblproducts->getProductID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblproductsQuery
