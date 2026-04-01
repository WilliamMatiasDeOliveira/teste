<?php

	include_once(ABSPATH . "sc-auth/auth/Config.php");
	include_once(ABSPATH . "sc-auth/auth/Auth.php");

	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/MatchInterface.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/Match.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/Bruteforce.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/YearMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/SpatialMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/SequenceMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/RepeatMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/DictionaryMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/ReverseDictionaryMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/L33tMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matchers/DateMatch.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Matcher.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Scorer.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/TimeEstimator.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Feedback.php");
	require_once(ABSPATH . "sc-auth/zxcvbn/Zxcvbn.php");

	class HandleLogin {
	    private $conn;

	    public function __construct(\PDO $connection) {
	        $this->conn = $connection;
	    }

		public function destroySession() {
			session_start();
			$_SESSION = array();
			if (ini_get("session.use_cookies")) {
			    $params = session_get_cookie_params();
			    setcookie(session_name(), '', time() - 42000,
			        $params["path"], $params["domain"],
			        $params["secure"], $params["httponly"]
			    );
			    setcookie('phpauth_session_cookie', '', time() - 42000,
			        $params["path"], $params["domain"],
			        $params["secure"], $params["httponly"]
			    );

			}
			session_destroy();
		}

		public function autenthicateUser() {
			$config	= new PHPAuth\Config($this->conn);
			$auth  	= new PHPAuth\Auth($this->conn, $config, "pt_BR");

			if (!$auth->isLogged()) {
			    return false;
			} else {
				return true;
			}
		}

		public function logoutUser() {
			$config	= new PHPAuth\Config($this->conn);
			$auth  	= new PHPAuth\Auth($this->conn, $config, "pt_BR");

			$user_session = $auth->getCurrentUID();
			$auth->logoutAll($user_session);

			// $result_hash = $auth->getCurrentSessionHash();
			// $auth->logout($result_hash);
		}

		public function checkLogin($email, $password){
			$config	= new PHPAuth\Config($this->conn);
			$auth  	= new PHPAuth\Auth($this->conn, $config, "pt_BR");

			$result_login = $auth->login($email, $password);
			return $result_login;
		}

	}

?>