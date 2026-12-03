<?php
// Recebe SQL e parâmetros já definidos pela página de listagem.
function paginar(PDO $pdo, string $from, string $where, array $params, string $select, string $order): array {
    $total = (int)buscar($pdo, 'SELECT COUNT(*) '.$from.$where, $params)->fetchColumn();
    $limite=5; $paginas=max(1,(int)ceil($total/$limite));
    $pagina=min($paginas, inteiro(campo($_GET,'pagina')) ?: 1);
    $offset=($pagina-1)*$limite;
    $registros=buscar($pdo,$select.' '.$from.$where.' ORDER BY '.$order.' LIMIT :limite OFFSET :offset',
        $params+[':limite'=>$limite,':offset'=>$offset])->fetchAll();
    return [$registros,$total,$pagina,$paginas];
}
function paginacao(int $pagina,int $paginas,array $filtros): void {
    echo '<nav class="pages" aria-label="Paginação">';
    if($pagina>1) echo '<a href="?'.e(http_build_query($filtros+['pagina'=>$pagina-1])).'">Anterior</a>';
    echo '<strong>Página '.e($pagina).' de '.e($paginas).'</strong>';
    if($pagina<$paginas) echo '<a href="?'.e(http_build_query($filtros+['pagina'=>$pagina+1])).'">Próxima</a>';
    echo '</nav>';
}
function ordenacoes(): array { return ['az'=>'Nome A–Z','za'=>'Nome Z–A','recentes'=>'Mais recentes','antigos'=>'Mais antigos']; }
