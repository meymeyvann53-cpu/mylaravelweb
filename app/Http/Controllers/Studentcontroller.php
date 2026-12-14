<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class Studentcontroller extends Controller
{
    public function index(){
        $students = Student::all();
        return view('students.index',compact('students'));
    }
    public function about(){
        return 'This is students about page';
    }
    public function contact(){
        return 'this is contact page';
    }

}
