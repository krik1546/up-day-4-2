<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use App\Models\Application;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $rooms = Room::all();
        return view('applications.create', compact('rooms'));
    }

    public function store(ApplicationRequest $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $data = $request->validated();

        Application::create([
            'user_id' => Auth::id(),
            'room_id' => $data['room_id'],
            'start_time' => $data['start_time'],
            'payment_method' => $data['payment_method'],
            'status' => 'Новая',
        ]);

        return redirect()->route('cabinet')->with('success', 'Заявка на бронирование помещения создана и отправлена на согласование администратору.');
    }
}
