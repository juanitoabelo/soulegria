<?php


/**
 * Base class that represents a query for the 'tblWebhooks' table.
 *
 * 
 *
 * @method     TblwebhooksQuery orderByWebhookID($order = Criteria::ASC) Order by the WebhookID column
 * @method     TblwebhooksQuery orderByWebhookDump($order = Criteria::ASC) Order by the WebhookDump column
 * @method     TblwebhooksQuery orderByIsFulfilled($order = Criteria::ASC) Order by the IsFulfilled column
 * @method     TblwebhooksQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblwebhooksQuery orderByFulfillDate($order = Criteria::ASC) Order by the FulfillDate column
 * @method     TblwebhooksQuery orderByWebhookType($order = Criteria::ASC) Order by the WebhookType column
 * @method     TblwebhooksQuery orderByHookData1($order = Criteria::ASC) Order by the HookData1 column
 * @method     TblwebhooksQuery orderByHookData2($order = Criteria::ASC) Order by the HookData2 column
 * @method     TblwebhooksQuery orderByHookData3($order = Criteria::ASC) Order by the HookData3 column
 * @method     TblwebhooksQuery orderByHookData4($order = Criteria::ASC) Order by the HookData4 column
 * @method     TblwebhooksQuery orderByHookData5($order = Criteria::ASC) Order by the HookData5 column
 *
 * @method     TblwebhooksQuery groupByWebhookID() Group by the WebhookID column
 * @method     TblwebhooksQuery groupByWebhookDump() Group by the WebhookDump column
 * @method     TblwebhooksQuery groupByIsFulfilled() Group by the IsFulfilled column
 * @method     TblwebhooksQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblwebhooksQuery groupByFulfillDate() Group by the FulfillDate column
 * @method     TblwebhooksQuery groupByWebhookType() Group by the WebhookType column
 * @method     TblwebhooksQuery groupByHookData1() Group by the HookData1 column
 * @method     TblwebhooksQuery groupByHookData2() Group by the HookData2 column
 * @method     TblwebhooksQuery groupByHookData3() Group by the HookData3 column
 * @method     TblwebhooksQuery groupByHookData4() Group by the HookData4 column
 * @method     TblwebhooksQuery groupByHookData5() Group by the HookData5 column
 *
 * @method     TblwebhooksQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblwebhooksQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblwebhooksQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblwebhooks findOne(PropelPDO $con = null) Return the first Tblwebhooks matching the query
 * @method     Tblwebhooks findOneOrCreate(PropelPDO $con = null) Return the first Tblwebhooks matching the query, or a new Tblwebhooks object populated from the query conditions when no match is found
 *
 * @method     Tblwebhooks findOneByWebhookID(int $WebhookID) Return the first Tblwebhooks filtered by the WebhookID column
 * @method     Tblwebhooks findOneByWebhookDump(string $WebhookDump) Return the first Tblwebhooks filtered by the WebhookDump column
 * @method     Tblwebhooks findOneByIsFulfilled(int $IsFulfilled) Return the first Tblwebhooks filtered by the IsFulfilled column
 * @method     Tblwebhooks findOneByCreatedDate(string $CreatedDate) Return the first Tblwebhooks filtered by the CreatedDate column
 * @method     Tblwebhooks findOneByFulfillDate(string $FulfillDate) Return the first Tblwebhooks filtered by the FulfillDate column
 * @method     Tblwebhooks findOneByWebhookType(string $WebhookType) Return the first Tblwebhooks filtered by the WebhookType column
 * @method     Tblwebhooks findOneByHookData1(string $HookData1) Return the first Tblwebhooks filtered by the HookData1 column
 * @method     Tblwebhooks findOneByHookData2(string $HookData2) Return the first Tblwebhooks filtered by the HookData2 column
 * @method     Tblwebhooks findOneByHookData3(string $HookData3) Return the first Tblwebhooks filtered by the HookData3 column
 * @method     Tblwebhooks findOneByHookData4(string $HookData4) Return the first Tblwebhooks filtered by the HookData4 column
 * @method     Tblwebhooks findOneByHookData5(string $HookData5) Return the first Tblwebhooks filtered by the HookData5 column
 *
 * @method     array findByWebhookID(int $WebhookID) Return Tblwebhooks objects filtered by the WebhookID column
 * @method     array findByWebhookDump(string $WebhookDump) Return Tblwebhooks objects filtered by the WebhookDump column
 * @method     array findByIsFulfilled(int $IsFulfilled) Return Tblwebhooks objects filtered by the IsFulfilled column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblwebhooks objects filtered by the CreatedDate column
 * @method     array findByFulfillDate(string $FulfillDate) Return Tblwebhooks objects filtered by the FulfillDate column
 * @method     array findByWebhookType(string $WebhookType) Return Tblwebhooks objects filtered by the WebhookType column
 * @method     array findByHookData1(string $HookData1) Return Tblwebhooks objects filtered by the HookData1 column
 * @method     array findByHookData2(string $HookData2) Return Tblwebhooks objects filtered by the HookData2 column
 * @method     array findByHookData3(string $HookData3) Return Tblwebhooks objects filtered by the HookData3 column
 * @method     array findByHookData4(string $HookData4) Return Tblwebhooks objects filtered by the HookData4 column
 * @method     array findByHookData5(string $HookData5) Return Tblwebhooks objects filtered by the HookData5 column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblwebhooksQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblwebhooksQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblwebhooks', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblwebhooksQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblwebhooksQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblwebhooksQuery) {
			return $criteria;
		}
		$query = new TblwebhooksQuery();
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
	 * @return    Tblwebhooks|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblwebhooksPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblwebhooksPeer::WEBHOOKID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblwebhooksPeer::WEBHOOKID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the WebhookID column
	 * 
	 * @param     int|array $webhookID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByWebhookID($webhookID = null, $comparison = null)
	{
		if (is_array($webhookID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblwebhooksPeer::WEBHOOKID, $webhookID, $comparison);
	}

	/**
	 * Filter the query on the WebhookDump column
	 * 
	 * @param     string $webhookDump The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByWebhookDump($webhookDump = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($webhookDump)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $webhookDump)) {
				$webhookDump = str_replace('*', '%', $webhookDump);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::WEBHOOKDUMP, $webhookDump, $comparison);
	}

	/**
	 * Filter the query on the IsFulfilled column
	 * 
	 * @param     int|array $isFulfilled The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByIsFulfilled($isFulfilled = null, $comparison = null)
	{
		if (is_array($isFulfilled)) {
			$useMinMax = false;
			if (isset($isFulfilled['min'])) {
				$this->addUsingAlias(TblwebhooksPeer::ISFULFILLED, $isFulfilled['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isFulfilled['max'])) {
				$this->addUsingAlias(TblwebhooksPeer::ISFULFILLED, $isFulfilled['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::ISFULFILLED, $isFulfilled, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblwebhooksPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblwebhooksPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the FulfillDate column
	 * 
	 * @param     string|array $fulfillDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByFulfillDate($fulfillDate = null, $comparison = null)
	{
		if (is_array($fulfillDate)) {
			$useMinMax = false;
			if (isset($fulfillDate['min'])) {
				$this->addUsingAlias(TblwebhooksPeer::FULFILLDATE, $fulfillDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($fulfillDate['max'])) {
				$this->addUsingAlias(TblwebhooksPeer::FULFILLDATE, $fulfillDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::FULFILLDATE, $fulfillDate, $comparison);
	}

	/**
	 * Filter the query on the WebhookType column
	 * 
	 * @param     string $webhookType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByWebhookType($webhookType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($webhookType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $webhookType)) {
				$webhookType = str_replace('*', '%', $webhookType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::WEBHOOKTYPE, $webhookType, $comparison);
	}

	/**
	 * Filter the query on the HookData1 column
	 * 
	 * @param     string $hookData1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByHookData1($hookData1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($hookData1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $hookData1)) {
				$hookData1 = str_replace('*', '%', $hookData1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::HOOKDATA1, $hookData1, $comparison);
	}

	/**
	 * Filter the query on the HookData2 column
	 * 
	 * @param     string $hookData2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByHookData2($hookData2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($hookData2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $hookData2)) {
				$hookData2 = str_replace('*', '%', $hookData2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::HOOKDATA2, $hookData2, $comparison);
	}

	/**
	 * Filter the query on the HookData3 column
	 * 
	 * @param     string $hookData3 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByHookData3($hookData3 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($hookData3)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $hookData3)) {
				$hookData3 = str_replace('*', '%', $hookData3);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::HOOKDATA3, $hookData3, $comparison);
	}

	/**
	 * Filter the query on the HookData4 column
	 * 
	 * @param     string $hookData4 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByHookData4($hookData4 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($hookData4)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $hookData4)) {
				$hookData4 = str_replace('*', '%', $hookData4);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::HOOKDATA4, $hookData4, $comparison);
	}

	/**
	 * Filter the query on the HookData5 column
	 * 
	 * @param     string $hookData5 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function filterByHookData5($hookData5 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($hookData5)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $hookData5)) {
				$hookData5 = str_replace('*', '%', $hookData5);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblwebhooksPeer::HOOKDATA5, $hookData5, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblwebhooks $tblwebhooks Object to remove from the list of results
	 *
	 * @return    TblwebhooksQuery The current query, for fluid interface
	 */
	public function prune($tblwebhooks = null)
	{
		if ($tblwebhooks) {
			$this->addUsingAlias(TblwebhooksPeer::WEBHOOKID, $tblwebhooks->getWebhookID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblwebhooksQuery
