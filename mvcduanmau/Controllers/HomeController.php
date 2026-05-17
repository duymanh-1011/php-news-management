<?php
class HomeController
{
    function index()
    {
        $products = (new Product)->all();
        include_once "Views/clients/home.php";
    }

    function Error404()
    {
        echo "404 FILE NOT FOUND";
    }
}
