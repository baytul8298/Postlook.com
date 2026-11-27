<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
class SubSubCategoryController extends Controller
{
    public function index(){return response()->json(Category::withoutGlobalScopes()->where('level',2)->with('parent')->get());}
    public function create(){return response()->json(['subcategories'=>Category::withoutGlobalScopes()->where('level',1)->get()]);}
    public function store(Request $r){$d=$r->validate(['name'=>['required','string','max:255'],'parent_id'=>['required','integer','exists:categories,id']]);$m=Category::create($d+['level'=>2]);return $r->expectsJson()?response()->json($m,201):back()->with('success','Sub-subcategory created.');}
    public function show($id){return response()->json(Category::withoutGlobalScopes()->where('level',2)->with('parent')->findOrFail($id));}
    public function edit($id){return $this->show($id);}
    public function update(Request $r,$id){$m=Category::withoutGlobalScopes()->where('level',2)->findOrFail($id);$m->update($r->validate(['name'=>['required','string','max:255'],'parent_id'=>['required','integer','exists:categories,id']]));return $r->expectsJson()?response()->json($m):back()->with('success','Sub-subcategory updated.');}
    public function destroy($id){Category::withoutGlobalScopes()->where('level',2)->findOrFail($id)->delete();return request()->expectsJson()?response()->json([],204):back()->with('success','Sub-subcategory deleted.');}
    public function get_subsubcategories_by_subcategory(Request $r){return response()->json(Category::withoutGlobalScopes()->where('level',2)->where('parent_id',$r->integer('sub_category_id'))->orderBy('name')->get());}
    public function get_brands_by_subsubcategory(){return response()->json([]);}
    public function get_attributes_by_subsubcategory(){return response()->json([]);}
}
