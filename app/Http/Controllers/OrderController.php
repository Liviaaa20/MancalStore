<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $orders = Order::with('customer')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('kode_order', 'ilike', "%{$search}%")
                    ->orWhereHas('customer', fn ($query) => $query->where('name', 'ilike', "%{$search}%"));
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::statuses(),
            'selectedStatus' => $status,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin.orders.create', [
            'customers' => Customer::orderBy('name')->get(),
            'statuses' => Order::statuses(),
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        $data['kode_order'] = Order::generateKodeOrder();
        $data['status'] = 'menunggu';

        $order = Order::create($data);

        if ($request->hasFile('design_files')) {
            foreach ($request->file('design_files') as $file) {
                $path = Storage::disk('public')->putFile('designs', $file);
                $order->files()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load('customer', 'files');

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::statuses(),
        ]);
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', [
            'order' => $order->load('customer', 'files'),
            'customers' => Customer::orderBy('name')->get(),
            'statuses' => Order::statuses(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $data = $request->validated();

        $order->update($data);

        if ($request->hasFile('design_files')) {
            foreach ($request->file('design_files') as $file) {
                $path = Storage::disk('public')->putFile('designs', $file);
                $order->files()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        foreach ($order->files as $file) {
            Storage::disk('public')->delete($file->file_path);
            $file->delete();
        }

        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'in:' . implode(',', Order::statusOptions())],
        ]);

        $order->update(['status' => $request->input('status')]);

        return response()->json([
            'success' => true,
            'status' => $order->status,
            'label' => $order->statusLabel(),
        ]);
    }
}
