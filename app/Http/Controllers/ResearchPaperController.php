<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;

    class ResearchPaperController extends Controller
    {
        public function index()
        {
            return view('research-paper.index');
        }
    }
