<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Application;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class CabinetController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $applications = Application::with('room')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        $reviews = Review::with('application.room')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        return view('cabinet', compact('user', 'applications', 'reviews'));
    }

    public function storeReview(ReviewRequest $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $data = $request->validated();

        Review::create([
            'user_id' => Auth::id(),
            'application_id' => $data['application_id'] ?? null,
            'content' => $data['content'],
        ]);

        return back()->with('success', 'Спасибо! Ваш отзыв опубликован.');
    }
}
