<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SampleVisibilityController extends Controller
{
    /**
     * Retorna os campos de visibilidade pública para uma amostra específica.
     */
    public function getVisibility(Sample $sample)
    {
        // Flags de visibilidade suportadas (correspondem às usadas em updateVisibility e na serialização pública)
        $possibleFields = [
            'show_lab_code', 'show_field_code', 'show_species', 'show_sample_type',
            'show_status', 'show_date', 'show_origin', 'show_image',
            'show_sex', 'show_age', 'show_provider',
        ];

        return response()->json([
            'possible_fields' => $possibleFields,
            'public_visibility_settings' => $sample->public_visibility_settings ?? [],
        ]);
    }

    /**
     * Atualiza os campos de visibilidade pública para uma amostra específica.
     */
    public function updateVisibility(Request $request, Sample $sample)
    {
        $request->validate([
            'fields' => 'present|array'
        ]);

        $fields = $request->input('fields');
        $settings = [
            'show_lab_code'    => in_array('show_lab_code', $fields),
            'show_field_code'  => in_array('show_field_code', $fields),
            'show_species'     => in_array('show_species', $fields),
            'show_sample_type' => in_array('show_sample_type', $fields),
            'show_status'      => in_array('show_status', $fields),
            'show_date'        => in_array('show_date', $fields),
            'show_origin'      => in_array('show_origin', $fields),
            'show_image'       => in_array('show_image', $fields),
            'show_sex'         => in_array('show_sex', $fields),
            'show_age'         => in_array('show_age', $fields),
            'show_provider'    => in_array('show_provider', $fields),
        ];

        $sample->public_visibility_settings = $settings;
        $sample->save();

        return response()->json([
            'message' => 'Preferências de visibilidade salvas com sucesso!',
            'public_visibility_settings' => $sample->public_visibility_settings,
        ]);
    }
}