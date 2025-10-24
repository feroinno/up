<?php
// app/Http/Controllers/ReaderController.php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Reader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReaderController extends Controller
{
    public function groups()
    {
        try {
            $groups = Group::orderBy('name')->get();
        } catch (\Exception $e) {
            $groups = collect();
        }

        return view('readers.groups', compact('groups'));
    }

    public function readers()
    {
        try {
            $readers = Reader::with('group')->get();
            $groups = Group::orderBy('name')->get();
        } catch (\Exception $e) {
            $readers = collect();
            $groups = collect();
        }

        return view('readers.readers', compact('readers', 'groups'));
    }

    public function storeReader(Request $request)
    {
        // Временно закомментируем сохранение, пока нет БД
        // $request->validate([
        //     'lastname' => 'required|string|max:100',
        //     'firstname' => 'required|string|max:100',
        //     'type_of_reader' => 'required|in:teacher,student,other',
        //     'group_id' => 'required_if:type_of_reader,student|exists:groups,id',
        // ]);

        // Reader::create($request->all());

        return redirect()->route('readers.readers')->with('success', 'Читатель добавлен (демо-режим)');
    }
}
