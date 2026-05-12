<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolio = Portfolio::latest()->get();

        return view('admin.portfolio.index', compact('portfolio'));
    }

    public function create()
    {
        return view('admin.portfolio.create');
    }

    public function store(Request $request)
    {
        $image = $request->file('image')->store('portfolio', 'public');

        Portfolio::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $image
        ]);

        return redirect('/admin/portfolio');
    }

    public function edit($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        return view('admin.portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        if($request->hasFile('image')){

            $image = $request->file('image')->store('portfolio', 'public');

            $portfolio->image = $image;
        }

        $portfolio->title = $request->title;
        $portfolio->description = $request->description;

        $portfolio->save();

        return redirect('/admin/portfolio');
    }

    public function destroy($id)
    {
        $portfolio = Portfolio::findOrFail($id);

        $portfolio->delete();

        return redirect('/admin/portfolio');
    }
}