<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        if (!session('is_admin')) {
            return redirect()->route('login')->withErrors(['login' => 'Для доступа к панели администратора выполните вход под учетной записью администратора.']);
        }

        $applications = Application::with(['user', 'room'])
            ->orderByDesc('id')
            ->get();

        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!session('is_admin')) {
            return redirect()->route('login');
        }

        $request->validate([
            'status' => ['required', 'in:Новая,Мероприятие назначено,Мероприятие завершено'],
        ]);

        $application = Application::findOrFail($id);
        $application->status = $request->status;
        $application->save();

        return back()->with('success', 'Статус заявки №' . $application->id . ' обновлен.');
    }
}
