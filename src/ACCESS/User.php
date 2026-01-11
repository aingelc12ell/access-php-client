<?php

namespace ACCESS\API;

class User{
    private $Request = [];
    public function __construct(private $ID)
    {
        $fld = sha1(uniqid('u',true));
        $this->Request = [
            'field' => $fld,
            $fld => $this->ID
        ];
    }
    public function authenticate($password){
        return array_merge($this->Request,[
            'action' => 'user',
            'call' => 'password',
            'params' =>  $password
        ]);
    }
}