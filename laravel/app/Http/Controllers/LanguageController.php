<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index() {
        return response()->json(Language::all());
    }
    public function store(Request $request) {
        $lang = Language::create($request->validate(['name'=>'required','code'=>'required']));
        return response()->json($lang, 201);
    }
    public function show(Language $language) {
        return response()->json($language);
    }
    public function update(Request $request, Language $language) {
        $language->update($request->only(['name', 'code']));
        return response()->json($language);
    }
    public function destroy(Language $language) {
        $language->delete();
        return response()->json(null, 204);
    }
}
