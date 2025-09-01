<?php

class HomeController extends Controller
{
	function index()
	{
		$this->view->generate('public/home/home_view.php');
	}
}
