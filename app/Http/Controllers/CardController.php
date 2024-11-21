<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

use App\Models\Card;
use App\Models\City;
use App\Models\Country;

class CardController extends Controller
{
    /**
     * Show the card for a given id.
     */
    public function show(string $id): View
    {
        return view('pages.card');
    }

    /**
     * Shows all cards.
     */
    public function list()
    {
        // Check if the user is logged in.
        if (!Auth::check()) {
            // Not logged in, redirect to login.
            return redirect('/login');
        } else {
            $user = Auth::user();
            $city = $user->city ? City::find($user->city) : null;
            $country = $city ? Country::find($city->country) : null;
            return view('pages.cards', [
                'user' => $user,
                'city' => $city,
                'country' => $country,
            ]);
        }
    }
    /**
     * Creates a new card.
     */
    public function create(Request $request)
    {
        // Create a blank new Card.
        $card = new Card();

        // Check if the current user is authorized to create this card.
        $this->authorize('create', $card);

        // Set card details.
        $card->name = $request->input('name');
        $card->user_id = Auth::user()->id;

        // Save the card and return it as JSON.
        $card->save();
        return response()->json($card);
    }

    /**
     * Delete a card.
     */
    public function delete(Request $request, $id)
    {
        // Find the card.
        $card = Card::find($id);

        // Check if the current user is authorized to delete this card.
        $this->authorize('delete', $card);

        // Delete the card and return it as JSON.
        $card->delete();
        return response()->json($card);
    }
}
