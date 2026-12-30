<?php

namespace App\Http\Controllers\SuperAdmin;
use Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Illuminate\Support\Facades\Session;
use App\Models\Gpdetails;
use Illuminate\Support\Facades\Crypt;

class AdminLoginController extends Controller
{
   public function __construct()
   {
   }

   public function loginsuper()
   {
      return view('superadmin.adminlogin');
   }

   public function validateSuperLogin(Request $req)
   {
      $this->validateLogin($req);
      $uname = $req->input('superemail');
      $pass = $req->input('superpassword');
      $result = Admin::where('employee_email', $uname)
         ->where('is_deleted', 0)
         ->where('is_active', 1)
         ->first();
      if ($result) {
         // Passwords set via "Change Password" are bcrypt; older ones are Crypt-encrypted.
         $passwordMatch = false;
         try {
            $passwordMatch = Hash::check($pass, $result->employee_password);
         } catch (\Exception $e) {
            $passwordMatch = false;
         }
         if (!$passwordMatch) {
            try {
               $passwordMatch = ($pass === Crypt::decryptString($result->employee_password));
            } catch (\Exception $e) {
               $passwordMatch = false;
            }
         }
         if ($passwordMatch) {

            $req->session()->regenerate();
            Session::put('super_user_id', $result->id);
            Session::put('email_id', $result->email);
            return redirect('superadmin/dashboard-admin');
            
         } else {
            return redirect()->back()->with('error', 'User credentials not matching with records');
         }
      } else {
         return redirect()->back()->with('error', 'User not found contact to admin');
      }

   }

   public function validateLogin(Request $req)
   {
      $req->validate(
         [
            'superemail' => 'required|email',
            'superpassword' => 'required',
         ],
         [
            'superemail.email' => 'Enter proper email adddress',
            'superemail.required' => 'Enter email adddress',
            'superpassword.required' => 'Enter password'
         ]

      );
   }


   public function supergpautologin(Request $req)
   {
      $this->gpautologin($req);
      $gp_id = $req->input('gp_id');
      $result = Gpdetails::where('id', $gp_id)
         ->where('is_deleted', 0)
         ->where('is_active', 1)
         ->first();

            if (!$result) {
               return redirect()->back()->with('error', 'GP not found or inactive');
            }
            Session::put('gp_name_in_url', $result->gp_name_in_url);
            Session::put('gp_name', $result->gp_name);
            Session::put('gp_user_id', $result->id);
            Session::put('email_id', $result->email);
            return redirect('gpadmin/dashboard-gp');
   }

     public function gpautologin(Request $req)
   {
      $req->validate(
         [
            'gp_id' => 'required|integer',
         ],
         [
            'gp_id.required' => 'GP id required',
         ]

      );
   }

   public function logOut(Request $req)
   {
      $req->session()->flush();
      return redirect('adminlogin');
   }

}
