<x-campo nome="de" label="De" tipo="date" :valor="$filtros['de'] ?? request('de')" />
<x-campo nome="ate" label="Até" tipo="date" :valor="$filtros['ate'] ?? request('ate')" />
<x-campo nome="tipo" label="Tipo" :valor="request('tipo')" :opcoes="['entrada' => 'Entrada', 'saida' => 'Saída', 'ajuste' => 'Ajuste']" vazio="Todos" />
<x-campo nome="produto" label="Produto" :valor="request('produto')" :opcoes="$produtos" vazio="Todos" />
<x-campo nome="setor" label="Setor de destino" :valor="request('setor')" :opcoes="$setores" vazio="Todos" />
<x-campo nome="retirante" label="Quem retirou" :valor="request('retirante')" :opcoes="$retirantes" vazio="Todos" />
