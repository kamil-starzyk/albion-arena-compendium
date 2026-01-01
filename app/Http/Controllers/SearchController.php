<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        return view('search.index');
    }

    public function search(Request $request)
    {
        $query = $request->input('query', '');

        if (empty($query)) {
            return response()->json([]);
        }

        $items = Item::search($query)
            ->limit(50)
            ->get();

        return response()->json($items);
    }
}
