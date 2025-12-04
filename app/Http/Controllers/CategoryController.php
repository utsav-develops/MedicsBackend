<?php

namespace App\Http\Controllers;

use App\Category;
use App\SubCategory;
use App\CategoryItem;
use App\CategoryItemOption;
use App\NestedOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    // Function to get all categories
    public function getAllCategories()
    {
        $categories = DB::connection('mysql_secondary')->table('Categories')
            ->select('CategoryID', 'CategoryName', 'CategoryIcon', 'CategoryColor')
            ->get();

        return response()->json(['result' => $categories, 'message' => 'Success', 'status' => 1]);
    }

    // Function to get all subcategories for a given category
    public function getSubCategories($categoryId)
    {
        $subcategories = DB::connection('mysql_secondary')->table('SubCategories')
            ->where('CategoryID', $categoryId)
            ->select('SubCategoryID', 'CategoryID', 'SubCategoryName', 'SubCategoryIcon')
            ->get();

        return response()->json(['result' => $subcategories, 'message' => 'Success', 'status' => 1]);
    }

    // Function to get all category items for a given subcategory
    public function getCategoryItems($subCategoryId)
    {
        $categoryItems = DB::connection('mysql_secondary')->table('CategoryItems')
            ->where('SubCategoryID', $subCategoryId)
            ->select('ItemID', 'SubCategoryID', 'ItemName', 'Details')
            ->get();

        return response()->json(['result' => $categoryItems, 'message' => 'Success', 'status' => 1]);
    }

    // Function to get all category item options for a given item
    public function getCategoryItemOptions($itemId)
    {
        $categoryItemOptions = DB::connection('mysql_secondary')->table('CategoryItemOptions')
            ->where('ItemID', $itemId)
            ->select('OptionID', 'ItemID', 'OptionText')
            ->get();

        return response()->json(['result' => $categoryItemOptions, 'message' => 'Success', 'status' => 1]);
    }

    // Function to get all nested options for a given parent option
    public function getNestedOptions($parentOptionId)
    {
        $nestedOptions = DB::connection('mysql_secondary')->table('NestedOptions')
            ->where('ParentOptionID', $parentOptionId)
            ->select('NestedOptionID', 'ParentOptionID', 'NestedOptionText')
            ->get();

        return response()->json(['result' => $nestedOptions, 'message' => 'Success', 'status' => 1]);
    }
}
