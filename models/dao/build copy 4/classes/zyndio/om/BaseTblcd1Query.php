<?php


/**
 * Base class that represents a query for the 'tblCD1' table.
 *
 * 
 *
 * @method     Tblcd1Query orderByCD1ID($order = Criteria::ASC) Order by the CD1ID column
 * @method     Tblcd1Query orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     Tblcd1Query orderByBillFullName($order = Criteria::ASC) Order by the BillFullName column
 * @method     Tblcd1Query orderByBillFirstName($order = Criteria::ASC) Order by the BillFirstName column
 * @method     Tblcd1Query orderByBillLastName($order = Criteria::ASC) Order by the BillLastName column
 * @method     Tblcd1Query orderByBillAddress1($order = Criteria::ASC) Order by the BillAddress1 column
 * @method     Tblcd1Query orderByBillAddress2($order = Criteria::ASC) Order by the BillAddress2 column
 * @method     Tblcd1Query orderByBillCity($order = Criteria::ASC) Order by the BillCity column
 * @method     Tblcd1Query orderByBillState($order = Criteria::ASC) Order by the BillState column
 * @method     Tblcd1Query orderByBillZip($order = Criteria::ASC) Order by the BillZip column
 * @method     Tblcd1Query orderByBillCardType($order = Criteria::ASC) Order by the BillCardType column
 * @method     Tblcd1Query orderByBillExpMonth($order = Criteria::ASC) Order by the BillExpMonth column
 * @method     Tblcd1Query orderByBillExpYear($order = Criteria::ASC) Order by the BillExpYear column
 * @method     Tblcd1Query orderByBillCountry($order = Criteria::ASC) Order by the BillCountry column
 *
 * @method     Tblcd1Query groupByCD1ID() Group by the CD1ID column
 * @method     Tblcd1Query groupByClientID() Group by the ClientID column
 * @method     Tblcd1Query groupByBillFullName() Group by the BillFullName column
 * @method     Tblcd1Query groupByBillFirstName() Group by the BillFirstName column
 * @method     Tblcd1Query groupByBillLastName() Group by the BillLastName column
 * @method     Tblcd1Query groupByBillAddress1() Group by the BillAddress1 column
 * @method     Tblcd1Query groupByBillAddress2() Group by the BillAddress2 column
 * @method     Tblcd1Query groupByBillCity() Group by the BillCity column
 * @method     Tblcd1Query groupByBillState() Group by the BillState column
 * @method     Tblcd1Query groupByBillZip() Group by the BillZip column
 * @method     Tblcd1Query groupByBillCardType() Group by the BillCardType column
 * @method     Tblcd1Query groupByBillExpMonth() Group by the BillExpMonth column
 * @method     Tblcd1Query groupByBillExpYear() Group by the BillExpYear column
 * @method     Tblcd1Query groupByBillCountry() Group by the BillCountry column
 *
 * @method     Tblcd1Query leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     Tblcd1Query rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     Tblcd1Query innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblcd1 findOne(PropelPDO $con = null) Return the first Tblcd1 matching the query
 * @method     Tblcd1 findOneOrCreate(PropelPDO $con = null) Return the first Tblcd1 matching the query, or a new Tblcd1 object populated from the query conditions when no match is found
 *
 * @method     Tblcd1 findOneByCD1ID(int $CD1ID) Return the first Tblcd1 filtered by the CD1ID column
 * @method     Tblcd1 findOneByClientID(int $ClientID) Return the first Tblcd1 filtered by the ClientID column
 * @method     Tblcd1 findOneByBillFullName(string $BillFullName) Return the first Tblcd1 filtered by the BillFullName column
 * @method     Tblcd1 findOneByBillFirstName(string $BillFirstName) Return the first Tblcd1 filtered by the BillFirstName column
 * @method     Tblcd1 findOneByBillLastName(string $BillLastName) Return the first Tblcd1 filtered by the BillLastName column
 * @method     Tblcd1 findOneByBillAddress1(string $BillAddress1) Return the first Tblcd1 filtered by the BillAddress1 column
 * @method     Tblcd1 findOneByBillAddress2(string $BillAddress2) Return the first Tblcd1 filtered by the BillAddress2 column
 * @method     Tblcd1 findOneByBillCity(string $BillCity) Return the first Tblcd1 filtered by the BillCity column
 * @method     Tblcd1 findOneByBillState(string $BillState) Return the first Tblcd1 filtered by the BillState column
 * @method     Tblcd1 findOneByBillZip(string $BillZip) Return the first Tblcd1 filtered by the BillZip column
 * @method     Tblcd1 findOneByBillCardType(string $BillCardType) Return the first Tblcd1 filtered by the BillCardType column
 * @method     Tblcd1 findOneByBillExpMonth(string $BillExpMonth) Return the first Tblcd1 filtered by the BillExpMonth column
 * @method     Tblcd1 findOneByBillExpYear(string $BillExpYear) Return the first Tblcd1 filtered by the BillExpYear column
 * @method     Tblcd1 findOneByBillCountry(string $BillCountry) Return the first Tblcd1 filtered by the BillCountry column
 *
 * @method     array findByCD1ID(int $CD1ID) Return Tblcd1 objects filtered by the CD1ID column
 * @method     array findByClientID(int $ClientID) Return Tblcd1 objects filtered by the ClientID column
 * @method     array findByBillFullName(string $BillFullName) Return Tblcd1 objects filtered by the BillFullName column
 * @method     array findByBillFirstName(string $BillFirstName) Return Tblcd1 objects filtered by the BillFirstName column
 * @method     array findByBillLastName(string $BillLastName) Return Tblcd1 objects filtered by the BillLastName column
 * @method     array findByBillAddress1(string $BillAddress1) Return Tblcd1 objects filtered by the BillAddress1 column
 * @method     array findByBillAddress2(string $BillAddress2) Return Tblcd1 objects filtered by the BillAddress2 column
 * @method     array findByBillCity(string $BillCity) Return Tblcd1 objects filtered by the BillCity column
 * @method     array findByBillState(string $BillState) Return Tblcd1 objects filtered by the BillState column
 * @method     array findByBillZip(string $BillZip) Return Tblcd1 objects filtered by the BillZip column
 * @method     array findByBillCardType(string $BillCardType) Return Tblcd1 objects filtered by the BillCardType column
 * @method     array findByBillExpMonth(string $BillExpMonth) Return Tblcd1 objects filtered by the BillExpMonth column
 * @method     array findByBillExpYear(string $BillExpYear) Return Tblcd1 objects filtered by the BillExpYear column
 * @method     array findByBillCountry(string $BillCountry) Return Tblcd1 objects filtered by the BillCountry column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcd1Query extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblcd1Query object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblcd1', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new Tblcd1Query object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    Tblcd1Query
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof Tblcd1Query) {
			return $criteria;
		}
		$query = new Tblcd1Query();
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
	 * @return    Tblcd1|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = Tblcd1Peer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(Tblcd1Peer::CD1ID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(Tblcd1Peer::CD1ID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CD1ID column
	 * 
	 * @param     int|array $cD1ID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByCD1ID($cD1ID = null, $comparison = null)
	{
		if (is_array($cD1ID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(Tblcd1Peer::CD1ID, $cD1ID, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(Tblcd1Peer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(Tblcd1Peer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the BillFullName column
	 * 
	 * @param     string $billFullName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillFullName($billFullName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billFullName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billFullName)) {
				$billFullName = str_replace('*', '%', $billFullName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLFULLNAME, $billFullName, $comparison);
	}

	/**
	 * Filter the query on the BillFirstName column
	 * 
	 * @param     string $billFirstName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillFirstName($billFirstName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billFirstName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billFirstName)) {
				$billFirstName = str_replace('*', '%', $billFirstName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLFIRSTNAME, $billFirstName, $comparison);
	}

	/**
	 * Filter the query on the BillLastName column
	 * 
	 * @param     string $billLastName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillLastName($billLastName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billLastName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billLastName)) {
				$billLastName = str_replace('*', '%', $billLastName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLLASTNAME, $billLastName, $comparison);
	}

	/**
	 * Filter the query on the BillAddress1 column
	 * 
	 * @param     string $billAddress1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillAddress1($billAddress1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billAddress1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billAddress1)) {
				$billAddress1 = str_replace('*', '%', $billAddress1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLADDRESS1, $billAddress1, $comparison);
	}

	/**
	 * Filter the query on the BillAddress2 column
	 * 
	 * @param     string $billAddress2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillAddress2($billAddress2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billAddress2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billAddress2)) {
				$billAddress2 = str_replace('*', '%', $billAddress2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLADDRESS2, $billAddress2, $comparison);
	}

	/**
	 * Filter the query on the BillCity column
	 * 
	 * @param     string $billCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillCity($billCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billCity)) {
				$billCity = str_replace('*', '%', $billCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLCITY, $billCity, $comparison);
	}

	/**
	 * Filter the query on the BillState column
	 * 
	 * @param     string $billState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillState($billState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billState)) {
				$billState = str_replace('*', '%', $billState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLSTATE, $billState, $comparison);
	}

	/**
	 * Filter the query on the BillZip column
	 * 
	 * @param     string $billZip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillZip($billZip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billZip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billZip)) {
				$billZip = str_replace('*', '%', $billZip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLZIP, $billZip, $comparison);
	}

	/**
	 * Filter the query on the BillCardType column
	 * 
	 * @param     string $billCardType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillCardType($billCardType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billCardType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billCardType)) {
				$billCardType = str_replace('*', '%', $billCardType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLCARDTYPE, $billCardType, $comparison);
	}

	/**
	 * Filter the query on the BillExpMonth column
	 * 
	 * @param     string $billExpMonth The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillExpMonth($billExpMonth = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billExpMonth)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billExpMonth)) {
				$billExpMonth = str_replace('*', '%', $billExpMonth);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLEXPMONTH, $billExpMonth, $comparison);
	}

	/**
	 * Filter the query on the BillExpYear column
	 * 
	 * @param     string $billExpYear The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillExpYear($billExpYear = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billExpYear)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billExpYear)) {
				$billExpYear = str_replace('*', '%', $billExpYear);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLEXPYEAR, $billExpYear, $comparison);
	}

	/**
	 * Filter the query on the BillCountry column
	 * 
	 * @param     string $billCountry The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function filterByBillCountry($billCountry = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billCountry)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billCountry)) {
				$billCountry = str_replace('*', '%', $billCountry);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(Tblcd1Peer::BILLCOUNTRY, $billCountry, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblcd1 $tblcd1 Object to remove from the list of results
	 *
	 * @return    Tblcd1Query The current query, for fluid interface
	 */
	public function prune($tblcd1 = null)
	{
		if ($tblcd1) {
			$this->addUsingAlias(Tblcd1Peer::CD1ID, $tblcd1->getCD1ID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblcd1Query
