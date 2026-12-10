<?php


/**
 * Base class that represents a query for the 'tblMerchants' table.
 *
 * 
 *
 * @method     TblmerchantsQuery orderByMerchantID($order = Criteria::ASC) Order by the MerchantID column
 * @method     TblmerchantsQuery orderByMerchantName($order = Criteria::ASC) Order by the MerchantName column
 * @method     TblmerchantsQuery orderByGatewayID($order = Criteria::ASC) Order by the GatewayID column
 * @method     TblmerchantsQuery orderByOwnerID($order = Criteria::ASC) Order by the OwnerID column
 * @method     TblmerchantsQuery orderByLimitAmount($order = Criteria::ASC) Order by the LimitAmount column
 * @method     TblmerchantsQuery orderByBuffer($order = Criteria::ASC) Order by the Buffer column
 * @method     TblmerchantsQuery orderBySiteLogin($order = Criteria::ASC) Order by the SiteLogin column
 * @method     TblmerchantsQuery orderBySitePass($order = Criteria::ASC) Order by the SitePass column
 * @method     TblmerchantsQuery orderByLoginID($order = Criteria::ASC) Order by the LoginID column
 * @method     TblmerchantsQuery orderByTransKey($order = Criteria::ASC) Order by the TransKey column
 * @method     TblmerchantsQuery orderByMerchantStatus($order = Criteria::ASC) Order by the MerchantStatus column
 * @method     TblmerchantsQuery orderByRatingID($order = Criteria::ASC) Order by the RatingID column
 * @method     TblmerchantsQuery orderByMerchantHealth($order = Criteria::ASC) Order by the MerchantHealth column
 * @method     TblmerchantsQuery orderByDescriptor($order = Criteria::ASC) Order by the Descriptor column
 *
 * @method     TblmerchantsQuery groupByMerchantID() Group by the MerchantID column
 * @method     TblmerchantsQuery groupByMerchantName() Group by the MerchantName column
 * @method     TblmerchantsQuery groupByGatewayID() Group by the GatewayID column
 * @method     TblmerchantsQuery groupByOwnerID() Group by the OwnerID column
 * @method     TblmerchantsQuery groupByLimitAmount() Group by the LimitAmount column
 * @method     TblmerchantsQuery groupByBuffer() Group by the Buffer column
 * @method     TblmerchantsQuery groupBySiteLogin() Group by the SiteLogin column
 * @method     TblmerchantsQuery groupBySitePass() Group by the SitePass column
 * @method     TblmerchantsQuery groupByLoginID() Group by the LoginID column
 * @method     TblmerchantsQuery groupByTransKey() Group by the TransKey column
 * @method     TblmerchantsQuery groupByMerchantStatus() Group by the MerchantStatus column
 * @method     TblmerchantsQuery groupByRatingID() Group by the RatingID column
 * @method     TblmerchantsQuery groupByMerchantHealth() Group by the MerchantHealth column
 * @method     TblmerchantsQuery groupByDescriptor() Group by the Descriptor column
 *
 * @method     TblmerchantsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblmerchantsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblmerchantsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblmerchants findOne(PropelPDO $con = null) Return the first Tblmerchants matching the query
 * @method     Tblmerchants findOneOrCreate(PropelPDO $con = null) Return the first Tblmerchants matching the query, or a new Tblmerchants object populated from the query conditions when no match is found
 *
 * @method     Tblmerchants findOneByMerchantID(int $MerchantID) Return the first Tblmerchants filtered by the MerchantID column
 * @method     Tblmerchants findOneByMerchantName(string $MerchantName) Return the first Tblmerchants filtered by the MerchantName column
 * @method     Tblmerchants findOneByGatewayID(int $GatewayID) Return the first Tblmerchants filtered by the GatewayID column
 * @method     Tblmerchants findOneByOwnerID(int $OwnerID) Return the first Tblmerchants filtered by the OwnerID column
 * @method     Tblmerchants findOneByLimitAmount(string $LimitAmount) Return the first Tblmerchants filtered by the LimitAmount column
 * @method     Tblmerchants findOneByBuffer(int $Buffer) Return the first Tblmerchants filtered by the Buffer column
 * @method     Tblmerchants findOneBySiteLogin(string $SiteLogin) Return the first Tblmerchants filtered by the SiteLogin column
 * @method     Tblmerchants findOneBySitePass(string $SitePass) Return the first Tblmerchants filtered by the SitePass column
 * @method     Tblmerchants findOneByLoginID(string $LoginID) Return the first Tblmerchants filtered by the LoginID column
 * @method     Tblmerchants findOneByTransKey(string $TransKey) Return the first Tblmerchants filtered by the TransKey column
 * @method     Tblmerchants findOneByMerchantStatus(string $MerchantStatus) Return the first Tblmerchants filtered by the MerchantStatus column
 * @method     Tblmerchants findOneByRatingID(int $RatingID) Return the first Tblmerchants filtered by the RatingID column
 * @method     Tblmerchants findOneByMerchantHealth(string $MerchantHealth) Return the first Tblmerchants filtered by the MerchantHealth column
 * @method     Tblmerchants findOneByDescriptor(string $Descriptor) Return the first Tblmerchants filtered by the Descriptor column
 *
 * @method     array findByMerchantID(int $MerchantID) Return Tblmerchants objects filtered by the MerchantID column
 * @method     array findByMerchantName(string $MerchantName) Return Tblmerchants objects filtered by the MerchantName column
 * @method     array findByGatewayID(int $GatewayID) Return Tblmerchants objects filtered by the GatewayID column
 * @method     array findByOwnerID(int $OwnerID) Return Tblmerchants objects filtered by the OwnerID column
 * @method     array findByLimitAmount(string $LimitAmount) Return Tblmerchants objects filtered by the LimitAmount column
 * @method     array findByBuffer(int $Buffer) Return Tblmerchants objects filtered by the Buffer column
 * @method     array findBySiteLogin(string $SiteLogin) Return Tblmerchants objects filtered by the SiteLogin column
 * @method     array findBySitePass(string $SitePass) Return Tblmerchants objects filtered by the SitePass column
 * @method     array findByLoginID(string $LoginID) Return Tblmerchants objects filtered by the LoginID column
 * @method     array findByTransKey(string $TransKey) Return Tblmerchants objects filtered by the TransKey column
 * @method     array findByMerchantStatus(string $MerchantStatus) Return Tblmerchants objects filtered by the MerchantStatus column
 * @method     array findByRatingID(int $RatingID) Return Tblmerchants objects filtered by the RatingID column
 * @method     array findByMerchantHealth(string $MerchantHealth) Return Tblmerchants objects filtered by the MerchantHealth column
 * @method     array findByDescriptor(string $Descriptor) Return Tblmerchants objects filtered by the Descriptor column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblmerchantsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblmerchantsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblmerchants', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblmerchantsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblmerchantsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblmerchantsQuery) {
			return $criteria;
		}
		$query = new TblmerchantsQuery();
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
	 * @return    Tblmerchants|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblmerchantsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblmerchantsPeer::MERCHANTID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblmerchantsPeer::MERCHANTID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the MerchantID column
	 * 
	 * @param     int|array $merchantID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByMerchantID($merchantID = null, $comparison = null)
	{
		if (is_array($merchantID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblmerchantsPeer::MERCHANTID, $merchantID, $comparison);
	}

	/**
	 * Filter the query on the MerchantName column
	 * 
	 * @param     string $merchantName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByMerchantName($merchantName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($merchantName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $merchantName)) {
				$merchantName = str_replace('*', '%', $merchantName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::MERCHANTNAME, $merchantName, $comparison);
	}

	/**
	 * Filter the query on the GatewayID column
	 * 
	 * @param     int|array $gatewayID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByGatewayID($gatewayID = null, $comparison = null)
	{
		if (is_array($gatewayID)) {
			$useMinMax = false;
			if (isset($gatewayID['min'])) {
				$this->addUsingAlias(TblmerchantsPeer::GATEWAYID, $gatewayID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($gatewayID['max'])) {
				$this->addUsingAlias(TblmerchantsPeer::GATEWAYID, $gatewayID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::GATEWAYID, $gatewayID, $comparison);
	}

	/**
	 * Filter the query on the OwnerID column
	 * 
	 * @param     int|array $ownerID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByOwnerID($ownerID = null, $comparison = null)
	{
		if (is_array($ownerID)) {
			$useMinMax = false;
			if (isset($ownerID['min'])) {
				$this->addUsingAlias(TblmerchantsPeer::OWNERID, $ownerID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ownerID['max'])) {
				$this->addUsingAlias(TblmerchantsPeer::OWNERID, $ownerID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::OWNERID, $ownerID, $comparison);
	}

	/**
	 * Filter the query on the LimitAmount column
	 * 
	 * @param     string|array $limitAmount The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByLimitAmount($limitAmount = null, $comparison = null)
	{
		if (is_array($limitAmount)) {
			$useMinMax = false;
			if (isset($limitAmount['min'])) {
				$this->addUsingAlias(TblmerchantsPeer::LIMITAMOUNT, $limitAmount['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($limitAmount['max'])) {
				$this->addUsingAlias(TblmerchantsPeer::LIMITAMOUNT, $limitAmount['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::LIMITAMOUNT, $limitAmount, $comparison);
	}

	/**
	 * Filter the query on the Buffer column
	 * 
	 * @param     int|array $buffer The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByBuffer($buffer = null, $comparison = null)
	{
		if (is_array($buffer)) {
			$useMinMax = false;
			if (isset($buffer['min'])) {
				$this->addUsingAlias(TblmerchantsPeer::BUFFER, $buffer['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($buffer['max'])) {
				$this->addUsingAlias(TblmerchantsPeer::BUFFER, $buffer['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::BUFFER, $buffer, $comparison);
	}

	/**
	 * Filter the query on the SiteLogin column
	 * 
	 * @param     string $siteLogin The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterBySiteLogin($siteLogin = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($siteLogin)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $siteLogin)) {
				$siteLogin = str_replace('*', '%', $siteLogin);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::SITELOGIN, $siteLogin, $comparison);
	}

	/**
	 * Filter the query on the SitePass column
	 * 
	 * @param     string $sitePass The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterBySitePass($sitePass = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($sitePass)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $sitePass)) {
				$sitePass = str_replace('*', '%', $sitePass);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::SITEPASS, $sitePass, $comparison);
	}

	/**
	 * Filter the query on the LoginID column
	 * 
	 * @param     string $loginID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByLoginID($loginID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($loginID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $loginID)) {
				$loginID = str_replace('*', '%', $loginID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::LOGINID, $loginID, $comparison);
	}

	/**
	 * Filter the query on the TransKey column
	 * 
	 * @param     string $transKey The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByTransKey($transKey = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($transKey)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $transKey)) {
				$transKey = str_replace('*', '%', $transKey);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::TRANSKEY, $transKey, $comparison);
	}

	/**
	 * Filter the query on the MerchantStatus column
	 * 
	 * @param     string $merchantStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByMerchantStatus($merchantStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($merchantStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $merchantStatus)) {
				$merchantStatus = str_replace('*', '%', $merchantStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::MERCHANTSTATUS, $merchantStatus, $comparison);
	}

	/**
	 * Filter the query on the RatingID column
	 * 
	 * @param     int|array $ratingID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByRatingID($ratingID = null, $comparison = null)
	{
		if (is_array($ratingID)) {
			$useMinMax = false;
			if (isset($ratingID['min'])) {
				$this->addUsingAlias(TblmerchantsPeer::RATINGID, $ratingID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ratingID['max'])) {
				$this->addUsingAlias(TblmerchantsPeer::RATINGID, $ratingID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::RATINGID, $ratingID, $comparison);
	}

	/**
	 * Filter the query on the MerchantHealth column
	 * 
	 * @param     string $merchantHealth The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByMerchantHealth($merchantHealth = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($merchantHealth)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $merchantHealth)) {
				$merchantHealth = str_replace('*', '%', $merchantHealth);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::MERCHANTHEALTH, $merchantHealth, $comparison);
	}

	/**
	 * Filter the query on the Descriptor column
	 * 
	 * @param     string $descriptor The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function filterByDescriptor($descriptor = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($descriptor)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $descriptor)) {
				$descriptor = str_replace('*', '%', $descriptor);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblmerchantsPeer::DESCRIPTOR, $descriptor, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblmerchants $tblmerchants Object to remove from the list of results
	 *
	 * @return    TblmerchantsQuery The current query, for fluid interface
	 */
	public function prune($tblmerchants = null)
	{
		if ($tblmerchants) {
			$this->addUsingAlias(TblmerchantsPeer::MERCHANTID, $tblmerchants->getMerchantID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblmerchantsQuery
