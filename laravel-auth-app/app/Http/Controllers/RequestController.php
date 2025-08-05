<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;

class RequestController extends Controller
{
    public function index()
    {
        $requests = Request::with('responsible')->latest()->get();
        $users = User::all();
        return view('dashboard', compact('requests', 'users'));
    }

    public function store(HttpRequest $httpRequest)
    {
        $httpRequest->validate([
            'request_number' => 'required|unique:requests',
            'date' => 'required|date',
            'equipment' => 'required',
            'malfunction_type' => 'required',
            'description' => 'required',
            'client' => 'required',
        ]);

        Request::create($httpRequest->only([
            'request_number', 'date', 'equipment', 'malfunction_type',
            'description', 'client', 'status', 'assigned_to'
        ]));

        return redirect()->route('dashboard')->with('success', 'Заявка добавлена');
    }

    public function edit(Request $requestItem)
    {
        if (!$requestItem->exists) {
            abort(404, 'Заявка не найдена');
        }
        $users = User::all();
        return view('requests.edit', compact('requestItem', 'users'));
    }

    public function update(HttpRequest $httpRequest, Request $requestItem)
    {
        $httpRequest->validate([
            'description' => 'required|string',
            'status' => 'required|in:в ожидании,в работе,выполнено',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $requestItem->update($httpRequest->only('description', 'status', 'assigned_to'));

        return redirect()->route('dashboard')->with('success', 'Заявка обновлена');
    }
}
