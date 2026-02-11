<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ApplicantFormController extends Controller
{
    public function index()
    {
        return view('public.applicant-form');
    }

    public function viewRegister()
    {
        return view('register.register-applicant');
    }

    public function viewSignin()
    {
        return view('signin.signin-applicant');
    }

    public function viewDash()
    {
        return view('applicant-dashboard.applicant-dashboard');
    }

    public function logout()
    {
        if(Auth::check()) {
	    	Auth::logout();
        }
    	return view('signin.signin-applicant');
    }
}
