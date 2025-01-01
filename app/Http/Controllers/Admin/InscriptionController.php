<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PDF;
use ZipStream\ZipStream;
use Illuminate\Support\Facades\Mail;
use App\Mail\InscriptionStatusMail;
use Barryvdh\DomPDF\Facade\Pdf;

class InscriptionController extends Controller
{
    public function index()
    {
        $inscriptions = Inscription::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.inscriptions.index', compact('inscriptions'));
    }

    public function show(Inscription $inscription)
    {
        return view('admin.inscriptions.show', compact('inscription'));
    }

    public function updateStatus(Request $request, Inscription $inscription)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,acceptee,refusee',
            'commentaire_admin' => 'nullable|string'
        ]);

        $oldStatus = $inscription->statut;

        $inscription->update([
            'statut' => $request->statut,
            'commentaire_admin' => $request->commentaire_admin
        ]);

        // Envoyer un email si le statut change pour accepté ou refusé
        if ($oldStatus !== $request->statut && in_array($request->statut, ['acceptee', 'refusee'])) {
            Mail::to($inscription->email)->queue(new InscriptionStatusMail($inscription));
        }

        return redirect()->back()->with('success', 'Statut mis à jour avec succès' .
            ($oldStatus !== $request->statut ? ' et email envoyé à l\'étudiant' : ''));
    }

    public function download(Inscription $inscription)
    {
        // Générer le PDF des informations
        $pdf = PDF::loadView('admin.inscriptions.pdf', compact('inscription'));
        $pdfContent = $pdf->output();

        // Préparer le ZIP
        $zip = new ZipStream(
            outputName: "inscription_{$inscription->id}.zip",
            sendHttpHeaders: true
        );

        // Ajouter le PDF des informations
        $zip->addFile('informations.pdf', $pdfContent);

        // Ajouter tous les documents
        $documents = [
            'acte_naissance' => 'Acte de naissance',
            'diplome_bac' => 'Diplôme',
            'photo' => 'Photo',
            'releves_notes' => 'Relevés de notes',
            'cv' => 'CV',
            'lettre_motivation' => 'Lettre de motivation'
        ];

        foreach ($documents as $field => $name) {
            if ($inscription->$field) {
                $filePath = storage_path('app/public/' . $inscription->$field);
                if (file_exists($filePath)) {
                    $extension = pathinfo($filePath, PATHINFO_EXTENSION);
                    $zip->addFileFromPath(
                        fileName: $name . '.' . $extension,
                        path: $filePath
                    );
                }
            }
        }

        // Finaliser et envoyer le ZIP
        $zip->finish();
        exit;
    }
}
