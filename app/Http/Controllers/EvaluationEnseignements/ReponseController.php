<?php

namespace App\Http\Controllers\EvaluationEnseignements;

use App\Http\Controllers\Controller;
use App\Models\EvaluationEnseignements\Reponse;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReponseController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        try {
            DB::beginTransaction();

            $reponse = Reponse::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'valeur' => ['nullable', 'string'],
                'choice_id' => ['sometimes', 'exists:choices,id'],
            ]);

            $validator->after(function ($validator) use ($request) {
                $hasValeur = $request->has('valeur') && $request->valeur !== null && $request->valeur !== '';
                $hasChoice = $request->has('choice_id') && $request->choice_id !== null && $request->choice_id !== '';

                if ($hasValeur && $hasChoice) {
                    $validator->errors()->add('validation', "'valeur' et 'choice_id' ne peuvent pas être non nuls en même temps.");
                }

                if (! $hasValeur && ! $hasChoice) {
                    $validator->errors()->add('validation', "Vous devez fournir soit 'valeur' soit 'choice_id'.");
                }
            });

            $validated = $validator->validate();

            $reponse->update($validated);

            DB::commit();
        } catch (ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Validation échouée',
                'message' => $e->errors(),
            ], Response::HTTP_BAD_REQUEST);
        } catch (QueryException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Erreur de base de données',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => 'Erreur générale',
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
