<?php

class BaseModel
{
    protected $table;
    protected $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }
}
