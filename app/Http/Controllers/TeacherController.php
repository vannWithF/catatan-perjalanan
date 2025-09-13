<?php


namespace App\Http\Controllers;


use App\Models\Teacher;
use Illuminate\Http\Request;


class TeacherController extends Controller
{
public function index()
{
$teachers = Teacher::all();
return view('teachers.index', compact('teachers'));
}


public function create()
{
return view('teachers.create');
}


public function store(Request $request)
{
$request->validate([
'nip' => 'required|unique:teachers,nip',
'nama' => 'required',
'email' => 'required|email',
'bidang_studi' => 'required'
]);


Teacher::create($request->only(['nip','nama','email','bidang_studi']));


return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan.');
}


public function edit(Teacher $teacher)
{
return view('teachers.edit', compact('teacher'));
}


public function update(Request $request, Teacher $teacher)
{
$request->validate([
'nip' => 'required|unique:teachers,nip,' . $teacher->id,
'nama' => 'required',
'email' => 'required|email',
'bidang_studi' => 'required'
]);


$teacher->update($request->only(['nip','nama','email','bidang_studi']));


return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diperbarui.');
}


public function destroy(Teacher $teacher)
{
$teacher->delete();
return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus.');
}
}