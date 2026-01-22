<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Students;
use Illuminate\Support\Facades\Validator;
use DataTables;
class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
	  public function index(Request $request)
		{
        if ($request->ajax()) {
           $data = Students::latest()->get();

            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
   
                           $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Edit" class="edit btn btn-primary btn-sm editStudent">Edit</a>';
   
                           $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteStudent">Delete</a>';
    
                            return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        
        return view('auth.dashboard');
    }
	
	
	public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstname' => 'required',
            'lastname' => 'required',
            'phone' => 'required|numeric|digits:10',
            'email' => 'required|email',
            'address' => 'required',
        ]);
  
        
		if ($validator->fails()) {
            return response()->json([
                        'error' => $validator->errors()->all()
                    ]);
        }
		
		Students::updateOrCreate([
                    'id' => $request->student_id
                ],
                [
                    'firstname' => $request->firstname, 
                    'lastname' => $request->lastname, 
                    'phone' => $request->phone, 
                    'email' => $request->email, 
                    'address' => $request->address 
                ]);        
     
        return response()->json(['success'=>'Student saved successfully.']);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $Students = Students::find($id);
        return response()->json($Students);
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Students::find($id)->delete();
      
        return response()->json(['success'=>'Student deleted successfully.']);
    }
}