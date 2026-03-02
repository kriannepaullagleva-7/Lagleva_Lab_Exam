<?php
class Student{
    public $id;
    public $name;
    public $email;
    public $program;

    public function __construct($id,$name,$email,$program){
        $this->id = $id;
        $this->name = strtoupper($name);
        $this->email = $email;
        $this->program = ucfirst($program);
    }
}
?>