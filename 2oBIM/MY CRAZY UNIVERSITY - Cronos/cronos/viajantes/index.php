<?php
require __DIR__.'/../includes/bootstrap.php'; require __DIR__.'/../includes/listagem.php';
$pdo=banco(); $q=campo($_GET,'q'); $status=campo($_GET,'status'); $ordem=campo($_GET,'ordem');
$ordens=['az'=>'v.nome ASC, v.id ASC','za'=>'v.nome DESC, v.id DESC','recentes'=>'v.id DESC','antigos'=>'v.id ASC'];
if(!isset($ordens[$ordem])) $ordem='az';
if(!in_array($status,statusViajante(),true)) $status='';
$where=' WHERE 1=1'; $params=[];
if($q!=='') { $where.=' AND (v.nome LIKE :q1 OR v.email LIKE :q2)'; $params[':q1']='%'.$q.'%'; $params[':q2']='%'.$q.'%'; }
if($status!=='') { $where.=' AND v.status = :status'; $params[':status']=$status; }
[$registros,$total,$pagina,$paginas]=paginar($pdo,'FROM viajantes v JOIN cursos c ON c.id=v.curso_id',$where,$params,'SELECT v.*, c.nome AS curso',$ordens[$ordem]);
$base='../'; $titulo='Viajantes'; require __DIR__.'/../includes/header.php'; ?>
<div class="eyebrow">Administração / 02</div><div class="head"><div><h1>Viajantes temporais</h1><p>Cadastros de alunos e vínculos acadêmicos.</p></div><a class="btn" href="formulario.php">+ Novo viajante</a></div>
<section class="panel"><form class="filters" method="get"><label>Pesquisar nome ou e-mail<input name="q" value="<?= e($q) ?>" placeholder="Ex.: Ada"></label><label>Status<select name="status"><option value="">Todos</option><?php opcoes(mapa(statusViajante()),$status); ?></select></label><label>Ordenação<select name="ordem"><?php opcoes(ordenacoes(),$ordem); ?></select></label><button>Buscar</button></form><p class="muted"><?= e($total) ?> registro(s) · 5 por página · <a href="index.php">Limpar filtros</a></p><div class="scroll"><table><thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Ano de origem</th><th>Status</th><th>Curso</th><th>Ações</th></tr></thead><tbody>
<?php foreach($registros as $r): ?><tr><?php foreach(['id','nome','email','ano_origem','status','curso'] as $k): ?><td><?= e($r[$k]) ?></td><?php endforeach; ?><td class="tableactions"><a href="formulario.php?id=<?= e($r['id']) ?>">Editar</a><a href="excluir.php?id=<?= e($r['id']) ?>">Excluir</a></td></tr><?php endforeach; ?>
<?php if(!$registros): ?><tr><td colspan="7">Nenhum viajante encontrado.</td></tr><?php endif; ?></tbody></table></div><?php paginacao($pagina,$paginas,['q'=>$q,'status'=>$status,'ordem'=>$ordem]); ?></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
