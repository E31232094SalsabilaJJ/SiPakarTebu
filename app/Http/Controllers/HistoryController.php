<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        $diagnoses = Diagnosis::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);
        return view('history.index', compact('diagnoses'));
    }
}