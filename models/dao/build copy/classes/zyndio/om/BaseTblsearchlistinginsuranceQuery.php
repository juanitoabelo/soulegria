<?php


/**
 * Base class that represents a query for the 'tblSearchListingInsurance' table.
 *
 * 
 *
 * @method     TblsearchlistinginsuranceQuery orderByInsuranceID($order = Criteria::ASC) Order by the InsuranceID column
 * @method     TblsearchlistinginsuranceQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistinginsuranceQuery orderByInsuranceName($order = Criteria::ASC) Order by the InsuranceName column
 *
 * @method     TblsearchlistinginsuranceQuery groupByInsuranceID() Group by the InsuranceID column
 * @method     TblsearchlistinginsuranceQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistinginsuranceQuery groupByInsuranceName() Group by the InsuranceName column
 *
 * @method     TblsearchlistinginsuranceQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistinginsuranceQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistinginsuranceQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistinginsurance findOne(PropelPDO $con = null) Return the first Tblsearchlistinginsurance matching the query
 * @method     Tblsearchlistinginsurance findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistinginsurance matching the query, or a new Tblsearchlistinginsurance object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistinginsurance findOneByInsuranceID(int $InsuranceID) Return the first Tblsearchlistinginsurance filtered by the InsuranceID column
 * @method     Tblsearchlistinginsurance findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlistinginsurance filtered by the SearchListingID column
 * @method     Tblsearchlistinginsurance findOneByInsuranceName(string $InsuranceName) Return the first Tblsearchlistinginsurance filtered by the InsuranceName column
 *
 * @method     array findByInsuranceID(int $InsuranceID) Return Tblsearchlistinginsurance objects filtered by the InsuranceID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlistinginsurance objects filtered by the SearchListingID column
 * @method     array findByInsuranceName(string $InsuranceName) Return Tblsearchlistinginsurance objects filtered by the InsuranceName column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistinginsuranceQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistinginsuranceQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistinginsurance', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistinginsuranceQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistinginsuranceQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistinginsuranceQuery) {
			return $criteria;
		}
		$query = new TblsearchlistinginsuranceQuery();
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
	 * @return    Tblsearchlistinginsurance|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistinginsurancePeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistinginsuranceQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistinginsurancePeer::INSURANCEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistinginsuranceQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistinginsurancePeer::INSURANCEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the InsuranceID column
	 * 
	 * @param     int|array $insuranceID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinginsuranceQuery The current query, for fluid interface
	 */
	public function filterByInsuranceID($insuranceID = null, $comparison = null)
	{
		if (is_array($insuranceID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistinginsurancePeer::INSURANCEID, $insuranceID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinginsuranceQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearchlistinginsurancePeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearchlistinginsurancePeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistinginsurancePeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the InsuranceName column
	 * 
	 * @param     string $insuranceName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistinginsuranceQuery The current query, for fluid interface
	 */
	public function filterByInsuranceName($insuranceName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($insuranceName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $insuranceName)) {
				$insuranceName = str_replace('*', '%', $insuranceName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistinginsurancePeer::INSURANCENAME, $insuranceName, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistinginsurance $tblsearchlistinginsurance Object to remove from the list of results
	 *
	 * @return    TblsearchlistinginsuranceQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistinginsurance = null)
	{
		if ($tblsearchlistinginsurance) {
			$this->addUsingAlias(TblsearchlistinginsurancePeer::INSURANCEID, $tblsearchlistinginsurance->getInsuranceID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistinginsuranceQuery
