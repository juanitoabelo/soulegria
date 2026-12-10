<?
/*
Queue Class
By Matthew McConnell 2006

Version 1a - 1st May 2006
SQL:

CREATE TABLE `queue` (
`id` BIGINT NOT NULL AUTO_INCREMENT ,
`user` VARCHAR( 255 ) NOT NULL ,
`time` INT NOT NULL ,
`qid` INT NOT NULL ,
PRIMARY KEY ( `id` ) 
);

*/

class Queue 
{
	var $queue_table = "queue"; // Location of the queue table
	var $timeout = 2; // Timeout (seconds) so that the queue doesn't stall
	var $user;	
	var $qid;
	var $qTime;
	
	function Queue($qid)
	{
		$this->user = md5(uniqid(rand(), true));
		$this->qid = $qid;
		$this->cleanQueue();
	}

	function setQueueTable($t)
	{
		$this->queue_table = $t;
	}
	
	function setTimeout($t)
	{
		$this->timeout = $t;
	}
	
	function getInQueue()
	{
		$now = time();
		
		$Tblqueueview = new Tblqueueview();
			$Tblqueueview->setuser($this->user);
			$Tblqueueview->settime($now);
			$Tblqueueview->setqid($this->qid);
			$Tblqueueview->save();
	}
	
	function getOutOfQueue()
	{
		TblqueueviewQuery::create()
		  ->filterByuser($this->user)
		  ->delete();
	}
	
	function getFirstInLine()
	{
		$q = TblqueueviewQuery::create()
			->filterByqid($this->qid)
			->orderByid()
			->setFormatter('PropelArrayFormatter')
			->findOne();
		
		return $q['user'];
	}
	
	function cleanQueue()
	{
		$timeout = time() - $this->timeout;
		
		TblqueueviewQuery::create()
		  ->where('Tblqueueview.time < ?', $timeout)
		  ->delete();
	}
	
	function updateTime()
	{
		$now = time();
		
		TblqueueviewQuery::create()
		  ->filterByuser($this->user)
		  ->update(array('time' => $now));
	}
		
	function queueTime()
	{
		return $this->qTime;
	}
	
	function isInQueue()
	{
		$result = TblqueueviewQuery::create()
			->filterByuser($this->user)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$q = count($result);

		if ($q < 1) return false;
		if ($q > 0) return true;
	}
	
	function waitInLine()
	{
		$calibrate_begin = microtime(true);
		$calibrate_end = microtime(true);
		$overhead_time = $calibrate_end - $calibrate_begin;
		$performance_begin = microtime(true);
		$first = $this->getFirstInLine();
		$this->updateTime();
		unset($return);
		if ($first != $this->user)
		{
			while ($first != $this->user)
			{
				$this->updateTime($this->user);
				$this->cleanQueue();
				$first = $this->getFirstInLine();
				if ($this->isInQueue() == false)
				{
					$first = $this->user;
					$return = false;
				}
			}
		}
		if (!isset($return)) $return = true;
		if ($return == false) $this->getOutOfQueue();
		$performance_end = microtime(true);
		$result_time = round(($performance_end - $performance_begin) - $overhead_time, 4);
		$this->qTime = $result_time;
		return $return;
	}
}
?>