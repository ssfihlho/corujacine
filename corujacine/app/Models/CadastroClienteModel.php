<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CadastroClienteModel extends Model
{
    //Definir o banco de dados
    use HasFactory;
    protected $table = 'clientes' ; //Tabela do banco
}//Fim da model
