<?php

namespace App\Http\Controllers;

use App\Models\student;
use App\Models\register;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('crud.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
       $student = new Register();
       $student->name = $request->name;
       $student->email = $request->email;
       $student->pass = $request->password;
       $student->city = $request->city;
       $student->age = $request->age;
       $student->save();
       return redirect()->back()->with('inserted','data inserted successfully');



    }

    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        $student = Register::all();
        return view('crud.fetch', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        return view('crud.student-form');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
        //
    }
}
