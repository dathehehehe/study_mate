<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyGroup;

class StudyGroupController extends Controller
{
    

    public function index() {
        $groups = StudyGroup::all();
    return view('groups.index', compact('groups'));
}
    //
}
