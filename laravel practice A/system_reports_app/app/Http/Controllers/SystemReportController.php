<?php

namespace App\Http\Controllers;

use App\Models\SystemReport;
use Illuminate\Http\Request;

class SystemReportController extends Controller
{
    public function index()
    {
        $reports = SystemReport::all();
        return view('system_reports.index', compact('reports'));
    }

    public function create()
    {
        return view('system_reports.create');
    }

    public function store(Request $request)
    {
        SystemReport::create($request->all());
        return redirect()->route('reports.index')->with('success', 'Report added successfully');
    }

    public function edit($id)
    {
        $report = SystemReport::findOrFail($id);
        return view('system_reports.edit', compact('report'));
    }
    
    public function destroy($id)
{
    $report = SystemReport::findOrFail($id);
    $report->delete();
    return redirect()->route('reports.index')->with('success', 'Report deleted successfully');
}


    public function update(Request $request, $id)
    {
        $report = SystemReport::findOrFail($id);
        $report->update($request->all());
        return redirect()->route('reports.index')->with('success', 'Report updated successfully');
    }
}
