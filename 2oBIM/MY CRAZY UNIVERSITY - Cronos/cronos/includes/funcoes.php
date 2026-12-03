<?php
function e($valor): string { return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function campo(array $dados, string $chave): string {
    return isset($dados[$chave]) && is_string($dados[$chave]) ? trim($dados[$chave]) : '';
}
function inteiro($valor, int $min = 1, int $max = 2147483647) {
    if (!is_string($valor) && !is_int($valor)) return false;
    return filter_var($valor, FILTER_VALIDATE_INT, ['options'=>['min_range'=>$min,'max_range'=>$max]]);
}
function tamanho(string $s): int { return preg_match_all('/./us', $s) ?: strlen($s); }
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function verificarToken(): void {
    if (!hash_equals(token(), campo($_POST, 'csrf'))) { http_response_code(403); exit('Solicitação inválida. Recarregue a página.'); }
}
function aviso(string $mensagem): void { $_SESSION['aviso'] = $mensagem; }
function voltar(): void { header('Location: index.php'); exit; }
function buscar(PDO $pdo, string $sql, array $params = []): PDOStatement {
    $stmt = $pdo->prepare($sql);
    foreach ($params as $chave => $valor) {
        $stmt->bindValue($chave, $valor, is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    return $stmt;
}
function categorias(): array { return ['Engenharia','Ciências','História','Segurança','Exploração']; }
function statusViajante(): array { return ['Ativo','Em missão','Inativo']; }
function validarCurso(array $dados): array {
    $v = ['nome'=>campo($dados,'nome'),'categoria'=>campo($dados,'categoria'),'carga_horaria'=>campo($dados,'carga_horaria')];
    $erros=[];
    if ($v['nome']==='' || tamanho($v['nome'])>120) $erros[]='Informe um nome de até 120 caracteres.';
    if (!in_array($v['categoria'],categorias(),true)) $erros[]='Selecione uma categoria válida.';
    if (inteiro($v['carga_horaria'],40,5000)===false) $erros[]='A carga horária deve ser um inteiro entre 40 e 5000.';
    return [$v,$erros];
}
function validarViajante(array $dados): array {
    $v=[]; foreach (['nome','email','ano_origem','status','curso_id'] as $k) $v[$k]=campo($dados,$k);
    $erros=[];
    if ($v['nome']==='' || tamanho($v['nome'])>120) $erros[]='Informe um nome de até 120 caracteres.';
    if (!filter_var($v['email'],FILTER_VALIDATE_EMAIL) || tamanho($v['email'])>150) $erros[]='Informe um e-mail válido de até 150 caracteres.';
    if (inteiro($v['ano_origem'],1,9999)===false) $erros[]='O ano de origem deve ser um inteiro entre 1 e 9999.';
    if (!in_array($v['status'],statusViajante(),true)) $erros[]='Selecione um status válido.';
    if (inteiro($v['curso_id'])===false) $erros[]='Selecione um curso válido.';
    return [$v,$erros];
}
function opcoes(array $itens, $atual): void {
    foreach ($itens as $id=>$nome) echo '<option value="'.e($id).'"'.((string)$id===(string)$atual?' selected':'').'>'.e($nome).'</option>';
}
function mapa(array $itens): array { return array_combine($itens,$itens); }
function erroBanco(PDOException $ex): string {
    $codigo = $ex->errorInfo[1] ?? 0;
    if ($codigo == 1062) return 'Já existe um registro com esse nome ou e-mail.';
    if ($codigo == 1451) return 'Este curso possui viajantes vinculados. Transfira ou exclua os viajantes antes.';
    if ($codigo == 1452) return 'O curso selecionado não existe mais.';
    error_log($ex->getMessage()); return 'Não foi possível concluir a operação.';
}
