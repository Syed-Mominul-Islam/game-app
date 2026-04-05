<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;


class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::latest()->paginate(15);
        return view('admin.payment_methods.index', compact('paymentMethods'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:120',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keys'  => 'nullable|array',
            'keys.*'=> 'nullable|string|max:100',
            'values'=> 'nullable|array',
            'values.*'=> 'nullable|string|max:500',
        ]);

        $details = $this->buildDetailsFromKV(
            $request->input('keys', []),
            $request->input('values', [])
        );

        $pm = new PaymentMethod();
        $pm->name = $data['name'];
        $pm->details = !empty($details) ? $details : null;


        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('payment_methods'), $filename);
            $pm->image = 'payment_methods/' . $filename;
        }

        $pm->save();

        return back()->with('success', 'Payment method created successfully!');
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:120',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keys'  => 'nullable|array',
            'keys.*'=> 'nullable|string|max:100',
            'values'=> 'nullable|array',
            'values.*'=> 'nullable|string|max:500',
        ]);

        $details = $this->buildDetailsFromKV(
            $request->input('keys', []),
            $request->input('values', [])
        );

        $paymentMethod->name = $data['name'];
        $paymentMethod->details = !empty($details) ? $details : null;



        if ($request->hasFile('image')) {

            if ($paymentMethod->image && file_exists(public_path($paymentMethod->image))) {
                unlink(public_path($paymentMethod->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('payment_methods'), $filename);
            $paymentMethod->image = 'payment_methods/' . $filename;
        }

        $paymentMethod->save();

        return back()->with('success', 'Payment method updated successfully!');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {

        if ($paymentMethod->image && file_exists(public_path($paymentMethod->image))) {
            unlink(public_path($paymentMethod->image));
        }

        $paymentMethod->delete();

        return back()->with('success', 'Payment method deleted successfully!');
    }

    private function buildDetailsFromKV(array $keys, array $values): array
    {
        $details = [];

        foreach ($keys as $i => $k) {
            $k = trim((string)$k);
            $v = trim((string)($values[$i] ?? ''));

            if ($k === '' || $v === '') continue;

            // normalize key like "First Name" -> "first_name"
            $normalizedKey = strtolower(preg_replace('/\s+/', '_', $k));
            $details[$normalizedKey] = $v;
        }

        return $details;
    }
}
