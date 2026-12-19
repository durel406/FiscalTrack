<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle représentant un contribuable suivi par le cabinet.
 */
class Contribuable extends Model
{
    use SoftDeletes;

    protected $hidden = ['pass'];

    protected $fillable = [
        'nom',
        'nom_raison_sociale',
        'prenom_sigle',
        'niu',
        'email',
        'activite_principale',
        'regime',
        'cat',
        'centre_rattachement',
        'ville',
        'quartier',
        'lieux_dit',
        'statut',
        'pass',
        'montant',
        't1',
        't2',
        't3',
        't4',
        'tdl',
        'impots',
        'loyer',
        'bail',
        'precompte',
        'timbre',
        'frais_paiement',
        'fs_paye',
        'fs_non_paye',
        'ai_igs',
        'ai_bail',
        'ai_precompte',
        'q_igs',
        'q_bail',
        'q_precompte',
        'acf_igs',
        'acf_bail',
        'acf_precompte',
        'lieu',
        'tel',
        'organisme',
        'lien_verification',
    ];

    /** Obligations fiscales et sociales rattachées au contribuable. */
    public function obligations()
    {
        return $this->hasMany(Obligation::class);
    }

    /** Documents et justificatifs GED rattachés au contribuable. */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /** Compte utilisateur portail associé au contribuable. */
    public function user()
    {
        return $this->hasOne(User::class);
    }

    /** Journal des téléchargements effectués par ce contribuable. */
    public function downloads()
    {
        return $this->hasMany(DocumentDownload::class);
    }

    /**
     * Chiffre le mot de passe avant son enregistrement.
     */
    public function setPassAttribute($value)
    {
        if ($value) {
            $this->attributes['pass'] = encrypt($value);
        } else {
            $this->attributes['pass'] = null;
        }
    }

    /**
     * Déchiffre le mot de passe lors de sa lecture.
     */
    public function getPassAttribute($value)
    {
        if ($value) {
            return decrypt($value);
        }

        return null;
    }
}