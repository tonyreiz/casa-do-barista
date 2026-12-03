<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Cliente extends Authenticatable{

    use HasApiTokens;
    protected $table = 'tbl_cliente'; 
    protected $primaryKey = 'id_cliente';
    public $timestamps = true;

    //laravel controla as dats de criacao e atualizacao
    const CREATED_AT = 'data_criacao_cliente';
    const UPDATED_AT = 'data_atualizacao_cliente';

    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'senha_cliente',
        'foto_cliente',
        'status_cliente'
    ];

    protected $hidden = [
        'senha_cliente'
    ];

    protected function casts(): array
    {
        return[
            'senha_cliente' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string{
        return 'senha_cliente';
    }


    public function getAuthPassword(): string{
        return $this->senha_cliente;
    }

    //relacionamento um CLIENTE pertence a muitos DEPOIMENTOS 
    //hasMany = muitos

    public function ClienteDepoimento(){
        
        return $this->hasMany(depoimento::class, 'id_cliente', 'id_cliente');
    }

}