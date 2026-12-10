<?php


/**
 * Base class that represents a query for the 'tblToDo' table.
 *
 * 
 *
 * @method     TbltodoQuery orderByToDoID($order = Criteria::ASC) Order by the ToDoID column
 * @method     TbltodoQuery orderByUserID($order = Criteria::ASC) Order by the UserID column
 * @method     TbltodoQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TbltodoQuery orderByReminderDate($order = Criteria::ASC) Order by the ReminderDate column
 * @method     TbltodoQuery orderByFinishedDate($order = Criteria::ASC) Order by the FinishedDate column
 * @method     TbltodoQuery orderByToDoText($order = Criteria::ASC) Order by the ToDoText column
 * @method     TbltodoQuery orderByStatus($order = Criteria::ASC) Order by the Status column
 * @method     TbltodoQuery orderByClientID($order = Criteria::ASC) Order by the ClientID column
 * @method     TbltodoQuery orderByLeadID($order = Criteria::ASC) Order by the LeadID column
 * @method     TbltodoQuery orderByIsRead($order = Criteria::ASC) Order by the IsRead column
 *
 * @method     TbltodoQuery groupByToDoID() Group by the ToDoID column
 * @method     TbltodoQuery groupByUserID() Group by the UserID column
 * @method     TbltodoQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TbltodoQuery groupByReminderDate() Group by the ReminderDate column
 * @method     TbltodoQuery groupByFinishedDate() Group by the FinishedDate column
 * @method     TbltodoQuery groupByToDoText() Group by the ToDoText column
 * @method     TbltodoQuery groupByStatus() Group by the Status column
 * @method     TbltodoQuery groupByClientID() Group by the ClientID column
 * @method     TbltodoQuery groupByLeadID() Group by the LeadID column
 * @method     TbltodoQuery groupByIsRead() Group by the IsRead column
 *
 * @method     TbltodoQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TbltodoQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TbltodoQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tbltodo findOne(PropelPDO $con = null) Return the first Tbltodo matching the query
 * @method     Tbltodo findOneOrCreate(PropelPDO $con = null) Return the first Tbltodo matching the query, or a new Tbltodo object populated from the query conditions when no match is found
 *
 * @method     Tbltodo findOneByToDoID(int $ToDoID) Return the first Tbltodo filtered by the ToDoID column
 * @method     Tbltodo findOneByUserID(int $UserID) Return the first Tbltodo filtered by the UserID column
 * @method     Tbltodo findOneByCreatedDate(string $CreatedDate) Return the first Tbltodo filtered by the CreatedDate column
 * @method     Tbltodo findOneByReminderDate(string $ReminderDate) Return the first Tbltodo filtered by the ReminderDate column
 * @method     Tbltodo findOneByFinishedDate(string $FinishedDate) Return the first Tbltodo filtered by the FinishedDate column
 * @method     Tbltodo findOneByToDoText(string $ToDoText) Return the first Tbltodo filtered by the ToDoText column
 * @method     Tbltodo findOneByStatus(string $Status) Return the first Tbltodo filtered by the Status column
 * @method     Tbltodo findOneByClientID(int $ClientID) Return the first Tbltodo filtered by the ClientID column
 * @method     Tbltodo findOneByLeadID(int $LeadID) Return the first Tbltodo filtered by the LeadID column
 * @method     Tbltodo findOneByIsRead(int $IsRead) Return the first Tbltodo filtered by the IsRead column
 *
 * @method     array findByToDoID(int $ToDoID) Return Tbltodo objects filtered by the ToDoID column
 * @method     array findByUserID(int $UserID) Return Tbltodo objects filtered by the UserID column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tbltodo objects filtered by the CreatedDate column
 * @method     array findByReminderDate(string $ReminderDate) Return Tbltodo objects filtered by the ReminderDate column
 * @method     array findByFinishedDate(string $FinishedDate) Return Tbltodo objects filtered by the FinishedDate column
 * @method     array findByToDoText(string $ToDoText) Return Tbltodo objects filtered by the ToDoText column
 * @method     array findByStatus(string $Status) Return Tbltodo objects filtered by the Status column
 * @method     array findByClientID(int $ClientID) Return Tbltodo objects filtered by the ClientID column
 * @method     array findByLeadID(int $LeadID) Return Tbltodo objects filtered by the LeadID column
 * @method     array findByIsRead(int $IsRead) Return Tbltodo objects filtered by the IsRead column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTbltodoQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTbltodoQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tbltodo', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TbltodoQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TbltodoQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TbltodoQuery) {
			return $criteria;
		}
		$query = new TbltodoQuery();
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
	 * @return    Tbltodo|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TbltodoPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TbltodoPeer::TODOID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TbltodoPeer::TODOID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the ToDoID column
	 * 
	 * @param     int|array $toDoID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByToDoID($toDoID = null, $comparison = null)
	{
		if (is_array($toDoID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TbltodoPeer::TODOID, $toDoID, $comparison);
	}

	/**
	 * Filter the query on the UserID column
	 * 
	 * @param     int|array $userID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByUserID($userID = null, $comparison = null)
	{
		if (is_array($userID)) {
			$useMinMax = false;
			if (isset($userID['min'])) {
				$this->addUsingAlias(TbltodoPeer::USERID, $userID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($userID['max'])) {
				$this->addUsingAlias(TbltodoPeer::USERID, $userID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::USERID, $userID, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TbltodoPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TbltodoPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the ReminderDate column
	 * 
	 * @param     string|array $reminderDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByReminderDate($reminderDate = null, $comparison = null)
	{
		if (is_array($reminderDate)) {
			$useMinMax = false;
			if (isset($reminderDate['min'])) {
				$this->addUsingAlias(TbltodoPeer::REMINDERDATE, $reminderDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($reminderDate['max'])) {
				$this->addUsingAlias(TbltodoPeer::REMINDERDATE, $reminderDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::REMINDERDATE, $reminderDate, $comparison);
	}

	/**
	 * Filter the query on the FinishedDate column
	 * 
	 * @param     string|array $finishedDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByFinishedDate($finishedDate = null, $comparison = null)
	{
		if (is_array($finishedDate)) {
			$useMinMax = false;
			if (isset($finishedDate['min'])) {
				$this->addUsingAlias(TbltodoPeer::FINISHEDDATE, $finishedDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($finishedDate['max'])) {
				$this->addUsingAlias(TbltodoPeer::FINISHEDDATE, $finishedDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::FINISHEDDATE, $finishedDate, $comparison);
	}

	/**
	 * Filter the query on the ToDoText column
	 * 
	 * @param     string $toDoText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByToDoText($toDoText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($toDoText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $toDoText)) {
				$toDoText = str_replace('*', '%', $toDoText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::TODOTEXT, $toDoText, $comparison);
	}

	/**
	 * Filter the query on the Status column
	 * 
	 * @param     string $status The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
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
		return $this->addUsingAlias(TbltodoPeer::STATUS, $status, $comparison);
	}

	/**
	 * Filter the query on the ClientID column
	 * 
	 * @param     int|array $clientID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByClientID($clientID = null, $comparison = null)
	{
		if (is_array($clientID)) {
			$useMinMax = false;
			if (isset($clientID['min'])) {
				$this->addUsingAlias(TbltodoPeer::CLIENTID, $clientID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clientID['max'])) {
				$this->addUsingAlias(TbltodoPeer::CLIENTID, $clientID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::CLIENTID, $clientID, $comparison);
	}

	/**
	 * Filter the query on the LeadID column
	 * 
	 * @param     int|array $leadID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByLeadID($leadID = null, $comparison = null)
	{
		if (is_array($leadID)) {
			$useMinMax = false;
			if (isset($leadID['min'])) {
				$this->addUsingAlias(TbltodoPeer::LEADID, $leadID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($leadID['max'])) {
				$this->addUsingAlias(TbltodoPeer::LEADID, $leadID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::LEADID, $leadID, $comparison);
	}

	/**
	 * Filter the query on the IsRead column
	 * 
	 * @param     int|array $isRead The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function filterByIsRead($isRead = null, $comparison = null)
	{
		if (is_array($isRead)) {
			$useMinMax = false;
			if (isset($isRead['min'])) {
				$this->addUsingAlias(TbltodoPeer::ISREAD, $isRead['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isRead['max'])) {
				$this->addUsingAlias(TbltodoPeer::ISREAD, $isRead['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TbltodoPeer::ISREAD, $isRead, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tbltodo $tbltodo Object to remove from the list of results
	 *
	 * @return    TbltodoQuery The current query, for fluid interface
	 */
	public function prune($tbltodo = null)
	{
		if ($tbltodo) {
			$this->addUsingAlias(TbltodoPeer::TODOID, $tbltodo->getToDoID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTbltodoQuery
