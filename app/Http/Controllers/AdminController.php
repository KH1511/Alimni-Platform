<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $etudiants= User::where('isAdmin','=','false')->get();
        return view('Admin.students',compact('etudiants'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => ['string', 'max:255'],
            'prenom' => ['string', 'max:255'],
            'genre' => [ 'string', 'max:255'],
            'dateNaissance' => [ 'string', 'max:255'],
            'filiere' => [ 'string', 'max:255'],
            'promotion' => ['string', 'max:255'],
            'sitewebpersonnel' => [ 'string', 'max:255'],
            'fonctionActuelle'=> ['string', 'max:255'],
            'villeActuelle' => [ 'string', 'max:255'],
            'telephone' => [    'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'], //, 'unique:users'
        ]);

        $user= new User();
        $user->name= $request->name;
        $user->prenom= $request->prenom;
        $user->genre= $request->genre;
        $user->dateNaissance= $request->dateNaissance;
        $user->filiere= $request->filiere;
        $user->promo= $request->promo;
        $user->sitewebpersonnel= $request->sitewebpersonnel;
        $user->fonctionActuelle= $request->fonctionActuelle;
        $user->villeActuelle= $request->villeActuelle;
        $user->telephone= $request->telephone;
        $user->email= $request->email;
        $user->password= Hash::make($request->telephone.'_2023');

        $user->save();

        return redirect()->back()->with('sucess', 'L\'etudiant a ete ajoute !!');

    }

    /**
     * Display the specified resource.
     */
   

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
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
        return to_route('admin.show',$profile->id)->with('sucess', 'L\'etudiant a ete bien modifie !!');
       
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->back()->with('sucess', 'L\'etudiant a ete bien supprime !!');
    }

    public function show(Request $request){
        $id=$request->id;
        $profile=User::findOrFail($id);
        return view('Admin.see-student',compact('profile'));
        
    }
     public function edit($id){
        $profile=User::findOrFail($id);
        return view('Admin.edit-student',compact('profile'));
     }
}
