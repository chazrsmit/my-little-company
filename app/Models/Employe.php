<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $table = 'employes';
    protected $fillable = ['nom', 'prenom', 'email', 'phone', 'poste', 'role'];

    public static function getPosteOptions()
    {
        return [
            'logistique' => 'Logistique',
            'comptabilité' => 'Comptabilité',
            'réception' => 'Réception',
            'vente' => 'Vente',
            'direction' => 'Direction'
        ];
    }

    public static function getRoleOptions()
    {
        return [
            'ouvrier_polyvalent' => 'Ouvrier polyvalent',
            'employe_polyvalent' => 'Employé polyvalent',
            'comptable' => 'Comptable',
            'assistant_manager' => 'Assistant du régional manager',
            'regional_manager' => 'Régional manager'
        ];
    }

}
