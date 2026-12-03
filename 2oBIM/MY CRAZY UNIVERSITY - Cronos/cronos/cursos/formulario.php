<?php
require __DIR__.'/../includes/bootstrap.php'; $pdo=banco(); $erros=[];
$editando=isset($_GET['id']); $id=inteiro(campo($_GET,'id'));
$v=['nome'=>'','categoria'=>'','carga_horaria'=>''];
if($editando) {
    if($id===false || !($v=buscar($pdo,'SELECT * FROM cursos WHERE id=:id',[':id'=>$id])->fetch())) { http_response_code(404); exit('Curso não encontrado.'); }
}
if($_SERVER['REQUEST_METHOD']==='POST') {
    verificarToken(); [$v,$erros]=validarCurso($_POST);
    if(!$erros) {
        $params=[':nome'=>$v['nome'],':categoria'=>$v['categoria'],':horas'=>(int)$v['carga_horaria']];
        try {
            if($editando) buscar($pdo,'UPDATE cursos SET nome=:nome,categoria=:categoria,carga_horaria=:horas WHERE id=:id',$params+[':id'=>$id]);
            else buscar($pdo,'INSERT INTO cursos (nome,categoria,carga_horaria) VALUES (:nome,:categoria,:horas)',$params);
            aviso($editando?'Curso atualizado.':'Curso cadastrado.'); voltar();
        } catch(PDOException $ex) { $erros[]=erroBanco($ex); }
    }
}
$base='../'; $titulo=$editando?'Editar curso':'Novo curso'; require __DIR__.'/../includes/header.php'; ?>
<div class="eyebrow">Cursos / formulário</div><h1><?= e($titulo) ?></h1><section class="panel">
<?php if($erros): ?><ul class="errors" role="alert"><?php foreach($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" class="fields"><input type="hidden" name="csrf" value="<?= e(token()) ?>"><label>Nome do curso<input name="nome" required maxlength="120" value="<?= e($v['nome']) ?>"></label><label>Categoria<select required name="categoria"><option value="">Selecione</option><?php opcoes(mapa(categorias()),$v['categoria']); ?></select></label><label>Carga horária (40 a 5000)<input name="carga_horaria" type="number" required min="40" max="5000" value="<?= e($v['carga_horaria']) ?>"></label><div class="actions"><button>Salvar curso</button><a class="btn secondary" href="index.php">Cancelar</a></div></form></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
