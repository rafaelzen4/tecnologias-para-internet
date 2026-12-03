<?php
require __DIR__.'/../includes/bootstrap.php'; $pdo=banco(); $erros=[];
$editando=isset($_GET['id']); $id=inteiro(campo($_GET,'id'));
$v=['nome'=>'','email'=>'','ano_origem'=>'','status'=>'Ativo','curso_id'=>''];
if($editando) {
    if($id===false || !($v=buscar($pdo,'SELECT * FROM viajantes WHERE id=:id',[':id'=>$id])->fetch())) { http_response_code(404); exit('Viajante não encontrado.'); }
}
$cursos=buscar($pdo,'SELECT id,nome FROM cursos ORDER BY nome')->fetchAll(PDO::FETCH_KEY_PAIR);
if($_SERVER['REQUEST_METHOD']==='POST') {
    verificarToken(); [$v,$erros]=validarViajante($_POST);
    if(!isset($cursos[$v['curso_id']])) $erros[]='O curso escolhido não existe.';
    if(!$erros) {
        $params=[':nome'=>$v['nome'],':email'=>$v['email'],':ano'=>(int)$v['ano_origem'],':status'=>$v['status'],':curso'=>(int)$v['curso_id']];
        try {
            if($editando) buscar($pdo,'UPDATE viajantes SET nome=:nome,email=:email,ano_origem=:ano,status=:status,curso_id=:curso WHERE id=:id',$params+[':id'=>$id]);
            else buscar($pdo,'INSERT INTO viajantes (nome,email,ano_origem,status,curso_id) VALUES (:nome,:email,:ano,:status,:curso)',$params);
            aviso($editando?'Viajante atualizado.':'Viajante cadastrado.'); voltar();
        } catch(PDOException $ex) { $erros[]=erroBanco($ex); }
    }
}
$base='../'; $titulo=$editando?'Editar viajante':'Novo viajante'; require __DIR__.'/../includes/header.php'; ?>
<div class="eyebrow">Viajantes / formulário</div><h1><?= e($titulo) ?></h1><section class="panel">
<?php if($erros): ?><ul class="errors" role="alert"><?php foreach($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?></ul><?php endif; ?>
<?php if(!$cursos): ?><p>Cadastre um <a href="../cursos/formulario.php">curso</a> antes de cadastrar um viajante.</p><?php endif; ?>
<form method="post" class="fields"><input type="hidden" name="csrf" value="<?= e(token()) ?>"><label>Nome<input name="nome" required maxlength="120" value="<?= e($v['nome']) ?>"></label><label>E-mail<input name="email" required type="email" maxlength="150" value="<?= e($v['email']) ?>"></label><label>Ano de origem (1 a 9999)<input name="ano_origem" required type="number" min="1" max="9999" value="<?= e($v['ano_origem']) ?>"></label><label>Status<select name="status" required><?php opcoes(mapa(statusViajante()),$v['status']); ?></select></label><label>Curso<select required name="curso_id"><option value="">Selecione</option><?php opcoes($cursos,$v['curso_id']); ?></select></label><div class="actions"><button <?= !$cursos?'disabled':'' ?>>Salvar viajante</button><a class="btn secondary" href="index.php">Cancelar</a></div></form></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
