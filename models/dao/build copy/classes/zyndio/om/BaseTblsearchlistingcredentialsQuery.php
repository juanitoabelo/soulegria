<?php


/**
 * Base class that represents a query for the 'tblSearchListingCredentials' table.
 *
 * 
 *
 * @method     TblsearchlistingcredentialsQuery orderByCredentialID($order = Criteria::ASC) Order by the CredentialID column
 * @method     TblsearchlistingcredentialsQuery orderBySearchListingID($order = Criteria::ASC) Order by the SearchListingID column
 * @method     TblsearchlistingcredentialsQuery orderByCredentialType($order = Criteria::ASC) Order by the CredentialType column
 * @method     TblsearchlistingcredentialsQuery orderByLicenseNumber($order = Criteria::ASC) Order by the LicenseNumber column
 * @method     TblsearchlistingcredentialsQuery orderByLicenseState($order = Criteria::ASC) Order by the LicenseState column
 * @method     TblsearchlistingcredentialsQuery orderByLicenseExpire($order = Criteria::ASC) Order by the LicenseExpire column
 * @method     TblsearchlistingcredentialsQuery orderByInstitution($order = Criteria::ASC) Order by the Institution column
 * @method     TblsearchlistingcredentialsQuery orderByLicenseDate($order = Criteria::ASC) Order by the LicenseDate column
 * @method     TblsearchlistingcredentialsQuery orderByYearsInBusiness($order = Criteria::ASC) Order by the YearsInBusiness column
 *
 * @method     TblsearchlistingcredentialsQuery groupByCredentialID() Group by the CredentialID column
 * @method     TblsearchlistingcredentialsQuery groupBySearchListingID() Group by the SearchListingID column
 * @method     TblsearchlistingcredentialsQuery groupByCredentialType() Group by the CredentialType column
 * @method     TblsearchlistingcredentialsQuery groupByLicenseNumber() Group by the LicenseNumber column
 * @method     TblsearchlistingcredentialsQuery groupByLicenseState() Group by the LicenseState column
 * @method     TblsearchlistingcredentialsQuery groupByLicenseExpire() Group by the LicenseExpire column
 * @method     TblsearchlistingcredentialsQuery groupByInstitution() Group by the Institution column
 * @method     TblsearchlistingcredentialsQuery groupByLicenseDate() Group by the LicenseDate column
 * @method     TblsearchlistingcredentialsQuery groupByYearsInBusiness() Group by the YearsInBusiness column
 *
 * @method     TblsearchlistingcredentialsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblsearchlistingcredentialsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblsearchlistingcredentialsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblsearchlistingcredentials findOne(PropelPDO $con = null) Return the first Tblsearchlistingcredentials matching the query
 * @method     Tblsearchlistingcredentials findOneOrCreate(PropelPDO $con = null) Return the first Tblsearchlistingcredentials matching the query, or a new Tblsearchlistingcredentials object populated from the query conditions when no match is found
 *
 * @method     Tblsearchlistingcredentials findOneByCredentialID(int $CredentialID) Return the first Tblsearchlistingcredentials filtered by the CredentialID column
 * @method     Tblsearchlistingcredentials findOneBySearchListingID(int $SearchListingID) Return the first Tblsearchlistingcredentials filtered by the SearchListingID column
 * @method     Tblsearchlistingcredentials findOneByCredentialType(string $CredentialType) Return the first Tblsearchlistingcredentials filtered by the CredentialType column
 * @method     Tblsearchlistingcredentials findOneByLicenseNumber(string $LicenseNumber) Return the first Tblsearchlistingcredentials filtered by the LicenseNumber column
 * @method     Tblsearchlistingcredentials findOneByLicenseState(string $LicenseState) Return the first Tblsearchlistingcredentials filtered by the LicenseState column
 * @method     Tblsearchlistingcredentials findOneByLicenseExpire(string $LicenseExpire) Return the first Tblsearchlistingcredentials filtered by the LicenseExpire column
 * @method     Tblsearchlistingcredentials findOneByInstitution(string $Institution) Return the first Tblsearchlistingcredentials filtered by the Institution column
 * @method     Tblsearchlistingcredentials findOneByLicenseDate(string $LicenseDate) Return the first Tblsearchlistingcredentials filtered by the LicenseDate column
 * @method     Tblsearchlistingcredentials findOneByYearsInBusiness(string $YearsInBusiness) Return the first Tblsearchlistingcredentials filtered by the YearsInBusiness column
 *
 * @method     array findByCredentialID(int $CredentialID) Return Tblsearchlistingcredentials objects filtered by the CredentialID column
 * @method     array findBySearchListingID(int $SearchListingID) Return Tblsearchlistingcredentials objects filtered by the SearchListingID column
 * @method     array findByCredentialType(string $CredentialType) Return Tblsearchlistingcredentials objects filtered by the CredentialType column
 * @method     array findByLicenseNumber(string $LicenseNumber) Return Tblsearchlistingcredentials objects filtered by the LicenseNumber column
 * @method     array findByLicenseState(string $LicenseState) Return Tblsearchlistingcredentials objects filtered by the LicenseState column
 * @method     array findByLicenseExpire(string $LicenseExpire) Return Tblsearchlistingcredentials objects filtered by the LicenseExpire column
 * @method     array findByInstitution(string $Institution) Return Tblsearchlistingcredentials objects filtered by the Institution column
 * @method     array findByLicenseDate(string $LicenseDate) Return Tblsearchlistingcredentials objects filtered by the LicenseDate column
 * @method     array findByYearsInBusiness(string $YearsInBusiness) Return Tblsearchlistingcredentials objects filtered by the YearsInBusiness column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblsearchlistingcredentialsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblsearchlistingcredentialsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblsearchlistingcredentials', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblsearchlistingcredentialsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblsearchlistingcredentialsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblsearchlistingcredentialsQuery) {
			return $criteria;
		}
		$query = new TblsearchlistingcredentialsQuery();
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
	 * @return    Tblsearchlistingcredentials|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblsearchlistingcredentialsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::CREDENTIALID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::CREDENTIALID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CredentialID column
	 * 
	 * @param     int|array $credentialID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByCredentialID($credentialID = null, $comparison = null)
	{
		if (is_array($credentialID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::CREDENTIALID, $credentialID, $comparison);
	}

	/**
	 * Filter the query on the SearchListingID column
	 * 
	 * @param     int|array $searchListingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterBySearchListingID($searchListingID = null, $comparison = null)
	{
		if (is_array($searchListingID)) {
			$useMinMax = false;
			if (isset($searchListingID['min'])) {
				$this->addUsingAlias(TblsearchlistingcredentialsPeer::SEARCHLISTINGID, $searchListingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($searchListingID['max'])) {
				$this->addUsingAlias(TblsearchlistingcredentialsPeer::SEARCHLISTINGID, $searchListingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::SEARCHLISTINGID, $searchListingID, $comparison);
	}

	/**
	 * Filter the query on the CredentialType column
	 * 
	 * @param     string $credentialType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByCredentialType($credentialType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($credentialType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $credentialType)) {
				$credentialType = str_replace('*', '%', $credentialType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::CREDENTIALTYPE, $credentialType, $comparison);
	}

	/**
	 * Filter the query on the LicenseNumber column
	 * 
	 * @param     string $licenseNumber The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByLicenseNumber($licenseNumber = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($licenseNumber)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $licenseNumber)) {
				$licenseNumber = str_replace('*', '%', $licenseNumber);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSENUMBER, $licenseNumber, $comparison);
	}

	/**
	 * Filter the query on the LicenseState column
	 * 
	 * @param     string $licenseState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByLicenseState($licenseState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($licenseState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $licenseState)) {
				$licenseState = str_replace('*', '%', $licenseState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSESTATE, $licenseState, $comparison);
	}

	/**
	 * Filter the query on the LicenseExpire column
	 * 
	 * @param     string|array $licenseExpire The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByLicenseExpire($licenseExpire = null, $comparison = null)
	{
		if (is_array($licenseExpire)) {
			$useMinMax = false;
			if (isset($licenseExpire['min'])) {
				$this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSEEXPIRE, $licenseExpire['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($licenseExpire['max'])) {
				$this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSEEXPIRE, $licenseExpire['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSEEXPIRE, $licenseExpire, $comparison);
	}

	/**
	 * Filter the query on the Institution column
	 * 
	 * @param     string $institution The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByInstitution($institution = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($institution)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $institution)) {
				$institution = str_replace('*', '%', $institution);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::INSTITUTION, $institution, $comparison);
	}

	/**
	 * Filter the query on the LicenseDate column
	 * 
	 * @param     string|array $licenseDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByLicenseDate($licenseDate = null, $comparison = null)
	{
		if (is_array($licenseDate)) {
			$useMinMax = false;
			if (isset($licenseDate['min'])) {
				$this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSEDATE, $licenseDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($licenseDate['max'])) {
				$this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSEDATE, $licenseDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::LICENSEDATE, $licenseDate, $comparison);
	}

	/**
	 * Filter the query on the YearsInBusiness column
	 * 
	 * @param     string $yearsInBusiness The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function filterByYearsInBusiness($yearsInBusiness = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($yearsInBusiness)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $yearsInBusiness)) {
				$yearsInBusiness = str_replace('*', '%', $yearsInBusiness);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblsearchlistingcredentialsPeer::YEARSINBUSINESS, $yearsInBusiness, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblsearchlistingcredentials $tblsearchlistingcredentials Object to remove from the list of results
	 *
	 * @return    TblsearchlistingcredentialsQuery The current query, for fluid interface
	 */
	public function prune($tblsearchlistingcredentials = null)
	{
		if ($tblsearchlistingcredentials) {
			$this->addUsingAlias(TblsearchlistingcredentialsPeer::CREDENTIALID, $tblsearchlistingcredentials->getCredentialID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblsearchlistingcredentialsQuery
