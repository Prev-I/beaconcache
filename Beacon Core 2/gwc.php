<?php
class data {
}
class gwc {
	public $externals;
	public $fspec;
	public $lspec;
	public $spec;
	public $warn;
	public $error;
	public $internals;
	const $cache_name = 'Beacon Cache';
	const $cache version = '0.1.0';
	const $cache_vend = 'BCII';
	function __construct() {
		gwc::get_vars();
		gwc::specification();
	}
	public function get_vars() {
		if (isset($_GET)) {
			foreach ($_GET as $key=>$value) {
				(isset($value)) ? $this->externals[$key] = $value : $this->externals[$key] = false;
			}
		}
	}
	public function specification() {
		if (isset($this->externals)) {
			if (isset($this->externals['hostfile'])) {
				$this->internals['hostfile'] = true;
			}
			else {
				$this->internals['hostfile'] = false;
			}
			if (isset($this->externals['urlfile'])) {
				$this->internals['urlfile'] = true;
			}
			else {
				$this->internals['urlfile'] = false;
			}
			if (isset($this->externals['bfile'])) {
				$this->internals['hostfile'] = true;
				$this->internals['urlfile'] = true;
			}
			if (isset($this->externals['statfile'])) {
				$this->internals['statfile'] = true;
			}
			else {
				$this->internals['statfile'] = false;
			}
			if (isset($this->externals['get'])) {
				$this->internals['get'] = true;
				$this->fspec = 2;
			}
			else {
				$this->internals['get'] = false;
			}
			if (isset($this->externals['update'])) {
				$this->lspec = 2;
			}
			if (isset($this->externals['client'])) {
				if (externals['client'] === false) {
					$this->warn[] = 'No Client Name Detected';
				}
				else {
					if (strlen(externals['client']) > 4) {
						$this->lspec = 2;
					}
					$this->internals['client'] = $this->externals['client'];
				}
			}
			if (isset($this->externals['version'])) {
				if ($this->externals['version'] === false) {
					$this->warn[] = 'No Version Number Given';
				}
				else {
					$this->internals['version'] = $this->externals['version'];
				}
			}
			if (isset($this->externals['ip1'])) {
				$this->fspec = 1;
				if ($this->externals['ip1'] === false) {
					$this->warn[] = 'No IP Given';
				}
				else {
					$this->internals['ip'] = $this->externals['ip1'];
				}
			}
			elseif (isset($this->externals['ip'])) {
				if ($this->externals['ip'] === false) {
					$this->warn[] = 'No IP Given';
				}
				else {
					$this->internals['ip'] = $this->externals['ip'];
				}
			}
			if (isset($this->externals['url1'])) {
				$this->fspec = 1;
				if ($this->externals['url1'] === false) {
					$this->warn[] = 'No URL Given';
				}
				else {
					$this->internals['url'] = $this->externals['url1'];
				}
			}
			elseif (isset($this->externals['url'])) {
				if ($this->externals['url'] === false) {
				}
				else {
					$this->internals['url'] = $this->externals['url'];
				}
			}
			if (isset($this->externals['net'])) {
				if ($this->externals['net'] === false) {
					$this->warn[] = 'No Network Name Given';
				}
				else {
					$this->internals['net'] = $this->externals['net'];
				}
				$this->fspec = 2;
			}
		}
		else {
			$this->spec = false;
		}
	}
}
$main = new gwc();
?>