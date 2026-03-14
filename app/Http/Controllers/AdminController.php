<?php

namespace App\Http\Controllers;

use App\Models\Service; // Pastikan baris ini ada
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() 
    {
        // AMBIL DATA DARI DATABASE (Ini yang tadi kurang)
        $services = Service::all(); 
        
        // KIRIM KE VIEW
        return view('admin', compact('services'));
    }

    public function store(Request $request) 
    {
        Service::create($request->all());
        return back()->with('success', 'Data berhasil ditambah!');
    }

    public function destroy($id)
    {
        Service::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }
}