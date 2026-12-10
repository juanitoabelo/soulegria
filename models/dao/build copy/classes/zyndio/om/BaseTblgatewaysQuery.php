<?php


/**
 * Base class that represents a query for the 'tblGateways' table.
 *
 * 
 *
 * @method     TblgatewaysQuery orderByGatewayID($order = Criteria::ASC) Order by the GatewayID column
 * @method     TblgatewaysQuery orderByGatewayName($order = Criteria::ASC) Order by the GatewayName column
 * @method     TblgatewaysQuery orderByPluginName($order = Criteria::ASC) Order by the PluginName column
 *
 * @method     TblgatewaysQuery groupByGatewayID() Group by the GatewayID column
 * @method     TblgatewaysQuery groupByGatewayName() Group by the GatewayName column
 * @method     TblgatewaysQuery groupByPluginName() Group by the PluginName column
 *
 * @method     TblgatewaysQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblgatewaysQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblgatewaysQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblgateways findOne(PropelPDO $con = null) Return the first Tblgateways matching the query
 * @method     Tblgateways findOneOrCreate(PropelPDO $con = null) Return the first Tblgateways matching the query, or a new Tblgateways object populated from the query conditions when no match is found
 *
 * @method     Tblgateways findOneByGatewayID(int $GatewayID) Return the first Tblgateways filtered by the GatewayID column
 * @method     Tblgateways findOneByGatewayName(string $GatewayName) Return the first Tblgateways filtered by the GatewayName column
 * @method     Tblgateways findOneByPluginName(string $PluginName) Return the first Tblgateways filtered by the PluginName column
 *
 * @method     array findByGatewayID(int $GatewayID) Return Tblgateways objects filtered by the GatewayID column
 * @method     array findByGatewayName(string $GatewayName) Return Tblgateways objects filtered by the GatewayName column
 * @method     array findByPluginName(string $PluginName) Return Tblgateways objects filtered by the PluginName column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblgatewaysQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblgatewaysQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblgateways', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblgatewaysQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblgatewaysQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblgatewaysQuery) {
			return $criteria;
		}
		$query = new TblgatewaysQuery();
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
	 * @return    Tblgateways|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblgatewaysPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblgatewaysQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblgatewaysPeer::GATEWAYID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblgatewaysQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblgatewaysPeer::GATEWAYID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the GatewayID column
	 * 
	 * @param     int|array $gatewayID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblgatewaysQuery The current query, for fluid interface
	 */
	public function filterByGatewayID($gatewayID = null, $comparison = null)
	{
		if (is_array($gatewayID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblgatewaysPeer::GATEWAYID, $gatewayID, $comparison);
	}

	/**
	 * Filter the query on the GatewayName column
	 * 
	 * @param     string $gatewayName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblgatewaysQuery The current query, for fluid interface
	 */
	public function filterByGatewayName($gatewayName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($gatewayName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $gatewayName)) {
				$gatewayName = str_replace('*', '%', $gatewayName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblgatewaysPeer::GATEWAYNAME, $gatewayName, $comparison);
	}

	/**
	 * Filter the query on the PluginName column
	 * 
	 * @param     string $pluginName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblgatewaysQuery The current query, for fluid interface
	 */
	public function filterByPluginName($pluginName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pluginName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pluginName)) {
				$pluginName = str_replace('*', '%', $pluginName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblgatewaysPeer::PLUGINNAME, $pluginName, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblgateways $tblgateways Object to remove from the list of results
	 *
	 * @return    TblgatewaysQuery The current query, for fluid interface
	 */
	public function prune($tblgateways = null)
	{
		if ($tblgateways) {
			$this->addUsingAlias(TblgatewaysPeer::GATEWAYID, $tblgateways->getGatewayID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblgatewaysQuery
