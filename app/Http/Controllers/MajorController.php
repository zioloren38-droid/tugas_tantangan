<?php

namespace App\Http\Controllers;

use App\Models\major;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    //menampilkan halaman index jurusan dengan mengirim seluruh data jurusan
    public function index()
    {
       $majors = Major::all();
       return view('major.index',compact('majors'));
    }

    //
    public function create()
    {
       
    }

    public function store(Request $request)
    {
       
    }

    public function show(major $major)
    {
        
    }

    public function edit(major $major)
    {
       
    }
    public function update(Request $request, major $major)
    {
        
    }

    public function destroy(major $major)
    {
        
    }
}
