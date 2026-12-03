<?php
require __DIR__.'/../includes/bootstrap.php'; $pdo=banco();
$id=inteiro(campo($_GET,'id'));
if($id===false || !($r=buscar($pdo,'SELECT id,nome FROM viajantes WHERE id=:id',[':id'=>$id])->fetch())) { http_response_code(404); exit('Registro não encontrado.'); }
$erro='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    verificarToken();
    try {
        buscar($pdo,'DELETE FROM viajantes WHERE id=:id',[':id'=>$id]);
        aviso('Registro excluído.'); voltar();
    } catch(PDOException $ex) { $erro=erroBanco($ex); }
}
$base='../'; $titulo='Excluir viajante'; require __DIR__.'/../includes/header.php'; ?>
<div class="eyebrow">Confirmação / exclusão</div><h1><?= e($titulo) ?></h1><section class="panel"><p>Confirma a exclusão de <strong><?= e($r['nome']) ?></strong> (ID <?= e($r['id']) ?>)? Esta ação não pode ser desfeita.</p>
<?php if($erro!==''): ?><div class="errors" role="alert"><?= e($erro) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(token()) ?>"><div class="actions"><button class="danger">Confirmar exclusão</button><a class="btn secondary" href="index.php">Cancelar</a></div></form></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
