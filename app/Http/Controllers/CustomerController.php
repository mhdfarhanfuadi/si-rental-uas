<?php

namespace App\Http\Controllers;

use App\Models\Customer; // PENTING: Panggil Model
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:customers,nik|numeric',
            'nama' => 'required',
            'no_hp' => 'required|numeric',
            'alamat' => 'required',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            // Validasi unik NIK dikecualikan untuk ID pelanggan ini sendiri
            'nik' => 'required|numeric|unique:customers,nik,'.$customer->id,
            'nama' => 'required',
            'no_hp' => 'required|numeric',
            'alamat' => 'required',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Data Pelanggan berhasil diupdate!');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}