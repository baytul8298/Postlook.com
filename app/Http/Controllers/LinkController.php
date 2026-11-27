<?php
namespace App\Http\Controllers;
use App\Models\Link;
use Illuminate\Http\Request;
class LinkController extends Controller
{
    public function index(){return response()->json(Link::query()->latest('id')->get());}
    public function create(){return response()->json([]);}
    public function store(Request $r){$m=Link::create($r->validate(['name'=>['required','string','max:50'],'url'=>['required','string','max:200']]));return $r->expectsJson()?response()->json($m,201):back()->with('success','Link created.');}
    public function show($id){return response()->json(Link::findOrFail($id));}
    public function edit($id){return $this->show($id);}
    public function update(Request $r,$id){$m=Link::findOrFail($id);$m->update($r->validate(['name'=>['required','string','max:50'],'url'=>['required','string','max:200']]));return $r->expectsJson()?response()->json($m):back()->with('success','Link updated.');}
    public function destroy($id){Link::findOrFail($id)->delete();return request()->expectsJson()?response()->json([],204):back()->with('success','Link deleted.');}
}
