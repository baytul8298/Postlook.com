<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function contact_store(Request $request)
    {
        $user = DB::table('contacts')->insert([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'phone' => $request->phone,
            'email' => $request->email,
            'message' => $request->message,
        ]);
        flash(translate('Query has been  successfully Submitted'))->success();
        return back();
    }

    public function index(){
        $querys= DB::table('contacts')->get();
        return view('backend.query.index',compact('querys'));
    }

    public function delete($id){
        $querys= DB::table('contacts')->delete($id);
        flash(translate('Query has been  Delete successfully'))->success();
        return back();
    }
}
