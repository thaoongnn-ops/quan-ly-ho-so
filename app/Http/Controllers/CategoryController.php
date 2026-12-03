<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('documents')
            ->with([
                'children' => function ($query) {
                    $query->withCount('documents')
                        ->with([
                            'children' => function ($query) {
                                $query->withCount('documents')
                                    ->with([
                                        'children' => function ($query) {
                                            $query->withCount('documents');
                                        }
                                    ]);
                            }
                        ]);
                }
            ])
            ->whereNull('parent_id')
            ->orderBy('category_code')
            ->get();

        return view('categories.index', compact('categories'));
    }
}