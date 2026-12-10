<?php


/**
 * Base class that represents a query for the 'tblEmailResponder' table.
 *
 * 
 *
 * @method     TblemailresponderQuery orderByEmailResponderID($order = Criteria::ASC) Order by the EmailResponderID column
 * @method     TblemailresponderQuery orderByEmailType($order = Criteria::ASC) Order by the EmailType column
 * @method     TblemailresponderQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblemailresponderQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblemailresponderQuery orderByEmailText($order = Criteria::ASC) Order by the EmailText column
 * @method     TblemailresponderQuery orderByEmailSubject($order = Criteria::ASC) Order by the EmailSubject column
 *
 * @method     TblemailresponderQuery groupByEmailResponderID() Group by the EmailResponderID column
 * @method     TblemailresponderQuery groupByEmailType() Group by the EmailType column
 * @method     TblemailresponderQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblemailresponderQuery groupByProductID() Group by the ProductID column
 * @method     TblemailresponderQuery groupByEmailText() Group by the EmailText column
 * @method     TblemailresponderQuery groupByEmailSubject() Group by the EmailSubject column
 *
 * @method     TblemailresponderQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblemailresponderQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblemailresponderQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblemailresponder findOne(PropelPDO $con = null) Return the first Tblemailresponder matching the query
 * @method     Tblemailresponder findOneOrCreate(PropelPDO $con = null) Return the first Tblemailresponder matching the query, or a new Tblemailresponder object populated from the query conditions when no match is found
 *
 * @method     Tblemailresponder findOneByEmailResponderID(int $EmailResponderID) Return the first Tblemailresponder filtered by the EmailResponderID column
 * @method     Tblemailresponder findOneByEmailType(string $EmailType) Return the first Tblemailresponder filtered by the EmailType column
 * @method     Tblemailresponder findOneByCompanyID(int $CompanyID) Return the first Tblemailresponder filtered by the CompanyID column
 * @method     Tblemailresponder findOneByProductID(int $ProductID) Return the first Tblemailresponder filtered by the ProductID column
 * @method     Tblemailresponder findOneByEmailText(string $EmailText) Return the first Tblemailresponder filtered by the EmailText column
 * @method     Tblemailresponder findOneByEmailSubject(string $EmailSubject) Return the first Tblemailresponder filtered by the EmailSubject column
 *
 * @method     array findByEmailResponderID(int $EmailResponderID) Return Tblemailresponder objects filtered by the EmailResponderID column
 * @method     array findByEmailType(string $EmailType) Return Tblemailresponder objects filtered by the EmailType column
 * @method     array findByCompanyID(int $CompanyID) Return Tblemailresponder objects filtered by the CompanyID column
 * @method     array findByProductID(int $ProductID) Return Tblemailresponder objects filtered by the ProductID column
 * @method     array findByEmailText(string $EmailText) Return Tblemailresponder objects filtered by the EmailText column
 * @method     array findByEmailSubject(string $EmailSubject) Return Tblemailresponder objects filtered by the EmailSubject column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblemailresponderQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblemailresponderQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblemailresponder', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblemailresponderQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblemailresponderQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblemailresponderQuery) {
			return $criteria;
		}
		$query = new TblemailresponderQuery();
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
	 * @return    Tblemailresponder|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblemailresponderPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblemailresponderPeer::EMAILRESPONDERID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblemailresponderPeer::EMAILRESPONDERID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the EmailResponderID column
	 * 
	 * @param     int|array $emailResponderID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByEmailResponderID($emailResponderID = null, $comparison = null)
	{
		if (is_array($emailResponderID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblemailresponderPeer::EMAILRESPONDERID, $emailResponderID, $comparison);
	}

	/**
	 * Filter the query on the EmailType column
	 * 
	 * @param     string $emailType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByEmailType($emailType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($emailType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $emailType)) {
				$emailType = str_replace('*', '%', $emailType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblemailresponderPeer::EMAILTYPE, $emailType, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblemailresponderPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblemailresponderPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblemailresponderPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblemailresponderPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblemailresponderPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblemailresponderPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the EmailText column
	 * 
	 * @param     string $emailText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByEmailText($emailText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($emailText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $emailText)) {
				$emailText = str_replace('*', '%', $emailText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblemailresponderPeer::EMAILTEXT, $emailText, $comparison);
	}

	/**
	 * Filter the query on the EmailSubject column
	 * 
	 * @param     string $emailSubject The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function filterByEmailSubject($emailSubject = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($emailSubject)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $emailSubject)) {
				$emailSubject = str_replace('*', '%', $emailSubject);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblemailresponderPeer::EMAILSUBJECT, $emailSubject, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblemailresponder $tblemailresponder Object to remove from the list of results
	 *
	 * @return    TblemailresponderQuery The current query, for fluid interface
	 */
	public function prune($tblemailresponder = null)
	{
		if ($tblemailresponder) {
			$this->addUsingAlias(TblemailresponderPeer::EMAILRESPONDERID, $tblemailresponder->getEmailResponderID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblemailresponderQuery
