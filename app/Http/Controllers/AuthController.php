<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\Employee;

class AuthController extends Controller
{
    //

    public function index(Request $request)
    {

        $emp_data = [];

        if($request->isMethod('post')){
            // echo $request->name;
            // echo $request->salary;
            // echo $request->dep;
            // echo $request->des;
            // echo $request->loc;

            if($request->id){
                $emp = Employee::findOrFail($request->id);

                if(empty($emp)){
                    return redirect('/')->with('error', 'Data failed successfully!');   
                }
            }else{
                $emp = new Employee();
            }
           

            $emp->name = $request->name;
            $emp->salary = $request->salary;
            $emp->departement = $request->dep;
            $emp->designation = $request->des;
            $emp->location = $request->loc;

            $status = $emp->save();

            if($status){
                return redirect('/')->with('success', 'Data saved successfully!');
                
            }else{
                return redirect('/')->with('error', 'Data failed successfully!');
            }

            $emp_data = Employee::all();

        }else{

         
            if ($request->type === 'delete' && !empty($request->dID)) {

                $employee = Employee::find($request->dID);
            
                if ($employee) {
                    $employee->delete();
                    return redirect('/')->with('success', 'Data deleted successfully!');
                }
            
                return redirect('/')->with('error', 'Record not found!');
            }


            $emp_data = Employee::all();
        }

        $emp_edit_data = Employee::find($request->dID);

        $response['emp_data'] =  $emp_data;
        $response['emp_id'] =  $request->dID;
        $response['emp_edit_data'] =  $emp_edit_data;

        // dd($emp_edit_data);

        return view('home',$response);

    }
}
