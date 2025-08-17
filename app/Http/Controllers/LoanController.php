<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use Inertia\Inertia;

class LoanController extends Controller
{
    public function view_loan_application(){
        $applications = Application::all();
        return Inertia::render('Loan/Application',[
            'applications'=>$applications,
        ]);
    }

    public function save_application(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'tel' => 'required|string|max:20',
            'occupation' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'paysheet' => 'required|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('paysheet')) {
            $paysheetPath = $request->file('paysheet')->store('paysheets', 'public');
            $validated['paysheet_path'] = $paysheetPath;
        }

        Application::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'tel' => $validated['tel'],
        'occupation' => $validated['occupation'],
        'salary' => $validated['salary'],
        'paysheet' => $validated['paysheet_path'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }

    public function view_applications_table(){
        $applications = Application::all();
        return Inertia::render('Loan/ApplicationsTable',[
            'applications'=>$applications,
        ]);
    }

    public function edit_application($id){
        $application = Application::find($id);
        return Inertia::render('Loan/EditApplication',[
            'application'=>$application,
        ]);
    }

    public function update_application($id, Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'tel' => 'required|string|max:20',
            'occupation' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'paysheet' => 'nullable|file|mimes:pdf|max:2048', 
        ]);

        $application = Application::find($id);

        if ($request->hasFile('paysheet')) {
            $paysheetPath = $request->file('paysheet')->store('paysheets', 'public');
            $validated['paysheet'] = $paysheetPath;
        } else{
            $validated['paysheet'] = $application->paysheet;
        }

        $application->update($validated);

        return redirect()->route('applications.view')->with('success', 'Application updated successfully!');
    }

    public function delete_application($id)
    {
        $application = Application::findOrFail($id);

        if ($application->paysheet) {
            \Storage::disk('public')->delete($application->paysheet);
        }

        $application->delete();

        return redirect()->route('applications.view')->with('success', 'Application deleted successfully!');
    }

    //
}
