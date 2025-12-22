<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DeviceDetection;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    use DeviceDetection;
    public function index(Request $request)
    {
        $query = Customer::with('creator')->latest();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $customers = $query->paginate(20);

        return view($this->viewPath('admin.customers', 'index'), compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers',
            'phone' => 'required|string|max:20',
            'id_number' => 'required|string|unique:customers',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $customer = Customer::create(array_merge($validated, [
            'created_by' => auth()->id(),
        ]));

        return redirect()->route('admin.customers.index')
            ->with('success', __('messages.customer_created_successfully'));
    }

    public function show(Customer $customer)
    {
        $customer->load(['loans.paymentSchedules', 'creator']);
        return view($this->viewPath('admin.customers', 'show'), compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'id_number' => 'required|string|unique:customers,id_number,' . $customer->id,
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $customer->update($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', __('messages.customer_updated_successfully'));
    }

    public function destroy(Customer $customer)
    {
        // Check if customer has active loans
        if ($customer->loans()->whereIn('status', ['pending', 'approved', 'active'])->exists()) {
            return redirect()->route('admin.customers.index')
                ->with('error', 'No se puede eliminar un cliente con préstamos activos!');
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Cliente eliminado exitosamente!');
    }
}
