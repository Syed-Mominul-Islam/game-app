<?php

namespace App\Http\Controllers;

use App\Models\Element;
use Illuminate\Http\Request;

class ElementController extends Controller
{
    public function index(Request $request)
    {
        $query = Element::latest();

        // optional search by title
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        $elements = $query->paginate(20);

        return view('elements.index', compact('elements'));
    }

    public function create()
    {
        return view('elements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'nullable|string|max:40',
            'animation' => 'nullable|file|max:10240', // 10MB (change if needed)
            'sound'     => 'nullable|file|max:10240', // 10MB
        ]);

        $element = new Element();
        $element->title = $request->title;

        // upload animation
        if ($request->hasFile('animation')) {
            $file = $request->file('animation');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('element_files/animations'), $filename);
            $element->animation = 'element_files/animations/' . $filename;
        }

        // upload sound
        if ($request->hasFile('sound')) {
            $file = $request->file('sound');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('element_files/sounds'), $filename);
            $element->sound = 'element_files/sounds/' . $filename;
        }

        $element->save();

        return redirect()->route('elements.index')->with('success', 'Element created successfully.');
    }

    public function show(Element $element)
    {
        return view('elements.show', compact('element'));
    }

    public function edit(Element $element)
    {
        return view('elements.edit', compact('element'));
    }

    public function update(Request $request, Element $element)
    {
        $request->validate([
            'title'     => 'nullable|string|max:40',
            'animation' => 'nullable|file|max:10240',
            'sound'     => 'nullable|file|max:10240',
        ]);

        $element->title = $request->title;

        // update animation
        if ($request->hasFile('animation')) {
            if ($element->animation && file_exists(public_path($element->animation))) {
                unlink(public_path($element->animation));
            }

            $file = $request->file('animation');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('element_files/animations'), $filename);
            $element->animation = 'element_files/animations/' . $filename;
        }

        // update sound
        if ($request->hasFile('sound')) {
            if ($element->sound && file_exists(public_path($element->sound))) {
                unlink(public_path($element->sound));
            }

            $file = $request->file('sound');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('element_files/sounds'), $filename);
            $element->sound = 'element_files/sounds/' . $filename;
        }

        $element->save();

        return redirect()->route('elements.index')->with('success', 'Element updated successfully.');
    }

    public function destroy(Element $element)
    {
        if ($element->animation && file_exists(public_path($element->animation))) {
            unlink(public_path($element->animation));
        }

        if ($element->sound && file_exists(public_path($element->sound))) {
            unlink(public_path($element->sound));
        }

        $element->delete();

        return redirect()->route('elements.index')->with('success', 'Element deleted successfully.');
    }
}
