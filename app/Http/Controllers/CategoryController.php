<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Item;

class CategoryController extends Controller
{
    public $timestamps = false;

    protected $table = 'category';
    protected $fillable = ['category', 'description_'];

    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            // Fetch the highest ID and increment it
            $maxId = DB::table('category')->max('id') ?? 0; // Ensure fallback to 0 if no rows exist
            $newId = $maxId + 1;
    
            // Create the new category with a unique ID
            DB::table('category')->insert([
                'id' => $newId,
                'category' => $request->category,
                'description_' => $request->description_,
            ]);
        });
    
        return redirect()->back()->with('success', 'Category created successfully!');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->all());
        return redirect()->back();
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        if ($category->category === 'Others') {
            return redirect()->back()->withErrors('The "Others" category cannot be deleted.');
        }
        $othersCategory = Category::where('category', 'Others')->first();
        Item::where('id_category', $category->id)->update(['id_category' => $othersCategory->id]);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted and items moved to Others.');
    }
}