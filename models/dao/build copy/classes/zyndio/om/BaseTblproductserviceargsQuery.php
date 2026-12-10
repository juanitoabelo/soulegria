<?php


/**
 * Base class that represents a query for the 'tblProductServiceArgs' table.
 *
 * 
 *
 * @method     TblproductserviceargsQuery orderByProductServiceArgID($order = Criteria::ASC) Order by the ProductServiceArgID column
 * @method     TblproductserviceargsQuery orderByProductServiceID($order = Criteria::ASC) Order by the ProductServiceID column
 * @method     TblproductserviceargsQuery orderByArgName($order = Criteria::ASC) Order by the ArgName column
 * @method     TblproductserviceargsQuery orderByValFieldName($order = Criteria::ASC) Order by the ValFieldName column
 * @method     TblproductserviceargsQuery orderByValCustom($order = Criteria::ASC) Order by the ValCustom column
 *
 * @method     TblproductserviceargsQuery groupByProductServiceArgID() Group by the ProductServiceArgID column
 * @method     TblproductserviceargsQuery groupByProductServiceID() Group by the ProductServiceID column
 * @method     TblproductserviceargsQuery groupByArgName() Group by the ArgName column
 * @method     TblproductserviceargsQuery groupByValFieldName() Group by the ValFieldName column
 * @method     TblproductserviceargsQuery groupByValCustom() Group by the ValCustom column
 *
 * @method     TblproductserviceargsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblproductserviceargsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblproductserviceargsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblproductserviceargs findOne(PropelPDO $con = null) Return the first Tblproductserviceargs matching the query
 * @method     Tblproductserviceargs findOneOrCreate(PropelPDO $con = null) Return the first Tblproductserviceargs matching the query, or a new Tblproductserviceargs object populated from the query conditions when no match is found
 *
 * @method     Tblproductserviceargs findOneByProductServiceArgID(int $ProductServiceArgID) Return the first Tblproductserviceargs filtered by the ProductServiceArgID column
 * @method     Tblproductserviceargs findOneByProductServiceID(int $ProductServiceID) Return the first Tblproductserviceargs filtered by the ProductServiceID column
 * @method     Tblproductserviceargs findOneByArgName(string $ArgName) Return the first Tblproductserviceargs filtered by the ArgName column
 * @method     Tblproductserviceargs findOneByValFieldName(string $ValFieldName) Return the first Tblproductserviceargs filtered by the ValFieldName column
 * @method     Tblproductserviceargs findOneByValCustom(string $ValCustom) Return the first Tblproductserviceargs filtered by the ValCustom column
 *
 * @method     array findByProductServiceArgID(int $ProductServiceArgID) Return Tblproductserviceargs objects filtered by the ProductServiceArgID column
 * @method     array findByProductServiceID(int $ProductServiceID) Return Tblproductserviceargs objects filtered by the ProductServiceID column
 * @method     array findByArgName(string $ArgName) Return Tblproductserviceargs objects filtered by the ArgName column
 * @method     array findByValFieldName(string $ValFieldName) Return Tblproductserviceargs objects filtered by the ValFieldName column
 * @method     array findByValCustom(string $ValCustom) Return Tblproductserviceargs objects filtered by the ValCustom column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblproductserviceargsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblproductserviceargsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblproductserviceargs', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblproductserviceargsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblproductserviceargsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblproductserviceargsQuery) {
			return $criteria;
		}
		$query = new TblproductserviceargsQuery();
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
	 * @return    Tblproductserviceargs|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblproductserviceargsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblproductserviceargsPeer::PRODUCTSERVICEARGID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblproductserviceargsPeer::PRODUCTSERVICEARGID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ProductServiceArgID column
	 * 
	 * @param     int|array $productServiceArgID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function filterByProductServiceArgID($productServiceArgID = null, $comparison = null)
	{
		if (is_array($productServiceArgID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblproductserviceargsPeer::PRODUCTSERVICEARGID, $productServiceArgID, $comparison);
	}

	/**
	 * Filter the query on the ProductServiceID column
	 * 
	 * @param     int|array $productServiceID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function filterByProductServiceID($productServiceID = null, $comparison = null)
	{
		if (is_array($productServiceID)) {
			$useMinMax = false;
			if (isset($productServiceID['min'])) {
				$this->addUsingAlias(TblproductserviceargsPeer::PRODUCTSERVICEID, $productServiceID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productServiceID['max'])) {
				$this->addUsingAlias(TblproductserviceargsPeer::PRODUCTSERVICEID, $productServiceID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblproductserviceargsPeer::PRODUCTSERVICEID, $productServiceID, $comparison);
	}

	/**
	 * Filter the query on the ArgName column
	 * 
	 * @param     string $argName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function filterByArgName($argName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($argName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $argName)) {
				$argName = str_replace('*', '%', $argName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductserviceargsPeer::ARGNAME, $argName, $comparison);
	}

	/**
	 * Filter the query on the ValFieldName column
	 * 
	 * @param     string $valFieldName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function filterByValFieldName($valFieldName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($valFieldName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $valFieldName)) {
				$valFieldName = str_replace('*', '%', $valFieldName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductserviceargsPeer::VALFIELDNAME, $valFieldName, $comparison);
	}

	/**
	 * Filter the query on the ValCustom column
	 * 
	 * @param     string $valCustom The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function filterByValCustom($valCustom = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($valCustom)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $valCustom)) {
				$valCustom = str_replace('*', '%', $valCustom);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblproductserviceargsPeer::VALCUSTOM, $valCustom, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblproductserviceargs $tblproductserviceargs Object to remove from the list of results
	 *
	 * @return    TblproductserviceargsQuery The current query, for fluid interface
	 */
	public function prune($tblproductserviceargs = null)
	{
		if ($tblproductserviceargs) {
			$this->addUsingAlias(TblproductserviceargsPeer::PRODUCTSERVICEARGID, $tblproductserviceargs->getProductServiceArgID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblproductserviceargsQuery
