<?php


/**
 * Base class that represents a query for the 'tblClients' table.
 *
 * 
 *
 * @method     TblclientsQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TblclientsQuery orderByFirstName($order = Criteria::ASC) Order by the FirstName column
 * @method     TblclientsQuery orderByLastName($order = Criteria::ASC) Order by the LastName column
 * @method     TblclientsQuery orderByEmailAddress($order = Criteria::ASC) Order by the EmailAddress column
 * @method     TblclientsQuery orderByHomePhone($order = Criteria::ASC) Order by the HomePhone column
 * @method     TblclientsQuery orderByWorkPhone($order = Criteria::ASC) Order by the WorkPhone column
 * @method     TblclientsQuery orderByCellPhone($order = Criteria::ASC) Order by the CellPhone column
 * @method     TblclientsQuery orderByShippingAddress1($order = Criteria::ASC) Order by the ShippingAddress1 column
 * @method     TblclientsQuery orderByShippingAddress2($order = Criteria::ASC) Order by the ShippingAddress2 column
 * @method     TblclientsQuery orderByShippingCity($order = Criteria::ASC) Order by the ShippingCity column
 * @method     TblclientsQuery orderByShippingState($order = Criteria::ASC) Order by the ShippingState column
 * @method     TblclientsQuery orderByShippingZip($order = Criteria::ASC) Order by the ShippingZip column
 * @method     TblclientsQuery orderByIPAddress($order = Criteria::ASC) Order by the IPAddress column
 * @method     TblclientsQuery orderByMaskedCard($order = Criteria::ASC) Order by the MaskedCard column
 * @method     TblclientsQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblclientsQuery orderByFirst4($order = Criteria::ASC) Order by the First4 column
 * @method     TblclientsQuery orderByLast4($order = Criteria::ASC) Order by the Last4 column
 * @method     TblclientsQuery orderByIsPartial($order = Criteria::ASC) Order by the IsPartial column
 * @method     TblclientsQuery orderByPartialDate($order = Criteria::ASC) Order by the PartialDate column
 * @method     TblclientsQuery orderByPublisherID($order = Criteria::ASC) Order by the PublisherID column
 * @method     TblclientsQuery orderBySubID($order = Criteria::ASC) Order by the SubID column
 * @method     TblclientsQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblclientsQuery orderByClickID($order = Criteria::ASC) Order by the ClickID column
 * @method     TblclientsQuery orderByLandingPageID($order = Criteria::ASC) Order by the LandingPageID column
 * @method     TblclientsQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblclientsQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblclientsQuery orderByLeadID($order = Criteria::ASC) Order by the LeadID column
 * @method     TblclientsQuery orderByReferCompanyID($order = Criteria::ASC) Order by the ReferCompanyID column
 * @method     TblclientsQuery orderByShippingCountry($order = Criteria::ASC) Order by the ShippingCountry column
 * @method     TblclientsQuery orderByCSUserID($order = Criteria::ASC) Order by the CSUserID column
 *
 * @method     TblclientsQuery groupByClientID() Group by the ClientID column
 * @method     TblclientsQuery groupByFirstName() Group by the FirstName column
 * @method     TblclientsQuery groupByLastName() Group by the LastName column
 * @method     TblclientsQuery groupByEmailAddress() Group by the EmailAddress column
 * @method     TblclientsQuery groupByHomePhone() Group by the HomePhone column
 * @method     TblclientsQuery groupByWorkPhone() Group by the WorkPhone column
 * @method     TblclientsQuery groupByCellPhone() Group by the CellPhone column
 * @method     TblclientsQuery groupByShippingAddress1() Group by the ShippingAddress1 column
 * @method     TblclientsQuery groupByShippingAddress2() Group by the ShippingAddress2 column
 * @method     TblclientsQuery groupByShippingCity() Group by the ShippingCity column
 * @method     TblclientsQuery groupByShippingState() Group by the ShippingState column
 * @method     TblclientsQuery groupByShippingZip() Group by the ShippingZip column
 * @method     TblclientsQuery groupByIPAddress() Group by the IPAddress column
 * @method     TblclientsQuery groupByMaskedCard() Group by the MaskedCard column
 * @method     TblclientsQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblclientsQuery groupByFirst4() Group by the First4 column
 * @method     TblclientsQuery groupByLast4() Group by the Last4 column
 * @method     TblclientsQuery groupByIsPartial() Group by the IsPartial column
 * @method     TblclientsQuery groupByPartialDate() Group by the PartialDate column
 * @method     TblclientsQuery groupByPublisherID() Group by the PublisherID column
 * @method     TblclientsQuery groupBySubID() Group by the SubID column
 * @method     TblclientsQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblclientsQuery groupByClickID() Group by the ClickID column
 * @method     TblclientsQuery groupByLandingPageID() Group by the LandingPageID column
 * @method     TblclientsQuery groupByProductID() Group by the ProductID column
 * @method     TblclientsQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblclientsQuery groupByLeadID() Group by the LeadID column
 * @method     TblclientsQuery groupByReferCompanyID() Group by the ReferCompanyID column
 * @method     TblclientsQuery groupByShippingCountry() Group by the ShippingCountry column
 * @method     TblclientsQuery groupByCSUserID() Group by the CSUserID column
 *
 * @method     TblclientsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblclientsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblclientsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblclients findOne(PropelPDO $con = null) Return the first Tblclients matching the query
 * @method     Tblclients findOneOrCreate(PropelPDO $con = null) Return the first Tblclients matching the query, or a new Tblclients object populated from the query conditions when no match is found
 *
 * @method     Tblclients findOneByClientID(int $ClientID) Return the first Tblclients filtered by the ClientID column
 * @method     Tblclients findOneByFirstName(string $FirstName) Return the first Tblclients filtered by the FirstName column
 * @method     Tblclients findOneByLastName(string $LastName) Return the first Tblclients filtered by the LastName column
 * @method     Tblclients findOneByEmailAddress(string $EmailAddress) Return the first Tblclients filtered by the EmailAddress column
 * @method     Tblclients findOneByHomePhone(string $HomePhone) Return the first Tblclients filtered by the HomePhone column
 * @method     Tblclients findOneByWorkPhone(string $WorkPhone) Return the first Tblclients filtered by the WorkPhone column
 * @method     Tblclients findOneByCellPhone(string $CellPhone) Return the first Tblclients filtered by the CellPhone column
 * @method     Tblclients findOneByShippingAddress1(string $ShippingAddress1) Return the first Tblclients filtered by the ShippingAddress1 column
 * @method     Tblclients findOneByShippingAddress2(string $ShippingAddress2) Return the first Tblclients filtered by the ShippingAddress2 column
 * @method     Tblclients findOneByShippingCity(string $ShippingCity) Return the first Tblclients filtered by the ShippingCity column
 * @method     Tblclients findOneByShippingState(string $ShippingState) Return the first Tblclients filtered by the ShippingState column
 * @method     Tblclients findOneByShippingZip(string $ShippingZip) Return the first Tblclients filtered by the ShippingZip column
 * @method     Tblclients findOneByIPAddress(string $IPAddress) Return the first Tblclients filtered by the IPAddress column
 * @method     Tblclients findOneByMaskedCard(string $MaskedCard) Return the first Tblclients filtered by the MaskedCard column
 * @method     Tblclients findOneByCreatedDate(string $CreatedDate) Return the first Tblclients filtered by the CreatedDate column
 * @method     Tblclients findOneByFirst4(string $First4) Return the first Tblclients filtered by the First4 column
 * @method     Tblclients findOneByLast4(string $Last4) Return the first Tblclients filtered by the Last4 column
 * @method     Tblclients findOneByIsPartial(int $IsPartial) Return the first Tblclients filtered by the IsPartial column
 * @method     Tblclients findOneByPartialDate(string $PartialDate) Return the first Tblclients filtered by the PartialDate column
 * @method     Tblclients findOneByPublisherID(int $PublisherID) Return the first Tblclients filtered by the PublisherID column
 * @method     Tblclients findOneBySubID(string $SubID) Return the first Tblclients filtered by the SubID column
 * @method     Tblclients findOneByCompanyID(int $CompanyID) Return the first Tblclients filtered by the CompanyID column
 * @method     Tblclients findOneByClickID(int $ClickID) Return the first Tblclients filtered by the ClickID column
 * @method     Tblclients findOneByLandingPageID(int $LandingPageID) Return the first Tblclients filtered by the LandingPageID column
 * @method     Tblclients findOneByProductID(int $ProductID) Return the first Tblclients filtered by the ProductID column
 * @method     Tblclients findOneByCampaignID(int $CampaignID) Return the first Tblclients filtered by the CampaignID column
 * @method     Tblclients findOneByLeadID(int $LeadID) Return the first Tblclients filtered by the LeadID column
 * @method     Tblclients findOneByReferCompanyID(int $ReferCompanyID) Return the first Tblclients filtered by the ReferCompanyID column
 * @method     Tblclients findOneByShippingCountry(string $ShippingCountry) Return the first Tblclients filtered by the ShippingCountry column
 * @method     Tblclients findOneByCSUserID(int $CSUserID) Return the first Tblclients filtered by the CSUserID column
 *
 * @method     array findByClientID(int $ClientID) Return Tblclients objects filtered by the ClientID column
 * @method     array findByFirstName(string $FirstName) Return Tblclients objects filtered by the FirstName column
 * @method     array findByLastName(string $LastName) Return Tblclients objects filtered by the LastName column
 * @method     array findByEmailAddress(string $EmailAddress) Return Tblclients objects filtered by the EmailAddress column
 * @method     array findByHomePhone(string $HomePhone) Return Tblclients objects filtered by the HomePhone column
 * @method     array findByWorkPhone(string $WorkPhone) Return Tblclients objects filtered by the WorkPhone column
 * @method     array findByCellPhone(string $CellPhone) Return Tblclients objects filtered by the CellPhone column
 * @method     array findByShippingAddress1(string $ShippingAddress1) Return Tblclients objects filtered by the ShippingAddress1 column
 * @method     array findByShippingAddress2(string $ShippingAddress2) Return Tblclients objects filtered by the ShippingAddress2 column
 * @method     array findByShippingCity(string $ShippingCity) Return Tblclients objects filtered by the ShippingCity column
 * @method     array findByShippingState(string $ShippingState) Return Tblclients objects filtered by the ShippingState column
 * @method     array findByShippingZip(string $ShippingZip) Return Tblclients objects filtered by the ShippingZip column
 * @method     array findByIPAddress(string $IPAddress) Return Tblclients objects filtered by the IPAddress column
 * @method     array findByMaskedCard(string $MaskedCard) Return Tblclients objects filtered by the MaskedCard column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblclients objects filtered by the CreatedDate column
 * @method     array findByFirst4(string $First4) Return Tblclients objects filtered by the First4 column
 * @method     array findByLast4(string $Last4) Return Tblclients objects filtered by the Last4 column
 * @method     array findByIsPartial(int $IsPartial) Return Tblclients objects filtered by the IsPartial column
 * @method     array findByPartialDate(string $PartialDate) Return Tblclients objects filtered by the PartialDate column
 * @method     array findByPublisherID(int $PublisherID) Return Tblclients objects filtered by the PublisherID column
 * @method     array findBySubID(string $SubID) Return Tblclients objects filtered by the SubID column
 * @method     array findByCompanyID(int $CompanyID) Return Tblclients objects filtered by the CompanyID column
 * @method     array findByClickID(int $ClickID) Return Tblclients objects filtered by the ClickID column
 * @method     array findByLandingPageID(int $LandingPageID) Return Tblclients objects filtered by the LandingPageID column
 * @method     array findByProductID(int $ProductID) Return Tblclients objects filtered by the ProductID column
 * @method     array findByCampaignID(int $CampaignID) Return Tblclients objects filtered by the CampaignID column
 * @method     array findByLeadID(int $LeadID) Return Tblclients objects filtered by the LeadID column
 * @method     array findByReferCompanyID(int $ReferCompanyID) Return Tblclients objects filtered by the ReferCompanyID column
 * @method     array findByShippingCountry(string $ShippingCountry) Return Tblclients objects filtered by the ShippingCountry column
 * @method     array findByCSUserID(int $CSUserID) Return Tblclients objects filtered by the CSUserID column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblclientsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblclientsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblclients', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblclientsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblclientsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblclientsQuery) {
			return $criteria;
		}
		$query = new TblclientsQuery();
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
	 * @return    Tblclients|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblclientsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblclientsPeer::CLIENTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblclientsPeer::CLIENTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblclientsPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the FirstName column
	 * 
	 * @param     string $firstName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblclientsPeer::FIRSTNAME, $firstName, $comparison);
	}

	/**
	 * Filter the query on the LastName column
	 * 
	 * @param     string $lastName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblclientsPeer::LASTNAME, $lastName, $comparison);
	}

	/**
	 * Filter the query on the EmailAddress column
	 * 
	 * @param     string $emailAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TblclientsPeer::EMAILADDRESS, $emailAddress, $comparison);
	}

	/**
	 * Filter the query on the HomePhone column
	 * 
	 * @param     string $homePhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByHomePhone($homePhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($homePhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $homePhone)) {
				$homePhone = str_replace('*', '%', $homePhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::HOMEPHONE, $homePhone, $comparison);
	}

	/**
	 * Filter the query on the WorkPhone column
	 * 
	 * @param     string $workPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByWorkPhone($workPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($workPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $workPhone)) {
				$workPhone = str_replace('*', '%', $workPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::WORKPHONE, $workPhone, $comparison);
	}

	/**
	 * Filter the query on the CellPhone column
	 * 
	 * @param     string $cellPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByCellPhone($cellPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($cellPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $cellPhone)) {
				$cellPhone = str_replace('*', '%', $cellPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::CELLPHONE, $cellPhone, $comparison);
	}

	/**
	 * Filter the query on the ShippingAddress1 column
	 * 
	 * @param     string $shippingAddress1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByShippingAddress1($shippingAddress1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingAddress1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingAddress1)) {
				$shippingAddress1 = str_replace('*', '%', $shippingAddress1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::SHIPPINGADDRESS1, $shippingAddress1, $comparison);
	}

	/**
	 * Filter the query on the ShippingAddress2 column
	 * 
	 * @param     string $shippingAddress2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByShippingAddress2($shippingAddress2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingAddress2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingAddress2)) {
				$shippingAddress2 = str_replace('*', '%', $shippingAddress2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::SHIPPINGADDRESS2, $shippingAddress2, $comparison);
	}

	/**
	 * Filter the query on the ShippingCity column
	 * 
	 * @param     string $shippingCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByShippingCity($shippingCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingCity)) {
				$shippingCity = str_replace('*', '%', $shippingCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::SHIPPINGCITY, $shippingCity, $comparison);
	}

	/**
	 * Filter the query on the ShippingState column
	 * 
	 * @param     string $shippingState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByShippingState($shippingState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingState)) {
				$shippingState = str_replace('*', '%', $shippingState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::SHIPPINGSTATE, $shippingState, $comparison);
	}

	/**
	 * Filter the query on the ShippingZip column
	 * 
	 * @param     string $shippingZip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByShippingZip($shippingZip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingZip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingZip)) {
				$shippingZip = str_replace('*', '%', $shippingZip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::SHIPPINGZIP, $shippingZip, $comparison);
	}

	/**
	 * Filter the query on the IPAddress column
	 * 
	 * @param     string $iPAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByIPAddress($iPAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($iPAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $iPAddress)) {
				$iPAddress = str_replace('*', '%', $iPAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::IPADDRESS, $iPAddress, $comparison);
	}

	/**
	 * Filter the query on the MaskedCard column
	 * 
	 * @param     string $maskedCard The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByMaskedCard($maskedCard = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($maskedCard)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $maskedCard)) {
				$maskedCard = str_replace('*', '%', $maskedCard);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::MASKEDCARD, $maskedCard, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblclientsPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblclientsPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the First4 column
	 * 
	 * @param     string $first4 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByFirst4($first4 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($first4)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $first4)) {
				$first4 = str_replace('*', '%', $first4);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::FIRST4, $first4, $comparison);
	}

	/**
	 * Filter the query on the Last4 column
	 * 
	 * @param     string $last4 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByLast4($last4 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($last4)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $last4)) {
				$last4 = str_replace('*', '%', $last4);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::LAST4, $last4, $comparison);
	}

	/**
	 * Filter the query on the IsPartial column
	 * 
	 * @param     int|array $isPartial The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByIsPartial($isPartial = null, $comparison = null)
	{
		if (is_array($isPartial)) {
			$useMinMax = false;
			if (isset($isPartial['min'])) {
				$this->addUsingAlias(TblclientsPeer::ISPARTIAL, $isPartial['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isPartial['max'])) {
				$this->addUsingAlias(TblclientsPeer::ISPARTIAL, $isPartial['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::ISPARTIAL, $isPartial, $comparison);
	}

	/**
	 * Filter the query on the PartialDate column
	 * 
	 * @param     string|array $partialDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByPartialDate($partialDate = null, $comparison = null)
	{
		if (is_array($partialDate)) {
			$useMinMax = false;
			if (isset($partialDate['min'])) {
				$this->addUsingAlias(TblclientsPeer::PARTIALDATE, $partialDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($partialDate['max'])) {
				$this->addUsingAlias(TblclientsPeer::PARTIALDATE, $partialDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::PARTIALDATE, $partialDate, $comparison);
	}

	/**
	 * Filter the query on the PublisherID column
	 * 
	 * @param     int|array $publisherID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByPublisherID($publisherID = null, $comparison = null)
	{
		if (is_array($publisherID)) {
			$useMinMax = false;
			if (isset($publisherID['min'])) {
				$this->addUsingAlias(TblclientsPeer::PUBLISHERID, $publisherID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($publisherID['max'])) {
				$this->addUsingAlias(TblclientsPeer::PUBLISHERID, $publisherID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::PUBLISHERID, $publisherID, $comparison);
	}

	/**
	 * Filter the query on the SubID column
	 * 
	 * @param     string $subID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterBySubID($subID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($subID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $subID)) {
				$subID = str_replace('*', '%', $subID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::SUBID, $subID, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblclientsPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblclientsPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the ClickID column
	 * 
	 * @param     int|array $clickID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByClickID($clickID = null, $comparison = null)
	{
		if (is_array($clickID)) {
			$useMinMax = false;
			if (isset($clickID['min'])) {
				$this->addUsingAlias(TblclientsPeer::CLICKID, $clickID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clickID['max'])) {
				$this->addUsingAlias(TblclientsPeer::CLICKID, $clickID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::CLICKID, $clickID, $comparison);
	}

	/**
	 * Filter the query on the LandingPageID column
	 * 
	 * @param     int|array $landingPageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByLandingPageID($landingPageID = null, $comparison = null)
	{
		if (is_array($landingPageID)) {
			$useMinMax = false;
			if (isset($landingPageID['min'])) {
				$this->addUsingAlias(TblclientsPeer::LANDINGPAGEID, $landingPageID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($landingPageID['max'])) {
				$this->addUsingAlias(TblclientsPeer::LANDINGPAGEID, $landingPageID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::LANDINGPAGEID, $landingPageID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblclientsPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblclientsPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TblclientsPeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TblclientsPeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the LeadID column
	 * 
	 * @param     int|array $leadID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByLeadID($leadID = null, $comparison = null)
	{
		if (is_array($leadID)) {
			$useMinMax = false;
			if (isset($leadID['min'])) {
				$this->addUsingAlias(TblclientsPeer::LEADID, $leadID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($leadID['max'])) {
				$this->addUsingAlias(TblclientsPeer::LEADID, $leadID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::LEADID, $leadID, $comparison);
	}

	/**
	 * Filter the query on the ReferCompanyID column
	 * 
	 * @param     int|array $referCompanyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByReferCompanyID($referCompanyID = null, $comparison = null)
	{
		if (is_array($referCompanyID)) {
			$useMinMax = false;
			if (isset($referCompanyID['min'])) {
				$this->addUsingAlias(TblclientsPeer::REFERCOMPANYID, $referCompanyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($referCompanyID['max'])) {
				$this->addUsingAlias(TblclientsPeer::REFERCOMPANYID, $referCompanyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::REFERCOMPANYID, $referCompanyID, $comparison);
	}

	/**
	 * Filter the query on the ShippingCountry column
	 * 
	 * @param     string $shippingCountry The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByShippingCountry($shippingCountry = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingCountry)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingCountry)) {
				$shippingCountry = str_replace('*', '%', $shippingCountry);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::SHIPPINGCOUNTRY, $shippingCountry, $comparison);
	}

	/**
	 * Filter the query on the CSUserID column
	 * 
	 * @param     int|array $cSUserID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function filterByCSUserID($cSUserID = null, $comparison = null)
	{
		if (is_array($cSUserID)) {
			$useMinMax = false;
			if (isset($cSUserID['min'])) {
				$this->addUsingAlias(TblclientsPeer::CSUSERID, $cSUserID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($cSUserID['max'])) {
				$this->addUsingAlias(TblclientsPeer::CSUSERID, $cSUserID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblclientsPeer::CSUSERID, $cSUserID, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblclients $tblclients Object to remove from the list of results
	 *
	 * @return    TblclientsQuery The current query, for fluid interface
	 */
	public function prune($tblclients = null)
	{
		if ($tblclients) {
			$this->addUsingAlias(TblclientsPeer::CLIENTID, $tblclients->getClientID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblclientsQuery
