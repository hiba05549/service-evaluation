<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EvaluationController extends Controller
{
    // --- Créer un nouvel évaluation
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'travail'   => 'required|integer|min:1|max:4',
            'temps'     => 'required|string|max:50',
            'service'   => 'required|integer|min:1|max:4',
            'comment'   => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $evaluation = Evaluation::create($request->only(['travail', 'temps', 'service', 'comment']));

        return response()->json([
            'success' => true,
            'message' => 'Évaluation enregistrée avec succès.',
            'data'    => $evaluation,
        ], 201);
    }

    // --- Lister toutes les évaluations avec pagination
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $evaluations = Evaluation::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $evaluations,
        ]);
    }

    // --- Statistiques dashboard
    public function stats()
    {
        $avgTravail  = Evaluation::avg('travail');
        $avgService  = Evaluation::avg('service');
        $total       = Evaluation::count();

        $distribution = Evaluation::selectRaw('service, COUNT(*) as count')
            ->groupBy('service')
            ->get()
            ->mapWithKeys(fn($row) => [$row->service => $row->count]);

        $evolution = Evaluation::selectRaw(
            "DATE_FORMAT(created_at, '%Y-%m') as month,
             AVG(travail) as avg_travail,
             AVG(service) as avg_service"
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $tempsCounts = Evaluation::selectRaw('temps, COUNT(*) as count')
            ->groupBy('temps')
            ->pluck('count', 'temps');

        return response()->json([
            'success' => true,
            'data' => [
                'averages' => [
                    'travail' => round($avgTravail, 1),
                    'service' => round($avgService, 1),
                ],
                'total'        => $total,
                'distribution' => $distribution,
                'temps_counts' => $tempsCounts,
                'evolution'    => $evolution,
            ],
        ]);
    }

    // --- Détail d'une évaluation
    public function show($id)
    {
        $evaluation = Evaluation::findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $evaluation,
        ]);
    }

    // --- Modifier un évaluation
    public function update(Request $request, $id)
    {
        $evaluation = Evaluation::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'travail'   => 'sometimes|integer|min:1|max:4',
            'temps'     => 'sometimes|string|max:50',
            'service'   => 'sometimes|integer|min:1|max:4',
            'comment'   => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $evaluation->update($request->only(['travail', 'temps', 'service', 'comment']));

        return response()->json([
            'success' => true,
            'message' => 'Évaluation mise à jour avec succès.',
            'data'    => $evaluation,
        ]);
    }

    // --- Supprimer un évaluation
    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);
        $evaluation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Évaluation supprimée avec succès.'
        ]);
    }
}