<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CadastroClienteModel;


class CadastroClienteController extends Controller
{
    public function index(){
        return view('paginas.index');
    }

    public function telaCadastroCliente(){
        return view('paginas.cadastroCliente');
    }

    //Cadastrar clientes
    public function cadastrar(Request $request){
        $nomeCompleto = $request->input('nomeCompletoTexto');
        $nomeSocial = $request->input('nomeSocialTexto');
        $cpf = $request->input('cpfNum');
        $dataNascimento = $request->input('dataNascimentoTexto');
        $cidade = $request->input('cidadeTexto');
        $estado = $request->input('estadoTexto');
        $telefone = $request->input('telefoneNum');
        $email = $request->input('emailTexto');
        $senha = $request->input('senhaTexto');
        
        //Inserir no banco
        $clientes = new CadastroClienteModel();
        $clientes->nomeCompleto = $request->nomeCompletoTexto;
        $clientes->nomeSocial = $request->nomeSocialTexto;
        $clientes->cpf = $request->cpfNum;
        $clientes->dataNascimento = $request->dataNascimentoTexto;
        $clientes->cidade = $request->cidadeTexto;
        $clientes->estado = $request->estadoTexto;
        $clientes->telefone = $request->telefoneNum;
        $clientes->email = $request->emailTexto;
        $clientes->senha = $request->senhaTexto;

        //Executar
        $clientes->save();
        return redirect('/cadastrar');
    }//Fim do cadastrar

    public function consultar(){
        $ids = CadastroClienteModel::all();
        return view('paginas.consultarCliente', compact('ids'));

    }//Fim do consultar
}//Fim da classe 
