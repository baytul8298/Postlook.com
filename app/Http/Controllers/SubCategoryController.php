<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
class SubCategoryController extends Controller
{
    public function index(){return response()->json(Category::withoutGlobalScopes()->where('level',1)->with('parent')->get());}
    public function create(){return response()->json(['categories'=>Category::withoutGlobalScopes()->where('level',0)->get()]);}
    public function store(Request $r){$d=$r->validate(['name'=>['required','string','max:255'],'parent_id'=>['required','integer','exists:categories,id']]);$m=Category::create($d+['level'=>1]);return $r->expectsJson()?response()->json($m,201):back()->with('success','Subcategory created.');}
    public function show($id){return response()->json(Category::withoutGlobalScopes()->where('level',1)->with('parent')->findOrFail($id));}
    public function edit($id){return $this->show($id);}
    public function update(Request $r,$id){$m=Category::withoutGlobalScopes()->where('level',1)->findOrFail($id);$m->update($r->validate(['name'=>['required','string','max:255'],'parent_id'=>['required','integer','exists:categories,id']]));return $r->expectsJson()?response()->json($m):back()->with('success','Subcategory updated.');}
    public function destroy($id){Category::withoutGlobalScopes()->where('level',1)->findOrFail($id)->delete();return request()->expectsJson()?response()->json([],204):back()->with('success','Subcategory deleted.');}
    public function get_subcategories_by_category(Request $r){return response()->json(Category::withoutGlobalScopes()->where('level',1)->where('parent_id',$r->integer('category_id'))->orderBy('name')->get());}
}
