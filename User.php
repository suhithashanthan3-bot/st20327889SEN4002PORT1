<?php
class User {
    public $id;
    public $role;
    public $password;

    public function __construct($id, $role, $password) {
        $this->id = $id;
        $this->role = $role;
        $this->password = $password;
    }
}
?>