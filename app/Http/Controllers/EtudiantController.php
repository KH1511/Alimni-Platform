<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class EtudiantController extends Controller
{

    public function index($id)
    {
       $em=User::find($id);
       $etudiants= User::where('isAdmin','=','false')->get();
        return view('Etudiant.userafterlogin',compact('etudiants','em'));
    }

    public function show( Request $request ){

    
       
        $id=$request->id;
        $profile=User::findOrFail($id);
        return view('Etudiant.see-student',compact('profile'));
        
    }

    public function edit($id){
        $profile=User::findOrFail($id);
        return view('Etudiant.profileEtudiant',compact('profile'));
     }

    public function update(Request $request,$id)
    {
        $profile=User::find($id);
        $profile->name= $request->input('name');
        $profile->prenom= $request->prenom;
        $profile->genre= $request->genre;
        $profile->dateNaissance= $request->dateNaissance;
        $profile->filiere= $request->filiere;
        $profile->promo= $request->promo;
        $profile->sitewebpersonnel= $request->sitewebpersonnel;
        $profile->fonctionActuelle= $request->fonctionActuelle;
        $profile->villeActuelle= $request->villeActuelle;
        $profile->telephone= $request->telephone;
        $profile->email= $request->email;
        $profile->save();
        return to_route('etudiant.show',$profile->id)->with('sucess', 'Modifications enregistres !!');
       
        
    }
    
}
