<?php

namespace Http\Controllers;

class HomeController {
    public function index() {
        return view("home.php");
    }
}