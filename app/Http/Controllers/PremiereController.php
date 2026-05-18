<?php

namespace App\Http\Controllers;

use App\Models\Doctors;
use App\Models\PremiereConsultation;
use Illuminate\Http\Request;

class PremiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctors::select('id_doctor', 'name', 'last_name')->get();
        $premieres = PremiereConsultation::select(
            'premiere_consultation.*',
            'doctors.name',
            'doctors.last_name',
            'doctors.photo',
            'specialisations.nom_specialisation as specialite'
        )
            ->join('doctors', 'premiere_consultation.doctor_id', '=', 'doctors.id_doctor')
            ->join('specialisations', 'doctors.specialisation_id', '=', 'specialisations.id_specialisation')
            ->where('premiere_consultation.patient_id', 1) // À remplacer par l'ID du patient authentifié
            ->get();

        return view('patient.patient-doctors', compact('doctors', 'premieres'));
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
        $roles = [
            'solde' => 'required',
            'medecin' => 'required',
            'motif' => '',
        ];
        $customMessages = [
            'solde.required' => "Le montant est de la solde.",
            'medecin.required' => "Veuillez sélectionner le médecin.",
        ];

        $request->validate($roles, $customMessages);

        $premiere = new PremiereConsultation();
        $premiere->motif_consultation = $request->motif;
        $premiere->tarif_consultation = $request->solde;
        $premiere->doctor_id = $request->medecin;
        $premiere->patient_id = 1; // À remplacer par l'ID du patient authentifié
        if ($premiere->save()) {
            return back()->with('succes',  "Votre rendez-vous a été pris avec succès. Merci!!");
        } else {
            return back()->withErrors(["Impossible de prendre rendez-vous .Veuillez réessayer!!"]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
