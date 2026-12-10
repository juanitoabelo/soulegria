<?php


/**
 * Base class that represents a query for the 'tblMerchantOwners' table.
 *
 * 
 *
 * @method     TblmerchantownersQuery orderByMerchantOwnerID($order = Criteria::ASC) Order by the MerchantOwnerID column
 * @method     TblmerchantownersQuery orderByFirstName($order = Criteria::ASC) Order by the FirstName column
 * @method     TblmerchantownersQuery orderByLastName($order = Criteria::ASC) Order by the LastName column
 * @method     TblmerchantownersQuery orderByEmailAddress($order = Criteria::ASC) Order by the EmailAddress column
 * @method     TblmerchantownersQuery orderByPassword($order = Criteria::ASC) Order by the Password column
 * @method     TblmerchantownersQuery orderByRatingID($order = Criteria::ASC) Order by the RatingID column
 * @method     TblmerchantownersQuery orderByStatus($order = Criteria::ASC) Order by the Status column
 * @method     TblmerchantownersQuery orderByAddress($order = Criteria::ASC) Order by the Address column
 * @method     TblmerchantownersQuery orderByCity($order = Criteria::ASC) Order by the City column
 * @method     TblmerchantownersQuery orderByState($order = Criteria::ASC) Order by the State column
 * @method     TblmerchantownersQuery orderByZip($order = Criteria::ASC) Order by the Zip column
 * @method     TblmerchantownersQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 *
 * @method     TblmerchantownersQuery groupByMerchantOwnerID() Group by the MerchantOwnerID column
 * @method     TblmerchantownersQuery groupByFirstName() Group by the FirstName column
 * @method     TblmerchantownersQuery groupByLastName() Group by the LastName column
 * @method     TblmerchantownersQuery groupByEmailAddress() Group by the EmailAddress column
 * @method     TblmerchantownersQuery groupByPassword() Group by the Password column
 * @method     TblmerchantownersQuery groupByRatingID() Group by the RatingID column
 * @method     TblmerchantownersQuery groupByStatus() Group by the Status column
 * @method     TblmerchantownersQuery groupByAddress() Group by the Address column
 * @method     TblmerchantownersQuery groupByCity() Group by the City column
 * @method     TblmerchantownersQuery groupByState() Group by the State column
 * @method     TblmerchantownersQuery groupByZip() Group by the Zip column
 * @method     TblmerchantownersQuery groupByCreatedDate() Group by the CreatedDate column
 *
 * @method     TblmerchantownersQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblmerchantownersQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblmerchantownersQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblmerchantowners findOne(PropelPDO $con = null) Return the first Tblmerchantowners matching the query
 * @method     Tblmerchantowners findOneOrCreate(PropelPDO $con = null) Return the first Tblmerchantowners matching the query, or a new Tblmerchantowners object populated from the query conditions when no match is found
 *
 * @method     Tblmerchantowners findOneByMerchantOwnerID(int $MerchantOwnerID) Return the first Tblmerchantowners filtered by the MerchantOwnerID column
 * @method     Tblmerchantowners findOneByFirstName(string $FirstName) Return the first Tblmerchantowners filtered by the FirstName column
 * @method     Tblmerchantowners findOneByLastName(string $LastName) Return the first Tblmerchantowners filtered by the LastName column
 * @method     Tblmerchantowners findOneByEmailAddress(string $EmailAddress) Return the first Tblmerchantowners filtered by the EmailAddress column
 * @method     Tblmerchantowners findOneByPassword(string $Password) Return the first Tblmerchantowners filtered by the Password column
 * @method     Tblmerchantowners findOneByRatingID(int $RatingID) Return the first Tblmerchantowners filtered by the RatingID column
 * @method     Tblmerchantowners findOneByStatus(string $Status) Return the first Tblmerchantowners filtered by the Status column
 * @method     Tblmerchantowners findOneByAddress(string $Address) Return the first Tblmerchantowners filtered by the Address column
 * @method     Tblmerchantowners findOneByCity(string $City) Return the first Tblmerchantowners filtered by the City column
 * @method     Tblmerchantowners findOneByState(string $State) Return the first Tblmerchantowners filtered by the State column
 * @method     Tblmerchantowners findOneByZip(string $Zip) Return the first Tblmerchantowners filtered by the Zip column
 * @method     Tblmerchantowners findOneByCreatedDate(string $CreatedDate) Return the first Tblmerchantowners filtered by the CreatedDate column
 *
 * @method     array findByMerchantOwnerID(int $MerchantOwnerID) Return Tblmerchantowners objects filtered by the MerchantOwnerID column
 * @method     array findByFirstName(string $FirstName) Return Tblmerchantowners objects filtered by the FirstName column
 * @method     array findByLastName(string $LastName) Return Tblmerchantowners objects filtered by the LastName column
 * @method     array findByEmailAddress(string $EmailAddress) Return Tblmerchantowners objects filtered by the EmailAddress column
 * @method     array findByPassword(string $Password) Return Tblmerchantowners objects filtered by the Password column
 * @method     array findByRatingID(int $RatingID) Return Tblmerchantowners objects filtered by the RatingID column
 * @method     array findByStatus(string $Status) Return Tblmerchantowners objects filtered by the Status column
 * @method     array findByAddress(string $Address) Return Tblmerchantowners objects filtered by the Address column
 * @method     array findByCity(string $City) Return Tblmerchantowners objects filtered by the City column
 * @method     array findByState(string $State) Return Tblmerchantowners objects filtered by the State column
 * @method     array findByZip(string $Zip) Return Tblmerchantowners objects filtered by the Zip column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblmerchantowners objects filtered by the CreatedDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblmerchantownersQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblmerchantownersQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblmerchantowners', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblmerchantownersQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblmerchantownersQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblmerchantownersQuery) {
			return $criteria;
		}
		$query = new TblmerchantownersQuery();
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
	 * @return    Tblmerchantowners|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblmerchantownersPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblmerchantownersPeer::MERCHANTOWNERID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblmerchantownersPeer::MERCHANTOWNERID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the MerchantOwnerID column
	 * 
	 * @param     int|array $merchantOwnerID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByMerchantOwnerID($merchantOwnerID = null, $comparison = null)
	{
		if (is_array($merchantOwnerID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblmerchantownersPeer::MERCHANTOWNERID, $merchantOwnerID, $comparison);
	}

	/**
	 * Filter the query on the FirstName column
	 * 
	 * @param     string $firstName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByFirstName($firstName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($firstName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $firstName)) {
				$firstName = str_replace('*', '%', $firstName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::FIRSTNAME, $firstName, $comparison);
	}

	/**
	 * Filter the query on the LastName column
	 * 
	 * @param     string $lastName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByLastName($lastName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($lastName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $lastName)) {
				$lastName = str_replace('*', '%', $lastName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::LASTNAME, $lastName, $comparison);
	}

	/**
	 * Filter the query on the EmailAddress column
	 * 
	 * @param     string $emailAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByEmailAddress($emailAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($emailAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $emailAddress)) {
				$emailAddress = str_replace('*', '%', $emailAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::EMAILADDRESS, $emailAddress, $comparison);
	}

	/**
	 * Filter the query on the Password column
	 * 
	 * @param     string $password The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByPassword($password = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($password)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $password)) {
				$password = str_replace('*', '%', $password);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::PASSWORD, $password, $comparison);
	}

	/**
	 * Filter the query on the RatingID column
	 * 
	 * @param     int|array $ratingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByRatingID($ratingID = null, $comparison = null)
	{
		if (is_array($ratingID)) {
			$useMinMax = false;
			if (isset($ratingID['min'])) {
				$this->addUsingAlias(TblmerchantownersPeer::RATINGID, $ratingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ratingID['max'])) {
				$this->addUsingAlias(TblmerchantownersPeer::RATINGID, $ratingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::RATINGID, $ratingID, $comparison);
	}

	/**
	 * Filter the query on the Status column
	 * 
	 * @param     string $status The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblmerchantownersPeer::STATUS, $status, $comparison);
	}

	/**
	 * Filter the query on the Address column
	 * 
	 * @param     string $address The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByAddress($address = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($address)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $address)) {
				$address = str_replace('*', '%', $address);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::ADDRESS, $address, $comparison);
	}

	/**
	 * Filter the query on the City column
	 * 
	 * @param     string $city The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByCity($city = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($city)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $city)) {
				$city = str_replace('*', '%', $city);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::CITY, $city, $comparison);
	}

	/**
	 * Filter the query on the State column
	 * 
	 * @param     string $state The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByState($state = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($state)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $state)) {
				$state = str_replace('*', '%', $state);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::STATE, $state, $comparison);
	}

	/**
	 * Filter the query on the Zip column
	 * 
	 * @param     string $zip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByZip($zip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($zip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $zip)) {
				$zip = str_replace('*', '%', $zip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::ZIP, $zip, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblmerchantownersPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblmerchantownersPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantownersPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblmerchantowners $tblmerchantowners Object to remove from the list of results
	 *
	 * @return    TblmerchantownersQuery The current query, for fluid interface
	 */
	public function prune($tblmerchantowners = null)
	{
		if ($tblmerchantowners) {
			$this->addUsingAlias(TblmerchantownersPeer::MERCHANTOWNERID, $tblmerchantowners->getMerchantOwnerID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblmerchantownersQuery
