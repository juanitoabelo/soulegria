<?php


/**
 * Base class that represents a query for the 'tblProductService' table.
 *
 * 
 *
 * @method     TblproductserviceQuery orderByProductServiceID($order = Criteria::ASC) Order by the ProductServiceID column
 * @method     TblproductserviceQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblproductserviceQuery orderByServiceType($order = Criteria::ASC) Order by the ServiceType column
 * @method     TblproductserviceQuery orderByServiceURL($order = Criteria::ASC) Order by the ServiceURL column
 * @method     TblproductserviceQuery orderByServiceWSDL($order = Criteria::ASC) Order by the ServiceWSDL column
 * @method     TblproductserviceQuery orderByMethodName($order = Criteria::ASC) Order by the MethodName column
 *
 * @method     TblproductserviceQuery groupByProductServiceID() Group by the ProductServiceID column
 * @method     TblproductserviceQuery groupByProductID() Group by the ProductID column
 * @method     TblproductserviceQuery groupByServiceType() Group by the ServiceType column
 * @method     TblproductserviceQuery groupByServiceURL() Group by the ServiceURL column
 * @method     TblproductserviceQuery groupByServiceWSDL() Group by the ServiceWSDL column
 * @method     TblproductserviceQuery groupByMethodName() Group by the MethodName column
 *
 * @method     TblproductserviceQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblproductserviceQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblproductserviceQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblproductservice findOne(PropelPDO $con = null) Return the first Tblproductservice matching the query
 * @method     Tblproductservice findOneOrCreate(PropelPDO $con = null) Return the first Tblproductservice matching the query, or a new Tblproductservice object populated from the query conditions when no match is found
 *
 * @method     Tblproductservice findOneByProductServiceID(int $ProductServiceID) Return the first Tblproductservice filtered by the ProductServiceID column
 * @method     Tblproductservice findOneByProductID(int $ProductID) Return the first Tblproductservice filtered by the ProductID column
 * @method     Tblproductservice findOneByServiceType(string $ServiceType) Return the first Tblproductservice filtered by the ServiceType column
 * @method     Tblproductservice findOneByServiceURL(string $ServiceURL) Return the first Tblproductservice filtered by the ServiceURL column
 * @method     Tblproductservice findOneByServiceWSDL(string $ServiceWSDL) Return the first Tblproductservice filtered by the ServiceWSDL column
 * @method     Tblproductservice findOneByMethodName(string $MethodName) Return the first Tblproductservice filtered by the MethodName column
 *
 * @method     array findByProductServiceID(int $ProductServiceID) Return Tblproductservice objects filtered by the ProductServiceID column
 * @method     array findByProductID(int $ProductID) Return Tblproductservice objects filtered by the ProductID column
 * @method     array findByServiceType(string $ServiceType) Return Tblproductservice objects filtered by the ServiceType column
 * @method     array findByServiceURL(string $ServiceURL) Return Tblproductservice objects filtered by the ServiceURL column
 * @method     array findByServiceWSDL(string $ServiceWSDL) Return Tblproductservice objects filtered by the ServiceWSDL column
 * @method     array findByMethodName(string $MethodName) Return Tblproductservice objects filtered by the MethodName column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblproductserviceQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblproductserviceQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblproductservice', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblproductserviceQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblproductserviceQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblproductserviceQuery) {
			return $criteria;
		}
		$query = new TblproductserviceQuery();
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
	 * @return    Tblproductservice|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblproductservicePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblproductservicePeer::PRODUCTSERVICEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblproductservicePeer::PRODUCTSERVICEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ProductServiceID column
	 * 
	 * @param     int|array $productServiceID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByProductServiceID($productServiceID = null, $comparison = null)
	{
		if (is_array($productServiceID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblproductservicePeer::PRODUCTSERVICEID, $productServiceID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblproductservicePeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblproductservicePeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductservicePeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the ServiceType column
	 * 
	 * @param     string $serviceType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByServiceType($serviceType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($serviceType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $serviceType)) {
				$serviceType = str_replace('*', '%', $serviceType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductservicePeer::SERVICETYPE, $serviceType, $comparison);
	}

	/**
	 * Filter the query on the ServiceURL column
	 * 
	 * @param     string $serviceURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByServiceURL($serviceURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($serviceURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $serviceURL)) {
				$serviceURL = str_replace('*', '%', $serviceURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductservicePeer::SERVICEURL, $serviceURL, $comparison);
	}

	/**
	 * Filter the query on the ServiceWSDL column
	 * 
	 * @param     string $serviceWSDL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByServiceWSDL($serviceWSDL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($serviceWSDL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $serviceWSDL)) {
				$serviceWSDL = str_replace('*', '%', $serviceWSDL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductservicePeer::SERVICEWSDL, $serviceWSDL, $comparison);
	}

	/**
	 * Filter the query on the MethodName column
	 * 
	 * @param     string $methodName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function filterByMethodName($methodName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($methodName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $methodName)) {
				$methodName = str_replace('*', '%', $methodName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductservicePeer::METHODNAME, $methodName, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblproductservice $tblproductservice Object to remove from the list of results
	 *
	 * @return    TblproductserviceQuery The current query, for fluid interface
	 */
	public function prune($tblproductservice = null)
	{
		if ($tblproductservice) {
			$this->addUsingAlias(TblproductservicePeer::PRODUCTSERVICEID, $tblproductservice->getProductServiceID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblproductserviceQuery
