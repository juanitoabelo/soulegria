<?php


/**
 * Base class that represents a query for the 'tblTroubleTickets' table.
 *
 * 
 *
 * @method     TbltroubleticketsQuery orderByTroubleTicketID($order = Criteria::ASC) Order by the TroubleTicketID column
 * @method     TbltroubleticketsQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TbltroubleticketsQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TbltroubleticketsQuery orderByTicketMessage($order = Criteria::ASC) Order by the TicketMessage column
 * @method     TbltroubleticketsQuery orderByTicketDate($order = Criteria::ASC) Order by the TicketDate column
 * @method     TbltroubleticketsQuery orderByTicketStatus($order = Criteria::ASC) Order by the TicketStatus column
 * @method     TbltroubleticketsQuery orderByTicketReply($order = Criteria::ASC) Order by the TicketReply column
 * @method     TbltroubleticketsQuery orderByReplyBy($order = Criteria::ASC) Order by the ReplyBy column
 *
 * @method     TbltroubleticketsQuery groupByTroubleTicketID() Group by the TroubleTicketID column
 * @method     TbltroubleticketsQuery groupByUserID() Group by the UserID column
 * @method     TbltroubleticketsQuery groupByCompanyID() Group by the CompanyID column
 * @method     TbltroubleticketsQuery groupByTicketMessage() Group by the TicketMessage column
 * @method     TbltroubleticketsQuery groupByTicketDate() Group by the TicketDate column
 * @method     TbltroubleticketsQuery groupByTicketStatus() Group by the TicketStatus column
 * @method     TbltroubleticketsQuery groupByTicketReply() Group by the TicketReply column
 * @method     TbltroubleticketsQuery groupByReplyBy() Group by the ReplyBy column
 *
 * @method     TbltroubleticketsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbltroubleticketsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbltroubleticketsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbltroubletickets findOne(PropelPDO $con = null) Return the first Tbltroubletickets matching the query
 * @method     Tbltroubletickets findOneOrCreate(PropelPDO $con = null) Return the first Tbltroubletickets matching the query, or a new Tbltroubletickets object populated from the query conditions when no match is found
 *
 * @method     Tbltroubletickets findOneByTroubleTicketID(int $TroubleTicketID) Return the first Tbltroubletickets filtered by the TroubleTicketID column
 * @method     Tbltroubletickets findOneByUserID(int $UserID) Return the first Tbltroubletickets filtered by the UserID column
 * @method     Tbltroubletickets findOneByCompanyID(int $CompanyID) Return the first Tbltroubletickets filtered by the CompanyID column
 * @method     Tbltroubletickets findOneByTicketMessage(string $TicketMessage) Return the first Tbltroubletickets filtered by the TicketMessage column
 * @method     Tbltroubletickets findOneByTicketDate(string $TicketDate) Return the first Tbltroubletickets filtered by the TicketDate column
 * @method     Tbltroubletickets findOneByTicketStatus(string $TicketStatus) Return the first Tbltroubletickets filtered by the TicketStatus column
 * @method     Tbltroubletickets findOneByTicketReply(string $TicketReply) Return the first Tbltroubletickets filtered by the TicketReply column
 * @method     Tbltroubletickets findOneByReplyBy(int $ReplyBy) Return the first Tbltroubletickets filtered by the ReplyBy column
 *
 * @method     array findByTroubleTicketID(int $TroubleTicketID) Return Tbltroubletickets objects filtered by the TroubleTicketID column
 * @method     array findByUserID(int $UserID) Return Tbltroubletickets objects filtered by the UserID column
 * @method     array findByCompanyID(int $CompanyID) Return Tbltroubletickets objects filtered by the CompanyID column
 * @method     array findByTicketMessage(string $TicketMessage) Return Tbltroubletickets objects filtered by the TicketMessage column
 * @method     array findByTicketDate(string $TicketDate) Return Tbltroubletickets objects filtered by the TicketDate column
 * @method     array findByTicketStatus(string $TicketStatus) Return Tbltroubletickets objects filtered by the TicketStatus column
 * @method     array findByTicketReply(string $TicketReply) Return Tbltroubletickets objects filtered by the TicketReply column
 * @method     array findByReplyBy(int $ReplyBy) Return Tbltroubletickets objects filtered by the ReplyBy column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbltroubleticketsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbltroubleticketsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbltroubletickets', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbltroubleticketsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbltroubleticketsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbltroubleticketsQuery) {
			return $criteria;
		}
		$query = new TbltroubleticketsQuery();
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
	 * @return    Tbltroubletickets|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbltroubleticketsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbltroubleticketsPeer::TROUBLETICKETID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbltroubleticketsPeer::TROUBLETICKETID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the TroubleTicketID column
	 * 
	 * @param     int|array $troubleTicketID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByTroubleTicketID($troubleTicketID = null, $comparison = null)
	{
		if (is_array($troubleTicketID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::TROUBLETICKETID, $troubleTicketID, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the TicketMessage column
	 * 
	 * @param     string $ticketMessage The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByTicketMessage($ticketMessage = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($ticketMessage)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $ticketMessage)) {
				$ticketMessage = str_replace('*', '%', $ticketMessage);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::TICKETMESSAGE, $ticketMessage, $comparison);
	}

	/**
	 * Filter the query on the TicketDate column
	 * 
	 * @param     string|array $ticketDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByTicketDate($ticketDate = null, $comparison = null)
	{
		if (is_array($ticketDate)) {
			$useMinMax = false;
			if (isset($ticketDate['min'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::TICKETDATE, $ticketDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($ticketDate['max'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::TICKETDATE, $ticketDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::TICKETDATE, $ticketDate, $comparison);
	}

	/**
	 * Filter the query on the TicketStatus column
	 * 
	 * @param     string $ticketStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByTicketStatus($ticketStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($ticketStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $ticketStatus)) {
				$ticketStatus = str_replace('*', '%', $ticketStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::TICKETSTATUS, $ticketStatus, $comparison);
	}

	/**
	 * Filter the query on the TicketReply column
	 * 
	 * @param     string $ticketReply The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByTicketReply($ticketReply = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($ticketReply)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $ticketReply)) {
				$ticketReply = str_replace('*', '%', $ticketReply);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::TICKETREPLY, $ticketReply, $comparison);
	}

	/**
	 * Filter the query on the ReplyBy column
	 * 
	 * @param     int|array $replyBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function filterByReplyBy($replyBy = null, $comparison = null)
	{
		if (is_array($replyBy)) {
			$useMinMax = false;
			if (isset($replyBy['min'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::REPLYBY, $replyBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($replyBy['max'])) {
				$this->addUsingAlias(TbltroubleticketsPeer::REPLYBY, $replyBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltroubleticketsPeer::REPLYBY, $replyBy, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbltroubletickets $tbltroubletickets Object to remove from the list of results
	 *
	 * @return    TbltroubleticketsQuery The current query, for fluid interface
	 */
	public function prune($tbltroubletickets = null)
	{
		if ($tbltroubletickets) {
			$this->addUsingAlias(TbltroubleticketsPeer::TROUBLETICKETID, $tbltroubletickets->getTroubleTicketID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbltroubleticketsQuery
