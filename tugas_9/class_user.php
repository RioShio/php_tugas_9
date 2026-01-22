<?php
class User {
    public $username;

    function setUsername($username) {
        $this->username = $username;
    }

    function getUsername() {
        return $this->username;
    }
}

$user = new User();
$user->setUsername("admin");
$user->setUsername("rio123");

echo "Username: " . $user->getUsername();
?>
