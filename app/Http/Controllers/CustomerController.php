<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */



    public function index()
    {
        $products = Product::all();
        return view('CustomerPage.Orders', compact('products'));
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        // First, try to login as Employee (Admin or Employee role)
        $employee = Employee::where('email', $email)->first();

        if ($employee && $employee->password) {
            // Store user in session (optional)
            Session::put('user', $employee->name);
            Session::put('role', $employee->role);

            if ($employee->role == 'Admin') {
                return redirect()->route('adminLogin'); // Change to your actual admin dashboard
            } else {
                return view('EmpPage.dash', compact($employee->name)); // Create this view if not done yet
            }
        }

        // If not an employee, try to login as a customer
        $customer = Customer::where('email', $email)->first();
        if ($customer &&  $customer->password) {
            Session::put('user', $customer->name);
            Session::put('role', 'Customer');
            return view('CustomerPage.CusDashboard', compact('customer'));

        }

        // If no user found or password mismatch
        return back()->withErrors(['Invalid login credentials']);
    }



    /**
     * Show the form for creating a new resource.
     */


    public function placeOrder(Product $product)
    {
        $employees = Employee::all();
        return view('CustomerPage.place', compact('employees', 'product'));
    }


    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'gender' => 'required|string|max:10',
            'address' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'password' => 'required|string'

        ]);

        Customer::create($request->all());
        return redirect()->route('index');

    }


    public function show(Customer $customer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        //
    }
}
