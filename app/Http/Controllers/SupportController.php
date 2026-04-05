<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Support;

class SupportController extends Controller
{
    public function edit()
    {
        $support = Support::first();

        if (!$support) {
            $support = Support::create([]);
        }

        return view('admin.support.edit', compact('support'));
    }

    public function update(Request $request)
    {
        $support = Support::first();

        $data = $request->validate([
            'heading' => 'nullable|string|max:255',
            'subheading' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'phone_number2' => 'nullable|string|max:50',
            'whatsapp_number' => 'nullable|string|max:50',
            'whatsapp_number2' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $support->update($data);

        return back()->with('success','Support information updated successfully');
    }
}


