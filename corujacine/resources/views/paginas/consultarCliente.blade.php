<x-layout titulo="Consultar Clientes">
    @csrf
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nome Completo</th>
                <th>Nome Social</th>
                <th>CPF</th>
                <th>Data de Nascimento</th>
                <th>Cidade</th>
                <th>Estado</th>
                <th>Telefone</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ids as $id)
                <tr>
                    <th>{{$id->id}}</th>
                    <th>{{$id->nomeCompleto}}</th>
                    <th>{{$id->nomeSocial}}</th>
                    <th>{{$id->cpf}}</th>
                    <th>{{$id->dataNascimento}}</th>
                    <th>{{$id->cidade}}</th>
                    <th>{{$id->estado}}</th>
                    <th>{{$id->telefone}}</th>
                    <th>{{$id->email}}</th>

                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="/"><button>Voltar</button></a>
</x-layout>