<?php


/**
 * Base class that represents a query for the 'tblCampaigns' table.
 *
 * 
 *
 * @method     TblcampaignsQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblcampaignsQuery orderByCampaignName($order = Criteria::ASC) Order by the CampaignName column
 * @method     TblcampaignsQuery orderByCampaignType($order = Criteria::ASC) Order by the CampaignType column
 * @method     TblcampaignsQuery orderByCampaignStatus($order = Criteria::ASC) Order by the CampaignStatus column
 * @method     TblcampaignsQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblcampaignsQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblcampaignsQuery orderByBillAmount($order = Criteria::ASC) Order by the BillAmount column
 * @method     TblcampaignsQuery orderByBillTrialDays($order = Criteria::ASC) Order by the BillTrialDays column
 * @method     TblcampaignsQuery orderByBillAmountFirstRecur($order = Criteria::ASC) Order by the BillAmountFirstRecur column
 * @method     TblcampaignsQuery orderByBillAmountRecur($order = Criteria::ASC) Order by the BillAmountRecur column
 * @method     TblcampaignsQuery orderByBillInterval($order = Criteria::ASC) Order by the BillInterval column
 * @method     TblcampaignsQuery orderByRetryNum($order = Criteria::ASC) Order by the RetryNum column
 * @method     TblcampaignsQuery orderByRetryIntervalDays($order = Criteria::ASC) Order by the RetryIntervalDays column
 *
 * @method     TblcampaignsQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblcampaignsQuery groupByCampaignName() Group by the CampaignName column
 * @method     TblcampaignsQuery groupByCampaignType() Group by the CampaignType column
 * @method     TblcampaignsQuery groupByCampaignStatus() Group by the CampaignStatus column
 * @method     TblcampaignsQuery groupByProductID() Group by the ProductID column
 * @method     TblcampaignsQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblcampaignsQuery groupByBillAmount() Group by the BillAmount column
 * @method     TblcampaignsQuery groupByBillTrialDays() Group by the BillTrialDays column
 * @method     TblcampaignsQuery groupByBillAmountFirstRecur() Group by the BillAmountFirstRecur column
 * @method     TblcampaignsQuery groupByBillAmountRecur() Group by the BillAmountRecur column
 * @method     TblcampaignsQuery groupByBillInterval() Group by the BillInterval column
 * @method     TblcampaignsQuery groupByRetryNum() Group by the RetryNum column
 * @method     TblcampaignsQuery groupByRetryIntervalDays() Group by the RetryIntervalDays column
 *
 * @method     TblcampaignsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblcampaignsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblcampaignsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblcampaigns findOne(PropelPDO $con = null) Return the first Tblcampaigns matching the query
 * @method     Tblcampaigns findOneOrCreate(PropelPDO $con = null) Return the first Tblcampaigns matching the query, or a new Tblcampaigns object populated from the query conditions when no match is found
 *
 * @method     Tblcampaigns findOneByCampaignID(int $CampaignID) Return the first Tblcampaigns filtered by the CampaignID column
 * @method     Tblcampaigns findOneByCampaignName(string $CampaignName) Return the first Tblcampaigns filtered by the CampaignName column
 * @method     Tblcampaigns findOneByCampaignType(int $CampaignType) Return the first Tblcampaigns filtered by the CampaignType column
 * @method     Tblcampaigns findOneByCampaignStatus(string $CampaignStatus) Return the first Tblcampaigns filtered by the CampaignStatus column
 * @method     Tblcampaigns findOneByProductID(int $ProductID) Return the first Tblcampaigns filtered by the ProductID column
 * @method     Tblcampaigns findOneByCompanyID(int $CompanyID) Return the first Tblcampaigns filtered by the CompanyID column
 * @method     Tblcampaigns findOneByBillAmount(string $BillAmount) Return the first Tblcampaigns filtered by the BillAmount column
 * @method     Tblcampaigns findOneByBillTrialDays(int $BillTrialDays) Return the first Tblcampaigns filtered by the BillTrialDays column
 * @method     Tblcampaigns findOneByBillAmountFirstRecur(string $BillAmountFirstRecur) Return the first Tblcampaigns filtered by the BillAmountFirstRecur column
 * @method     Tblcampaigns findOneByBillAmountRecur(string $BillAmountRecur) Return the first Tblcampaigns filtered by the BillAmountRecur column
 * @method     Tblcampaigns findOneByBillInterval(string $BillInterval) Return the first Tblcampaigns filtered by the BillInterval column
 * @method     Tblcampaigns findOneByRetryNum(int $RetryNum) Return the first Tblcampaigns filtered by the RetryNum column
 * @method     Tblcampaigns findOneByRetryIntervalDays(int $RetryIntervalDays) Return the first Tblcampaigns filtered by the RetryIntervalDays column
 *
 * @method     array findByCampaignID(int $CampaignID) Return Tblcampaigns objects filtered by the CampaignID column
 * @method     array findByCampaignName(string $CampaignName) Return Tblcampaigns objects filtered by the CampaignName column
 * @method     array findByCampaignType(int $CampaignType) Return Tblcampaigns objects filtered by the CampaignType column
 * @method     array findByCampaignStatus(string $CampaignStatus) Return Tblcampaigns objects filtered by the CampaignStatus column
 * @method     array findByProductID(int $ProductID) Return Tblcampaigns objects filtered by the ProductID column
 * @method     array findByCompanyID(int $CompanyID) Return Tblcampaigns objects filtered by the CompanyID column
 * @method     array findByBillAmount(string $BillAmount) Return Tblcampaigns objects filtered by the BillAmount column
 * @method     array findByBillTrialDays(int $BillTrialDays) Return Tblcampaigns objects filtered by the BillTrialDays column
 * @method     array findByBillAmountFirstRecur(string $BillAmountFirstRecur) Return Tblcampaigns objects filtered by the BillAmountFirstRecur column
 * @method     array findByBillAmountRecur(string $BillAmountRecur) Return Tblcampaigns objects filtered by the BillAmountRecur column
 * @method     array findByBillInterval(string $BillInterval) Return Tblcampaigns objects filtered by the BillInterval column
 * @method     array findByRetryNum(int $RetryNum) Return Tblcampaigns objects filtered by the RetryNum column
 * @method     array findByRetryIntervalDays(int $RetryIntervalDays) Return Tblcampaigns objects filtered by the RetryIntervalDays column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblcampaignsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblcampaignsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblcampaigns', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblcampaignsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblcampaignsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblcampaignsQuery) {
			return $criteria;
		}
		$query = new TblcampaignsQuery();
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
	 * @return    Tblcampaigns|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblcampaignsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblcampaignsPeer::CAMPAIGNID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblcampaignsPeer::CAMPAIGNID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblcampaignsPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the CampaignName column
	 * 
	 * @param     string $campaignName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByCampaignName($campaignName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($campaignName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $campaignName)) {
				$campaignName = str_replace('*', '%', $campaignName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::CAMPAIGNNAME, $campaignName, $comparison);
	}

	/**
	 * Filter the query on the CampaignType column
	 * 
	 * @param     int|array $campaignType The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByCampaignType($campaignType = null, $comparison = null)
	{
		if (is_array($campaignType)) {
			$useMinMax = false;
			if (isset($campaignType['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::CAMPAIGNTYPE, $campaignType['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignType['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::CAMPAIGNTYPE, $campaignType['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::CAMPAIGNTYPE, $campaignType, $comparison);
	}

	/**
	 * Filter the query on the CampaignStatus column
	 * 
	 * @param     string $campaignStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByCampaignStatus($campaignStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($campaignStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $campaignStatus)) {
				$campaignStatus = str_replace('*', '%', $campaignStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::CAMPAIGNSTATUS, $campaignStatus, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the BillAmount column
	 * 
	 * @param     string|array $billAmount The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByBillAmount($billAmount = null, $comparison = null)
	{
		if (is_array($billAmount)) {
			$useMinMax = false;
			if (isset($billAmount['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLAMOUNT, $billAmount['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($billAmount['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLAMOUNT, $billAmount['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::BILLAMOUNT, $billAmount, $comparison);
	}

	/**
	 * Filter the query on the BillTrialDays column
	 * 
	 * @param     int|array $billTrialDays The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByBillTrialDays($billTrialDays = null, $comparison = null)
	{
		if (is_array($billTrialDays)) {
			$useMinMax = false;
			if (isset($billTrialDays['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLTRIALDAYS, $billTrialDays['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($billTrialDays['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLTRIALDAYS, $billTrialDays['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::BILLTRIALDAYS, $billTrialDays, $comparison);
	}

	/**
	 * Filter the query on the BillAmountFirstRecur column
	 * 
	 * @param     string|array $billAmountFirstRecur The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByBillAmountFirstRecur($billAmountFirstRecur = null, $comparison = null)
	{
		if (is_array($billAmountFirstRecur)) {
			$useMinMax = false;
			if (isset($billAmountFirstRecur['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLAMOUNTFIRSTRECUR, $billAmountFirstRecur['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($billAmountFirstRecur['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLAMOUNTFIRSTRECUR, $billAmountFirstRecur['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::BILLAMOUNTFIRSTRECUR, $billAmountFirstRecur, $comparison);
	}

	/**
	 * Filter the query on the BillAmountRecur column
	 * 
	 * @param     string|array $billAmountRecur The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByBillAmountRecur($billAmountRecur = null, $comparison = null)
	{
		if (is_array($billAmountRecur)) {
			$useMinMax = false;
			if (isset($billAmountRecur['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLAMOUNTRECUR, $billAmountRecur['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($billAmountRecur['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::BILLAMOUNTRECUR, $billAmountRecur['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::BILLAMOUNTRECUR, $billAmountRecur, $comparison);
	}

	/**
	 * Filter the query on the BillInterval column
	 * 
	 * @param     string $billInterval The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByBillInterval($billInterval = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billInterval)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billInterval)) {
				$billInterval = str_replace('*', '%', $billInterval);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::BILLINTERVAL, $billInterval, $comparison);
	}

	/**
	 * Filter the query on the RetryNum column
	 * 
	 * @param     int|array $retryNum The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByRetryNum($retryNum = null, $comparison = null)
	{
		if (is_array($retryNum)) {
			$useMinMax = false;
			if (isset($retryNum['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::RETRYNUM, $retryNum['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($retryNum['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::RETRYNUM, $retryNum['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::RETRYNUM, $retryNum, $comparison);
	}

	/**
	 * Filter the query on the RetryIntervalDays column
	 * 
	 * @param     int|array $retryIntervalDays The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function filterByRetryIntervalDays($retryIntervalDays = null, $comparison = null)
	{
		if (is_array($retryIntervalDays)) {
			$useMinMax = false;
			if (isset($retryIntervalDays['min'])) {
				$this->addUsingAlias(TblcampaignsPeer::RETRYINTERVALDAYS, $retryIntervalDays['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($retryIntervalDays['max'])) {
				$this->addUsingAlias(TblcampaignsPeer::RETRYINTERVALDAYS, $retryIntervalDays['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblcampaignsPeer::RETRYINTERVALDAYS, $retryIntervalDays, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblcampaigns $tblcampaigns Object to remove from the list of results
	 *
	 * @return    TblcampaignsQuery The current query, for fluid interface
	 */
	public function prune($tblcampaigns = null)
	{
		if ($tblcampaigns) {
			$this->addUsingAlias(TblcampaignsPeer::CAMPAIGNID, $tblcampaigns->getCampaignID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblcampaignsQuery
