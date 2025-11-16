<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App; 
use Illuminate\Support\Facades\Session;
use App\Blog;
use App\Visitor;
use App\Exhibitor;
use App\Newsletter;

class ForumController extends Controller
{
    public function home()
    {
        return view('Principal.home');
    }
    public function about()
    {
        return view('Principal.about');
    }
    public function faq()
    {
        return view('Principal.faq');
    }
    public function hotel()
    {
        return view('Principal.hotel');
    }
    public function contact()
    {
        return view('Principal.contact');
    }
    public function exhibit()
    {
        return view('Principal.exhibit');
    }

    public function gallery()
    {
        return view('Principal.gallery');
    }
    public function programme()
    {
        return view('Principal.programme');
    }

    public function blog()
    {
        $blogs = Blog::orderBy('created_at' ,'desc')
        ->get();
        return view('Principal.blog', ['myblogs' => $blogs]);
    }
    public function show($id) {
        $blog = Blog::where('id', $id)->firstOrFail();
        return view('Principal.blog_show', ['blog' => $blog]);
    }

    public function Intervenants()
    {
        return view('Principal.Intervenants');
    }

    public function visiteur()
    {
        return view('Principal.visiteur');
    }
    public function exibiteur()
    {
        return view('Principal.exibiteur');
    }

    public function visiteur_contact(Request $request){
        $visitor=new Visitor();
        $visitor->name=$request->input('name');
        $visitor->email=$request->input('email');
        $visitor->phone=$request->input('phone');
        $visitor->name_company=$request->input('name_company');
    
        $visitor->save();
        return redirect('/')->with('success' ,'this contact create Successfuly');
    }
    public function newsletter(Request $request){
        $newsletter=new Newsletter();
        $newsletter->newsletter=$request->input('newsletter');
 
        $newsletter->save();
        return redirect('/')->with('success' ,'this contact create Successfuly');
    }

    public function exibitor_contact(Request $request){
        $exhibitor=new Exhibitor();
        $exhibitor->name=$request->input('name');
        $exhibitor->email=$request->input('email');
        $exhibitor->phone=$request->input('phone');
        $exhibitor->company_name=$request->input('company_name');
        $exhibitor->accompagne_de=$request->input('accompagne_de');
        $exhibitor->represente_par=$request->input('represente_par');
        $exhibitor->membre_FENIP=$request->input('membre_FENIP');
        $exhibitor->domaine_activite=$request->input('domaine_activite');
        $exhibitor->national_international=$request->input('national_international');
        $exhibitor->sous_secteur=$request->input('sous_secteur');
        $exhibitor->reunion_BtoB=$request->input('reunion_BtoB');
    
        $exhibitor->save();
        return redirect('/')->with('success' ,'this contact create Successfuly');
    }


    public function switchLanguage($lang)
    {
        if (in_array($lang, ['en', 'fr', 'ar'])) {
            Session::put('locale', $lang);
            App::setLocale($lang);
        }

        return redirect()->back();
    }
}
