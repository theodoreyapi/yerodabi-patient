<?php

namespace App\Http\Controllers;

use App\Models\Documents;
use App\Models\Dossiers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoffreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dossier = Dossiers::where('patient_id', Auth::user()->id_patient)->count();
        $document = Documents::join('dossiers', 'documents.dossier_id', '=', 'dossiers.id_dossier')
            ->where('dossiers.patient_id', Auth::user()->id_patient)
            ->count();
            $documents = Dossiers::where('patient_id', Auth::user()->id_patient)->get();
        return view('patient.patient-coffre', compact('dossier', 'document', 'documents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
     {
        $rules = [
            'dossier' => 'required',
            'code' => 'required',
        ];

        $messages = [
            'dossier.required' => "Le nom du dossier est obligatoire",
            'code.required' => "Le code du dossier est obligatoire",
        ];

        $request->validate($rules, $messages);

        $doctor = new Dossiers();
        $doctor->libelle = $request->dossier;
        $doctor->code = $request->code;
        $doctor->patient_id = Auth::user()->id_patient;
        if ($doctor->save()) {
            return back()->with('succes',  "Votre dossier a été créé. " . $request->dossier);
        } else {
            return back()->withErrors(["Impossible de créer le dossier. " . $request->dossier . ". Veuillez réessayer!!"]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function details(Request $request)
    {
        return view('patient.patient-coffre-details');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
