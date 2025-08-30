<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Services;
use App\Models\Contacts;
use App\Models\Tracking;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;


use DB;

class HomeController extends Controller
{
    
    
    public function redirect()
    {
      
      if(Auth::id())
      {
          if (Auth::user()->usertype=='1')
           {
            // $course= Courses::latest()->take(3)->get();
            // $data= Announcements::latest()->get();
            // $events= Events::latest()->take(3)->get();
              return view('user.home');
          }
          else {
            // $user=User::all(); 
            $service= Services::count();
            $contact= Contacts::count();
            $tracking= Tracking::count();
            $user= User::count();
              return view('admin.home', compact('service','contact','tracking','user'));
          }
      }
      else {
         return redirect()->back();
      }
      }
   
    

    public function index()
    {
      $data= Services::latest()->get();

     return view('user.home',compact('data'));
    }
    public function tracking()
    {
 
     return view('user.tracking');
    }

    public function admin_contact()
    {
   if (Auth::id()) {
        

        if (Auth::user()->usertype=='0')
        {
        return view('admin.admin_contact');
        }
        else {
          return redirect()->back();
        }
      }
    else {
    return redirect('login');
        }
       
    }

    public function admin_services()
    {

      if (Auth::id()) {
        

        if (Auth::user()->usertype=='0')
        {
          $data= Services::latest()->get();
          return view('admin.admin_services' ,compact('data'));
        }
        else {
          return redirect()->back();
        }
      }
      else {
        return redirect('login');
      }

    }

    
    public function services()
    {
      $data= Services::latest()->get();

     return view('user.services' ,compact('data'));
    }
    public function contact()
    {
 
     return view('user.contact');
    }
    public function blog()
    {
 
     return view('user.blog');
    }
    
    public function contact_upload(Request $request)
    {
      $data= new Contacts;
      $data->name= $request->name;
      $data->email= $request->email;
      $data->subject= $request->subject;
      $data->message= $request->message;
      $data->save();
      Alert::success('Uploaded Successfully','');

    return redirect()->back();
    }


    public function track(Request $request){

      $trackid = $request->input('trackid');
      $data = DB::table('trackings')
          ->where('trackid', 'like', '%' . $trackid . '%')
          ->get();
      return view('user.tracking_result',compact('data'));
    }


    public function detail_service($id)
    {
    $data= Services::find($id);
    return view('user.services_id',compact('data'));

    }
    public function changeLanguage(Request $request)
    {
        $locale = $request->locale;
        Session::put('locale', $locale);
        App::setLocale($locale);
        return redirect()->back();
    }
}
