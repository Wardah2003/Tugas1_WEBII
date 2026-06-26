<?php

namespace App\Http\Controllers\Admin;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

// 1. PERBAIKAN: Nama Class diubah menjadi huruf U
class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        // 2. PERBAIKAN: Folder view disesuaikan menjadi customers (huruf U)
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        // 3. PERBAIKAN: Folder view disesuaikan menjadi customers (huruf U)
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        // Validasi sebaiknya diaktifkan kembali agar input aman dari error database
        $request->validate([
            'name'   => 'required|string|max:250',
            'email'  => 'required|email|unique:customers,email',
            'phone'  => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);
        
        Customer::create([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.customers.index')->with('success', 'Customer berhasil ditambahkan.');
    }
}