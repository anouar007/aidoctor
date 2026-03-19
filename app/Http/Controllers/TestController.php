<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'test_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'result_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('result_file')) {
            $path = $request->file('result_file')->store('tests', 'public');
            $validated['result_file'] = $path;
            $validated['status'] = 'completed';
        }

        Test::create($validated);

        return back()->with('success', 'Lab test requested successfully.');
    }

    public function update(Request $request, Test $test)
    {
        $request->validate([
            'result_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('result_file')) {
            // Delete old file if exists
            if ($test->result_file) {
                Storage::disk('public')->delete($test->result_file);
            }
            
            $path = $request->file('result_file')->store('tests', 'public');
            $test->update([
                'result_file' => $path,
                'status' => 'completed'
            ]);
        }

        return back()->with('success', 'Test results uploaded.');
    }

    public function destroy(Test $test)
    {
        if ($test->result_file) {
            Storage::disk('public')->delete($test->result_file);
        }
        $test->delete();

        return back()->with('success', 'Lab test removed.');
    }
}
