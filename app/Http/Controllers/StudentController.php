<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;

class StudentController extends Controller
{
    public function allStudents()
    {
        $students = FacadesDB::table('students')->get();
        return view('welcome', ['data' => $students]);
    }

    public function addStudent(Request $req)
    {
        FacadesDB::table('students')->insertGetId(
            [
                'Name' => $req->username,
                'course' => $req->usercourse,
                'age' => $req->userage,
                'created_at' => now()
            ]
        );

        return redirect()->route('welcomepage');
    }

    public function deleteStudent(Request $req, $id)
    {
        FacadesDB::table('students')->where("id", $id)->delete();
        return redirect()->route('welcomepage');
    }

    public function update(Request $req, $id)
    {
        $data = FacadesDB::table('students')->find($id);
        return view('updateuser', ['data' => $data]);
        //return $data;
    }

    public function updateStudent(Request $req, $id)
    {
        FacadesDB::table('students')->where("id", $id)
            ->update([
                'Name' => $req->username,
                'course' => $req->usercourse,
                'age' => $req->userage,
                'updated_at' => now()
            ]);

        return redirect()->route('welcomepage');
    }
}
