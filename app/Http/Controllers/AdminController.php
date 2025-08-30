<?php

namespace App\Http\Controllers;
use App\Models\Contacts;
use App\Models\Tracking;
use Illuminate\Http\Request;
use App\Models\Services;
use PDF;

class AdminController extends Controller
{
    public function service_upload(Request $request)
    {
      $data= new Services;

      $data->name= $request->name;
      $data->context= $request->context;

      $data->message= $request->message;


      $image=$request->image;
      $imagename=time().'.'.$image->getClientOriginalExtension();
      $request->image->move('images',$imagename);
      $data->image= $imagename;

      $data->save();

     //  Alert::success('Course added successfully','');

    return redirect()->back()->with('message','Service Detail Uploaded Successfully');
    }

    public function del_service($id)
    {
      $data= Services::find($id);
      $data->delete();
      // Alert::success('Deleted successfully','');
      return redirect()->back()->with('data','Column Deleted Successfully');
      }
    public function del_tracker($id)
    {
      $data= Tracking::find($id);
      $data->delete();
      return redirect()->back()->with('data','Column Deleted Successfully');
      }

      public function edit_service($id)
      {
      $data= Services::find($id);
      return view('admin.services_id',compact('data'));

      }
      
      public function pdf($id)
      {

      $data= Tracking::find($id);

      $data = [
        'data' =>  $data,
        ];
        $pdf = PDF::loadView('admin.pdf', $data);

        return $pdf->download('corperatecargo.pdf');
      // return view('admin.pdf',compact('data'));

      }





      public function edit_tracker($id)
      {
      $data= Tracking::find($id);
      return view('admin.tracker_id',compact('data'));

      }

      public function service_id_upload(Request $request, $id)
      {
      $data= Services::find($id);

      $data->name=$request->name;
      $data->context=$request->context;
      $data->message=$request->message;
  

      $image=$request->image;

      if ($image) {
        


      $imagename=time().'.'.$image->getClientOriginalExtension();

      $request->image->move('images', $imagename);
      $data->image=$imagename;
      }

      $data->save();
      // Alert::success('Update successfull','');


        return redirect()->back()->with('data','Update Successful');
      }

      public function admin_contact(){
        $data= Contacts::latest()->get();
        return view('admin.admin_contact',compact('data'));
      }
      public function shipment(){
        $data= Tracking::latest()->get();
        return view('admin.shipment',compact('data'));
      }
  

      public function tacking_upload(Request $request)
      {
        $data= new Tracking;
  
        $data->item= $request->item;
        $data->trackid= $request->trackid;
        $data->port1= $request->port1;
        $data->clocation= $request->clocation;
        $data->port2= $request->port2;
        $data->transport= $request->transport;
        $data->pieces= $request->pieces;
        $data->Weight= $request->Weight;
        $data->fdate= $request->fdate;
        $data->ftime= $request->ftime;
        $data->sdate= $request->sdate;
        $data->stime= $request->stime;
        $data->status= $request->status;
  
        $data->message= $request->message;

  
        $data->save();
       //  Alert::success('Course added successfully','');
  
      return redirect()->back()->with('message','Tracking Details Uploaded Successfully');
      }

      public function tracking_id_upload(Request $request, $id)
      {
      $data= Tracking::find($id);

      $data->item=$request->item;
      $data->trackid=$request->trackid;
      $data->port1=$request->port1;
      $data->clocation=$request->clocation;
      $data->port2=$request->port2;
      $data->transport=$request->transport;
      $data->pieces=$request->pieces;
      $data->Weight=$request->Weight;
      $data->fdate=$request->fdate;
      $data->ftime=$request->ftime;
      $data->sdate=$request->sdate;
      $data->stime=$request->stime;
      $data->status=$request->status;
      $data->save();

        return redirect()->back()->with('data','Update Successful');
      }   
}
